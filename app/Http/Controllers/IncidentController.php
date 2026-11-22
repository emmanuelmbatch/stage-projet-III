<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Incident;
use App\Models\Asset;
use App\Models\Risk;
use Symfony\Component\HttpFoundation\StreamedResponse;

class IncidentController extends Controller
{
    public function index(Request $request)
    {
        // Validation des filtres
        $filters = $request->validate([
            's' => ['nullable', 'string', 'max:190'],
            'status' => ['nullable', 'in:Ouvert,En cours,Résolu'],
            'severity' => ['nullable', 'in:Faible,Moyenne,Élevée,Critique'],
        ]);

        $q = Incident::with(['assets', 'risks'])
            ->orderByDesc('occurred_at');

        // Recherche textuelle avec conditions OR regroupées
        if (filled($filters['s'] ?? null)) {
            $search = trim($filters['s']);

            $q->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('severity', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%");
            });
        }

        // Filtre par statut
        if (filled($filters['status'] ?? null)) {
            $q->where('status', $filters['status']);
        }

        // Filtre par criticité
        if (filled($filters['severity'] ?? null)) {
            $q->where('severity', $filters['severity']);
        }

        // Pagination avec conservation des filtres
        $incidents = $q->paginate(20)->withQueryString();

        // Indicateurs MTTD, MTTA et MTTR
        $all = Incident::get();

        $avg = fn($arr) => count($arr)
            ? (int) round(array_sum($arr) / count($arr))
            : null;

        $mttd = $avg($all->map->mttdMinutes()->filter()->values()->all());
        $mtta = $avg($all->map->mttaMinutes()->filter()->values()->all());
        $mttr = $avg($all->map->mttrMinutes()->filter()->values()->all());

        // Série incidents / jour sur les 30 derniers jours
        $start = now()->subDays(29)->startOfDay();
        $series = [];

        for ($d = 0; $d < 30; $d++) {
            $day = (clone $start)->addDays($d);

            $count = Incident::whereDate(
                'occurred_at',
                $day->toDateString()
            )->count();

            $series[] = [
                'date' => $day->format('Y-m-d'),
                'count' => $count,
            ];
        }

        return view('incidents.index', compact(
            'incidents',
            'mttd',
            'mtta',
            'mttr',
            'series'
        ));
    }

    public function create()
    {
        return view('incidents.create', [
            'assets' => Asset::orderBy('name')->get(['id', 'name']),
            'risks' => Risk::orderBy('title')->get(['id', 'title']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:190'],
            'severity' => ['required', 'in:Faible,Moyenne,Élevée,Critique'],
            'status' => ['required', 'in:Ouvert,En cours,Résolu'],
            'occurred_at' => ['nullable', 'date'],
            'detected_at' => ['nullable', 'date'],
            'acknowledged_at' => ['nullable', 'date'],
            'resolved_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
            'asset_ids' => ['array'],
            'asset_ids.*' => ['integer', 'exists:assets,id'],
            'risk_ids' => ['array'],
            'risk_ids.*' => ['integer', 'exists:risks,id'],
        ]);

        $inc = Incident::create($data);

        $inc->assets()->sync($data['asset_ids'] ?? []);
        $inc->risks()->sync($data['risk_ids'] ?? []);

        return redirect()
            ->route('incidents.index')
            ->with('success', 'Incident créé.');
    }

    // Simulation d'incidents
    public function simulate(Request $request)
    {
        $n = max(1, min(200, (int) $request->get('n', 30)));

        $assets = Asset::pluck('id')->all();
        $risks = Risk::pluck('id')->all();

        for ($i = 0; $i < $n; $i++) {
            $day = now()
                ->subDays(rand(0, 29))
                ->setTime(rand(0, 23), rand(0, 59));

            $det = (clone $day)->addMinutes(rand(5, 120));
            $ack = (clone $det)->addMinutes(rand(5, 60));
            $res = (clone $ack)->addMinutes(rand(30, 6 * 60));

            $inc = Incident::create([
                'title' => 'Incident simulé #' . uniqid(),
                'severity' => collect([
                    'Faible',
                    'Moyenne',
                    'Élevée',
                    'Critique',
                ])->random(),
                'status' => 'Résolu',
                'occurred_at' => $day,
                'detected_at' => $det,
                'acknowledged_at' => $ack,
                'resolved_at' => $res,
                'notes' => 'Données générées',
            ]);

            if ($assets) {
                $inc->assets()->sync([
                    collect($assets)->random(),
                ]);
            }

            if ($risks) {
                $inc->risks()->sync([
                    collect($risks)->random(),
                ]);
            }
        }

        return back()->with(
            'success',
            "{$n} incidents simulés."
        );
    }

    // Export CSV des incidents et indicateurs
    public function exportCsv(): StreamedResponse
    {
        $filename = 'incidents_export_' .
            now()->format('Ymd_His') . '.csv';

        $incidents = Incident::with(['assets', 'risks'])
            ->orderByDesc('occurred_at')
            ->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($incidents) {
            $out = fopen('php://output', 'w');

            // BOM UTF-8 uniquement dans le CSV exporté
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($out, [
                'Titre',
                'Sévérité',
                'Statut',
                'Occured',
                'Detected',
                'Acknowledged',
                'Resolved',
                'MTTD (min)',
                'MTTA (min)',
                'MTTR (min)',
                'Assets',
                'Risks',
            ]);

            foreach ($incidents as $i) {
                fputcsv($out, [
                    $i->title,
                    $i->severity,
                    $i->status,
                    optional($i->occurred_at)->toDateTimeString(),
                    optional($i->detected_at)->toDateTimeString(),
                    optional($i->acknowledged_at)->toDateTimeString(),
                    optional($i->resolved_at)->toDateTimeString(),
                    $i->mttdMinutes(),
                    $i->mttaMinutes(),
                    $i->mttrMinutes(),
                    $i->assets->pluck('name')->join('|'),
                    $i->risks->pluck('title')->join('|'),
                ]);
            }

            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }
}