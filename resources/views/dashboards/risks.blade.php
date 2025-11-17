@extends('layouts.app')
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
  <div class="bg-white rounded shadow p-4">
    <h2 class="font-semibold mb-3">Heatmap P×I</h2>
    <canvas id="heatmap"></canvas>
    <p class="text-xs text-gray-500 mt-2">Nombre de risques par couple (Probabilité, Impact)</p>
  </div>
  <div class="bg-white rounded shadow p-4">
    <h2 class="font-semibold mb-3">Répartition par niveau</h2>
    <canvas id="byLevel"></canvas>
  </div>
  <div class="bg-white rounded shadow p-4">
    <h2 class="font-semibold mb-3">Risque résiduel moyen</h2>
    <div class="text-3xl font-semibold">{{ number_format($avgResidual,1) }}</div>
  </div>
  <div class="bg-white rounded shadow p-4">
    <h2 class="font-semibold mb-3">Plans de traitement en retard</h2>
    <div class="text-3xl font-semibold">{{ $lateTreatments }}</div>
  </div>
</div>

<script>
const matrix = @json($matrix);
const probs = [1,2,3,4,5];
const impacts = [1,2,3,4,5];
const datasets = impacts.map(i => ({
  label: 'Impact '+i,
  data: probs.map(p => matrix[`${p}-${i}`] ?? 0),
  stack: 'stack1'
}));
new Chart(document.getElementById('heatmap'), {
  type:'bar',
  data:{ labels: probs.map(p=>'P'+p), datasets }
});
new Chart(document.getElementById('byLevel'), {
  type:'doughnut',
  data:{ labels:{!! json_encode(array_keys($byLevel->toArray())) !!},
         datasets:[{ data:{!! json_encode(array_values($byLevel->toArray())) !!} }] }
});
</script>
@endsection
