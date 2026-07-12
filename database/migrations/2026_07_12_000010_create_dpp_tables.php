<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Buyers
        Schema::create('dpp_buyers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('company')->nullable();
            $table->string('email')->nullable();
            $table->string('country')->nullable();
            $table->timestamps();
        });

        // 2. Product Categories
        Schema::create('dpp_product_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        // 3. Product Subcategories
        Schema::create('dpp_product_subcategories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('dpp_product_categories')->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        // 4. Products (linked to DPP only)
        Schema::create('dpp_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('dpp_product_categories')->nullOnDelete();
            $table->foreignId('subcategory_id')->nullable()->constrained('dpp_product_subcategories')->nullOnDelete();
            $table->string('name');
            $table->string('sku')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 5. Suppliers (yarn factory, accessories factory, chemical supplier, etc.)
        Schema::create('dpp_suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('type')->comment('yarn, accessories, chemical, finishing, trimming');
            $table->string('name');
            $table->string('factory_location')->nullable();
            $table->string('origin_country')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('website')->nullable();
            $table->string('certificate_file')->nullable();
            $table->string('certificate_name')->nullable();
            $table->timestamps();
        });

        // 6. Main Passport table
        Schema::create('dpp_passports', function (Blueprint $table) {
            $table->id();
            $table->string('passport_uid')->unique();
            $table->foreignId('buyer_id')->nullable()->constrained('dpp_buyers')->nullOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('dpp_products')->nullOnDelete();
            $table->decimal('carbon_footprint', 10, 2)->default(0.00);
            $table->decimal('water_footprint', 10, 2)->default(0.00);
            $table->text('recycling_instructions')->nullable();
            $table->string('eu_representative')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        // 7. Materials / Components (yarn, buttons, labels, zippers, chemicals)
        Schema::create('dpp_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('passport_id')->constrained('dpp_passports')->cascadeOnDelete();
            $table->foreignId('supplier_id')->nullable()->constrained('dpp_suppliers')->nullOnDelete();
            $table->string('material_type')->comment('yarn, button, label, zipper, thread, interlining, chemical, packaging');
            $table->string('material_name');
            $table->string('origin_country')->nullable();
            $table->string('chemical_name')->nullable()->comment('For dyeing/chemical materials');
            $table->string('chemical_origin_country')->nullable();
            $table->string('certificate_file')->nullable();
            $table->string('certificate_name')->nullable();
            $table->decimal('percentage', 5, 1)->nullable()->comment('Composition percentage if applicable');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 8. Certifications (per passport)
        Schema::create('dpp_certifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('passport_id')->constrained('dpp_passports')->cascadeOnDelete();
            $table->string('certificate_name');
            $table->string('issuing_body')->nullable();
            $table->string('certificate_file')->nullable();
            $table->date('valid_until')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dpp_certifications');
        Schema::dropIfExists('dpp_materials');
        Schema::dropIfExists('dpp_passports');
        Schema::dropIfExists('dpp_suppliers');
        Schema::dropIfExists('dpp_products');
        Schema::dropIfExists('dpp_product_subcategories');
        Schema::dropIfExists('dpp_product_categories');
        Schema::dropIfExists('dpp_buyers');
    }
};