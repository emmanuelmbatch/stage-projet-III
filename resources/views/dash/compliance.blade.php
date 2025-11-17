@extends('layouts.app')

@section('content')
  <h1 class="text-xl font-semibold mb-4">Conformité / Contrôles</h1>

  @php
    use App\Models\Control;
    use App\Models\Setting;

    $settings = Setting::first();
    $okMin = $settings?->control_effectiveness_ok_min ?? 0.70;

    $controls = Control::withCount('risks')->get();
    $total = $controls->count();
    $ok = $controls->where('effectiveness', '>=', $okMin)->count();
    $pct = $total ? round(100 * $ok / $total, 1) : 0;
  @endphp

  <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white border rounded p-4">
      <div class="text-sm text-slate-500">Contrôles conformes</div>
      <div class="text-3xl font-bold">{{ $pct }}%</div>
      <div class="text-slate-600">{{ $ok }} / {{ $total }}</div>
    </div>

    <div class="bg-white border rounded p-4">
      <div class="text-sm text-slate-500">Règle de conformité</div>
      <div>Effectivité ≥ {{ round($okMin * 100) }}%</div>
      <div class="text-xs text-slate-500 mt-1">
        Modifiable dans <a class="underline" href="{{ route('settings.thresholds') }}">Paramètres &gt; Seuils</a>.
      </div>
    </div>

    <div class="bg-white border rounded p-4">
      <div class="text-sm text-slate-500">Seuils de risque </div>
      @if($settings)
        <ul class="text-sm">
          <li><strong>Faible :</strong> ≤ {{ $settings->risk_low_max }}</li>
          <li><strong>Moyen :</strong> ≤ {{ $settings->risk_med_max }}</li>
          <li><strong>Élevé :</strong> ≤ {{ $settings->risk_high_max }}</li>
          <li class="text-slate-500 text-xs mt-1">Au-delà : <strong>Critique</strong></li>
        </ul>
      @else
        <div class="text-slate-600">Aucun seuil stocké.</div>
      @endif
    </div>
  </div>

  <div class="bg-white border rounded overflow-x-auto">
    <table class="min-w-full text-sm">
      <thead class="bg-slate-50 border-b">
        <tr>
          <th class="p-3 text-left">Clé</th>
          <th class="p-3 text-left">Titre</th>
          <th class="p-3 text-left">Efficacité (%)</th>
          <th class="p-3 text-left"># Risques couverts</th>
          <th class="p-3 text-left">Statut</th>
        </tr>
      </thead>
      <tbody>
        @forelse($controls as $c)
          @php
            $eff = (float)($c->effectiveness ?? 0);
            $effPct = round($eff * 100);
            $isOk = $eff >= $okMin;
          @endphp
          <tr class="border-b">
            <td class="p-3">{{ $c->key ?? '—' }}</td>
            <td class="p-3">{{ $c->title ?? '—' }}</td>
            <td class="p-3">{{ $effPct }}%</td>
            <td class="p-3">{{ $c->risks_count }}</td>
            <td class="p-3">
              <span class="badge" style="{{ $isOk ? 'background:#dcfce7;color:#166534;border:1px solid #86efac;' : 'background:#fee2e2;color:#991b1b;border:1px solid #fecaca;' }}">
                {{ $isOk ? 'Conforme' : 'À améliorer' }}
              </span>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="p-4 text-center text-slate-500">Aucun contrôle.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection
