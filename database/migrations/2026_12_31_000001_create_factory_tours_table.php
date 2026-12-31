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
        Schema::create('factory_tours', function (Blueprint $table) {
            $table->id();
            $table->json('overview')->nullable();
            $table->json('stats')->nullable();
            $table->json('journey')->nullable();
            $table->json('gallery')->nullable();
            $table->json('equipment')->nullable();
            $table->json('safety')->nullable();
            $table->json('closing_cta')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('factory_tours');
    }
};
