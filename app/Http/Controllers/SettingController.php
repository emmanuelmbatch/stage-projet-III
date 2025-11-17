<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    /**
     * Formulaire de configuration des seuils.
     */
    public function thresholds()
    {
        // Garanti qu’une ligne existe
        $settings = Setting::first();
        if (!$settings) {
            $settings = Setting::create([
                'risk_low_max'  => 4,
                'risk_med_max'  => 9,
                'risk_high_max' => 15,
                'control_effectiveness_ok_min' => 0.70,
                'sla_target_minutes' => 240,
            ]);
        }

        return view('settings.thresholds', compact('settings'));
    }

    /**
     * Enregistrer les seuils.
     */
    public function thresholdsUpdate(Request $request)
    {
        $data = $request->validate([
            'risk_low_max'  => ['required','integer','min:0'],
            'risk_med_max'  => ['required','integer','min:0'],
            'risk_high_max' => ['required','integer','min:0'],
            'control_effectiveness_ok_min' => ['required','numeric','min:0','max:1'],
            'sla_target_minutes' => ['nullable','integer','min:1'],
        ]);

        // Petites garanties de cohérence (low <= med <= high)
        if ($data['risk_med_max'] < $data['risk_low_max']) {
            $data['risk_med_max'] = $data['risk_low_max'];
        }
        if ($data['risk_high_max'] < $data['risk_med_max']) {
            $data['risk_high_max'] = $data['risk_med_max'];
        }

        $settings = Setting::first();
        if (!$settings) {
            $settings = Setting::create($data);
        } else {
            $settings->update($data);
        }

        return redirect()
            ->route('settings.thresholds')
            ->with('success', 'Seuils enregistrés.');
    }
}
