<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('match_maps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('match_id')->constrained('matches')->cascadeOnDelete();
            $table->unsignedTinyInteger('position');          // 1-based
            $table->string('name');                           // de_dust2 / "Game 1"
            $table->unsignedSmallInteger('team_a_rounds')->default(0);
            $table->unsignedSmallInteger('team_b_rounds')->default(0);
            $table->foreignId('winner_team_id')->nullable()->constrained('teams')->nullOnDelete();
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->timestamps();

            $table->index(['match_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_maps');
    }
};
