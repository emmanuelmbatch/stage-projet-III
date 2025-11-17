<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Incident;
use App\Models\Asset;
use App\Models\Risk;
use App\Models\Setting;

class DashboardController extends Controller
{
    public function overview()
    {
        // ---------- KPIs incidents ----------
        $all = Incident::get();
        $avg = fn(array $arr) => count($arr) ? (int) round(array_sum($arr)/count($arr)) : null;

        $mttd = $avg($all->map->mttdMinutes()->filter()->values()->all());
        $mtta = $avg($all->map->mttaMinutes()->filter()->values()->all());
        $mttr = $avg($all->map->mttrMinutes()->filter()->values()->all());

        $resolved = $all->filter(fn($i) => $i->mttrMinutes() !== null);
        $settings = Setting::first();
        $slaTarget = $settings?->sla_target_minutes ?? 240;
        $slaHit = $resolved->filter(fn($i) => $i->mttrMinutes() <= $slaTarget)->count();
        $slaTotal = $resolved->count();
        $slaPct = $slaTotal ? round(100 * $slaHit / $slaTotal, 1) : null;

        // ---------- Série incidents (30j) ----------
        $start = now()->subDays(29)->startOfDay();
        $series = [];
        for ($d = 0; $d < 30; $d++) {
            $day = (clone $start)->addDays($d);
            $count = Incident::whereDate('occurred_at', $day->toDateString())->count();
            $series[] = ['date' => $day->format('Y-m-d'), 'count' => $count];
        }

        // ---------- Résumé Actifs ----------
        $assetsTotal = Asset::count();
        $assetsWithoutRisk = Asset::whereDoesntHave('risks')->count();

        // ---------- Répartition risques (avec seuils paramétrables) ----------
        $lowMax  = $settings?->risk_low_max  ?? 4;
        $medMax  = $settings?->risk_med_max  ?? 9;
        $highMax = $settings?->risk_high_max ?? 15;

        $riskCounts = ['Faible' => 0, 'Moyen' => 0, 'Élevé' => 0, 'Critique' => 0];

        Risk::select(['id','prob','impact','inherent_score','residual_score'])->chunk(500, function($chunk) use (&$riskCounts, $lowMax, $medMax, $highMax) {
            foreach ($chunk as $r) {
                // score : résiduel > intrinsèque > prob*impact
                $score = $r->residual_score ?? $r->inherent_score ?? (($r->prob ?? 0) * ($r->impact ?? 0));
                if ($score <= $lowMax)            $riskCounts['Faible']++;
                elseif ($score <= $medMax)        $riskCounts['Moyen']++;
                elseif ($score <= $highMax)       $riskCounts['Élevé']++;
                else                               $riskCounts['Critique']++;
            }
        });

        return view('dash.overview', [
            // KPIs
            'mttd' => $mttd,
            'mtta' => $mtta,
            'mttr' => $mttr,
            'slaTarget' => $slaTarget,
            'slaPct' => $slaPct,
            'slaHit' => $slaHit,
            'slaTotal' => $slaTotal,

            // Incidents
            'series' => $series,

            // Actifs
            'assetsTotal' => $assetsTotal,
            'assetsWithoutRisk' => $assetsWithoutRisk,

            // Risques
            'riskCounts' => $riskCounts,
            'thresholds' => [
                'low' => $lowMax,
                'med' => $medMax,
                'high' => $highMax,
            ],
        ]);
    }

    public function incidents()
    {
        return redirect()->route('incidents.index');
    }

    public function compliance()
    {
        return view('dash.compliance');
    }
}
