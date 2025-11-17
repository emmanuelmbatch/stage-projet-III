@extends('layouts.app')

@section('content')
  <h1 class="text-xl font-semibold mb-4">Configuration des seuils</h1>

  @if(session('success'))
    <div class="mb-4 p-3 border rounded bg-green-50 text-green-700">
      {{ session('success') }}
    </div>
  @endif

  <form action="{{ route('settings.thresholds.update') }}" method="POST" class="bg-white border rounded p-4 max-w-2xl">
    @csrf

    <div class="mb-4">
      <label class="block text-sm font-medium mb-1">Risque &ndash; seuils (score)</label>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
          <div class="text-xs text-slate-500 mb-1">Faible ≤</div>
          <input type="number" name="risk_low_max" value="{{ old('risk_low_max', $settings->risk_low_max) }}"
                 class="w-full border rounded p-2" min="0" required>
          @error('risk_low_max') <div class="text-red-600 text-xs mt-1">{{ $message }}</div> @enderror
        </div>

        <div>
          <div class="text-xs text-slate-500 mb-1">Moyen ≤</div>
          <input type="number" name="risk_med_max" value="{{ old('risk_med_max', $settings->risk_med_max) }}"
                 class="w-full border rounded p-2" min="0" required>
          @error('risk_med_max') <div class="text-red-600 text-xs mt-1">{{ $message }}</div> @enderror
        </div>

        <div>
          <div class="text-xs text-slate-500 mb-1">Élevé ≤</div>
          <input type="number" name="risk_high_max" value="{{ old('risk_high_max', $settings->risk_high_max) }}"
                 class="w-full border rounded p-2" min="0" required>
          @error('risk_high_max') <div class="text-red-600 text-xs mt-1">{{ $message }}</div> @enderror
        </div>
      </div>
      <p class="text-xs text-slate-500 mt-2">
        Au-delà du seuil “Élevé”, un risque sera considéré comme <strong>Critique</strong>.
      </p>
    </div>

    <div class="mb-4">
      <label class="block text-sm font-medium mb-1">Règle de conformité (efficacité minimale d’un contrôle)</label>
      <div class="flex items-center gap-2">
        <input type="number" step="0.01" min="0" max="1"
               name="control_effectiveness_ok_min"
               value="{{ old('control_effectiveness_ok_min', $settings->control_effectiveness_ok_min) }}"
               class="w-40 border rounded p-2" required>
        <span class="text-slate-600">0&thinsp;..&thinsp;1 (ex:&nbsp;<code>0.70</code> = 70%)</span>
      </div>
      @error('control_effectiveness_ok_min') <div class="text-red-600 text-xs mt-1">{{ $message }}</div> @enderror
    </div>

    <div class="mb-6">
      <label class="block text-sm font-medium mb-1">Cible SLA incidents (minutes) <span class="text-xs text-slate-400">(optionnel)</span></label>
      <input type="number" name="sla_target_minutes" min="1"
             value="{{ old('sla_target_minutes', $settings->sla_target_minutes) }}"
             class="w-40 border rounded p-2">
      @error('sla_target_minutes') <div class="text-red-600 text-xs mt-1">{{ $message }}</div> @enderror
    </div>

    <button type="submit" class="btn btn-secondary">Enregistrer</button>
  </form>
@endsection
