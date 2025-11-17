<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('assets', function (Blueprint $table) {
        $table->id();
        $table->string('name',150)->unique();
        $table->string('type',80);
        $table->string('location',120)->nullable();
        $table->string('owner_email',190)->nullable();
        $table->enum('criticality', ['Faible','Moyenne','Elevée','Très élevée']);
        $table->unsignedTinyInteger('value'); // 1..5
        $table->string('notes',500)->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
