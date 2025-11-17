@extends('layouts.app')

@section('content')
<h1 class="text-xl font-semibold mb-4">Modifier le risque</h1>

@if ($errors->any())
  <div class="mb-4 rounded bg-red-50 border border-red-200 text-red-800 p-3">
    <div class="font-semibold mb-1">Erreurs :</div>
    <ul class="list-disc ml-5">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<form action="{{ route('risks.update', $risk) }}" method="POST" class="space-y-3">
  @csrf
  @method('PUT')

  <div>
    <label class="block text-sm mb-1">Actif *</label>
    <select name="asset_id" required class="w-full border rounded px-3 py-2">
      @foreach($assets as $a)
        <option value="{{ $a->id }}" @selected($risk->asset_id===$a->id)>{{ $a->name }}</option>
      @endforeach
    </select>
  </div>

  <div>
    <label class="block text-sm mb-1">Titre *</label>
    <input type="text" name="title" required class="w-full border rounded px-3 py-2" value="{{ $risk->title }}">
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
    <div>
      <label class="block text-sm mb-1">Probabilité (1..5) *</label>
      <input type="number" name="prob" min="1" max="5" required class="w-full border rounded px-3 py-2" value="{{ $risk->prob }}">
    </div>
    <div>
      <label class="block text-sm mb-1">Impact (1..5) *</label>
      <input type="number" name="impact" min="1" max="5" required class="w-full border rounded px-3 py-2" value="{{ $risk->impact }}">
    </div>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
    <div>
      <label class="block text-sm mb-1">Menace</label>
      <input type="text" name="threat" class="w-full border rounded px-3 py-2" value="{{ $risk->threat }}">
    </div>
    <div>
      <label class="block text-sm mb-1">Vulnérabilité</label>
      <input type="text" name="vulnerability" class="w-full border rounded px-3 py-2" value="{{ $risk->vulnerability }}">
    </div>
  </div>

  <div>
    <label class="block text-sm mb-1">Contrôles associés</label>
    <select name="control_ids[]" multiple class="w-full border rounded px-3 py-2">
      @foreach($controls as $c)
        <option value="{{ $c->id }}" @selected(in_array($c->id,$selected))>
          {{ $c->key }} — {{ $c->title }}
        </option>
      @endforeach
    </select>
    <p class="text-xs text-gray-500 mt-1">
      Résiduel et niveau seront recalculés automatiquement.
    </p>
  </div>

  <div class="flex gap-2">
    <button class="px-4 py-2 rounded bg-indigo-600 text-white hover:bg-indigo-700">Mettre à jour</button>
    <a href="{{ route('risks.index') }}" class="px-4 py-2 rounded border">Annuler</a>
  </div>
</form>
@endsection
