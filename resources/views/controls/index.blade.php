@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-4">
  <h1 class="text-xl font-semibold">Contrôles</h1>
  <div class="flex gap-2">
    <a href="{{ route('controls.create') }}" class="btn btn-secondary">+ Nouveau contrôle</a>
    <a href="{{ route('dash.overview') }}" class="btn btn-outline">← Vue d’ensemble</a>
  </div>
</div>

@if(session('success'))
  <div class="mb-4 rounded bg-green-50 border border-green-200 text-green-800 p-3">{{ session('success') }}</div>
@endif
@if(session('error'))
  <div class="mb-4 rounded bg-red-50 border border-red-200 text-red-800 p-3">{{ session('error') }}</div>
@endif

<form method="GET" class="mb-4">
  <div class="flex gap-2">
    <input type="text" name="s" value="{{ request('s') }}" class="flex-1 border rounded px-3 py-2" placeholder="Rechercher (clé, titre)…">
    <button class="btn btn-outline">Rechercher</button>
    @if(request('s')) <a href="{{ route('controls.index') }}" class="btn btn-outline">Réinitialiser</a> @endif
  </div>
</form>

<div class="bg-white rounded shadow overflow-x-auto">
  <table class="min-w-full text-sm">
    <thead class="bg-slate-50 border-b">
      <tr>
        <th class="text-left p-3">Clé</th>
        <th class="text-left p-3">Titre</th>
        <th class="text-left p-3">Efficacité</th>
        <th class="text-left p-3 w-40">Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($controls as $c)
        <tr class="border-b">
          <td class="p-3 font-medium">{{ $c->key }}</td>
          <td class="p-3">{{ $c->title }}</td>
          <td class="p-3">{{ (int)round(($c->effectiveness ?? 0)*100) }}%</td>
          <td class="p-3">
            <div class="table-actions">
              <a href="{{ route('controls.edit',$c) }}" class="btn btn-outline">Éditer</a>
              <form action="{{ route('controls.destroy',$c) }}" method="POST" onsubmit="return confirm('Supprimer {{ $c->key }} ?');">
                @csrf @method('DELETE')
                <button class="btn btn-danger">Supprimer</button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="4" class="p-4 text-center text-slate-500">Aucun contrôle.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

<div class="mt-4">
  {{ $controls->links() }}
</div>
@endsection
