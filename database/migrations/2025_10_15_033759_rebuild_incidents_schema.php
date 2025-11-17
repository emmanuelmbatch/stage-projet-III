<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('incidents')) {
            Schema::create('incidents', function (Blueprint $t) {
                $t->id();
                $t->string('title',190);
                $t->string('severity',20)->default('Moyenne'); // Faible|Moyenne|Élevée|Critique
                $t->string('status',20)->default('Ouvert');    // Ouvert|En cours|Résolu
                $t->timestamp('occurred_at')->nullable();
                $t->timestamp('detected_at')->nullable();
                $t->timestamp('acknowledged_at')->nullable();
                $t->timestamp('resolved_at')->nullable();
                $t->text('notes')->nullable();
                $t->timestamps();
            });
        } else {
            Schema::table('incidents', function (Blueprint $t) {
                foreach ([
                    ['title','string',190],
                    ['severity','string',20],
                    ['status','string',20],
                    ['occurred_at','timestamp',null],
                    ['detected_at','timestamp',null],
                    ['acknowledged_at','timestamp',null],
                    ['resolved_at','timestamp',null],
                    ['notes','text',null],
                ] as $c) {
                    [$name,$type] = $c;
                    if (!Schema::hasColumn('incidents',$name)) {
                        match($type){
                            'string'    => $t->string($name, $c[2] ?? null)->nullable(),
                            'timestamp' => $t->timestamp($name)->nullable(),
                            'text'      => $t->text($name)->nullable(),
                            default     => null
                        };
                    }
                }
            });
        }

        // pivots (si manquants)
        if (!Schema::hasTable('incident_asset')) {
            Schema::create('incident_asset', function (Blueprint $t) {
                $t->unsignedBigInteger('incident_id');
                $t->unsignedBigInteger('asset_id');
            });
        }
        if (!Schema::hasTable('incident_risk')) {
            Schema::create('incident_risk', function (Blueprint $t) {
                $t->unsignedBigInteger('incident_id');
                $t->unsignedBigInteger('risk_id');
            });
        }
    }
    public function down(): void {}
};
