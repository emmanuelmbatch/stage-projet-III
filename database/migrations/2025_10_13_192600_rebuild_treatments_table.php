<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // En dev, plus simple: drop & recreate
        Schema::dropIfExists('treatments');

        Schema::create('treatments', function (Blueprint $table) {
            $table->id();

            // Relation vers risks (indexée)
            $table->unsignedBigInteger('risk_id')->index();

            // Infos plan de traitement
            $table->string('action', 255)->nullable();      // intitulé de l’action / mesure
            $table->string('owner_email', 190)->nullable(); // responsable (optionnel)
            $table->string('status', 30)->default('Ouvert'); // Ouvert / En cours / Terminé

            // Échéance & dates utiles
            $table->dateTime('due_date')->nullable();       // pour "en retard"
            $table->dateTime('completed_at')->nullable();

            $table->timestamps();

            // Si tu passes à MySQL plus tard, tu pourras activer la FK :
            // $table->foreign('risk_id')->references('id')->on('risks')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('treatments');
    }
};
