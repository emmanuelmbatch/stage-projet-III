@extends('layouts.app')

@section('content')
<h1 class="text-xl font-semibold mb-4">Nouveau contrôle</h1>

@if ($errors->any())
  <div class="mb-4 rounded bg-red-50 border border-red-200 text-red-800 p-3">
    <div class="font-semibold mb-1">Erreurs :</div>
    <ul class="list-disc ml-5">
      @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
    </ul>
  </div>
@endif

<form method="POST" action="{{ route('controls.store') }}" class="space-y-3">
  @csrf
  <div>
    <label class="block text-sm mb-1">Clé *</label>
    <input type="text" name="key" class="w-full border rounded px-3 py-2" placeholder="CTRL-001" required value="{{ old('key') }}">
  </div>
  <div>
    <label class="block text-sm mb-1">Titre *</label>
    <input type="text" name="title" class="w-full border rounded px-3 py-2" required value="{{ old('title') }}">
  </div>
  <div>
    <label class="block text-sm mb-1">Efficacité (0–100) *</label>
    <input type="number" name="effectiveness_p" min="0" max="100" class="w-full border rounded px-3 py-2" required value="{{ old('effectiveness_p', 60) }}">
    <p class="text-xs text-gray-500 mt-1">Cette valeur sera convertie en 0..1 pour le calcul du risque résiduel.</p>
  </div>

  <div class="flex gap-2">
    <button class="btn btn-secondary">Enregistrer</button>
    <a href="{{ route('controls.index') }}" class="btn btn-outline">Annuler</a>
  </div>
</form>
@endsection
