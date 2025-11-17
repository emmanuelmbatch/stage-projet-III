@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-4">
  <h1 class="text-xl font-semibold">Risques</h1>
  <div class="flex gap-2">
    <a href="{{ route('risks.create') }}" class="btn btn-secondary">+ Nouveau risque</a>
    <a href="{{ route('dash.overview') }}" class="btn btn-outline">← Vue d’ensemble</a>
  </div>
</div>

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

<form method="GET" class="mb-4">
  <div class="flex gap-2">
    <input type="text" name="s" value="{{ request('s') }}" placeholder="Rechercher (titre, actif…)"
           class="flex-1 border rounded px-3 py-2">
    <button class="btn btn-outline">Rechercher</button>
    @if(request('s')) <a class="btn btn-outline" href="{{ route('risks.index') }}">Réinitialiser</a> @endif
  </div>
</form>

<div class="bg-white rounded shadow overflow-x-auto">
  <table class="min-w-full text-sm">
    <thead class="bg-slate-50 border-b">
      <tr>
        <th class="text-left p-3">Risque</th>
        <th class="text-left p-3">Actif</th>
        <th class="text-left p-3">Prob</th>
        <th class="text-left p-3">Impact</th>
        <th class="text-left p-3">Intrinsèque</th>
        <th class="text-left p-3">Efficacité ctrl.</th>
        <th class="text-left p-3">Résiduel</th>
        <th class="text-left p-3">Niveau</th>
        <th class="text-left p-3">Statut</th>
        <th class="text-left p-3 w-32">Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($risks as $r)
        @php
          $eff = $r->controls->avg('effectiveness') ?? 0;
          $effPct = number_format($eff * 100, 0);
          $level = $r->level ?? '—';
          $colors = [
            'Faible'   => 'background:#dcfce7;color:#166534;border:1px solid #86efac;',
            'Modéré'   => 'background:#fef9c3;color:#854d0e;border:1px solid #fde68a;',
            'Élevé'    => 'background:#fee2e2;color:#991b1b;border:1px solid #fecaca;',
            'Critique' => 'background:#fecaca;color:#7f1d1d;border:1px solid #fca5a5;',
          ];
        @endphp
        <tr class="border-b">
          <td class="p-3 font-medium">{{ $r->title }}</td>
          <td class="p-3">{{ optional($r->asset)->name ?? '—' }}</td>
          <td class="p-3">{{ $r->prob }}</td>
          <td class="p-3">{{ $r->impact }}</td>
          <td class="p-3">{{ $r->inherent_score }}</td>
          <td class="p-3">{{ $effPct }}%</td>
          <td class="p-3 font-semibold">{{ $r->residual_score }}</td>
          <td class="p-3"><span class="badge" style="{{ $colors[$level] ?? '' }}">{{ $level }}</span></td>
          <td class="p-3">{{ $r->status ?? '—' }}</td>
          <td class="p-3">
            <div class="table-actions">
              <a href="{{ route('risks.edit', $r) }}" class="btn btn-outline">Éditer</a>
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="10" class="p-4 text-center text-slate-500">Aucun risque.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

<div class="mt-4">
  {{ $risks->links() }}
</div>
@endsection
