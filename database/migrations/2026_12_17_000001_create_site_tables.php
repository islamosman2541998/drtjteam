<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** SEO columns shared by every public content table. */
    private function seo(Blueprint $t): void
    {
        $t->json('meta_title')->nullable();
        $t->json('meta_description')->nullable();
        $t->json('meta_keywords')->nullable();
        $t->string('og_image')->nullable();
        $t->boolean('noindex')->default(false);
    }

    /** Arabic slugs must compare byte for byte. */
    private function slug(Blueprint $t): void
    {
        $t->string('slug', 191)->collation('utf8mb4_bin')->unique();
    }

    public function up(): void
    {
        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->longText('value')->nullable();
            $t->timestamps();
        });

        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete();
            $t->json('name');
            $this->slug($t);
            $t->json('description')->nullable();
            $t->string('image')->nullable();
            $t->unsignedBigInteger('landing_page_id')->nullable();
            $t->integer('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->boolean('show_in_topics')->default(true);
            $this->seo($t);
            $t->timestamps();
        });

        Schema::create('pages', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('wp_id')->nullable();
            $t->json('title');
            $t->json('heading')->nullable();
            $this->slug($t);
            $t->string('template')->default('default');
            $t->string('style_key')->default('article-4');
            $t->text('body_class')->nullable();
            $t->json('content')->nullable();
            $t->string('banner_image')->nullable();
            $t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $t->json('layout')->nullable();
            $t->string('file')->nullable();
            $t->string('file_thumb')->nullable();
            $t->boolean('is_active')->default(true);
            $t->boolean('show_in_sitemap')->default(true);
            $t->integer('sort')->default(0);
            $this->seo($t);
            $t->timestamps();
        });

        Schema::create('posts', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('wp_id')->nullable();
            $t->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $t->json('title');
            $this->slug($t);
            $t->json('excerpt')->nullable();
            $t->json('content')->nullable();
            $t->string('featured_image')->nullable();
            $t->string('style_key')->default('article');
            $t->text('body_class')->nullable();
            $t->timestamp('published_at')->nullable()->index();
            $t->boolean('is_active')->default(true)->index();
            $t->boolean('allow_comments')->default(true);
            $t->unsignedInteger('views')->default(0);
            $this->seo($t);
            $t->timestamps();
        });

        Schema::create('category_post', function (Blueprint $t) {
            $t->foreignId('category_id')->constrained()->cascadeOnDelete();
            $t->foreignId('post_id')->constrained()->cascadeOnDelete();
            $t->primary(['category_id', 'post_id']);
        });

        Schema::create('news', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('wp_id')->nullable();
            $t->json('title');
            $this->slug($t);
            $t->string('image')->nullable();
            $t->string('home_image')->nullable();
            $t->json('content')->nullable();
            $t->string('style_key')->default('الاعتماد-الدولي-جراحة-الفتق-و-ترميم-جد');
            $t->text('body_class')->nullable();
            $t->timestamp('published_at')->nullable()->index();
            $t->boolean('is_active')->default(true);
            $t->boolean('show_on_home')->default(true);
            $t->integer('sort')->default(0);
            $this->seo($t);
            $t->timestamps();
        });

        Schema::create('treatments', function (Blueprint $t) {
            $t->id();
            $t->string('icon')->nullable();
            $t->string('icon_hover')->nullable();
            $t->json('title');
            $t->json('description')->nullable();
            $t->integer('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('clinics', function (Blueprint $t) {
            $t->id();
            $t->string('type')->default('hospital');
            $t->json('name');
            $t->json('day')->nullable();
            $t->json('hours')->nullable();
            $t->json('note')->nullable();
            $t->string('map_url')->nullable();
            $t->string('app_url')->nullable();
            $t->json('app_label')->nullable();
            $t->string('phone')->nullable();
            $t->json('phone_label')->nullable();
            $t->integer('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('services', function (Blueprint $t) {
            $t->id();
            $t->json('name');
            $t->integer('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('appointments', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email')->nullable();
            $t->string('phone', 40);
            $t->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $t->string('service_name')->nullable();
            $t->text('message')->nullable();
            $t->string('status', 20)->default('new')->index();
            $t->text('admin_notes')->nullable();
            $t->string('locale', 5)->default('ar');
            $t->string('source_url')->nullable();
            $t->string('utm_source')->nullable();
            $t->string('utm_medium')->nullable();
            $t->string('utm_campaign')->nullable();
            $t->string('ip', 45)->nullable();
            $t->string('user_agent')->nullable();
            $t->timestamps();
            $t->index('created_at');
        });

        Schema::create('comments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('post_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('email');
            $t->string('website')->nullable();
            $t->text('body');
            $t->boolean('is_approved')->default(false)->index();
            $t->string('ip', 45)->nullable();
            $t->string('user_agent')->nullable();
            $t->timestamps();
        });

        Schema::create('menu_items', function (Blueprint $t) {
            $t->id();
            $t->string('location', 20)->index();
            $t->json('label');
            $t->string('url')->nullable();
            $t->foreignId('page_id')->nullable()->constrained()->nullOnDelete();
            $t->unsignedInteger('wp_id')->nullable();
            $t->integer('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->boolean('new_tab')->default(false);
            $t->timestamps();
        });

        Schema::create('social_links', function (Blueprint $t) {
            $t->id();
            $t->string('platform');
            $t->string('url');
            $t->string('icon');
            $t->boolean('in_header')->default(false);
            $t->boolean('in_footer')->default(false);
            $t->boolean('in_doctor')->default(false);
            $t->boolean('in_treatments')->default(false);
            $t->boolean('in_booking')->default(false);
            $t->integer('sort')->default(0);
            $t->integer('booking_sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('redirects', function (Blueprint $t) {
            $t->id();
            $t->string('from_path', 191)->collation('utf8mb4_bin')->unique();
            $t->string('to_url');
            $t->unsignedSmallInteger('code')->default(301);
            $t->unsignedInteger('hits')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['redirects', 'social_links', 'menu_items', 'comments', 'appointments', 'services', 'clinics',
            'treatments', 'news', 'category_post', 'posts', 'pages', 'categories', 'settings'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
