<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('risks', function (Blueprint $table) {
            // Ajouts idempotents (exécutés seulement si manquants)
            if (!Schema::hasColumn('risks', 'asset_id'))       $table->unsignedBigInteger('asset_id')->nullable()->index();
            if (!Schema::hasColumn('risks', 'title'))          $table->string('title', 190)->nullable();
            if (!Schema::hasColumn('risks', 'threat'))         $table->string('threat', 120)->nullable();
            if (!Schema::hasColumn('risks', 'vulnerability'))  $table->string('vulnerability', 190)->nullable();
            if (!Schema::hasColumn('risks', 'prob'))           $table->unsignedTinyInteger('prob')->nullable();
            if (!Schema::hasColumn('risks', 'impact'))         $table->unsignedTinyInteger('impact')->nullable();
            if (!Schema::hasColumn('risks', 'inherent_score')) $table->unsignedSmallInteger('inherent_score')->nullable();
            if (!Schema::hasColumn('risks', 'residual_score')) $table->unsignedSmallInteger('residual_score')->nullable();
            if (!Schema::hasColumn('risks', 'level'))          $table->string('level', 30)->nullable();
            if (!Schema::hasColumn('risks', 'status'))         $table->string('status', 30)->default('Ouvert');
        });
    }

    public function down(): void
    {
        // En SQLite, on peut laisser vide en dev.
        // Pour MySQL: $table->dropColumn([...]);
    }
};
