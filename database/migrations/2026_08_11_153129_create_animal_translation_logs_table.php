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
        Schema::create('animal_translation_logs', function (Blueprint $table) {
            $table->id();
            $table->string('species');
            $table->string('sound_type');
            $table->text('behavior');
            $table->text('context');
            $table->text('probable_translation');
            $table->float('confidence_score');
            $table->json('alternative_interpretations');
            $table->string('scientific_source');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('animal_translation_logs');
    }
};
