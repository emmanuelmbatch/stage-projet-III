<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Control;

class ControlController extends Controller
{
    public function index(Request $request)
    {
        $q = Control::query();

        if ($s = $request->get('s')) {
            $q->where(function($w) use ($s){
                $w->where('key','like',"%{$s}%")
                  ->orWhere('title','like',"%{$s}%");
            });
        }

        $controls = $q->orderBy('key')->paginate(20)->withQueryString();
        return view('controls.index', compact('controls'));
    }

    public function create()
    {
        return view('controls.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'key'             => ['required','string','max:50','unique:controls,key'],
            'title'           => ['required','string','max:190'],
            'effectiveness_p' => ['required','integer','min:0','max:100'], // % saisi
        ]);

        Control::create([
            'key' => $data['key'],
            'title' => $data['title'],
            'effectiveness' => round($data['effectiveness_p'] / 100, 4), // stock 0..1
        ]);

        return redirect()->route('controls.index')->with('success','Contrôle créé.');
    }

    public function edit(Control $control)
    {
        $control_p = [
            'key' => $control->key,
            'title' => $control->title,
            'effectiveness_p' => (int) round(($control->effectiveness ?? 0) * 100),
        ];

        return view('controls.edit', compact('control','control_p'));
    }

    public function update(Request $request, Control $control)
    {
        $data = $request->validate([
            'key'             => ['required','string','max:50','unique:controls,key,'.$control->id],
            'title'           => ['required','string','max:190'],
            'effectiveness_p' => ['required','integer','min:0','max:100'],
        ]);

        $control->update([
            'key' => $data['key'],
            'title' => $data['title'],
            'effectiveness' => round($data['effectiveness_p'] / 100, 4),
        ]);

        return redirect()->route('controls.index')->with('success','Contrôle mis à jour.');
    }

    public function destroy(Control $control)
    {
        if ($control->risks()->exists()) {
            return back()->with('error', "Ce contrôle est lié à des risques. Détache-le d'abord.");
        }
        $control->delete();
        return redirect()->route('controls.index')->with('success','Contrôle supprimé.');
    }
}
