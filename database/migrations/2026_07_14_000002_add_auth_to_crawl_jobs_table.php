<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('crawl_jobs', function (Blueprint $table) {
            $table->string('auth_login_url')->nullable()->after('download_files');
            $table->string('auth_username')->nullable()->after('auth_login_url');
            $table->string('auth_password')->nullable()->after('auth_username');
        });
    }

    public function down(): void
    {
        Schema::table('crawl_jobs', function (Blueprint $table) {
            $table->dropColumn(['auth_login_url', 'auth_username', 'auth_password']);
        });
    }
};
