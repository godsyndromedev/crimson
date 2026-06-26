<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained()->cascadeOnDelete();
            $table->string('external_id')->nullable();
            $table->string('source')->default('seed');
            $table->string('status')->default('scheduled');   // scheduled|live|finished
            $table->unsignedTinyInteger('best_of')->default(1);
            $table->string('tournament_name')->nullable();
            $table->string('tournament_tier', 2)->nullable(); // S|A|B|C
            $table->string('stage')->nullable();              // Grand Final, Group A...
            $table->foreignId('team_a_id')->nullable()->constrained('teams')->nullOnDelete();
            $table->foreignId('team_b_id')->nullable()->constrained('teams')->nullOnDelete();
            $table->unsignedTinyInteger('team_a_score')->default(0);
            $table->unsignedTinyInteger('team_b_score')->default(0);
            $table->foreignId('winner_team_id')->nullable()->constrained('teams')->nullOnDelete();
            $table->timestamp('begin_at')->nullable();
            $table->timestamp('end_at')->nullable();
            $table->string('stream_url')->nullable();
            $table->timestamps();

            $table->index(['game_id', 'status']);
            $table->index('begin_at');
            $table->unique(['source', 'external_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};
