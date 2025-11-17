@extends('layouts.app')
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
  <div class="bg-white rounded shadow p-4">
    <h2 class="font-semibold mb-3">Actifs par type</h2>
    <canvas id="byType"></canvas>
  </div>
  <div class="bg-white rounded shadow p-4">
    <h2 class="font-semibold mb-3">Actifs par criticité</h2>
    <canvas id="byCrit"></canvas>
  </div>
  <div class="bg-white rounded shadow p-4">
    <h2 class="font-semibold mb-3">Actifs sans évaluation</h2>
    <div class="text-3xl font-semibold">{{ $assetsWithoutRisks }}</div>
  </div>
  <div class="bg-white rounded shadow p-4">
    <h2 class="font-semibold mb-3">Top propriétaires</h2>
    <table class="w-full text-sm">
      <thead><tr class="text-left border-b"><th class="py-2">Propriétaire</th><th>Nb</th></tr></thead>
      <tbody>
      @foreach($byOwner as $o)
        <tr class="border-b"><td class="py-2">{{ $o->owner_email ?? '—' }}</td><td>{{ $o->c }}</td></tr>
      @endforeach
      </tbody>
    </table>
  </div>
</div>
<script>
new Chart(document.getElementById('byType'), {
  type:'bar',
  data:{ labels:{!! json_encode(array_keys($byType->toArray())) !!},
         datasets:[{ label:'Actifs', data:{!! json_encode(array_values($byType->toArray())) !!} }] }
});
new Chart(document.getElementById('byCrit'), {
  type:'bar',
  data:{ labels:{!! json_encode(array_keys($byCriticality->toArray())) !!},
         datasets:[{ label:'Actifs', data:{!! json_encode(array_values($byCriticality->toArray())) !!} }] }
});
</script>
@endsection
