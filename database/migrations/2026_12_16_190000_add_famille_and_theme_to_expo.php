<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ajoute la famille des tags et le thème des œuvres (contenu de l'exposition).
     */
    public function up(): void
    {
        Schema::table('tags', function (Blueprint $table) {
            $table->string('famille', 30)->nullable()->after('intitule');
        });

        Schema::table('oeuvres', function (Blueprint $table) {
            $table->string('theme', 60)->nullable()->after('nom');
        });
    }

    /**
     * Annule la migration.
     */
    public function down(): void
    {
        Schema::table('oeuvres', function (Blueprint $table) {
            $table->dropColumn('theme');
        });

        Schema::table('tags', function (Blueprint $table) {
            $table->dropColumn('famille');
        });
    }
};
