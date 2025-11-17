<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::dropIfExists('incident_asset');

        Schema::create('incident_asset', function (Blueprint $table) {
            $table->unsignedBigInteger('incident_id');
            $table->unsignedBigInteger('asset_id');

            $table->primary(['incident_id','asset_id']);
            $table->index('incident_id');
            $table->index('asset_id');

            // Si MySQL plus tard, tu pourras activer les FK :
            // $table->foreign('incident_id')->references('id')->on('incidents')->onDelete('cascade');
            // $table->foreign('asset_id')->references('id')->on('assets')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incident_asset');
    }
};
