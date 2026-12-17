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
        // 1. Roles Table
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('description')->nullable();
            $table->timestamps();
        });

        // 2. Permissions Table
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('description')->nullable();
            $table->timestamps();
        });

        // 3. Role-Permissions Pivot Table
        Schema::create('role_permissions', function (Blueprint $table) {
            $table->foreignId('role_id')->constrained()->onDelete('cascade');
            $table->foreignId('permission_id')->constrained()->onDelete('cascade');
            $table->primary(['role_id', 'permission_id']);
        });

        // 4. User-Roles Pivot Table
        Schema::create('user_roles', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('role_id')->constrained()->onDelete('cascade');
            $table->primary(['user_id', 'role_id']);
        });

        // 5. Categories Table
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('icon')->nullable();
            $table->string('banner')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('seo_keywords')->nullable();
            $table->integer('order_index')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 6. Sub Categories Table
        Schema::create('sub_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('seo_keywords')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 7. Tags Table
        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('seo_keywords')->nullable();
            $table->timestamps();
        });

        // 8. Authors Table
        Schema::create('authors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('name');
            $table->string('designation')->nullable();
            $table->string('profile_photo')->nullable();
            $table->text('biography')->nullable();
            $table->json('social_links')->nullable();
            $table->string('email')->unique();
            $table->string('mobile')->nullable();
            $table->timestamps();
        });

        // 9. Reporters Table
        Schema::create('reporters', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('state')->nullable();
            $table->string('district')->nullable();
            $table->string('contact')->nullable();
            $table->string('email')->unique();
            $table->string('photo')->nullable();
            $table->timestamps();
        });

        // 10. News Table
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->text('short_description')->nullable();
            $table->longText('full_content');
            $table->string('slug')->unique();
            
            // Foreign Keys
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('sub_category_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('author_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('reporter_id')->nullable()->constrained()->onDelete('set null');
            
            // Multiple selections (JSON arrays)
            $table->json('category_ids')->nullable();
            $table->json('sub_category_ids')->nullable();
            $table->json('author_ids')->nullable();
            
            // Media
            $table->string('featured_image')->nullable();
            $table->string('thumbnail')->nullable();
            $table->json('gallery_images')->nullable();
            $table->string('video_url')->nullable();
            $table->text('youtube_embed_code')->nullable();
            
            // Metadata
            $table->string('news_source')->nullable();
            $table->timestamp('publish_date')->nullable();
            $table->timestamp('expiry_date')->nullable();
            $table->string('location')->nullable();
            $table->string('district')->nullable();
            $table->string('state')->nullable();
            $table->string('country')->default('India');
            $table->string('language')->default('en'); // 'en', 'hi', 'gu' etc.
            
            // SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->string('canonical_url')->nullable();
            $table->json('schema_markup')->nullable();
            $table->json('og_tags')->nullable();
            $table->json('twitter_tags')->nullable();
            
            // Status & Flags
            $table->enum('status', ['draft', 'pending_review', 'published', 'scheduled', 'archived'])->default('draft');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_breaking')->default(false);
            $table->boolean('is_trending')->default(false);
            $table->boolean('is_exclusive')->default(false);
            
            // Analytics
            $table->integer('view_count')->default(0);
            $table->integer('share_count')->default(0);
            
            $table->timestamps();
        });

        // 11. News-Tags Pivot Table
        Schema::create('news_tags', function (Blueprint $table) {
            $table->foreignId('news_id')->constrained()->onDelete('cascade');
            $table->foreignId('tag_id')->constrained()->onDelete('cascade');
            $table->primary(['news_id', 'tag_id']);
        });

        // 12. Media Library Table
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('filename');
            $table->string('filepath');
            $table->string('filetype'); // image, video, document
            $table->unsignedBigInteger('size');
            $table->string('mime_type');
            $table->string('folder_name')->default('uploads');
            $table->integer('width')->nullable();
            $table->integer('height')->nullable();
            $table->string('compressed_filepath')->nullable();
            $table->string('webp_filepath')->nullable();
            $table->timestamps();
        });

        // 13. Comments Table
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('news_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('name')->nullable(); // For guests
            $table->string('email')->nullable(); // For guests
            $table->text('comment');
            $table->enum('status', ['pending', 'approved', 'rejected', 'spam'])->default('pending');
            $table->string('ip_address', 45)->nullable();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->timestamps();
        });

        // 14. Advertisements Table
        Schema::create('advertisements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('position', ['header', 'sidebar', 'article', 'footer', 'popup']);
            $table->enum('type', ['adsense', 'admanager', 'banner']);
            $table->text('code')->nullable(); // for script-based ads
            $table->string('image_path')->nullable(); // for banner images
            $table->string('destination_url')->nullable();
            $table->timestamp('start_date')->nullable();
            $table->timestamp('end_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 15. Menus Table
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // header, footer, sidebar, mega
            $table->json('items'); // JSON structure representing menu items and hierarchy
            $table->timestamps();
        });

        // 16. Pages Table
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('content');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 17. SEO Settings Table
        Schema::create('seo_settings', function (Blueprint $table) {
            $table->id();
            $table->string('page_type')->unique(); // e.g., 'homepage', 'global', 'category', etc.
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->json('additional_tags')->nullable();
            $table->timestamps();
        });

        // 18. Notifications Table
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('body');
            $table->string('type'); // email, push, alert
            $table->json('data')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });

        // 19. Activity Logs Table
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('action');
            $table->text('description')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });

        // 20. Analytics Table
        Schema::create('analytics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('news_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('page_url')->nullable();
            $table->string('visitor_ip', 45)->nullable();
            $table->string('referrer')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('viewed_at')->useCurrent();
        });

        // 21. Cricket Matches Table
        Schema::create('cricket_matches', function (Blueprint $table) {
            $table->id();
            $table->string('match_title');
            $table->string('team_a');
            $table->string('team_b');
            $table->string('team_a_score')->nullable();
            $table->string('team_b_score')->nullable();
            $table->string('status_message')->nullable();
            $table->boolean('is_live')->default(true);
            $table->timestamps();
        });

        // 22. Election Results Table
        Schema::create('election_results', function (Blueprint $table) {
            $table->id();
            $table->string('election_name');
            $table->string('party_name');
            $table->string('alliance_name')->nullable();
            $table->integer('seats_won')->default(0);
            $table->integer('seats_leading')->default(0);
            $table->integer('total_seats')->default(543);
            $table->string('party_color')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('election_results');
        Schema::dropIfExists('cricket_matches');
        Schema::dropIfExists('analytics');
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('seo_settings');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('menus');
        Schema::dropIfExists('advertisements');
        Schema::dropIfExists('comments');
        Schema::dropIfExists('media');
        Schema::dropIfExists('news_tags');
        Schema::dropIfExists('news');
        Schema::dropIfExists('reporters');
        Schema::dropIfExists('authors');
        Schema::dropIfExists('tags');
        Schema::dropIfExists('sub_categories');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('user_roles');
        Schema::dropIfExists('role_permissions');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('roles');
    }
};
