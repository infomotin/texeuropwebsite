<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('award_certifications', function (Blueprint $table) {
            $table->text('long_description')->nullable()->after('description');
            $table->json('key_highlights')->nullable()->after('long_description');
            $table->json('requirements')->nullable()->after('key_highlights');
            $table->json('benefits')->nullable()->after('requirements');
            $table->string('issuing_body')->nullable()->after('benefits');
            $table->string('validity_period')->nullable()->after('issuing_body');
        });
    }

    public function down(): void
    {
        Schema::table('award_certifications', function (Blueprint $table) {
            $table->dropColumn(['long_description', 'key_highlights', 'requirements', 'benefits', 'issuing_body', 'validity_period']);
        });
    }
};
