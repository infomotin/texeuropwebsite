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
        if (!Schema::hasColumn('dpp_suppliers', 'website')) {
            Schema::table('dpp_suppliers', function (Blueprint $table) {
                $table->string('website')->nullable()->after('contact_email');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dpp_suppliers', function (Blueprint $table) {
            $table->dropColumn('website');
        });
    }
};
