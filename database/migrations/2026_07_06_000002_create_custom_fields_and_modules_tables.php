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
        // Custom Field Definitions for Dynamic Forms
        Schema::create('custom_field_definitions', function (Blueprint $table) {
            $table->id();
            $table->string('module'); // e.g. 'posts', 'sliders', etc.
            $table->string('field_name');
            $table->string('field_label');
            $table->string('field_type'); // text, textarea, select, file, date, number, boolean
            $table->text('options')->nullable(); // For select options (newline or comma separated)
            $table->string('validation_rules')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        // 1. Posts
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('content')->nullable();
            $table->string('image')->nullable();
            $table->string('status')->default('draft'); // draft, published
            $table->json('custom_fields')->nullable();
            $table->timestamps();
        });

        // 2. Sliders
        Schema::create('sliders', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('image');
            $table->string('link')->nullable();
            $table->integer('order')->default(0);
            $table->string('status')->default('active'); // active, inactive
            $table->json('custom_fields')->nullable();
            $table->timestamps();
        });

        // 3. Menus (Visual Menu Navigation)
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('location')->nullable(); // header, footer, etc.
            $table->json('items')->nullable(); // Nested items structure
            $table->timestamps();
        });

        // 4. Pages (Page Builder)
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->json('content_layout')->nullable(); // Draggable page builder content
            $table->string('status')->default('draft'); // draft, published
            $table->json('custom_fields')->nullable();
            $table->timestamps();
        });

        // 5. Notices and Announcements
        Schema::create('notices', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content');
            $table->string('status')->default('active'); // active, archived
            $table->json('custom_fields')->nullable();
            $table->timestamps();
        });

        // 6. Header/Top Banner
        Schema::create('header_banners', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->text('content')->nullable();
            $table->string('link')->nullable();
            $table->string('image')->nullable();
            $table->string('status')->default('active');
            $table->json('custom_fields')->nullable();
            $table->timestamps();
        });

        // 7. Footer Content
        Schema::create('footer_contents', function (Blueprint $table) {
            $table->id();
            $table->string('title')->default('Footer Section');
            $table->json('content_json')->nullable(); // copyright, columns
            $table->string('status')->default('active');
            $table->json('custom_fields')->nullable();
            $table->timestamps();
        });

        // 8. Contact Page Config
        Schema::create('contact_configs', function (Blueprint $table) {
            $table->id();
            $table->string('title')->default('Contact Information');
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('map_iframe')->nullable();
            $table->json('social_links')->nullable();
            $table->json('custom_fields')->nullable();
            $table->timestamps();
        });

        // 9. Subscribers
        Schema::create('subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('status')->default('subscribed'); // subscribed, unsubscribed
            $table->timestamps();
        });

        // 10. Contact Form Submissions
        Schema::create('contact_submissions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('subject')->nullable();
            $table->text('message');
            $table->string('status')->default('unread'); // unread, read, replied
            $table->text('notes')->nullable(); // Admin notes
            $table->timestamps();
        });

        // 11. Job Circulars
        Schema::create('job_circulars', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->text('requirements')->nullable();
            $table->string('salary_range')->nullable();
            $table->date('deadline')->nullable();
            $table->string('status')->default('active'); // active, inactive
            $table->json('custom_fields')->nullable();
            $table->timestamps();
        });

        // 12. Resumes
        Schema::create('resumes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_circular_id')->nullable()->constrained()->onDelete('set null');
            $table->string('applicant_name');
            $table->string('applicant_email');
            $table->string('resume_file');
            $table->text('cover_letter')->nullable();
            $table->string('status')->default('pending'); // pending, reviewed, rejected, hired
            $table->timestamps();
        });

        // 13. Live Data Content Planning (Social Integration)
        Schema::create('live_data_plans', function (Blueprint $table) {
            $table->id();
            $table->string('platform'); // facebook, twitter, linkedin, etc.
            $table->string('title');
            $table->text('post_content');
            $table->dateTime('scheduled_at')->nullable();
            $table->string('media_url')->nullable();
            $table->string('status')->default('planned'); // planned, posted, failed
            $table->text('response_log')->nullable(); // Integration response details
            $table->json('custom_fields')->nullable();
            $table->timestamps();
        });

        // 14. Image Gallery
        Schema::create('image_galleries', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('image_path');
            $table->string('category')->nullable();
            $table->string('status')->default('active');
            $table->json('custom_fields')->nullable();
            $table->timestamps();
        });

        // 15. Video Gallery
        Schema::create('video_galleries', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('video_url');
            $table->string('thumbnail_path')->nullable();
            $table->string('category')->nullable();
            $table->string('status')->default('active');
            $table->json('custom_fields')->nullable();
            $table->timestamps();
        });

        // 16. Ban Logs (Banned Users/Content Management Polymorphic)
        Schema::create('ban_logs', function (Blueprint $table) {
            $table->id();
            $table->string('banable_type'); // e.g. App\Models\User or App\Models\Post
            $table->unsignedBigInteger('banable_id');
            $table->text('reason');
            $table->foreignId('banned_by')->nullable()->references('id')->on('users')->onDelete('set null');
            $table->timestamp('expires_at')->nullable();
            $table->string('status')->default('active'); // active, revoked
            $table->timestamps();

            $table->index(['banable_type', 'banable_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ban_logs');
        Schema::dropIfExists('video_galleries');
        Schema::dropIfExists('image_galleries');
        Schema::dropIfExists('live_data_plans');
        Schema::dropIfExists('resumes');
        Schema::dropIfExists('job_circulars');
        Schema::dropIfExists('contact_submissions');
        Schema::dropIfExists('subscribers');
        Schema::dropIfExists('contact_configs');
        Schema::dropIfExists('footer_contents');
        Schema::dropIfExists('header_banners');
        Schema::dropIfExists('notices');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('menus');
        Schema::dropIfExists('sliders');
        Schema::dropIfExists('posts');
        Schema::dropIfExists('custom_field_definitions');
    }
};
