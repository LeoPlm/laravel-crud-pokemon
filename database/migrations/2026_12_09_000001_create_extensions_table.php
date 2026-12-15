<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('extensions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('release_date')->nullable();
            $table->string('logo')->nullable();
            $table->string('symbol')->nullable();
            // Identifiant de l'extension dans l'API TCGdex (vide si créée à la main)
            $table->string('api_id')->nullable()->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('extensions');
    }
};
