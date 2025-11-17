@extends('layouts.app')

@section('content')
{{-- Messages flash & erreurs --}}
@if(session('success'))
  <div class="mb-4 rounded bg-green-50 border border-green-200 text-green-800 p-3">
    {{ session('success') }}
  </div>
@endif
@if(session('error'))
  <div class="mb-4 rounded bg-red-50 border border-red-200 text-red-800 p-3">
    {{ session('error') }}
  </div>
@endif
@if ($errors->any())
  <div class="mb-4 rounded bg-red-50 border border-red-200 text-red-800 p-3">
    <div class="font-semibold mb-1">Erreurs de validation :</div>
    <ul class="list-disc ml-5">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="flex items-center justify-between mb-4">
  <h1 class="text-xl font-semibold">Vue d’ensemble</h1>
  <a href="{{ route('assets.index') }}" class="inline-flex items-center px-3 py-2 rounded bg-indigo-600 text-white hover:bg-indigo-700">
    Voir la liste des actifs
  </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  {{-- === Ajout rapide d’un actif === --}}
  <div class="bg-white rounded shadow p-4 lg:col-span-1">
    <h2 class="font-semibold mb-3">Ajouter un actif</h2>
    <form action="{{ route('assets.store') }}" method="POST" class="space-y-3">
      @csrf
      <div>
        <label class="block text-sm mb-1" for="name">Nom *</label>
        <input id="name" name="name" type="text" required class="w-full border rounded px-3 py-2" placeholder="ex: BASE-001" value="{{ old('name') }}">
      </div>
      <div>
        <label class="block text-sm mb-1" for="type">Type *</label>
        <select id="type" name="type" required class="w-full border rounded px-3 py-2">
          @php $types = ['poste','serveur','base','appli','saas','réseau']; @endphp
          <option value="" disabled {{ old('type') ? '' : 'selected' }}>— choisir —</option>
          @foreach($types as $t)
            <option value="{{ $t }}" @selected(old('type')===$t)>{{ ucfirst($t) }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="block text-sm mb-1" for="location">Emplacement</label>
        <input id="location" name="location" type="text" class="w-full border rounded px-3 py-2" placeholder="Siège / Azure / AWS / …" value="{{ old('location') }}">
      </div>
      <div>
        <label class="block text-sm mb-1" for="owner_email">Propriétaire (email)</label>
        <input id="owner_email" name="owner_email" type="email" class="w-full border rounded px-3 py-2" placeholder="it@pme.com" value="{{ old('owner_email') }}">
      </div>
      <div>
        <label class="block text-sm mb-1" for="criticality">Criticité</label>
        @php $crit = ['Faible','Moyenne','Elevée','Très élevée']; @endphp
        <select id="criticality" name="criticality" class="w-full border rounded px-3 py-2">
          <option value="" {{ old('criticality') ? '' : 'selected' }}>— choisir —</option>
          @foreach($crit as $c)
            <option value="{{ $c }}" @selected(old('criticality')===$c)>{{ $c }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="block text-sm mb-1" for="value">Valeur (1–5)</label>
        <input id="value" name="value" type="number" min="1" max="5" class="w-full border rounded px-3 py-2" value="{{ old('value') }}">
      </div>
      <div>
        <label class="block text-sm mb-1" for="notes">Notes</label>
        <textarea id="notes" name="notes" rows="2" class="w-full border rounded px-3 py-2" placeholder="Contexte, données sensibles, etc.">{{ old('notes') }}</textarea>
      </div>

      <button type="submit"
              class="w-full bg-indigo-600 text-white rounded px-4 py-2 hover:bg-indigo-700">
        Enregistrer
      </button>
    </form>
  </div>

  {{-- === KPIs tuiles === --}}
  <div class="bg-white rounded shadow p-4">
    <div class="text-gray-500 text-sm">Actifs</div>
    <div class="text-3xl font-semibold">{{ $totalAssets }}</div>
  </div>
  <div class="bg-white rounded shadow p-4">
    <div class="text-gray-500 text-sm">Risques</div>
    <div class="text-3xl font-semibold">{{ $totalRisks }}</div>
  </div>
  <div class="bg-white rounded shadow p-4">
    <div class="text-gray-500 text-sm">Incidents</div>
    <div class="text-3xl font-semibold">{{ $totalIncidents }}</div>
  </div>

  <div class="bg-white rounded shadow p-4 col-span-1 lg:col-span-2">
    <h2 class="font-semibold mb-3">Distribution des risques par niveau</h2>
    <canvas id="riskLevel"></canvas>
  </div>

  <div class="bg-white rounded shadow p-4">
    <h2 class="font-semibold mb-3">KPIs incidents</h2>
    <ul class="text-sm space-y-1">
      <li><strong>MTTD</strong> : {{ $mttd ? number_format($mttd,1) : '—' }} min</li>
      <li><strong>MTTA</strong> : {{ $mtta ? number_format($mtta,1) : '—' }} min</li>
      <li><strong>MTTR</strong> : {{ $mttr ? number_format($mttr,1) : '—' }} min</li>
    </ul>
  </div>

  <div class="bg-white rounded shadow p-4 col-span-1 lg:col-span-3">
    <h2 class="font-semibold mb-3">Incidents (30 derniers jours)</h2>
    <canvas id="incidents30"></canvas>
  </div>

  <div class="bg-white rounded shadow p-4 col-span-1 lg:col-span-3">
    <h2 class="font-semibold mb-3">Top 10 risques résiduels</h2>
    <table class="w-full text-sm">
      <thead><tr class="text-left border-b">
        <th class="py-2">Risque</th><th>Résiduel</th>
      </tr></thead>
      <tbody>
      @foreach($topResidual as $r)
        <tr class="border-b">
          <td class="py-2">{{ $r->title ?? ('Risque #'.$r->id) }}</td>
          <td>{{ $r->residual_score }}</td>
        </tr>
      @endforeach
      </tbody>
    </table>
  </div>
</div>

<script>
new Chart(document.getElementById('riskLevel'), {
  type: 'doughnut',
  data: {
    labels: {!! json_encode(array_keys($riskByLevel->toArray())) !!},
    datasets: [{ data: {!! json_encode(array_values($riskByLevel->toArray())) !!} }]
  }
});
new Chart(document.getElementById('incidents30'), {
  type: 'line',
  data: {
    labels: {!! $days->toJson() !!},
    datasets: [{ label: 'Incidents', data: {!! $incidentsSeries->toJson() !!}, tension: 0.2 }]
  }
});
</script>
@endsection
