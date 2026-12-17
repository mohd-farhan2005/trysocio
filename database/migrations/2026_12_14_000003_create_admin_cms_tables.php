<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('placements', function (Blueprint $table) {
            $table->id();
            $table->string('title', 160)->nullable();
            $table->string('person_name', 140)->nullable();
            $table->string('company_name', 160)->nullable();
            $table->string('role', 140)->nullable();
            $table->string('image');
            $table->integer('display_order')->default(0);
            $table->boolean('is_featured_home')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('gallery_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('title', 160);
            $table->string('image');
            $table->text('description')->nullable();
            $table->integer('display_order')->default(0);
            $table->boolean('is_featured_home')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('title', 180);
            $table->string('category', 80)->nullable();
            $table->date('event_date')->nullable();
            $table->string('event_time', 60)->nullable();
            $table->string('location', 180)->nullable();
            $table->text('short_description')->nullable();
            $table->longText('full_description')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('title', 200);
            $table->string('slug', 200)->unique();
            $table->text('short_description')->nullable();
            $table->longText('content')->nullable();
            $table->string('author_name', 120)->default('Trysocio Editorial');
            $table->string('reading_time', 40)->default('4 min read');
            $table->unsignedInteger('views')->default(0);
            $table->string('featured_image')->nullable();
            $table->string('seo_title', 200)->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords', 255)->nullable();
            $table->boolean('is_published')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });

        Schema::create('media_files', function (Blueprint $table) {
            $table->id();
            $table->string('filename', 200);
            $table->string('original_name', 200);
            $table->string('path', 255);
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('size')->default(0);
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title', 180);
            $table->string('subtitle', 220)->nullable();
            $table->text('description')->nullable();
            $table->string('primary_btn_text', 80)->nullable();
            $table->string('primary_btn_url', 255)->nullable();
            $table->string('secondary_btn_text', 80)->nullable();
            $table->string('secondary_btn_url', 255)->nullable();
            $table->string('desktop_image')->nullable();
            $table->integer('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('homepage_blocks', function (Blueprint $table) {
            $table->id();
            $table->string('section_key', 60); // about, cta, feature, counter
            $table->string('subtitle', 180)->nullable();
            $table->string('title', 200)->nullable();
            $table->text('content')->nullable();
            $table->string('btn_text', 80)->nullable();
            $table->string('btn_url', 255)->nullable();
            $table->string('image')->nullable();
            $table->string('icon', 80)->nullable();
            $table->string('value', 60)->nullable();
            $table->string('suffix', 20)->nullable();
            $table->integer('display_order')->default(0);
            $table->timestamps();
        });

        Schema::create('navigation_menus', function (Blueprint $table) {
            $table->id();
            $table->string('title', 100);
            $table->string('url', 255);
            $table->string('location', 40)->default('header'); // header, footer
            $table->foreignId('parent_id')->nullable()->constrained('navigation_menus')->cascadeOnDelete();
            $table->integer('display_order')->default(0);
            $table->string('target', 20)->default('_self');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('seo_pages', function (Blueprint $table) {
            $table->id();
            $table->string('page_key', 80)->unique();
            $table->string('page_label', 120);
            $table->string('seo_title', 200)->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords', 255)->nullable();
            $table->string('canonical_url', 255)->nullable();
            $table->string('meta_robots', 60)->default('index, follow');
            $table->string('og_title', 200)->nullable();
            $table->timestamps();
        });

        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('user_name', 120);
            $table->string('action', 60);
            $table->string('module', 80);
            $table->text('description');
            $table->string('ip_address', 60)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('site_settings');
        Schema::dropIfExists('seo_pages');
        Schema::dropIfExists('navigation_menus');
        Schema::dropIfExists('homepage_blocks');
        Schema::dropIfExists('banners');
        Schema::dropIfExists('media_files');
        Schema::dropIfExists('blogs');
        Schema::dropIfExists('events');
        Schema::dropIfExists('gallery_items');
        Schema::dropIfExists('placements');
    }
};
