<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('category_news', function (Blueprint $table) {
            $table->foreignId('news_id')->constrained('news')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->primary(['news_id', 'category_id']);
            $table->index('category_id');
        });

        Schema::create('news_sub_category', function (Blueprint $table) {
            $table->foreignId('news_id')->constrained('news')->onDelete('cascade');
            $table->foreignId('sub_category_id')->constrained('sub_categories')->onDelete('cascade');
            $table->primary(['news_id', 'sub_category_id']);
            $table->index('sub_category_id');
        });

        // Copy existing data: primary columns + the old JSON arrays
        $validCats = DB::table('categories')->pluck('id')->flip();
        $validSubs = DB::table('sub_categories')->pluck('id')->flip();

        DB::table('news')
            ->select('id', 'category_id', 'sub_category_id', 'category_ids', 'sub_category_ids')
            ->orderBy('id')
            ->chunkById(200, function ($rows) use ($validCats, $validSubs) {
                $catRows = [];
                $subRows = [];

                foreach ($rows as $r) {
                    $cats = array_merge([$r->category_id], json_decode($r->category_ids ?? '[]', true) ?: []);
                    $subs = array_merge([$r->sub_category_id], json_decode($r->sub_category_ids ?? '[]', true) ?: []);

                    foreach (array_unique(array_filter(array_map('intval', $cats))) as $cid) {
                        if ($validCats->has($cid)) {
                            $catRows[] = ['news_id' => $r->id, 'category_id' => $cid];
                        }
                    }
                    foreach (array_unique(array_filter(array_map('intval', $subs))) as $sid) {
                        if ($validSubs->has($sid)) {
                            $subRows[] = ['news_id' => $r->id, 'sub_category_id' => $sid];
                        }
                    }
                }

                if ($catRows) DB::table('category_news')->insertOrIgnore($catRows);
                if ($subRows) DB::table('news_sub_category')->insertOrIgnore($subRows);
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('news_sub_category');
        Schema::dropIfExists('category_news');
    }
};