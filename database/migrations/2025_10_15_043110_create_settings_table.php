<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Si la table existe déjà, on ne fait rien (évite l'erreur "table already exists")
        if (Schema::hasTable('settings')) {
            return;
        }

        Schema::create('settings', function (Blueprint $table) {
            $table->id();

            // Seuils de risque (scores)
            $table->unsignedInteger('risk_low_max')->default(4);   // <= 4 => Faible
            $table->unsignedInteger('risk_med_max')->default(9);   // <= 9 => Moyen
            $table->unsignedInteger('risk_high_max')->default(15); // <= 15 => Élevé (au-delà = Critique)

            // Efficacité minimale d'un contrôle (0..1) pour être "conforme"
            $table->decimal('control_effectiveness_ok_min', 4, 2)->default(0.70);

            // (Optionnel) SLA cible incidents en minutes
            $table->unsignedInteger('sla_target_minutes')->default(240);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};