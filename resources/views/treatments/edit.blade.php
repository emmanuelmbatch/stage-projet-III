@extends('layouts.app')

@section('content')
<h1 class="text-xl font-semibold mb-4">Éditer le plan</h1>

@if ($errors->any())
  <div class="mb-4 rounded bg-red-50 border border-red-200 text-red-800 p-3">
    <div class="font-semibold mb-1">Erreurs :</div>
    <ul class="list-disc ml-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
  </div>
@endif

<form method="POST" action="{{ route('treatments.update',$treatment) }}" class="space-y-3">
  @csrf @method('PUT')
  <div>
    <label class="block text-sm mb-1">Risque *</label>
    <select name="risk_id" class="w-full border rounded px-3 py-2">
      @foreach($risks as $r)
        <option value="{{ $r->id }}" @selected($r->id==$treatment->risk_id)>{{ $r->title }}</option>
      @endforeach
    </select>
  </div>
  <div>
    <label class="block text-sm mb-1">Action *</label>
    <input type="text" name="action" class="w-full border rounded px-3 py-2" required value="{{ old('action',$treatment->action) }}">
  </div>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
    <div>
      <label class="block text-sm mb-1">Responsable (email) *</label>
      <input type="email" name="owner_email" class="w-full border rounded px-3 py-2" required value="{{ old('owner_email',$treatment->owner_email) }}">
    </div>
    <div>
      <label class="block text-sm mb-1">Statut *</label>
      <select name="status" class="w-full border rounded px-3 py-2">
        @foreach(['Ouvert','En cours','Terminé'] as $st)
          <option value="{{ $st }}" @selected($treatment->status===$st)>{{ $st }}</option>
        @endforeach
      </select>
    </div>
    <div>
      <label class="block text-sm mb-1">Échéance</label>
      <input type="date" name="due_date" class="w-full border rounded px-3 py-2" value="{{ optional($treatment->due_date)->format('Y-m-d') }}">
    </div>
  </div>

  <div>
    <label class="block text-sm mb-1">Terminé le (optionnel)</label>
    <input type="datetime-local" name="completed_at" class="w-full border rounded px-3 py-2" value="{{ optional($treatment->completed_at)->format('Y-m-d\TH:i') }}">
  </div>

  <div class="flex gap-2">
    <button class="btn btn-secondary">Mettre à jour</button>
    <a href="{{ route('treatments.index') }}" class="btn btn-outline">Annuler</a>
  </div>
</form>
@endsection
