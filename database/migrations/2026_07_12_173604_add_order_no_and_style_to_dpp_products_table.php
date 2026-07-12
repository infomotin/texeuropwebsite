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
        Schema::table('dpp_products', function (Blueprint $table) {
            $table->string('order_no')->nullable()->after('product_image');
            $table->string('style')->nullable()->after('order_no');
        });
    }

    public function down(): void
    {
        Schema::table('dpp_products', function (Blueprint $table) {
            $table->dropColumn(['order_no', 'style']);
        });
    }
};
