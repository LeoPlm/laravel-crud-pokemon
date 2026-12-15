<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            // Relation 1-N : supprimer une extension supprime ses cartes
            $table->foreignId('extension_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            // Une chaîne, car certains numéros contiennent des lettres (ex. TG01)
            $table->string('number');
            $table->unsignedSmallInteger('hp')->nullable();
            $table->string('rarity')->nullable();
            $table->string('image')->nullable();
            $table->string('api_id')->nullable()->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cards');
    }
};
