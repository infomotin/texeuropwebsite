<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DppBuyer;
use App\Models\DppProductCategory;
use App\Models\DppProductSubcategory;
use App\Models\DppProduct;
use App\Models\DppSupplier;
use App\Models\DppPassport;
use App\Models\DppMaterial;
use App\Models\DppCertification;

class DppSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Buyers
        $buyers = [
            ['name' => 'H&M', 'company' => 'Hennes & Mauritz AB', 'email' => 'supplychain@hm.com', 'country' => 'Sweden'],
            ['name' => 'Inditex', 'company' => 'Inditex SA', 'email' => 'procurement@inditex.com', 'country' => 'Spain'],
            ['name' => 'Gap Inc.', 'company' => 'Gap Inc.', 'email' => 'sourcing@gap.com', 'country' => 'USA'],
            ['name' => 'Uniqlo', 'company' => 'Fast Retailing Co., Ltd.', 'email' => 'global@fastretailing.com', 'country' => 'Japan'],
        ];
        foreach ($buyers as $b) {
            DppBuyer::create($b);
        }

        // 2. Create Categories
        $categories = [
            ['name' => 'Knitwear', 'slug' => 'knitwear'],
            ['name' => 'Denim', 'slug' => 'denim'],
            ['name' => 'Activewear', 'slug' => 'activewear'],
            ['name' => 'Outerwear', 'slug' => 'outerwear'],
        ];
        foreach ($categories as $cat) {
            DppProductCategory::create($cat);
        }

        // 3. Create Subcategories
        $subcategories = [
            ['category_id' => 1, 'name' => 'Polo Shirts', 'slug' => 'polo-shirts'],
            ['category_id' => 1, 'name' => 'T-Shirts', 'slug' => 't-shirts'],
            ['category_id' => 1, 'name' => 'Sweatshirts', 'slug' => 'sweatshirts'],
            ['category_id' => 2, 'name' => 'Jeans', 'slug' => 'jeans'],
            ['category_id' => 2, 'name' => 'Jackets', 'slug' => 'denim-jackets'],
            ['category_id' => 3, 'name' => 'Sports T-Shirts', 'slug' => 'sports-tshirts'],
            ['category_id' => 3, 'name' => 'Leggings', 'slug' => 'leggings'],
            ['category_id' => 4, 'name' => 'Windbreakers', 'slug' => 'windbreakers'],
            ['category_id' => 4, 'name' => 'Puffer Jackets', 'slug' => 'puffer-jackets'],
        ];
        foreach ($subcategories as $sub) {
            DppProductSubcategory::create($sub);
        }

        // 4. Create Suppliers (Bangladesh garment factory ecosystem)
        $suppliers = [
            ['type' => 'yarn', 'name' => 'Bangladesh Yarn Mills Ltd.', 'factory_location' => 'Gazipur, Dhaka', 'origin_country' => 'Bangladesh', 'contact_person' => 'Mr. Rahman', 'contact_email' => 'info@byml.com.bd', 'website' => 'https://www.byml.com.bd'],
            ['type' => 'yarn', 'name' => 'Kohinoor Spinning Mills', 'factory_location' => 'Narayanganj, Dhaka', 'origin_country' => 'Bangladesh', 'contact_person' => 'Ms. Akter', 'contact_email' => 'sales@kohinoor.com', 'website' => 'https://www.kohinoor.com.bd'],
            ['type' => 'chemical', 'name' => 'DyeTech Chemicals', 'factory_location' => 'Chittagong', 'origin_country' => 'Germany', 'contact_person' => 'Dr. Schmidt', 'contact_email' => 'info@dyetech.de', 'website' => 'https://www.dyetech.de'],
            ['type' => 'accessories', 'name' => 'Button & Zipper Co.', 'factory_location' => 'Savar, Dhaka', 'origin_country' => 'Bangladesh', 'contact_person' => 'Mr. Hasan', 'contact_email' => 'info@btnzip.com', 'website' => 'https://www.btnzip.com'],
            ['type' => 'finishing', 'name' => 'TexFinishing Ltd.', 'factory_location' => 'Gazipur, Dhaka', 'origin_country' => 'Bangladesh', 'contact_person' => 'Eng. Karim', 'contact_email' => 'info@texfinishing.com', 'website' => 'https://www.texfinishing.com'],
            ['type' => 'trimming', 'name' => 'LabelCraft BD', 'factory_location' => 'Dhaka', 'origin_country' => 'Bangladesh', 'contact_person' => 'Ms. Nasrin', 'contact_email' => 'info@labelcraft.com', 'website' => 'https://www.labelcraft.com.bd'],
        ];
        foreach ($suppliers as $sup) {
            DppSupplier::create($sup);
        }

        // 5. Create Products
        $products = [
            ['category_id' => 1, 'subcategory_id' => 1, 'name' => 'GOTS Organic Cotton Polo Shirt', 'sku' => 'TE-KW-POLO-001', 'order_no' => 'ORD-2026-1001', 'style' => 'Polo Classic V2', 'description' => 'Premium organic cotton polo shirt with GOTS certification'],
            ['category_id' => 2, 'subcategory_id' => 4, 'name' => 'Stretch Denim Jeans', 'sku' => 'TE-DN-JEAN-001', 'order_no' => 'ORD-2026-1002', 'style' => 'Denim Slim Fit', 'description' => 'Classic fit stretch denim jeans with recycled cotton'],
            ['category_id' => 3, 'subcategory_id' => 6, 'name' => 'Recycled Polyester Sports Tee', 'sku' => 'TE-AW-TEE-001', 'order_no' => 'ORD-2026-1003', 'style' => 'Sport Active Pro', 'description' => 'High-performance sports t-shirt made from recycled polyester'],
            ['category_id' => 4, 'subcategory_id' => 8, 'name' => 'Windbreaker Jacket', 'sku' => 'TE-OW-WIND-001', 'order_no' => 'ORD-2026-1004', 'style' => 'Wind Pro Light', 'description' => 'Lightweight windbreaker with water-resistant coating'],
        ];
        foreach ($products as $prod) {
            DppProduct::create($prod);
        }

        // 6. Create Passports with Materials and Certifications
        $passport1 = DppPassport::create([
            'passport_uid' => 'DPP-TX-' . strtoupper(bin2hex(random_bytes(4))),
            'buyer_id' => 1,
            'product_id' => 1,
            'carbon_footprint' => 3.2,
            'water_footprint' => 120.5,
            'recycling_instructions' => '100% recyclable. Remove buttons before recycling. Can be donated for reuse.',
            'eu_representative' => 'TexEurop GmbH, Berlin, Germany',
            'status' => 'active',
        ]);

        // Materials for passport 1
        DppMaterial::create(['passport_id' => $passport1->id, 'supplier_id' => 1, 'material_type' => 'yarn', 'material_name' => 'GOTS Certified Organic Cotton Yarn', 'origin_country' => 'Bangladesh', 'percentage' => 100.0, 'certificate_name' => 'GOTS Certificate', 'notes' => '100% organic combed cotton']);
        DppMaterial::create(['passport_id' => $passport1->id, 'supplier_id' => 4, 'material_type' => 'button', 'material_name' => 'Mother of Pearl Buttons', 'origin_country' => 'Japan', 'percentage' => null, 'certificate_name' => 'ISO 9001', 'notes' => '3 buttons per shirt']);
        DppMaterial::create(['passport_id' => $passport1->id, 'supplier_id' => 6, 'material_type' => 'label', 'material_name' => 'Woven Main Label + Size Label', 'origin_country' => 'Bangladesh', 'percentage' => null, 'notes' => 'Satin woven labels']);

        // Certifications for passport 1
        DppCertification::create(['passport_id' => $passport1->id, 'certificate_name' => 'GOTS (Global Organic Textile Standard)', 'issuing_body' => 'Control Union Certifications', 'valid_until' => '2026-12-31']);
        DppCertification::create(['passport_id' => $passport1->id, 'certificate_name' => 'OEKO-TEX Standard 100', 'issuing_body' => 'OEKO-TEX Institute', 'valid_until' => '2025-06-30']);

        // Passport 2 - Denim Jeans
        $passport2 = DppPassport::create([
            'passport_uid' => 'DPP-TX-' . strtoupper(bin2hex(random_bytes(4))),
            'buyer_id' => 2,
            'product_id' => 2,
            'carbon_footprint' => 5.8,
            'water_footprint' => 210.3,
            'recycling_instructions' => 'Donate for reuse or recycle as cotton insulation. Metal zipper can be recycled separately.',
            'eu_representative' => 'TexEurop GmbH, Berlin, Germany',
            'status' => 'active',
        ]);

        DppMaterial::create(['passport_id' => $passport2->id, 'supplier_id' => 1, 'material_type' => 'yarn', 'material_name' => 'Recycled Cotton Yarn (30%) + Organic Cotton (70%)', 'origin_country' => 'Bangladesh', 'percentage' => 100.0, 'certificate_name' => 'GRS Certificate', 'notes' => 'Blended yarn']);
        DppMaterial::create(['passport_id' => $passport2->id, 'supplier_id' => 3, 'material_type' => 'chemical', 'material_name' => 'Eco-Friendly Indigo Dye', 'origin_country' => 'Germany', 'chemical_name' => 'Indigo Carmine', 'chemical_origin_country' => 'Germany', 'percentage' => null, 'certificate_name' => 'ZDHC MRSL Compliant', 'notes' => 'Low water consumption dyeing process']);
        DppMaterial::create(['passport_id' => $passport2->id, 'supplier_id' => 4, 'material_type' => 'zipper', 'material_name' => 'YKK Brass Zipper', 'origin_country' => 'Japan', 'percentage' => null, 'notes' => 'YKK #5 brass zipper']);
        DppMaterial::create(['passport_id' => $passport2->id, 'supplier_id' => 6, 'material_type' => 'label', 'material_name' => 'Leather Patch + Woven Labels', 'origin_country' => 'Bangladesh', 'percentage' => null, 'notes' => 'Synthetic leather patch']);

        DppCertification::create(['passport_id' => $passport2->id, 'certificate_name' => 'GRS (Global Recycled Standard)', 'issuing_body' => 'Ecocert', 'valid_until' => '2026-08-15']);
        DppCertification::create(['passport_id' => $passport2->id, 'certificate_name' => 'OEKO-TEX Standard 100', 'issuing_body' => 'OEKO-TEX Institute', 'valid_until' => '2025-09-20']);

        // Passport 3 - Activewear
        $passport3 = DppPassport::create([
            'passport_uid' => 'DPP-TX-' . strtoupper(bin2hex(random_bytes(4))),
            'buyer_id' => 3,
            'product_id' => 3,
            'carbon_footprint' => 2.1,
            'water_footprint' => 45.2,
            'recycling_instructions' => '100% recyclable polyester. Can be returned to store for recycling program.',
            'eu_representative' => 'TexEurop GmbH, Berlin, Germany',
            'status' => 'active',
        ]);

        DppMaterial::create(['passport_id' => $passport3->id, 'supplier_id' => 1, 'material_type' => 'yarn', 'material_name' => 'RPET Recycled Polyester Yarn', 'origin_country' => 'Taiwan', 'percentage' => 100.0, 'certificate_name' => 'GRS Certificate', 'notes' => 'Made from recycled plastic bottles']);
        DppMaterial::create(['passport_id' => $passport3->id, 'supplier_id' => 5, 'material_type' => 'chemical', 'material_name' => 'Moisture Wicking Finish', 'origin_country' => 'Switzerland', 'chemical_name' => 'Polyurethane Coating', 'chemical_origin_country' => 'Switzerland', 'percentage' => null, 'certificate_name' => 'Bluesign Approved', 'notes' => 'PFAS-free treatment']);

        DppCertification::create(['passport_id' => $passport3->id, 'certificate_name' => 'GRS (Global Recycled Standard)', 'issuing_body' => 'Ecocert', 'valid_until' => '2026-05-10']);
        DppCertification::create(['passport_id' => $passport3->id, 'certificate_name' => 'Bluesign', 'issuing_body' => 'Bluesign Technologies', 'valid_until' => '2025-11-30']);

        // Passport 4 - Outerwear
        $passport4 = DppPassport::create([
            'passport_uid' => 'DPP-TX-' . strtoupper(bin2hex(random_bytes(4))),
            'buyer_id' => 4,
            'product_id' => 4,
            'carbon_footprint' => 4.5,
            'water_footprint' => 85.7,
            'recycling_instructions' => 'Recycle with specialized textile recyclers. Remove insulation separately.',
            'eu_representative' => 'TexEurop GmbH, Berlin, Germany',
            'status' => 'active',
        ]);

        DppMaterial::create(['passport_id' => $passport4->id, 'supplier_id' => 1, 'material_type' => 'yarn', 'material_name' => 'Nylon Ripstop Yarn', 'origin_country' => 'South Korea', 'percentage' => 100.0, 'notes' => '420D nylon ripstop']);
        DppMaterial::create(['passport_id' => $passport4->id, 'supplier_id' => 5, 'material_type' => 'chemical', 'material_name' => 'DWR Water Repellent Finish', 'origin_country' => 'Switzerland', 'chemical_name' => 'Fluorocarbon-free DWR', 'chemical_origin_country' => 'Switzerland', 'percentage' => null, 'certificate_name' => 'REACH Compliant', 'notes' => 'PFC-free']);
        DppMaterial::create(['passport_id' => $passport4->id, 'supplier_id' => 4, 'material_type' => 'zipper', 'material_name' => 'YKK Waterproof Zipper', 'origin_country' => 'Japan', 'percentage' => null, 'notes' => 'AquaGuard zipper']);

        DppCertification::create(['passport_id' => $passport4->id, 'certificate_name' => 'REACH Compliance', 'issuing_body' => 'European Chemicals Agency', 'valid_until' => '2026-01-01']);
    }
}