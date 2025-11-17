@extends('layouts.app')

@section('content')
<h1 class="text-xl font-semibold mb-4">Créer un incident</h1>

@if ($errors->any())
  <div class="mb-4 rounded bg-red-50 border border-red-200 text-red-800 p-3">
    <div class="font-semibold mb-1">Erreurs :</div>
    <ul class="list-disc ml-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
  </div>
@endif

<form action="{{ route('incidents.store') }}" method="POST" class="space-y-3">
  @csrf
  <div>
    <label class="block text-sm mb-1">Titre *</label>
    <input type="text" name="title" required class="w-full border rounded px-3 py-2" value="{{ old('title') }}">
  </div>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
    <div>
      <label class="block text-sm mb-1">Sévérité *</label>
      <select name="severity" class="w-full border rounded px-3 py-2">
        @foreach(['Faible','Moyenne','Élevée','Critique'] as $sv)
          <option value="{{ $sv }}" @selected(old('severity')===$sv)>{{ $sv }}</option>
        @endforeach
      </select>
    </div>
    <div>
      <label class="block text-sm mb-1">Statut *</label>
      <select name="status" class="w-full border rounded px-3 py-2">
        @foreach(['Ouvert','En cours','Résolu'] as $st)
          <option value="{{ $st }}" @selected(old('status')===$st)>{{ $st }}</option>
        @endforeach
      </select>
    </div>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
    <div>
      <label class="block text-sm mb-1">Occurence</label>
      <input type="datetime-local" name="occurred_at" class="w-full border rounded px-3 py-2" value="{{ old('occurred_at') }}">
    </div>
    <div>
      <label class="block text-sm mb-1">Détection</label>
      <input type="datetime-local" name="detected_at" class="w-full border rounded px-3 py-2" value="{{ old('detected_at') }}">
    </div>
    <div>
      <label class="block text-sm mb-1">Accusé</label>
      <input type="datetime-local" name="acknowledged_at" class="w-full border rounded px-3 py-2" value="{{ old('acknowledged_at') }}">
    </div>
    <div>
      <label class="block text-sm mb-1">Résolution</label>
      <input type="datetime-local" name="resolved_at" class="w-full border rounded px-3 py-2" value="{{ old('resolved_at') }}">
    </div>
  </div>

  <div>
    <label class="block text-sm mb-1">Actifs (optionnel)</label>
    <select name="asset_ids[]" multiple class="w-full border rounded px-3 py-2">
      @foreach($assets as $a)
        <option value="{{ $a->id }}">{{ $a->name }}</option>
      @endforeach
    </select>
  </div>

  <div>
    <label class="block text-sm mb-1">Risques (optionnel)</label>
    <select name="risk_ids[]" multiple class="w-full border rounded px-3 py-2">
      @foreach($risks as $r)
        <option value="{{ $r->id }}">{{ $r->title }}</option>
      @endforeach
    </select>
  </div>

  <div>
    <label class="block text-sm mb-1">Notes</label>
    <textarea name="notes" rows="3" class="w-full border rounded px-3 py-2">{{ old('notes') }}</textarea>
  </div>

  <div class="flex gap-2">
    <button class="btn btn-secondary">Enregistrer</button>
    <a href="{{ route('incidents.index') }}" class="btn btn-outline">Annuler</a>
  </div>
</form>
@endsection
