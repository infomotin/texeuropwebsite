<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->string('slug')->unique()->nullable()->after('name');
            $table->text('long_description')->nullable()->after('description');
            $table->string('industry')->nullable()->after('long_description');
            $table->string('location')->nullable()->after('industry');
            $table->year('partnership_since')->nullable()->after('location');
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn(['slug', 'long_description', 'industry', 'location', 'partnership_since']);
        });
    }
};
