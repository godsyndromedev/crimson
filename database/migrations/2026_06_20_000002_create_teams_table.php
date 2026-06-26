<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained()->cascadeOnDelete();
            $table->string('external_id')->nullable();   // provider id
            $table->string('source')->default('seed');   // seed|pandascore|opendota
            $table->string('name');
            $table->string('slug');
            $table->string('acronym')->nullable();
            $table->string('logo_url')->nullable();
            $table->string('country', 2)->nullable();    // ISO-3166 alpha-2
            $table->unsignedInteger('world_ranking')->nullable();
            $table->unsignedInteger('wins')->default(0);
            $table->unsignedInteger('losses')->default(0);
            $table->float('win_rate')->default(0);       // 0..100
            $table->float('rating')->nullable();         // generic power rating
            $table->timestamps();

            $table->unique(['game_id', 'slug']);
            $table->index(['game_id', 'world_ranking']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teams');
    }
};
