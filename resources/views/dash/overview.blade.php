@extends('layouts.app')

@section('content')
  <h1 class="text-xl font-semibold mb-4">Vue d’ensemble</h1>

  @if(session('success'))
    <div class="mb-4 p-3 border rounded bg-green-50 text-green-700">
      {{ session('success') }}
    </div>
  @endif

  {{-- Ligne KPIs & résumé Actifs --}}
  <div class="grid grid-cols-1 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white border rounded p-4">
      <div class="text-sm text-slate-500">MTTD</div>
      <div class="text-3xl font-bold">{{ $mttd !== null ? $mttd.' min' : '—' }}</div>
    </div>
    <div class="bg-white border rounded p-4">
      <div class="text-sm text-slate-500">MTTA</div>
      <div class="text-3xl font-bold">{{ $mtta !== null ? $mtta.' min' : '—' }}</div>
    </div>
    <div class="bg-white border rounded p-4">
      <div class="text-sm text-slate-500">MTTR</div>
      <div class="text-3xl font-bold">{{ $mttr !== null ? $mttr.' min' : '—' }}</div>
    </div>
    <div class="bg-white border rounded p-4">
      <div class="text-sm text-slate-500">SLA ≤ {{ $slaTarget }} min</div>
      <div class="text-3xl font-bold">
        {{ $slaPct !== null ? $slaPct.'%' : '—' }}
      </div>
      <div class="text-slate-600 text-sm">{{ $slaHit }}/{{ $slaTotal }}</div>
    </div>
  </div>

  {{-- Graphes (tailles réduites) + Formulaire Actif --}}
  <div class="grid grid-cols-1 xl:grid-cols-3 gap-4 mb-6">
    {{-- Incidents 30 jours --}}
    <div class="bg-white border rounded p-4">
      <div class="font-semibold mb-3">Incidents (30 jours)</div>
      <div class="h-[140px]">
        <canvas id="incidents30d" height="140"></canvas>
      </div>
      <div id="incidents30d-empty" class="text-sm text-slate-500 mt-2 hidden">Aucune donnée à afficher.</div>
    </div>

    {{-- Risques par niveau --}}
    <div class="bg-white border rounded p-4">
      <div class="font-semibold mb-3">
        Répartition des risques
        <span class="text-xs text-slate-500 ml-2">
          (Seuils : F≤{{ $thresholds['low'] }}, M≤{{ $thresholds['med'] }}, É≤{{ $thresholds['high'] }}, sinon Critique)
        </span>
      </div>
      <div class="h-[140px]">
        <canvas id="riskLevels" height="140"></canvas>
      </div>
      <div id="riskLevels-empty" class="text-sm text-slate-500 mt-2 hidden">Aucun risque.</div>
    </div>

    {{-- Actifs + Formulaire de création --}}
    <div class="bg-white border rounded p-4">
      <div class="font-semibold mb-3">Actifs</div>

      {{-- Stats rapides --}}
      <div class="grid grid-cols-2 gap-2 mb-3">
        <div class="p-3 border rounded text-center">
          <div class="text-xs text-slate-500">Total</div>
          <div class="text-2xl font-bold">{{ $assetsTotal }}</div>
        </div>
        <div class="p-3 border rounded text-center">
          <div class="text-xs text-slate-500">Sans risque</div>
          <div class="text-2xl font-bold">{{ $assetsWithoutRisk }}</div>
        </div>
      </div>

      <div class="mb-4 h-[120px]">
        <canvas id="assetsDonut" height="120"></canvas>
      </div>

      <hr class="my-4">

      {{-- Formulaire d’ajout d’actif (saisie rapide) --}}
      <div class="font-semibold mb-2">Ajouter un actif</div>

      @if ($errors->any())
        <div class="mb-3 p-3 border rounded bg-red-50 text-red-700 text-sm">
          <div class="font-semibold mb-1">Erreurs de validation :</div>
          <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('assets.store') }}" method="POST" class="grid grid-cols-1 gap-3">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
          <div>
            <label class="block text-xs text-slate-600 mb-1">Nom *</label>
            <input type="text" name="name" value="{{ old('name') }}" class="w-full border rounded p-2" required>
          </div>
          <div>
            <label class="block text-xs text-slate-600 mb-1">Type *</label>
            <select name="type" class="w-full border rounded p-2" required>
              @php $types = ['appli'=>'Application','base'=>'Base de données','poste'=>'Poste','serveur'=>'Serveur','service'=>'Service']; @endphp
              <option value="" disabled {{ old('type') ? '' : 'selected' }}>— Choisir —</option>
              @foreach($types as $k => $v)
                <option value="{{ $k }}" {{ old('type')===$k ? 'selected' : '' }}>{{ $v }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
          <div>
            <label class="block text-xs text-slate-600 mb-1">Emplacement</label>
            <input type="text" name="location" value="{{ old('location') }}" class="w-full border rounded p-2" placeholder="AWS, Azure, Siège…">
          </div>
          <div>
            <label class="block text-xs text-slate-600 mb-1">Email propriétaire</label>
            <input type="email" name="owner_email" value="{{ old('owner_email') }}" class="w-full border rounded p-2" placeholder="ops@pme.com">
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
          <div>
            <label class="block text-xs text-slate-600 mb-1">Criticité *</label>
            <select name="criticality" class="w-full border rounded p-2" required>
              @php $crit = ['Faible','Moyenne','Élevée','Très élevée','Critique']; @endphp
              <option value="" disabled {{ old('criticality') ? '' : 'selected' }}>— Choisir —</option>
              @foreach($crit as $c)
                <option value="{{ $c }}" {{ old('criticality')===$c ? 'selected' : '' }}>{{ $c }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label class="block text-xs text-slate-600 mb-1">Valeur (0–5) *</label>
            <input type="number" min="0" max="5" name="value" value="{{ old('value', 3) }}" class="w-full border rounded p-2" required>
          </div>
          <div>
            <label class="block text-xs text-slate-600 mb-1">Notes</label>
            <input type="text" name="notes" value="{{ old('notes') }}" class="w-full border rounded p-2" placeholder="facultatif">
          </div>
        </div>

        <div class="flex items-center gap-2">
          <button type="submit" class="btn btn-secondary">Ajouter</button>
          <a href="{{ route('assets.index') }}" class="btn btn-outline">Voir la liste des actifs</a>
        </div>
      </form>
    </div>
  </div>

  {{-- (optionnel) Détails rapides --}}
  <div class="bg-white border rounded p-4">
    <div class="text-sm text-slate-500">
      Astuce : ajoute des incidents via <a href="{{ route('incidents.index') }}" class="underline">Incidents</a>
      ou des risques via <a href="{{ route('risks.index') }}" class="underline">Risques</a> pour enrichir les graphes.
    </div>
  </div>

  {{-- Scripts Chart.js --}}
  <script>
  document.addEventListener('DOMContentLoaded', () => {
    if (typeof window.Chart === 'undefined') return;

    // ---- Incidents (line) ----
    const series = {!! json_encode($series, JSON_UNESCAPED_UNICODE) !!};
    const labelsInc = series.map(s => s.date);
    const dataInc = series.map(s => s.count);
    const ctxInc = document.getElementById('incidents30d');
    const emptyInc = document.getElementById('incidents30d-empty');

    if (ctxInc && dataInc.some(v => v > 0)) {
      new Chart(ctxInc, {
        type: 'line',
        data: {
          labels: labelsInc,
          datasets: [{ label: 'Incidents / jour', data: dataInc }]
        },
        options: {
          responsive: true, maintainAspectRatio: false,
          scales: { y: { beginAtZero: true } },
          plugins: { legend: { display: true } }
        }
      });
    } else if (emptyInc) {
      emptyInc.classList.remove('hidden');
    }

    // ---- Risques (bar) ----
    const riskCounts = {!! json_encode($riskCounts, JSON_UNESCAPED_UNICODE) !!};
    const rLabels = Object.keys(riskCounts);
    const rData = Object.values(riskCounts);
    const ctxRisk = document.getElementById('riskLevels');
    const emptyRisk = document.getElementById('riskLevels-empty');

    if (ctxRisk && rData.some(v => v > 0)) {
      new Chart(ctxRisk, {
        type: 'bar',
        data: { labels: rLabels, datasets: [{ label: 'Risques', data: rData }] },
        options: {
          responsive: true, maintainAspectRatio: false,
          scales: { y: { beginAtZero: true } },
          plugins: { legend: { display: false } }
        }
      });
    } else if (emptyRisk) {
      emptyRisk.classList.remove('hidden');
    }

    // ---- Actifs (doughnut) ----
    const assetsTotal = {{ (int) $assetsTotal }};
    const assetsWithout = {{ (int) $assetsWithoutRisk }};
    const assetsWith = Math.max(assetsTotal - assetsWithout, 0);
    const ctxAssets = document.getElementById('assetsDonut');

    if (ctxAssets && assetsTotal > 0) {
      new Chart(ctxAssets, {
        type: 'doughnut',
        data: {
          labels: ['Avec risques','Sans risque'],
          datasets: [{ data: [assetsWith, assetsWithout] }]
        },
        options: {
          responsive: true, maintainAspectRatio: false,
          plugins: { legend: { position: 'bottom' } }
        }
      });
    }
  });
  </script>
@endsection
