<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained()->cascadeOnDelete();
            $table->foreignId('team_id')->nullable()->constrained()->nullOnDelete();
            $table->string('external_id')->nullable();
            $table->string('nickname');
            $table->string('real_name')->nullable();
            $table->string('country', 2)->nullable();
            $table->string('role')->nullable();          // AWPer / Rifler / Carry / Mid / Support
            $table->string('avatar_url')->nullable();
            $table->float('rating')->nullable();          // CS2 HLTV-style rating
            $table->float('kd')->nullable();              // CS2 K/D
            $table->float('adr')->nullable();             // CS2 ADR
            $table->unsignedInteger('gpm')->nullable();   // Dota2 gold/min
            $table->unsignedInteger('xpm')->nullable();   // Dota2 xp/min
            $table->timestamps();

            $table->index(['game_id', 'team_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};
