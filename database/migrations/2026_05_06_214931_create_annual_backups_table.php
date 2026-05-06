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
        Schema::create('annual_backups', function (Blueprint $table) {
            $table->id();
            $table->year('annee');
            $table->integer('total_inscrits');
            $table->integer('total_admis');
            $table->integer('total_rejetes');
            $table->json('stats_json');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('annual_backups');
    }
};
