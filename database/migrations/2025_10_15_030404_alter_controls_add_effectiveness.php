<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('controls') && !Schema::hasColumn('controls', 'effectiveness')) {
            Schema::table('controls', function (Blueprint $table) {
                $table->decimal('effectiveness', 5, 4)->default(0); // 0..1
            });
        }
    }

    public function down(): void {}
};
