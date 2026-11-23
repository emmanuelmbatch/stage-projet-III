@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-4">
  <h1 class="text-xl font-semibold">Incidents</h1>
  <div class="flex gap-2">
    <form method="POST" action="{{ route('incidents.simulate') }}" onsubmit="return confirm('Générer des incidents de démo ?');">
      @csrf
      <input type="hidden" name="n" value="30">
      <button class="btn btn-outline">Simuler 30 incidents</button>
    </form>
    <a href="{{ route('incidents.export') }}" class="btn btn-secondary">Export CSV</a>
  </div>
</div>

@if(session('success'))
  <div class="mb-4 rounded bg-green-50 border border-green-200 text-green-800 p-3">{{ session('success') }}</div>
@endif

<div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">
  <div class="p-3 bg-white border rounded">
    <div class="text-xs text-gray-500">MTTD (détection)</div>
    <div class="text-2xl font-bold">{{ $mttd !== null ? $mttd.' min' : '—' }}</div>
  </div>
  <div class="p-3 bg-white border rounded">
    <div class="text-xs text-gray-500">MTTA (accusé)</div>
    <div class="text-2xl font-bold">{{ $mtta !== null ? $mtta.' min' : '—' }}</div>
  </div>
  <div class="p-3 bg-white border rounded">
    <div class="text-xs text-gray-500">MTTR (résolution)</div>
    <div class="text-2xl font-bold">{{ $mttr !== null ? $mttr.' min' : '—' }}</div>
  </div>
</div>

<div class="bg-white border rounded mb-6 p-4">
  <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
    <div>
      <h2 class="font-semibold">Incidents par jour</h2>
      <p id="chartPeriodLabel" class="text-sm text-gray-500">Période : {{ $period }}</p>
      <p id="chartUpdatedAt" class="text-xs text-gray-400" aria-live="polite">Actualisation automatique toutes les 5 minutes</p>
    </div>
    <form method="GET" action="{{ route('incidents.index') }}" class="flex items-center gap-2">
      @if(request()->filled('s')) <input type="hidden" name="s" value="{{ request('s') }}"> @endif
      @if(request()->filled('status')) <input type="hidden" name="status" value="{{ request('status') }}"> @endif
      @if(request()->filled('severity')) <input type="hidden" name="severity" value="{{ request('severity') }}"> @endif
      <label for="chart-period" class="text-sm">Mois</label>
      <input type="month" id="chart-period" name="period" value="{{ $period }}" class="border rounded px-2 py-2">
      <button type="submit" class="btn btn-outline">Afficher</button>
      <a href="{{ route('incidents.index', request()->only(['s', 'status', 'severity'])) }}" class="btn btn-outline">Mois actuel</a>
    </form>
  </div>
  <p id="chartEmptyState" class="py-10 text-center text-slate-500{{ $hasIncidents ? ' hidden' : '' }}" @if($hasIncidents) hidden @endif>
    Aucun incident enregistré pour cette période
  </p>
  <canvas id="incidentsChart" height="80" role="img" aria-label="Nombre d'incidents par jour du mois sélectionné" class="{{ $hasIncidents ? '' : 'hidden' }}" @unless($hasIncidents) hidden @endunless></canvas>
</div>

<form method="GET" action="{{ route('incidents.index') }}" class="mb-4">
  @if(request()->filled('period')) <input type="hidden" name="period" value="{{ request('period') }}"> @endif
  <div class="flex flex-wrap gap-2 items-center">
    <label for="incident-search" class="sr-only">Recherche d'incidents</label>
    <input id="incident-search" type="text" name="s" value="{{ request('s') }}"
           placeholder="Rechercher (titre, statut…)" maxlength="190"
           class="flex-1 min-w-48 border rounded px-3 py-2">

    <label for="incident-status" class="sr-only">Statut</label>
    <select id="incident-status" name="status" class="border rounded px-3 py-2">
      <option value="">Tous les statuts</option>
      @foreach(['Ouvert', 'En cours', 'Résolu'] as $st)
        <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
      @endforeach
    </select>

    <label for="incident-severity" class="sr-only">Criticité</label>
    <select id="incident-severity" name="severity" class="border rounded px-3 py-2">
      <option value="">Toutes les criticités</option>
      @foreach(['Faible', 'Moyenne', 'Élevée', 'Critique'] as $sv)
        <option value="{{ $sv }}" @selected(request('severity') === $sv)>{{ $sv }}</option>
      @endforeach
    </select>

    <button type="submit" class="btn btn-outline">Filtrer</button>
    <a href="{{ route('incidents.index') }}" class="btn btn-outline">Réinitialiser</a>
  </div>
  @error('s') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
  @error('status') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
  @error('severity') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</form>

<div class="bg-white rounded shadow overflow-x-auto">
  <table class="min-w-full text-sm">
    <thead class="bg-slate-50 border-b">
      <tr>
        <th class="text-left p-3">Titre</th>
        <th class="text-left p-3">Sévérité</th>
        <th class="text-left p-3">Statut</th>
        <th class="text-left p-3">Occur.</th>
        <th class="text-left p-3">Détecté</th>
        <th class="text-left p-3">Accusé</th>
        <th class="text-left p-3">Résolu</th>
        <th class="text-left p-3">MTTD</th>
        <th class="text-left p-3">MTTA</th>
        <th class="text-left p-3">MTTR</th>
      </tr>
    </thead>
    <tbody>
      @forelse($incidents as $i)
        <tr class="border-b">
          <td class="p-3">{{ $i->title }}</td>
          <td class="p-3"><span class="badge" style="{{ $i->severityBadge() }}">{{ $i->severity }}</span></td>
          <td class="p-3">{{ $i->status }}</td>
          <td class="p-3">{{ optional($i->occurred_at)->format('Y-m-d H:i') }}</td>
          <td class="p-3">{{ optional($i->detected_at)->format('Y-m-d H:i') }}</td>
          <td class="p-3">{{ optional($i->acknowledged_at)->format('Y-m-d H:i') }}</td>
          <td class="p-3">{{ optional($i->resolved_at)->format('Y-m-d H:i') }}</td>
          <td class="p-3">{{ $i->mttdMinutes() !== null ? $i->mttdMinutes().'m' : '—' }}</td>
          <td class="p-3">{{ $i->mttaMinutes() !== null ? $i->mttaMinutes().'m' : '—' }}</td>
          <td class="p-3">{{ $i->mttrMinutes() !== null ? $i->mttrMinutes().'m' : '—' }}</td>
        </tr>
      @empty
        <tr><td colspan="10" class="p-4 text-center text-slate-500">Aucun incident.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

<div class="mt-4">
  {{ $incidents->links() }}
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const canvas = document.getElementById('incidentsChart');
  const emptyState = document.getElementById('chartEmptyState');
  if (!window.Chart || !canvas || !emptyState) return;

  const initial = @json($series);
  const selectedPeriod = @json(request('period'));
  const endpoint = @json(route('incidents.chart-data'));
  const chart = new Chart(canvas, {
    type: 'line',
    data: {
      labels: initial.map(item => item.date),
      datasets: [{
        label: 'Incidents / jour',
        data: initial.map(item => item.count),
        fill: false,
        tension: 0.2
      }]
    },
    options: {
      responsive: true,
      scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
    }
  });

  function setChartVisibility(hasIncidents) {
    emptyState.classList.toggle('hidden', hasIncidents);
    emptyState.hidden = hasIncidents;
    canvas.classList.toggle('hidden', !hasIncidents);
    canvas.hidden = !hasIncidents;
  }

  // Pas de paramètre period : le serveur choisit le mois courant à chaque appel.
  // Le graphique passe ainsi automatiquement au nouveau mois à minuit.
  async function refreshChart() {
    try {
      const url = new URL(endpoint, window.location.origin);
      if (selectedPeriod) url.searchParams.set('period', selectedPeriod);
      const response = await fetch(url.toString(), {
        headers: { 'Accept': 'application/json' },
        cache: 'no-store'
      });
      if (!response.ok) throw new Error('Erreur HTTP ' + response.status);
      const payload = await response.json();
      chart.data.labels = payload.series.map(item => item.date);
      chart.data.datasets[0].data = payload.series.map(item => item.count);
      chart.update();
      setChartVisibility(Boolean(payload.hasIncidents));
      document.getElementById('chartPeriodLabel').textContent = 'Période : ' + payload.period;
      document.getElementById('chartUpdatedAt').textContent =
        'Mis à jour : ' + new Date(payload.updatedAt).toLocaleString('fr-CA');
      // Corrige aussi la valeur du sélecteur en cas de passage au nouveau mois.
      if (!selectedPeriod) document.getElementById('chart-period').value = payload.period;
    } catch (error) {
      document.getElementById('chartUpdatedAt').textContent =
        'Actualisation indisponible — réessayer en rechargeant la page.';
      console.error('Graphique des incidents :', error);
    }
  }

  // Actualise le graphique sans interrompre les filtres ni la pagination.
  setInterval(refreshChart, 5 * 60 * 1000);
  document.addEventListener('visibilitychange', () => {
    if (!document.hidden) refreshChart();
  });
});
</script>
@endsection
