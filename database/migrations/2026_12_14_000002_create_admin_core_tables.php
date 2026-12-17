<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 50)->default('admin')->after('email');
            $table->string('phone', 40)->nullable()->after('role');
            $table->unsignedBigInteger('branch_id')->nullable()->after('phone');
            $table->string('avatar')->nullable()->after('branch_id');
            $table->boolean('is_active')->default(true)->after('avatar');
        });

        Schema::table('inquiries', function (Blueprint $table) {
            $table->unsignedBigInteger('branch_id')->nullable()->after('location');
            $table->unsignedBigInteger('assigned_to')->nullable()->after('status');
        });

        Schema::create('inquiry_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inquiry_id')->constrained('inquiries')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('author_name', 120);
            $table->text('note');
            $table->timestamps();
        });

        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('name', 140);
            $table->string('city', 100);
            $table->string('slug', 160)->unique();
            $table->text('short_description')->nullable();
            $table->longText('full_description')->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('alt_phone', 50)->nullable();
            $table->string('email', 160)->nullable();
            $table->string('whatsapp', 50)->nullable();
            $table->text('address')->nullable();
            $table->text('map_embed_url')->nullable();
            $table->json('facilities')->nullable();
            $table->string('seo_title', 200)->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_hq')->default(false);
            $table->integer('display_order')->default(0);
            $table->string('banner_image')->nullable();
            $table->string('thumbnail_image')->nullable();
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('type', 40)->default('service'); // service, blog, gallery
            $table->string('name', 140);
            $table->string('slug', 160);
            $table->text('description')->nullable();
            $table->integer('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['type', 'slug']);
        });

        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('title', 180);
            $table->string('slug', 180)->unique();
            $table->string('duration', 80)->nullable();
            $table->string('level', 80)->nullable();
            $table->string('eligibility', 160)->nullable();
            $table->string('enquiry_btn_text', 80)->default('Get Free Marketing Proposal');
            $table->text('short_description')->nullable();
            $table->longText('full_description')->nullable();
            $table->text('highlights')->nullable();
            $table->text('learning_outcomes')->nullable();
            $table->text('benefits')->nullable();
            $table->json('modules')->nullable();
            $table->json('branch_ids')->nullable();
            $table->string('seo_title', 200)->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->integer('display_order')->default(0);
            $table->string('featured_image')->nullable();
            $table->string('banner_image')->nullable();
            $table->timestamps();
        });

        Schema::create('faculty_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('name', 140);
            $table->string('designation', 140);
            $table->string('qualification', 160)->nullable();
            $table->string('experience', 80)->nullable();
            $table->string('email', 160)->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('linkedin_url', 255)->nullable();
            $table->text('bio')->nullable();
            $table->string('photo')->nullable();
            $table->integer('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('client_name', 140);
            $table->string('program_name', 140)->nullable();
            $table->string('role_company', 160)->nullable();
            $table->unsignedTinyInteger('rating')->default(5);
            $table->text('content');
            $table->string('photo')->nullable();
            $table->integer('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('faculty_members');
        Schema::dropIfExists('programs');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('branches');
        Schema::dropIfExists('inquiry_notes');

        Schema::table('inquiries', function (Blueprint $table) {
            $table->dropColumn(['branch_id', 'assigned_to']);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'branch_id', 'avatar', 'is_active']);
        });
    }
};
