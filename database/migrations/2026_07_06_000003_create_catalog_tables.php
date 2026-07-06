<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Product Categories (e.g. Formal Wear, Active Wear, Denim)
        Schema::create('product_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->integer('order')->default(0);
            $table->string('status')->default('active'); // active, inactive
            $table->json('custom_fields')->nullable();
            $table->timestamps();
        });

        // Products within categories
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_category_id')->nullable()->constrained()->onDelete('set null');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->string('sku')->nullable();
            $table->string('fabric_type')->nullable(); // Cotton, Polyester, Blended, etc.
            $table->string('moq')->nullable(); // Minimum Order Quantity
            $table->string('lead_time')->nullable(); // Production lead time
            $table->integer('order')->default(0);
            $table->string('status')->default('active'); // active, inactive
            $table->json('custom_fields')->nullable();
            $table->timestamps();
        });

        // Downloadable Documents (Company Profile, Sustainability Report, Environmental Policy)
        Schema::create('downloadable_documents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('file_path'); // Stored file path
            $table->string('file_type')->default('pdf'); // pdf, doc, docx
            $table->string('category')->default('general'); // company_profile, sustainability, environmental_policy, general
            $table->string('icon')->nullable(); // FontAwesome icon class
            $table->string('cover_image')->nullable(); // Optional cover/thumbnail
            $table->integer('order')->default(0);
            $table->string('status')->default('active'); // active, inactive
            $table->json('custom_fields')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('downloadable_documents');
        Schema::dropIfExists('products');
        Schema::dropIfExists('product_categories');
    }
};
