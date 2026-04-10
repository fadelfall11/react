<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commandes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('transporteur_id')->constrained('transporteurs')->onDelete('cascade');
            $table->string('destination');
            $table->decimal('poids', 8, 2);
            $table->text('description')->nullable();
            $table->enum('statut', ['en_attente', 'en_cours', 'livre'])->default('en_attente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};
