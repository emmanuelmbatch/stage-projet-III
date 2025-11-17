@extends('layouts.app')
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
  <div class="bg-white rounded shadow p-4 lg:col-span-2">
    <h2 class="font-semibold mb-3">Incidents (30 jours)</h2>
    <canvas id="line30"></canvas>
  </div>
  <div class="bg-white rounded shadow p-4">
    <h2 class="font-semibold mb-3">Par sévérité</h2>
    <canvas id="severity"></canvas>
  </div>
  <div class="bg-white rounded shadow p-4">
    <h2 class="font-semibold mb-3">KPIs</h2>
    <ul class="text-sm space-y-1">
      <li><strong>MTTD</strong> : {{ $mttd ? number_format($mttd,1) : '—' }} min</li>
      <li><strong>MTTA</strong> : {{ $mtta ? number_format($mtta,1) : '—' }} min</li>
      <li><strong>MTTR</strong> : {{ $mttr ? number_format($mttr,1) : '—' }} min</li>
      <li><strong>SLA &le; {{ $slaTargetMin }} min</strong> :
        {{ $slaTotal ? round($slaMet*100/$slaTotal,1) : 0 }}% ({{ $slaMet }}/{{ $slaTotal }})
      </li>
    </ul>
  </div>
</div>

<script>
new Chart(document.getElementById('line30'), {
  type:'line',
  data:{ labels: {!! $days->toJson() !!},
         datasets:[{ label:'Incidents', data:{!! $series->toJson() !!}, tension:0.2 }] }
});
new Chart(document.getElementById('severity'), {
  type:'bar',
  data:{ labels: {!! json_encode(array_keys($bySeverity->toArray())) !!},
         datasets:[{ label:'Incidents', data:{!! json_encode(array_values($bySeverity->toArray())) !!} ] }
});
</script>
@endsection
