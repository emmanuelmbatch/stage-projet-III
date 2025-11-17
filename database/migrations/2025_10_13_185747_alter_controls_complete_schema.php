<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('controls', function (Blueprint $table) {
            // Ajoute "key" (identifiant du contrôle)
            if (!Schema::hasColumn('controls', 'key')) {
                $table->string('key', 50)->unique()->after('id');
            }

            // Titre lisible
            if (!Schema::hasColumn('controls', 'title')) {
                $table->string('title', 190)->nullable();
            }

            // Efficacité (0..1)
            if (!Schema::hasColumn('controls', 'effectiveness')) {
                // float pour SQLite; si MySQL plus tard: decimal(5,2) possible
                $table->float('effectiveness')->default(0);
            }

            // S’assurer qu’on a bien des timestamps
            if (!Schema::hasColumn('controls', 'created_at')) {
                $table->timestamps();
            }
        });
    }

    public function down(): void
    {
        Schema::table('controls', function (Blueprint $table) {
            // En SQLite, dropColumn multiple peut être délicat; on peut laisser vide en dev.
            // Si MySQL plus tard, tu pourras dropper explicitement:
            // $table->dropColumn(['key','title','effectiveness']);
        });
    }
};
