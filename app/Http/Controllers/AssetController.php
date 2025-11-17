<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $assets = Asset::query()
            ->when($q, function ($query) use ($q) {
                $query->where(function ($qq) use ($q) {
                    $qq->where('name', 'like', "%{$q}%")
                       ->orWhere('type', 'like', "%{$q}%")
                       ->orWhere('location', 'like', "%{$q}%")
                       ->orWhere('owner_email', 'like', "%{$q}%")
                       ->orWhere('criticality', 'like', "%{$q}%");
                });
            })
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        return view('assets.index', compact('assets', 'q'));
    }

    public function store(Request $request)
    {
        // Validation “web form”
        $data = $request->validate([
            'name'         => ['required','string','max:100','unique:assets,name'],
            'type'         => ['required','string','max:50'],
            'location'     => ['nullable','string','max:100'],
            'owner_email'  => ['nullable','email','max:120'],
            'criticality'  => ['required','in:Faible,Moyenne,Élevée,Très élevée,Critique,Elevée,Tres elevee'],
            'value'        => ['required','integer','min:0','max:5'],
            'notes'        => ['nullable','string','max:500'],
        ]);

        // Normaliser quelques variantes d’accents si l’utilisateur tape “Elevee” etc.
        $map = [
            'Elevée' => 'Élevée',
            'Tres elevee' => 'Très élevée',
        ];
        if (isset($map[$data['criticality']])) {
            $data['criticality'] = $map[$data['criticality']];
        }

        Asset::create($data);

        // Retourne sur la page d’où vient la soumission (ex: /dash/overview)
        return back()->with('success', 'Actif ajouté avec succès !');
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();
        return back()->with('success', 'Actif supprimé.');
    }
}
