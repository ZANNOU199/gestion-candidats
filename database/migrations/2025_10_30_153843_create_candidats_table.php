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
        Schema::create('candidats', function (Blueprint $table) {
    $table->id();
    $table->string('npi')->unique(); // Numéro de référence
    $table->string('nom');
    $table->string('prenom');
    $table->foreignId('auto_ecole_id')->constrained()->onDelete('cascade');
    $table->foreignId('categorie_id')->constrained()->onDelete('cascade');
    $table->foreignId('session_id')->constrained()->onDelete('cascade');
    $table->foreignId('centre_id')->constrained()->onDelete('cascade');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidats');
    }
};
