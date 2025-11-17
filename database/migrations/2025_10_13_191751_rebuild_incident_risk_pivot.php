<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::dropIfExists('incident_risk');

        Schema::create('incident_risk', function (Blueprint $table) {
            $table->unsignedBigInteger('incident_id');
            $table->unsignedBigInteger('risk_id');

            $table->primary(['incident_id','risk_id']);
            $table->index('incident_id');
            $table->index('risk_id');

            // FK MySQL (optionnel plus tard)
            // $table->foreign('incident_id')->references('id')->on('incidents')->onDelete('cascade');
            // $table->foreign('risk_id')->references('id')->on('risks')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incident_risk');
    }
};
