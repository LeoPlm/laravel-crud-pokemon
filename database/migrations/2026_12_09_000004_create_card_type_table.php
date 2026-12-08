<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table pivot de la relation N-N entre cartes et types
        Schema::create('card_type', function (Blueprint $table) {
            $table->foreignId('card_id')->constrained()->cascadeOnDelete();
            $table->foreignId('type_id')->constrained()->cascadeOnDelete();
            $table->primary(['card_id', 'type_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('card_type');
    }
};
