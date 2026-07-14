<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitor_logs', function (Blueprint $table) {
            $table->id();
            $table->string('ip', 45);
            $table->string('country', 100)->nullable();
            $table->string('city', 100)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('url')->nullable();
            $table->string('referer')->nullable();
            $table->string('method', 10)->nullable();
            $table->string('device_type', 20)->nullable();
            $table->string('browser', 60)->nullable();
            $table->string('os', 60)->nullable();
            $table->timestamp('visited_at')->useCurrent();
            $table->index('ip');
            $table->index('visited_at');
            $table->index('country');
        });

        Schema::create('visitor_uploads', function (Blueprint $table) {
            $table->id();
            $table->string('ip', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('filename');
            $table->string('original_name');
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('file_type', 100)->nullable();
            $table->string('file_path');
            $table->string('session_id')->nullable();
            $table->timestamps();
            $table->index('ip');
        });

        Schema::create('download_logs', function (Blueprint $table) {
            $table->id();
            $table->string('ip', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('filename');
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('file_path');
            $table->string('download_type', 50)->nullable();
            $table->timestamps();
            $table->index('ip');
        });

        Schema::create('security_scans', function (Blueprint $table) {
            $table->id();
            $table->string('scan_type', 50);
            $table->string('status', 20)->default('pending');
            $table->json('result')->nullable();
            $table->integer('score')->nullable();
            $table->integer('issues_found')->default(0);
            $table->text('summary')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index('scan_type');
        });

        Schema::create('blocked_ips', function (Blueprint $table) {
            $table->id();
            $table->string('ip_address', 45)->nullable();
            $table->string('country_code', 10)->nullable();
            $table->string('block_type', 20)->default('ip');
            $table->string('reason')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('hits')->default(0);
            $table->timestamp('last_hit_at')->nullable();
            $table->timestamps();
            $table->index('ip_address');
            $table->index('country_code');
        });

        Schema::create('crawl_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('target_url');
            $table->string('status', 20)->default('pending');
            $table->integer('max_pages')->default(50);
            $table->boolean('download_images')->default(true);
            $table->boolean('download_files')->default(false);
            $table->integer('pages_crawled')->default(0);
            $table->integer('images_downloaded')->default(0);
            $table->integer('files_downloaded')->default(0);
            $table->string('storage_path')->nullable();
            $table->unsignedBigInteger('total_size')->default(0);
            $table->text('error_message')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('crawl_pages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('crawl_job_id')->constrained()->cascadeOnDelete();
            $table->string('url');
            $table->string('title')->nullable();
            $table->longText('content')->nullable();
            $table->integer('http_status')->nullable();
            $table->json('downloaded_files')->nullable();
            $table->timestamps();
            $table->index('crawl_job_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crawl_pages');
        Schema::dropIfExists('crawl_jobs');
        Schema::dropIfExists('blocked_ips');
        Schema::dropIfExists('security_scans');
        Schema::dropIfExists('download_logs');
        Schema::dropIfExists('visitor_uploads');
        Schema::dropIfExists('visitor_logs');
    }
};
