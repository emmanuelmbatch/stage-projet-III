<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Treatment;
use App\Models\Risk;

class TreatmentController extends Controller
{
    public function index(Request $request)
    {
        $q = Treatment::with('risk')->orderBy('due_date');

        if ($s = $request->get('s')) {
            $q->where('action','like',"%{$s}%")
              ->orWhere('owner_email','like',"%{$s}%")
              ->orWhereHas('risk', fn($r)=>$r->where('title','like',"%{$s}%"));
        }

        $treatments = $q->paginate(20)->withQueryString();
        return view('treatments.index', compact('treatments'));
    }

    public function create()
    {
        return view('treatments.create', ['risks'=> Risk::orderBy('title')->get(['id','title'])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'risk_id'     => ['required','exists:risks,id'],
            'action'      => ['required','string','max:255'],
            'owner_email' => ['required','email'],
            'status'      => ['required','in:Ouvert,En cours,Terminé'],
            'due_date'    => ['nullable','date'],
        ]);

        Treatment::create($data);
        return redirect()->route('treatments.index')->with('success','Plan de traitement créé.');
    }

    public function edit(Treatment $treatment)
    {
        return view('treatments.edit', ['treatment'=>$treatment, 'risks'=>Risk::orderBy('title')->get(['id','title'])]);
    }

    public function update(Request $request, Treatment $treatment)
    {
        $data = $request->validate([
            'risk_id'     => ['required','exists:risks,id'],
            'action'      => ['required','string','max:255'],
            'owner_email' => ['required','email'],
            'status'      => ['required','in:Ouvert,En cours,Terminé'],
            'due_date'    => ['nullable','date'],
            'completed_at'=> ['nullable','date'],
        ]);
        $treatment->update($data);
        return redirect()->route('treatments.index')->with('success','Plan mis à jour.');
    }

    public function destroy(Treatment $treatment)
    {
        $treatment->delete();
        return redirect()->route('treatments.index')->with('success','Plan supprimé.');
    }
}
