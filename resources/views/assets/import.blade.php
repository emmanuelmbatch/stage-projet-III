@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
  <h1 class="text-xl font-semibold mb-4">Import d'actifs (CSV)</h1>

  @if (session('status'))
    <div class="p-3 mb-4 rounded bg-green-50 text-green-800">
      {{ session('status') }}
    </div>
  @endif

  @if ($errors->any())
    <div class="p-3 mb-4 rounded bg-red-50 text-red-800 whitespace-pre-wrap">
      <strong>Erreurs :</strong>
      <ul class="list-disc ml-5">
        @foreach ($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <p class="mb-3 text-sm text-gray-600">
    Colonnes attendues: <code>name,type,location,owner_email,criticality,value,notes</code><br>
    Valeurs autorisées pour <strong>criticality</strong> : Faible, Moyenne, Elevée, Très élevée<br>
    <strong>value</strong> : entier 1..5
  </p>

  <form method="POST" action="{{ route('imports.assets.import') }}" enctype="multipart/form-data" class="space-y-4">
    @csrf
    <input type="file" name="file" accept=".csv,text/csv"
           class="block w-full border rounded p-2" required>
    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
      Importer
    </button>
  </form>
</div>
@endsection
