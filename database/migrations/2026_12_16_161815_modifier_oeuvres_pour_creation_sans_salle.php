<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * #19 : on garde le créateur de chaque œuvre, pour qu'il puisse la gérer même sans salle.
 * Rendre salle_id, coord_x et coord_y nullables est fait par la migration du bug #49.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('oeuvres', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('oeuvres', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};
