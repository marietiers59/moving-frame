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
        Schema::table('oeuvres', function (Blueprint $table) {
            $table->dropForeign(['salle_id']);
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
        });

        Schema::table('oeuvres', function (Blueprint $table) {
            $table->unsignedBigInteger('salle_id')->nullable()->change();
            $table->unsignedInteger('coord_x')->nullable()->default(null)->change();
            $table->unsignedInteger('coord_y')->nullable()->default(null)->change();

            $table->foreign('salle_id')->references('id')->on('salles')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
