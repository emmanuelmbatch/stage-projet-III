<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Risk extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_id','title','threat','vulnerability',
        'prob','impact','inherent_score','residual_score',
        'level','status',
    ];

    // -------------------- Relations --------------------
    public function asset()
    {
        return $this->belongsTo(\App\Models\Asset::class);
    }

    public function controls()
    {
        // pivot: control_risk(control_id, risk_id)
        return $this->belongsToMany(\App\Models\Control::class, 'control_risk', 'risk_id', 'control_id');
    }

    public function incidents()
    {
        // pivot: incident_risk(incident_id, risk_id)
        return $this->belongsToMany(\App\Models\Incident::class, 'incident_risk', 'risk_id', 'incident_id');
    }

    public function treatments()
    {
        return $this->hasMany(\App\Models\Treatment::class);
    }

    // -------------------- Calculs risque --------------------

    /**
     * Recalcule le risque intrinsèque (prob * impact).
     */
    public function computeInherent(): int
    {
        $p = max(1, min(5, (int) $this->prob));
        $i = max(1, min(5, (int) $this->impact));
        return $p * $i;
    }

    /**
     * Renvoie l'efficacité moyenne (0..1) des contrôles liés.
     * Si aucun contrôle, retourne 0 (pas de réduction).
     */
    public function controlsEffectivenessAvg(): float
    {
        // On utilise la collection déjà chargée si présente pour éviter un 2e hit DB.
        $controls = $this->relationLoaded('controls') ? $this->controls : $this->controls()->get();
        if ($controls->isEmpty()) {
            return 0.0;
        }
        // Colonne "effectiveness" attendue dans la table controls (0..1).
        return (float) round($controls->avg('effectiveness') ?? 0, 4);
    }

    /**
     * Détermine le libellé de niveau à partir du score résiduel.
     */
    public function levelFromResidual(int $residual): string
{
    $low     = (int) (\App\Models\Setting::where('key','risk.low_max')->value('value') ?? 5);
    $moderate= (int) (\App\Models\Setting::where('key','risk.moderate_max')->value('value') ?? 10);
    $high    = (int) (\App\Models\Setting::where('key','risk.high_max')->value('value') ?? 15);

    return match (true) {
        $residual <= $low      => 'Faible',
        $residual <= $moderate => 'Modéré',
        $residual <= $high     => 'Élevé',
        default                => 'Critique',
    };
}

    /**
     * Recalcule les champs: inherent_score, residual_score, level
     * (sans toucher à prob/impact).
     */
    public function recalcScoresFromState(): void
    {
        $inherent = $this->computeInherent();

        // Résiduel = intrinsèque * (1 - efficacité moyenne)
        $eff  = $this->controlsEffectivenessAvg(); // 0..1
        $res  = (int) round(max(1, $inherent * (1 - $eff)));

        $this->inherent_score = $inherent;
        $this->residual_score = $res;
        $this->level          = $this->levelFromResidual($res);
    }

    /**
     * Recalcule le résiduel après une modification des contrôles liés.
     * (utile juste après un ->sync()).
     */
    public function recalcResidualAfterControlsChange(): void
    {
        $this->recalcScoresFromState();
    }

    // -------------------- Hooks Eloquent --------------------
    protected static function booted(): void
    {
        // Avant save: met à jour l'intrinsèque (prob*impact) pour garder la cohérence
        static::saving(function (Risk $risk) {
            $risk->inherent_score = $risk->computeInherent();

            // Si le risque n'a pas encore de contrôles (ex: création), on calcule un résiduel par défaut = intrinsèque
            // Le résiduel final sera recalculé après un éventuel sync() des contrôles dans le contrôleur.
            if (!$risk->exists || !$risk->controls()->exists()) {
                $risk->residual_score = $risk->inherent_score;
                $risk->level = $risk->levelFromResidual($risk->residual_score);
            }
        });
    }
}
