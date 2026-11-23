<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Incident;
use App\Models\Asset;
use App\Models\Risk;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Carbon;

class IncidentController extends Controller
{
    public function index(Request $request)
    {
        // Les valeurs correspondent à celles acceptées lors de la création d'un incident.
        $filters = $request->validate([
            's' => ['nullable', 'string', 'max:190'],
            'status' => ['nullable', 'in:Ouvert,En cours,Résolu'],
            'severity' => ['nullable', 'in:Faible,Moyenne,Élevée,Critique'],
        ]);

        $q = Incident::with(['assets', 'risks'])->orderByDesc('occurred_at');

        // Regrouper les OR évite de contourner les filtres de statut et sévérité.
        if (filled($filters['s'] ?? null)) {
            $search = trim($filters['s']);
            $q->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('severity', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%");
            });
        }

        if (filled($filters['status'] ?? null)) {
            $q->where('status', $filters['status']);
        }

        if (filled($filters['severity'] ?? null)) {
            $q->where('severity', $filters['severity']);
        }

        $incidents = $q->paginate(20)->withQueryString();

        // KPIs (minutes) : calcule sur la page courante + sur tout 
        $all = Incident::get();
        $avg = fn($arr) => count($arr) ? (int) round(array_sum($arr)/count($arr)) : null;

        $mttd = $avg($all->map->mttdMinutes()->filter()->values()->all());
        $mtta = $avg($all->map->mttaMinutes()->filter()->values()->all());
        $mttr = $avg($all->map->mttrMinutes()->filter()->values()->all());

        // Période facultative au format AAAA-MM ; par défaut, mois courant.
        $request->validate(['period' => ['nullable', 'date_format:Y-m']]);
        $period = $request->query('period') ?: now()->format('Y-m');
        $series = $this->incidentDailySeries($period);
        $hasIncidents = $this->seriesHasIncidents($series);

        return view('incidents.index', compact(
            'incidents', 'mttd', 'mtta', 'mttr', 'series', 'period', 'hasIncidents'
        ));
    }

    /** Données JSON pour actualiser le graphique sans recharger le tableau. */
    public function chartData(Request $request)
    {
        $request->validate(['period' => ['nullable', 'date_format:Y-m']]);
        $period = $request->query('period') ?: now()->format('Y-m');
        $series = $this->incidentDailySeries($period);

        return response()->json([
            'period' => $period,
            'currentPeriod' => now()->format('Y-m'),
            'series' => $series,
            'hasIncidents' => $this->seriesHasIncidents($series),
            'updatedAt' => now()->toIso8601String(),
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }

    /** Comptages par jour du mois sélectionné, sans afficher de jours futurs. */
    private function incidentDailySeries(string $period): array
    {
        $today = now();
        $start = Carbon::createFromFormat('!Y-m', $period, config('app.timezone'))->startOfMonth();
        $end = $start->copy()->endOfMonth();

        if ($start->isFuture()) {
            return [];
        }
        if ($end->greaterThan($today)) {
            $end = $today->copy();
        }

        // Agrégation SQL unique, compatible avec MySQL et SQLite.
        $counts = Incident::query()
            ->selectRaw('DATE(occurred_at) as day, COUNT(*) as total')
            ->whereBetween('occurred_at', [
                $start->copy()->startOfDay(),
                $end->copy()->endOfDay(),
            ])
            ->groupByRaw('DATE(occurred_at)')
            ->pluck('total', 'day');

        $series = [];
        for ($day = $start->copy(); $day->lte($end); $day->addDay()) {
            $date = $day->toDateString();
            $series[] = ['date' => $date, 'count' => (int) ($counts[$date] ?? 0)];
        }
        return $series;
    }

    /** Vrai si au moins un jour de la série a un incident. */
    private function seriesHasIncidents(array $series): bool
    {
        foreach ($series as $point) {
            if ((int) ($point['count'] ?? 0) > 0) {
                return true;
            }
        }

        return false;
    }

    public function create()
    {
        return view('incidents.create', [
            'assets'=> Asset::orderBy('name')->get(['id','name']),
            'risks' => Risk::orderBy('title')->get(['id','title']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required','string','max:190'],
            'severity' => ['required','in:Faible,Moyenne,Élevée,Critique'],
            'status'   => ['required','in:Ouvert,En cours,Résolu'],
            'occurred_at'     => ['nullable','date'],
            'detected_at'     => ['nullable','date'],
            'acknowledged_at' => ['nullable','date'],
            'resolved_at'     => ['nullable','date'],
            'notes'           => ['nullable','string'],
            'asset_ids'       => ['array'],
            'asset_ids.*'     => ['integer','exists:assets,id'],
            'risk_ids'        => ['array'],
            'risk_ids.*'      => ['integer','exists:risks,id'],
        ]);

        $inc = Incident::create($data);
        $inc->assets()->sync($data['asset_ids'] ?? []);
        $inc->risks()->sync($data['risk_ids'] ?? []);

        return redirect()->route('incidents.index')->with('success','Incident créé.');
    }

    // Simulation simple: N incidents sur les 30 derniers jours
    public function simulate(Request $request)
    {
        $n = max(1, min(200, (int) $request->get('n', 30)));
        $assets = Asset::pluck('id')->all();
        $risks  = Risk::pluck('id')->all();

        for ($i=0; $i<$n; $i++) {
            $day = now()->subDays(rand(0,29))->setTime(rand(0,23), rand(0,59));
            $det = (clone $day)->addMinutes(rand(5, 120));
            $ack = (clone $det)->addMinutes(rand(5, 60));
            $res = (clone $ack)->addMinutes(rand(30, 6*60));

            $inc = Incident::create([
                'title' => 'Incident simulé #'.uniqid(),
                'severity' => collect(['Faible','Moyenne','Élevée','Critique'])->random(),
                'status' => 'Résolu',
                'occurred_at' => $day,
                'detected_at' => $det,
                'acknowledged_at' => $ack,
                'resolved_at' => $res,
                'notes' => 'Données générées',
            ]);

            if ($assets) $inc->assets()->sync([collect($assets)->random()]);
            if ($risks)  $inc->risks()->sync([collect($risks)->random()]);
        }

        return back()->with('success', "{$n} incidents simulés.");
    }

    // Export CSV des incidents + KPI unitaires
    public function exportCsv(): StreamedResponse
    {
        $filename = 'incidents_export_'.now()->format('Ymd_His').'.csv';
        $incidents = Incident::with(['assets','risks'])->orderByDesc('occurred_at')->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($incidents) {
            $out = fopen('php://output', 'w');
            // BOM UTF-8
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($out, ['Titre','Sévérité','Statut','Occured','Detected','Acknowledged','Resolved','MTTD (min)','MTTA (min)','MTTR (min)','Assets','Risks']);
            foreach ($incidents as $i) {
                fputcsv($out, [
                    $i->title, $i->severity, $i->status,
                    optional($i->occurred_at)->toDateTimeString(),
                    optional($i->detected_at)->toDateTimeString(),
                    optional($i->acknowledged_at)->toDateTimeString(),
                    optional($i->resolved_at)->toDateTimeString(),
                    $i->mttdMinutes(), $i->mttaMinutes(), $i->mttrMinutes(),
                    $i->assets->pluck('name')->join('|'),
                    $i->risks->pluck('title')->join('|'),
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }
}
