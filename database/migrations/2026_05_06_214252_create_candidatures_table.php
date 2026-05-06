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
        Schema::create('candidatures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->onDelete('cascade');
            $table->foreignId('filiere_id')->constrained()->onDelete('cascade');

            $table->string('code_massar');
            $table->string('cin');
            $table->year('annee_bac');
            $table->string('serie_bac');
            $table->float('moyenne_bac');
            $table->date('date_naissance');
            $table->string('lieu_naissance');
            $table->string('nationalite');
            $table->enum('sexe', ['M', 'F']);
            $table->string('telephone');
            $table->string('ville_residence');

            $table->enum('statut', ['BROUILLON', 'SOUMIS', 'EN_VERIFICATION', 'VALIDE', 'REJETE', 'CORRECTION'])->default('BROUILLON');
            $table->timestamp('date_soumission')->nullable();
            $table->text('motif_rejet')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidatures');
    }
};
