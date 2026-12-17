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
        Schema::create('football_matches', function (Blueprint $table) {
            $table->id();
            $table->string('match_title');
            $table->string('team_a');
            $table->string('team_b');
            $table->string('team_a_score')->nullable();
            $table->string('team_b_score')->nullable();
            $table->string('status_message')->nullable(); // e.g. "72'", "Half Time", "Full Time"
            $table->boolean('is_live')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('football_matches');
    }
};
