<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('match_player_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('match_id')->constrained('matches')->cascadeOnDelete();
            $table->foreignId('player_id')->nullable()->constrained('players')->nullOnDelete();
            $table->foreignId('team_id')->nullable()->constrained('teams')->nullOnDelete();
            $table->unsignedSmallInteger('kills')->default(0);
            $table->unsignedSmallInteger('deaths')->default(0);
            $table->unsignedSmallInteger('assists')->default(0);
            $table->float('adr')->nullable();             // CS2
            $table->float('rating')->nullable();          // CS2
            $table->unsignedInteger('net_worth')->nullable(); // Dota2
            $table->unsignedInteger('gpm')->nullable();   // Dota2
            $table->unsignedInteger('xpm')->nullable();   // Dota2
            $table->string('hero_or_agent')->nullable();  // Dota2 hero
            $table->timestamps();

            $table->index('match_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_player_stats');
    }
};
