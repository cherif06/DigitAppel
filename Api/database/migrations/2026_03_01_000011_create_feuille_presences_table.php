<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feuille_presences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surveillant_id')->nullable()->constrained('surveillants')->onDelete('set null');
            $table->foreignId('cours_id')->constrained('cours')->onDelete('cascade');
            $table->string('token')->unique(); // Token unique pour accéder à la feuille de présence
            $table->enum('etat', ['En attente', 'Validée'])->default('En attente'); // En attente, Envoyée, Validée, Rejetée
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feuille_presences');
    }
};
