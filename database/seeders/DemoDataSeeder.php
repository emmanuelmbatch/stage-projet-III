<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

use App\Models\Asset;
use App\Models\Risk;
use App\Models\Control;
use App\Models\Incident;
use App\Models\Treatment;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // ----- Nettoyage minimal et sûr (idempotent) -----
        // On vide d'abord les pivots pour libérer les liens.
        DB::table('control_risk')->delete();
        DB::table('incident_asset')->delete();
        DB::table('incident_risk')->delete();
        DB::table('treatments')->delete();

        // On évite d'effacer complètement assets/controls si tu veux garder tes objets existants.
        // Le seeder ci-dessous évite les doublons grâce à firstOrCreate/updateOrCreate.

        // ---------- 1) ASSETS (≈50) ----------
        $types         = ['poste','serveur','base','appli','saas','réseau'];
        $criticalities = ['Faible','Moyenne','Elevée','Très élevée'];
        $owners        = ['it@pme.com','sec@pme.com','ops@pme.com','dba@pme.com','ceo@pme.com','fin@pme.com'];
        $locations     = ['Siège','Azure','AWS','GCP','Chicoutimi'];

        $assets = collect();
        for ($i = 1; $i <= 50; $i++) {
            $t = $types[array_rand($types)];
            $name = strtoupper($t).'-'.str_pad((string)$i, 3, '0', STR_PAD_LEFT);

            // Evite le doublon sur la contrainte unique (name)
            $asset = Asset::firstOrCreate(
                ['name' => $name],
                [
                    'type'        => $t,
                    'location'    => $locations[array_rand($locations)],
                    'owner_email' => $owners[array_rand($owners)],
                    'criticality' => $criticalities[array_rand($criticalities)],
                    'value'       => rand(1,5),
                    'notes'       => 'Donnée générée (démo)',
                ]
            );

            // Si l'asset existait déjà, on met à jour quelques champs (facultatif)
            $asset->update([
                'location'    => $asset->location ?? $locations[array_rand($locations)],
                'owner_email' => $asset->owner_email ?? $owners[array_rand($owners)],
            ]);

            $assets->push($asset);
        }

        // ---------- 2) CONTROLS (≈20) ----------
        $controls = collect();
        for ($i = 1; $i <= 20; $i++) {
            $code = 'CTRL-'.str_pad((string)$i, 3, '0', STR_PAD_LEFT);

            // Evite doublon sur unique(key)
            $control = Control::firstOrCreate(
                ['key' => $code],
                [
                    'title'         => 'Contrôle '.$i,
                    'effectiveness' => rand(30,90)/100, // 0.30..0.90
                ]
            );

            // Met à jour l'efficacité de temps en temps (facultatif)
            if (rand(0,3) === 0) {
                $control->update(['effectiveness' => rand(30,90)/100]);
            }

            $controls->push($control);
        }

        // ---------- 3) RISKS (≈100) ----------
        // On repart proprement sur les risques/incidents/treatments
        // car ils n'ont pas de contraintes d'unicité et peuvent s'accumuler.
        DB::table('risks')->delete();
        DB::table('incidents')->delete();

        $threats = ['Malware','Ransomware','Panne matérielle','Intrusion','Divulgation de données','Erreur humaine','Tiers/SaaS'];
        $levelFrom = function (int $score) {
            return match(true) {
                $score <= 5  => 'Faible',
                $score <= 10 => 'Modéré',
                $score <= 15 => 'Élevé',
                default      => 'Critique',
            };
        };

        $risks = collect();
        for ($i = 1; $i <= 100; $i++) {
            /** @var Asset $asset */
            $asset    = $assets->random();
            $p        = rand(1,5);
            $im       = rand(1,5);
            $inherent = $p * $im;

            $linked = $controls->count() ? $controls->random(rand(0,2)) : collect();
            $eff    = $linked->count() ? round($linked->avg('effectiveness'), 2) : 0;
            $resid  = (int) round(max(1, $inherent * (1 - $eff)));

            $risk = Risk::create([
                'asset_id'        => $asset->id,
                'title'           => 'Risque '.$i.' sur '.$asset->name,
                'threat'          => $threats[array_rand($threats)],
                'vulnerability'   => 'Vulnérabilité plausible (démo)',
                'prob'            => $p,
                'impact'          => $im,
                'inherent_score'  => $inherent,
                'residual_score'  => $resid,
                'level'           => $levelFrom($resid),
                'status'          => 'Ouvert',
                'created_at'      => now()->subDays(rand(0,60)),
                'updated_at'      => now(),
            ]);

            if ($linked->count()) {
                $risk->controls()->syncWithoutDetaching($linked->pluck('id')->all());
            }

            // -------- Treatments optionnels (≈50% des risques) --------
            if (rand(0,1)) {
                $duePastDays = rand(0,10); // passé => potentiellement en retard
                $due         = now()->subDays($duePastDays);

                Treatment::create([
                    'risk_id'     => $risk->id,
                    'action'      => 'Mesure corrective pour '.$risk->title,
                    'owner_email' => 'sec@pme.com',
                    'status'      => rand(0,2) ? 'En cours' : 'Ouvert', // non terminé plus souvent
                    'due_date'    => $due,
                ]);
            }

            $risks->push($risk);
        }

        // ---------- 4) INCIDENTS (≈120 sur 30 jours) ----------
        $categories = ['Malware','Panne','Intrusion','Perte données','Phishing','DDoS','Erreur humaine'];
        $today = Carbon::today();
        $count = 120;

        for ($i = 0; $i < $count; $i++) {
            $day     = $today->copy()->subDays(rand(0,29));
            $occur   = $day->copy()->setTime(rand(8,20), rand(0,59));
            $detect  = $occur->copy()->addMinutes(rand(10,120));
            $ack     = $detect->copy()->addMinutes(rand(5,30));
            $resolve = $detect->copy()->addMinutes(rand(60, 8*60)); // 1h..8h

            $inc = Incident::create([
                'title'           => 'Incident #'.Str::uuid()->toString(),
                'category'        => $categories[array_rand($categories)],
                'severity'        => rand(1,5),
                'occurred_at'     => $occur,
                'detected_at'     => $detect,
                'acknowledged_at' => $ack,
                'resolved_at'     => $resolve,
                'created_at'      => $occur,
                'updated_at'      => $resolve,
            ]);

            if ($assets->count()) {
                $inc->assets()->syncWithoutDetaching($assets->random(rand(1,3))->pluck('id')->all());
            }
            if ($risks->count()) {
                $inc->risks()->syncWithoutDetaching($risks->random(rand(0,2))->pluck('id')->all());
            }
        }
    }
}
