@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-4">
  <h1 class="text-xl font-semibold">Plans de traitement</h1>
  <div class="flex gap-2">
    <a href="{{ route('treatments.create') }}" class="btn btn-secondary">+ Nouveau</a>
  </div>
</div>

@if(session('success'))
  <div class="mb-4 rounded bg-green-50 border border-green-200 text-green-800 p-3">{{ session('success') }}</div>
@endif

<form method="GET" class="mb-4">
  <div class="flex gap-2">
    <input type="text" name="s" value="{{ request('s') }}" placeholder="Rechercher (action, responsable…)" class="flex-1 border rounded px-3 py-2">
    <button class="btn btn-outline">Rechercher</button>
  </div>
</form>

<div class="bg-white rounded shadow overflow-x-auto">
  <table class="min-w-full text-sm">
    <thead class="bg-slate-50 border-b">
      <tr>
        <th class="p-3 text-left">Risque</th>
        <th class="p-3 text-left">Action</th>
        <th class="p-3 text-left">Responsable</th>
        <th class="p-3 text-left">Échéance</th>
        <th class="p-3 text-left">Statut</th>
        <th class="p-3 text-left w-40">Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($treatments as $t)
        <tr class="border-b">
          <td class="p-3">{{ optional($t->risk)->title ?? '—' }}</td>
          <td class="p-3">{{ $t->action }}</td>
          <td class="p-3">{{ $t->owner_email }}</td>
          <td class="p-3">{{ optional($t->due_date)->format('Y-m-d') }}</td>
          <td class="p-3">
            @php $late = $t->isLate(); @endphp
            <span class="badge" style="{{ $late ? 'background:#fee2e2;color:#991b1b;border:1px solid #fecaca;' : '' }}">
              {{ $t->status }}{{ $late ? ' (retard)' : '' }}
            </span>
          </td>
          <td class="p-3">
            <div class="table-actions">
              <a href="{{ route('treatments.edit',$t) }}" class="btn btn-outline">Éditer</a>
              <form action="{{ route('treatments.destroy',$t) }}" method="POST" onsubmit="return confirm('Supprimer ce plan ?');">
                @csrf @method('DELETE')
                <button class="btn btn-danger">Supprimer</button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="6" class="p-4 text-center text-slate-500">Aucun plan.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

<div class="mt-4">{{ $treatments->links() }}</div>
@endsection
