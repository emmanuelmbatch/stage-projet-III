@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-4">
  <h1 class="text-xl font-semibold">Actifs</h1>
  <a href="{{ route('dash.overview') }}" class="btn btn-secondary">← Retour à la vue d’ensemble</a>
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
    <input type="text" name="s" value="{{ request('s') }}" placeholder="Rechercher (nom, type, email…)"
           class="flex-1 border rounded px-3 py-2">
    <button class="btn btn-outline">Rechercher</button>
    @if(request('s'))
      <a href="{{ route('assets.index') }}" class="btn btn-outline">Réinitialiser</a>
    @endif
  </div>
</form>

<div class="bg-white rounded shadow overflow-x-auto">
  <table class="min-w-full text-sm">
    <thead class="bg-slate-50 border-b">
      <tr>
        <th class="text-left p-3">Nom</th>
        <th class="text-left p-3">Type</th>
        <th class="text-left p-3">Emplacement</th>
        <th class="text-left p-3">Propriétaire</th>
        <th class="text-left p-3">Criticité</th>
        <th class="text-left p-3">Valeur</th>
        <th class="text-left p-3">Risques</th>
        <th class="text-left p-3 w-48">Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($assets as $a)
        <tr class="border-b">
          <td class="p-3 font-medium">{{ $a->name }}</td>
          <td class="p-3">{{ $a->type }}</td>
          <td class="p-3">{{ $a->location }}</td>
          <td class="p-3">{{ $a->owner_email }}</td>
          <td class="p-3">{{ $a->criticality }}</td>
          <td class="p-3">{{ $a->value }}</td>
          <td class="p-3">
            @if(isset($a->risks_count))
              <span class="badge">{{ $a->risks_count }}</span>
            @else
              {{-- Si withCount('risks') n'est pas activé côté contrôleur --}}
              <span class="badge">{{ $a->risks()->count() }}</span>
            @endif
          </td>
          <td class="p-3">
            <div class="table-actions">
              @php $risksCount = isset($a->risks_count) ? $a->risks_count : $a->risks()->count(); @endphp

              @if($risksCount > 0)
                <button type="button" class="btn btn-danger" disabled
                        title="Impossible de supprimer : risques associés">
                  Supprimer
                </button>
              @else
                <form action="{{ route('assets.destroy', $a) }}" method="POST"
                      onsubmit="return confirm('Supprimer {{ $a->name }} ?');" class="inline">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-danger">Supprimer</button>
                </form>
              @endif
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="8" class="p-4 text-center text-slate-500">Aucun actif.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

<div class="mt-4">
  {{ $assets->links() }}
</div>
@endsection
