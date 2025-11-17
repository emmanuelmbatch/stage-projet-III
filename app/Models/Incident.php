<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Incident extends Model
{
    use HasFactory;

    protected $fillable = [
        'title','severity','status',
        'occurred_at','detected_at','acknowledged_at','resolved_at',
        'notes',
    ];

    protected $casts = [
        'occurred_at'     => 'datetime',
        'detected_at'     => 'datetime',
        'acknowledged_at' => 'datetime',
        'resolved_at'     => 'datetime',
    ];

    // Relations
    public function assets()
    {
        return $this->belongsToMany(\App\Models\Asset::class, 'incident_asset', 'incident_id', 'asset_id');
    }
    public function risks()
    {
        return $this->belongsToMany(\App\Models\Risk::class, 'incident_risk', 'incident_id', 'risk_id');
    }

    // ---- KPI unitaires (minutes) ----
    public function mttdMinutes(): ?int
    {
        if (!$this->occurred_at || !$this->detected_at) return null;
        return $this->occurred_at->diffInMinutes($this->detected_at, false) >= 0
            ? $this->occurred_at->diffInMinutes($this->detected_at)
            : null;
    }

    public function mttaMinutes(): ?int
    {
        if (!$this->detected_at || !$this->acknowledged_at) return null;
        return $this->detected_at->diffInMinutes($this->acknowledged_at, false) >= 0
            ? $this->detected_at->diffInMinutes($this->acknowledged_at)
            : null;
    }

    public function mttrMinutes(): ?int
    {
        // Définition : de la détection à la résolution
        if (!$this->detected_at || !$this->resolved_at) return null;
        return $this->detected_at->diffInMinutes($this->resolved_at, false) >= 0
            ? $this->detected_at->diffInMinutes($this->resolved_at)
            : null;
    }

    // Aides d’affichage
    public function severityBadge(): string
    {
        return match ($this->severity) {
            'Critique' => 'background:#fecaca;color:#7f1d1d;border:1px solid #fca5a5;',
            'Élevée'   => 'background:#fee2e2;color:#991b1b;border:1px solid #fecaca;',
            'Moyenne'  => 'background:#fef9c3;color:#854d0e;border:1px solid #fde68a;',
            default    => 'background:#dcfce7;color:#166534;border:1px solid #86efac;',
        };
    }
}
