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
        // 1. Add AI Summary and Fact-Checking fields to News table
        Schema::table('news', function (Blueprint $table) {
            $table->text('ai_summary')->nullable()->after('full_content');
            $table->boolean('is_fact_check')->default(false)->after('is_exclusive');
            $table->text('fact_claim')->nullable()->after('is_fact_check');
            $table->string('fact_verdict')->nullable()->after('fact_claim'); // 'true', 'false', 'misleading', 'partly_true'
            $table->json('fact_sources')->nullable()->after('fact_verdict');
        });

        // 2. Bookmarks Table for Readers
        Schema::create('bookmarks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('news_id')->constrained()->onDelete('cascade');
            $table->timestamps();

            $table->unique(['user_id', 'news_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookmarks');

        Schema::table('news', function (Blueprint $table) {
            $table->dropColumn([
                'ai_summary',
                'is_fact_check',
                'fact_claim',
                'fact_verdict',
                'fact_sources',
            ]);
        });
    }
};
