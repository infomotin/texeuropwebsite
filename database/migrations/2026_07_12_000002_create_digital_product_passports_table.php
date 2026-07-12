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
        Schema::create('digital_product_passports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->string('passport_uid')->unique();
            $table->json('material_composition')->nullable(); // [{"fiber":"Cotton","pct":80}]
            $table->json('production_steps')->nullable(); // [{"step":"Spinning","facility":"TexSpinnings","location":"Dhaka"}]
            $table->decimal('carbon_footprint', 8, 2)->default(0.00); // kg CO2e
            $table->decimal('water_footprint', 8, 2)->default(0.00); // Liters
            $table->text('recycling_instructions')->nullable();
            $table->string('eu_representative')->nullable();
            $table->json('certifications')->nullable(); // ["GOTS", "Oeko-Tex Standard 100"]
            $table->string('status')->default('active'); // active, draft
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('digital_product_passports');
    }
};
