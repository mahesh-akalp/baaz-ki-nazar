<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('social_links', function (Blueprint $table) {
            $table->id();
            $table->string('platform', 50)->default('other');
            $table->string('name', 100);
            $table->string('url', 2048);
            $table->integer('order_index')->default(0);
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });

        $now = now();
        DB::table('social_links')->insert([
            [
                'platform' => 'instagram',
                'name' => 'Instagram',
                'url' => 'https://www.instagram.com/dalitsamacharin/',
                'order_index' => 1,
                'is_active' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'platform' => 'facebook',
                'name' => 'Facebook',
                'url' => 'https://www.facebook.com/dalitsamchar',
                'order_index' => 2,
                'is_active' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'platform' => 'youtube',
                'name' => 'YouTube',
                'url' => 'https://www.youtube.com/@DalitSamachar',
                'order_index' => 3,
                'is_active' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'platform' => 'x',
                'name' => 'X (Twitter)',
                'url' => 'https://x.com/DalitSamachar',
                'order_index' => 4,
                'is_active' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social_links');
    }
};
