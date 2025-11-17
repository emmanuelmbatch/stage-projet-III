@extends('layouts.app')
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <div class="bg-white rounded shadow p-4">
    <h2 class="font-semibold mb-3">Couverture risques avec contrôles</h2>
    <div class="text-3xl font-semibold">{{ $coverage }}%</div>
    <p class="text-xs text-gray-500">Risques liés à au moins un contrôle / Total risques ({{ $totalRisks }})</p>
  </div>
  <div class="bg-white rounded shadow p-4">
    <h2 class="font-semibold mb-3">Efficacité moyenne</h2>
    <div class="text-3xl font-semibold">{{ $avgEffectiveness ? number_format($avgEffectiveness*100,1) : 0 }}%</div>
    <p class="text-xs text-gray-500">Moyenne de effectiveness (0..1) sur les contrôles</p>
  </div>
  <div class="bg-white rounded shadow p-4">
    <h2 class="font-semibold mb-3">Contrôles & Liens</h2>
    <ul class="text-sm">
      <li><strong>Contrôles</strong> : {{ $controls }}</li>
      <li><strong>Liens risque-contrôle</strong> : {{ $links }}</li>
    </ul>
  </div>
</div>
@endsection
