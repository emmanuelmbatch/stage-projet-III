<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Risk;

class RiskController extends Controller
{
    public function index(Request $request)
    {
        $query = Risk::with(['asset','controls'])->orderByDesc('updated_at');

        if ($s = $request->get('s')) {
            $query->where(function($q) use ($s){
                $q->where('title','like',"%{$s}%")
                  ->orWhere('threat','like',"%{$s}%")
                  ->orWhere('vulnerability','like',"%{$s}%")
                  ->orWhereHas('asset', function($qa) use ($s){
                      $qa->where('name','like',"%{$s}%");
                  });
            });
        }

        $risks = $query->paginate(20)->withQueryString();
        return view('risks.index', compact('risks'));
    }

    public function create()
    {
        $assets   = \App\Models\Asset::orderBy('name')->get(['id','name']);
        $controls = \App\Models\Control::orderBy('key')->get(['id','key','title']);
        return view('risks.create', compact('assets','controls'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'asset_id'      => ['required','exists:assets,id'],
            'title'         => ['required','string','max:190'],
            'threat'        => ['nullable','string','max:120'],
            'vulnerability' => ['nullable','string','max:190'],
            'prob'          => ['required','integer','min:1','max:5'],
            'impact'        => ['required','integer','min:1','max:5'],
            'status'        => ['nullable','string','max:30'],
            'control_ids'   => ['array'],
            'control_ids.*' => ['integer','exists:controls,id'],
        ]);

        $risk = Risk::create($data);

        if (!empty($data['control_ids'])) {
            $risk->controls()->sync($data['control_ids']);
        }

        $risk->recalcResidualAfterControlsChange();
        $risk->save();

        return redirect()->route('risks.index')->with('success', 'Risque créé avec succès.');
    }

    public function edit(Risk $risk)
    {
        $assets   = \App\Models\Asset::orderBy('name')->get(['id','name']);
        $controls = \App\Models\Control::orderBy('key')->get(['id','key','title']);
        $selected = $risk->controls()->pluck('id')->all();

        return view('risks.edit', compact('risk','assets','controls','selected'));
    }

    public function update(Request $request, Risk $risk)
    {
        $data = $request->validate([
            'asset_id'      => ['required','exists:assets,id'],
            'title'         => ['required','string','max:190'],
            'threat'        => ['nullable','string','max:120'],
            'vulnerability' => ['nullable','string','max:190'],
            'prob'          => ['required','integer','min:1','max:5'],
            'impact'        => ['required','integer','min:1','max:5'],
            'status'        => ['nullable','string','max:30'],
            'control_ids'   => ['array'],
            'control_ids.*' => ['integer','exists:controls,id'],
        ]);

        $risk->fill($data)->save();
        $risk->controls()->sync($data['control_ids'] ?? []);
        $risk->recalcResidualAfterControlsChange();
        $risk->save();

        return redirect()->route('risks.index')->with('success', 'Risque mis à jour.');
    }
}
