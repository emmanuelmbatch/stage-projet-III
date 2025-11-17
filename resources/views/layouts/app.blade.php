<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ISOlight</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    .btn{display:inline-flex;align-items:center;gap:.5rem;border:1px solid #e2e8f0;border-radius:.5rem;padding:.5rem .75rem}
    .btn-secondary{background:#4f46e5;color:#fff;border-color:#4f46e5}
    .btn-outline{background:#fff}
    .btn-danger{background:#ef4444;color:#fff;border-color:#ef4444}
    .badge{display:inline-block;border-radius:.375rem;padding:.125rem .5rem;font-size:.75rem}
    .table-actions{display:flex;gap:.5rem}
  </style>
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">

  <header class="p-4 shadow bg-white">
    <div class="max-w-7xl mx-auto flex items-center gap-8">
      <div class="font-semibold">ISOlight — Portail ISO 27001-lite</div>

      {{-- MENU CORRIGÉ --}}
      <nav class="text-sm">
        <ul class="flex gap-6">
          <li><a href="{{ route('dash.overview') }}">Vue d’ensemble</a></li>
          <li><a href="{{ route('assets.index') }}">Actifs</a></li>
          <li><a href="{{ route('risks.index') }}">Risques</a></li>
          <li><a href="{{ route('controls.index') }}">Contrôles</a></li>
          <li><a href="{{ route('settings.thresholds') }}">Seuils</a></li>
          <li><a href="{{ route('incidents.index') }}">Incidents</a></li>
          <li><a href="{{ route('dash.compliance') }}">Conformité</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="max-w-7xl mx-auto p-6">@yield('content')</main>
</body>
</html>
