<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // En dev: plus simple de drop & recreate le pivot
        Schema::dropIfExists('control_risk');

        Schema::create('control_risk', function (Blueprint $table) {
            // Colonnes pivot attendues par belongsToMany()
            $table->unsignedBigInteger('control_id');
            $table->unsignedBigInteger('risk_id');

            // Clé primaire composite (ok pour SQLite)
            $table->primary(['control_id', 'risk_id']);

            // Index (utile si pas de FK strictes sous SQLite)
            $table->index('control_id');
            $table->index('risk_id');

            // Si tu passes à MySQL plus tard, tu pourras activer les FK :
            // $table->foreign('control_id')->references('id')->on('controls')->onDelete('cascade');
            // $table->foreign('risk_id')->references('id')->on('risks')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('control_risk');
    }
};
