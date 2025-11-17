<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ImportExportController extends Controller
{
    /**
     * Affiche la page d’upload CSV.
     */
    public function showAssetsUpload()
    {
        return view('assets.import'); // resources/views/assets/import.blade.php
    }

    /**
     * Importe des actifs depuis un CSV (colonnes attendues en-tête) :
     * name,type,location,owner_email,criticality,value,notes
     */
    public function importAssets(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'], // 5 MB
        ]);

        $path = $request->file('file')->getRealPath();
        $handle = fopen($path, 'r');

        if (!$handle) {
            return back()->withErrors(['file' => 'Impossible de lire le fichier.']);
        }

        // Lire l’en-tête
        $header = fgetcsv($handle, 0, ',');
        if (!$header) {
            return back()->withErrors(['file' => 'Fichier CSV vide ou en-tête manquante.']);
        }

        // Normaliser l’en-tête
        $header = array_map(fn($h) => strtolower(trim($h)), $header);
        $required = ['name','type','location','owner_email','criticality','value','notes'];
        $missing = array_diff($required, $header);
        if ($missing) {
            return back()->withErrors(['file' => 'Colonnes manquantes: '.implode(', ', $missing)]);
        }

        $idx = array_flip($header);
        $created = 0; $updated = 0; $errors = []; $rownum = 1;

        DB::beginTransaction();
        try {
            while (($row = fgetcsv($handle, 0, ',')) !== false) {
                $rownum++;

                // Récupérer champs par nom
                $data = [
                    'name'         => trim($row[$idx['name']] ?? ''),
                    'type'         => trim($row[$idx['type']] ?? ''),
                    'location'     => trim($row[$idx['location']] ?? ''),
                    'owner_email'  => trim($row[$idx['owner_email']] ?? ''),
                    'criticality'  => trim($row[$idx['criticality']] ?? ''),
                    'value'        => trim($row[$idx['value']] ?? ''),
                    'notes'        => trim($row[$idx['notes']] ?? ''),
                ];

                // Validation ligne
                $v = Validator::make($data, [
                    'name'        => ['required','string','max:150'],
                    'type'        => ['required','string','max:80'],
                    'location'    => ['nullable','string','max:120'],
                    'owner_email' => ['nullable','email','max:190'],
                    'criticality' => ['required','in:Faible,Moyenne,Elevée,Très élevée'],
                    'value'       => ['required','integer','min:1','max:5'],
                    'notes'       => ['nullable','string','max:500'],
                ]);

                if ($v->fails()) {
                    $errors[] = "Ligne {$rownum}: ".implode(' | ', $v->errors()->all());
                    continue;
                }

                // Upsert par "name" (unique)
                $asset = Asset::where('name', $data['name'])->first();
                if ($asset) {
                    $asset->fill($data);
                    $asset->save();
                    $updated++;
                } else {
                    Asset::create($data);
                    $created++;
                }
            }
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            fclose($handle);
            return back()->withErrors(['file' => 'Erreur lors de l’import: '.$e->getMessage()]);
        }

        fclose($handle);

        $msg = "Import terminé. Créés: {$created}, Mis à jour: {$updated}.";
        if (!empty($errors)) {
            return back()->with('status', $msg)->withErrors(['lignes' => implode("\n", $errors)]);
        }

        return back()->with('status', $msg);
    }

    /**
     * Webhook JSON pour ingérer des actifs.
     * Payload accepté: { "assets": [ {name,type,location,owner_email,criticality,value,notes}, ... ] }
     */
    public function intakeAssets(Request $request)
    {
        $payload = $request->validate([
            'assets' => ['required','array','min:1'],
            'assets.*.name'        => ['required','string','max:150'],
            'assets.*.type'        => ['required','string','max:80'],
            'assets.*.location'    => ['nullable','string','max:120'],
            'assets.*.owner_email' => ['nullable','email','max:190'],
            'assets.*.criticality' => ['required','in:Faible,Moyenne,Elevée,Très élevée'],
            'assets.*.value'       => ['required','integer','min:1','max:5'],
            'assets.*.notes'       => ['nullable','string','max:500'],
        ]);

        $created = 0; $updated = 0;
        DB::transaction(function () use ($payload, &$created, &$updated) {
            foreach ($payload['assets'] as $item) {
                $asset = Asset::firstOrNew(['name' => $item['name']]);
                $asset->fill($item);
                $asset->exists ? $updated++ : $created++;
                $asset->save();
            }
        });

        return response()->json([
            'status'  => 'ok',
            'created' => $created,
            'updated' => $updated,
        ]);
    }
}
