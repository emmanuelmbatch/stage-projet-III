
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
  <canvas id="incidentsChart" height="80"></canvas>
</div>

<form method="GET" action="{{ route('incidents.index') }}" class="mb-4">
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
  const ctx = document.getElementById('incidentsChart');
  const labels = {!! json_encode(collect($series)->pluck('date')) !!};
  const data   = {!! json_encode(collect($series)->pluck('count')) !!};
  if (window.Chart && ctx) {
    new Chart(ctx, {
      type: 'line',
      data: { labels, datasets: [{ label: 'Incidents / jour', data }]},
      options: { scales: { y: { beginAtZero: true } } }
    });
  }
});
</script>
@endsection
