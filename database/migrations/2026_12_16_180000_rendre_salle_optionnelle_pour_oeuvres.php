<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Bug #49 : supprimer une salle doit garder ses œuvres, sans salle ni coordonnées
 * (modèle de données du sujet). On rend donc salle_id, coord_x et coord_y nullables
 * et la clé étrangère passe de « cascade » (supprime les œuvres) à « null on delete ».
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('oeuvres', function (Blueprint $table) {
            $table->dropForeign(['salle_id']);
        });

        Schema::table('oeuvres', function (Blueprint $table) {
            $table->unsignedBigInteger('salle_id')->nullable()->change();
            $table->unsignedInteger('coord_x')->nullable()->default(0)->change();
            $table->unsignedInteger('coord_y')->nullable()->default(0)->change();
            $table->foreign('salle_id')->references('id')->on('salles')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('oeuvres', function (Blueprint $table) {
            $table->dropForeign(['salle_id']);
        });

        Schema::table('oeuvres', function (Blueprint $table) {
            $table->unsignedBigInteger('salle_id')->nullable(false)->change();
            $table->unsignedInteger('coord_x')->nullable(false)->default(0)->change();
            $table->unsignedInteger('coord_y')->nullable(false)->default(0)->change();
            $table->foreign('salle_id')->references('id')->on('salles')->onDelete('cascade');
        });
    }
};
