<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->string('selected_layout')->default('1col')->after('slug');
            $table->string('template')->default('default')->after('selected_layout');
            $table->text('meta_description')->nullable()->after('template');
            $table->string('featured_image')->nullable()->after('meta_description');
        });
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn(['selected_layout', 'template', 'meta_description', 'featured_image']);
        });
    }
};
