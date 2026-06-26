<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('favorite_game_id')->nullable()->after('email')->constrained('games')->nullOnDelete();
            $table->string('steam_id')->nullable()->after('favorite_game_id');
            $table->string('dota_account_id')->nullable()->after('steam_id');
            $table->string('bio')->nullable()->after('dota_account_id');
            $table->string('avatar_color', 9)->default('#e11d2e')->after('bio');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['favorite_game_id']);
            $table->dropColumn(['favorite_game_id', 'steam_id', 'dota_account_id', 'bio', 'avatar_color']);
        });
    }
};
