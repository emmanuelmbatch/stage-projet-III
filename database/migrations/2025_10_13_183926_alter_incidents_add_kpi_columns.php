<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('risks', function (Blueprint $table) {
            // Clé étrangère vers assets (nullable pour backfill sur base existante)
            if (!Schema::hasColumn('risks', 'asset_id')) {
                // Sous SQLite on évite la contrainte FK stricte.
                $table->unsignedBigInteger('asset_id')->nullable()->index();
            }

            if (!Schema::hasColumn('risks', 'title'))            $table->string('title', 190)->nullable();
            if (!Schema::hasColumn('risks', 'threat'))           $table->string('threat', 120)->nullable();
            if (!Schema::hasColumn('risks', 'vulnerability'))    $table->string('vulnerability', 190)->nullable();

            // Probabilité / Impact (1..5)
            if (!Schema::hasColumn('risks', 'prob'))             $table->unsignedTinyInteger('prob')->nullable();
            if (!Schema::hasColumn('risks', 'impact'))           $table->unsignedTinyInteger('impact')->nullable();

            if (!Schema::hasColumn('risks', 'inherent_score'))   $table->unsignedSmallInteger('inherent_score')->nullable();
            if (!Schema::hasColumn('risks', 'residual_score'))   $table->unsignedSmallInteger('residual_score')->nullable();

            // Niveau de risque (texte court)
            if (!Schema::hasColumn('risks', 'level'))            $table->string('level', 30)->nullable(); // 'Faible','Modéré','Élevé','Critique'

            // État (pour les plans de traitement)
            if (!Schema::hasColumn('risks', 'status'))           $table->string('status', 30)->default('Ouvert');

            // Si tu utilises des due_date via la relation treatments(), on les garde dans la table treatments
        });

        // Backfill simple : lier à un asset existant si possible
        $assetId = DB::table('assets')->inRandomOrder()->value('id');
        if ($assetId) {
            DB::table('risks')->whereNull('asset_id')->update(['asset_id' => $assetId]);
        }
    }

    public function down(): void
    {
        Schema::table('risks', function (Blueprint $table) {
            // En SQLite, dropColumn multiples peuvent être limités ; tu peux laisser vide en dev.
            // Si MySQL, tu peux décommenter :
            // $table->dropColumn(['asset_id','title','threat','vulnerability','prob','impact','inherent_score','residual_score','level','status']);
        });
    }
};
