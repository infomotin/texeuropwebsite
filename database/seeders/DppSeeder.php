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
        // 1. Buyers — Global fashion brands sourcing from Bangladesh
        $buyers = [
            ['name' => 'H&M Group', 'company' => 'Hennes & Mauritz AB', 'email' => 'supplier门户@hm.com', 'country' => 'Sweden'],
            ['name' => 'Primark', 'company' => 'Primark Stores Ltd.', 'email' => 'ethical.trading@primark.com', 'country' => 'Ireland'],
            ['name' => 'C&A', 'company' => 'C&A AG', 'email' => 'sourcing@candagroup.com', 'country' => 'Germany'],
            ['name' => 'Decathlon', 'company' => 'Decathlon SA', 'email' => 'production@decathlon.com', 'country' => 'France'],
        ];
        foreach ($buyers as $b) {
            DppBuyer::create($b);
        }

        // 2. Categories — Typical Bangladesh RMG export product lines
        $categories = [
            ['name' => 'Knitwear', 'slug' => 'knitwear'],
            ['name' => 'Woven', 'slug' => 'woven'],
            ['name' => 'Denim', 'slug' => 'denim'],
            ['name' => 'Sweater & Knit', 'slug' => 'sweater-knit'],
        ];
        foreach ($categories as $cat) {
            DppProductCategory::create($cat);
        }

        // 3. Subcategories
        $subcategories = [
            ['category_id' => 1, 'name' => 'Polo Shirts', 'slug' => 'polo-shirts'],
            ['category_id' => 1, 'name' => 'Round Neck T-Shirts', 'slug' => 'round-neck-tshirts'],
            ['category_id' => 1, 'name' => 'Tank Tops', 'slug' => 'tank-tops'],
            ['category_id' => 2, 'name' => 'Chino Pants', 'slug' => 'chino-pants'],
            ['category_id' => 2, 'name' => 'Casual Shirts', 'slug' => 'casual-shirts'],
            ['category_id' => 3, 'name' => 'Slim Fit Jeans', 'slug' => 'slim-fit-jeans'],
            ['category_id' => 3, 'name' => 'Relaxed Fit Jeans', 'slug' => 'relaxed-fit-jeans'],
            ['category_id' => 4, 'name' => 'Crew Neck Sweaters', 'slug' => 'crew-neck-sweaters'],
            ['category_id' => 4, 'name' => 'Cardigans', 'slug' => 'cardigans'],
        ];
        foreach ($subcategories as $sub) {
            DppProductSubcategory::create($sub);
        }

        // 4. Suppliers — Real Bangladeshi RMG supply chain companies
        $suppliers = [
            ['type' => 'yarn', 'name' => 'Noman Spinning Mills Ltd.', 'factory_location' => 'Gazipur', 'origin_country' => 'Bangladesh', 'contact_person' => 'Md. Abdul Karim', 'contact_email' => 'info@nomanspinning.com', 'website' => 'https://www.nomanspinning.com'],
            ['type' => 'yarn', 'name' => 'Envoy Textiles Ltd.', 'factory_location' => 'Dhaka', 'origin_country' => 'Bangladesh', 'contact_person' => 'Tapan Chowdhury', 'contact_email' => 'info@envoytex.com', 'website' => 'https://www.envoytex.com'],
            ['type' => 'chemical', 'name' => 'Sisecam Dyestuff Bangladesh', 'factory_location' => 'Chattogram', 'origin_country' => 'Bangladesh', 'contact_person' => 'Mehedi Hasan', 'contact_email' => 'info@sisecam-dyes.com', 'website' => 'https://www.sisecam.com'],
            ['type' => 'chemical', 'name' => 'Archroma Bangladesh', 'factory_location' => 'Dhaka', 'origin_country' => 'Switzerland', 'contact_person' => 'Dr. A.K.M. Rafiqul Islam', 'contact_email' => 'contact@archroma.com', 'website' => 'https://www.archroma.com'],
            ['type' => 'accessories', 'name' => 'YKK Bangladesh Ltd.', 'factory_location' => 'Gazipur', 'origin_country' => 'Bangladesh', 'contact_person' => 'Kenji Sato', 'contact_email' => 'info@ykkbd.com', 'website' => 'https://www.ykk.com'],
            ['type' => 'accessories', 'name' => 'Fonzi Buttons Ltd.', 'factory_location' => 'Narayanganj', 'origin_country' => 'Bangladesh', 'contact_person' => 'Md. Rafiqul Islam', 'contact_email' => 'info@fonzibuttons.com', 'website' => ''],
            ['type' => 'trimming', 'name' => 'Nice Labels Bangladesh', 'factory_location' => 'Dhaka', 'origin_country' => 'Bangladesh', 'contact_person' => 'Farhana Rahman', 'contact_email' => 'info@nicelabels.com.bd', 'website' => ''],
            ['type' => 'finishing', 'name' => 'TexGlobal Fashions Ltd.', 'factory_location' => 'Comilla', 'origin_country' => 'Bangladesh', 'contact_person' => 'Eng. Shakil Ahmed', 'contact_email' => 'info@texglobal.com.bd', 'website' => ''],
        ];
        foreach ($suppliers as $sup) {
            DppSupplier::create($sup);
        }

        // 5. Products — Realistic Bangladeshi RMG export items
        $products = [
            [
                'category_id' => 1, 'subcategory_id' => 1,
                'name' => 'GOTS Organic Piqué Polo Shirt',
                'sku' => 'TX-KN-POLO-2601',
                'order_no' => 'HM-BD-47892',
                'style' => 'Slim Fit 2-Button Polo',
                'description' => '220 GSM organic cotton piqué knit polo shirt. Designed for H&M Conscious Collection. Manufactured at TexEurop Green Factory, Gazipur, Bangladesh.',
            ],
            [
                'category_id' => 3, 'subcategory_id' => 6,
                'name' => 'Recycled Denim Slim Jeans',
                'sku' => 'TX-DN-JEAN-2602',
                'order_no' => 'PR-BD-88341',
                'style' => 'Tapered Leg 5-Pocket',
                'description' => '12 oz stretch denim with 30% recycled cotton content. Enzyme washed, produced using ZDHC-compliant indigo dyeing at TexEurop Denim Unit, Chattogram.',
            ],
            [
                'category_id' => 2, 'subcategory_id' => 4,
                'name' => 'Stretch Twill Chino Trouser',
                'sku' => 'TX-WV-CHNO-2603',
                'order_no' => 'CA-BD-55120',
                'style' => 'Regular Fit Flat Front',
                'description' => '260 GSM cotton/elastane twill chino with mechanical stretch. Pre-shrunk finishing, produced at TexEurop Woven Unit, Narayanganj.',
            ],
            [
                'category_id' => 4, 'subcategory_id' => 8,
                'name' => 'Merino Wool Blend Crew Sweater',
                'sku' => 'TX-KN-SWTR-2604',
                'order_no' => 'DEC-BD-33780',
                'style' => 'Regular Fit Ribbed Hem',
                'description' => '70% Merino wool / 30% acrylic blend knit sweater. Fully fashioned, linked toe and heel. Produced at TexEurop Knitwear Division, Dhaka.',
            ],
        ];
        foreach ($products as $prod) {
            DppProduct::create($prod);
        }

        // 6. Passports with full material + certification chain

        // --- Passport 1: GOTS Organic Polo for H&M ---
        $p1 = DppPassport::create([
            'passport_uid' => 'DPP-TX-26GOTS01',
            'buyer_id' => 1, 'product_id' => 1,
            'carbon_footprint' => 3.21,
            'water_footprint' => 127.50,
            'recycling_instructions' => '100% organic cotton — fully biodegradable. Remove metal buttons and woven labels before industrial composting. Can also be donated for second-life use through H&M Garment Collecting program.',
            'eu_representative' => 'TexEurop GmbH, Friedrichstraße 123, 10117 Berlin, Germany',
            'status' => 'active',
        ]);
        DppMaterial::create(['passport_id' => $p1->id, 'supplier_id' => 1, 'material_type' => 'yarn', 'material_name' => 'GOTS Certified Organic Combed Cotton Yarn — Ne 40/1', 'origin_country' => 'Bangladesh', 'percentage' => 92.0, 'certificate_name' => 'GOTS Organic Content Standard', 'notes' => 'Ring-spun organic cotton from Chittagong-grown cotton, combed for premium hand feel']);
        DppMaterial::create(['passport_id' => $p1->id, 'supplier_id' => 5, 'material_type' => 'button', 'material_name' => 'Corozo Nut Buttons — 2 Hole, 15mm', 'origin_country' => 'Ecuador', 'percentage' => null, 'certificate_name' => 'FSC Certified', 'notes' => 'Natural corozo (tagua) buttons, 3 per placket + 1 spare']);
        DppMaterial::create(['passport_id' => $p1->id, 'supplier_id' => 7, 'material_type' => 'label', 'material_name' => 'Woven Main Label + Care Label + Size Tab', 'origin_country' => 'Bangladesh', 'percentage' => null, 'certificate_name' => '', 'notes' => 'Recycled polyester satin labels; care label printed with eco-solvent ink']);
        DppCertification::create(['passport_id' => $p1->id, 'certificate_name' => 'OEKO-TEX Standard 100 (Class II)', 'issuing_body' => 'Hohenstein Institute', 'valid_until' => '2027-03-15']);
        DppCertification::create(['passport_id' => $p1->id, 'certificate_name' => 'GOTS — Global Organic Textile Standard v7.0', 'issuing_body' => 'Control Union Certifications', 'valid_until' => '2027-06-30']);
        DppCertification::create(['passport_id' => $p1->id, 'certificate_name' => 'BSCI — Business Social Compliance Initiative', 'issuing_body' => 'amfori', 'valid_until' => '2027-01-20']);

        // --- Passport 2: Recycled Denim Jeans for Primark ---
        $p2 = DppPassport::create([
            'passport_uid' => 'DPP-TX-26DENIM2',
            'buyer_id' => 2, 'product_id' => 2,
            'carbon_footprint' => 8.45,
            'water_footprint' => 712.00,
            'recycling_instructions' => 'Cotton-denim content is biodegradable. Metal rivets and YKK zipper can be removed for metal recycling. Return to Primark store for Worn Again recycling partnership. Recycled cotton can be reprocessed into insulation or new yarn.',
            'eu_representative' => 'TexEurop GmbH, Friedrichstraße 123, 10117 Berlin, Germany',
            'status' => 'active',
        ]);
        DppMaterial::create(['passport_id' => $p2->id, 'supplier_id' => 2, 'material_type' => 'yarn', 'material_name' => 'Recycled Cotton / Organic Cotton Blend Yarn — Ne 7/1', 'origin_country' => 'Bangladesh', 'percentage' => 78.0, 'certificate_name' => 'GRS — Global Recycled Standard', 'notes' => '30% post-consumer recycled cotton blended with 70% organic cotton; ring-spun, rope-dyed']);
        DppMaterial::create(['passport_id' => $p2->id, 'supplier_id' => 3, 'material_type' => 'chemical', 'material_name' => 'Pre-Reduced Indigo Vat Dye', 'origin_country' => 'Bangladesh', 'chemical_name' => 'Pre-indigo (Leuco Indigo)', 'chemical_origin_country' => 'Bangladesh', 'percentage' => null, 'certificate_name' => 'ZDHC MRSL v3.1 Compliant', 'notes' => 'Foam-dyeing technology reducing water usage by 70% vs. traditional rope dyeing']);
        DppMaterial::create(['passport_id' => $p2->id, 'supplier_id' => 5, 'material_type' => 'zipper', 'material_name' => 'YKK #5 Brass Metal Zipper — Antique Finish', 'origin_country' => 'Bangladesh', 'percentage' => null, 'certificate_name' => 'OEKO-TEX Standard 100', 'notes' => 'YKK Natulon recycled polyester tape, brass teeth']);
        DppMaterial::create(['passport_id' => $p2->id, 'supplier_id' => 6, 'material_type' => 'button', 'material_name' => 'Copper Rivets & Shank Buttons (5pc)', 'origin_country' => 'Bangladesh', 'percentage' => null, 'certificate_name' => 'REACH Compliant', 'notes' => 'Copper alloy rivets, lead-free finish']);
        DppCertification::create(['passport_id' => $p2->id, 'certificate_name' => 'GRS — Global Recycled Standard v4.0', 'issuing_body' => 'Control Union Certifications', 'valid_until' => '2027-02-28']);
        DppCertification::create(['passport_id' => $p2->id, 'certificate_name' => 'OEKO-TEX Standard 100 (Class I)', 'issuing_body' => 'Hohenstein Institute', 'valid_until' => '2027-05-10']);
        DppCertification::create(['passport_id' => $p2->id, 'certificate_name' => 'ZDHC — Zero Discharge of Hazardous Chemicals', 'issuing_body' => 'ZDHC Foundation', 'valid_until' => '2027-12-31']);
        DppCertification::create(['passport_id' => $p2->id, 'certificate_name' => 'WRAP — Worldwide Responsible Accredited Production', 'issuing_body' => 'WRAP', 'valid_until' => '2027-04-18']);

        // --- Passport 3: Chino Pants for C&A ---
        $p3 = DppPassport::create([
            'passport_uid' => 'DPP-TX-26WOVEN3',
            'buyer_id' => 3, 'product_id' => 3,
            'carbon_footprint' => 5.18,
            'water_footprint' => 245.00,
            'recycling_instructions' => 'Cotton/elastane blend — suitable for mechanical recycling. Remove metal zip and buttons first. Can be donated for resale or downcycled into cleaning rags and insulation material.',
            'eu_representative' => 'TexEurop GmbH, Friedrichstraße 123, 10117 Berlin, Germany',
            'status' => 'active',
        ]);
        DppMaterial::create(['passport_id' => $p3->id, 'supplier_id' => 2, 'material_type' => 'yarn', 'material_name' => 'Carded Cotton/Spandex Core-Spun Yarn — Ne 20/1', 'origin_country' => 'Bangladesh', 'percentage' => 96.0, 'certificate_name' => 'OEKO-TEX Standard 100', 'notes' => '98% cotton / 2% Lycra® elastane core-spun yarn']);
        DppMaterial::create(['passport_id' => $p3->id, 'supplier_id' => 4, 'material_type' => 'chemical', 'material_name' => 'Formaldehyde-Free Easy-Care Finish', 'origin_country' => 'Switzerland', 'chemical_name' => 'DMDHEU (Dimethylol Dihydroxyethylene Urea)', 'chemical_origin_country' => 'Switzerland', 'percentage' => null, 'certificate_name' => 'Bluesign® Approved', 'notes' => 'Non-formaldehyde resin finish for wrinkle resistance']);
        DppMaterial::create(['passport_id' => $p3->id, 'supplier_id' => 5, 'material_type' => 'zipper', 'material_name' => 'YKK #3 Coil Zipper — Hidden Fly', 'origin_country' => 'Bangladesh', 'percentage' => null, 'certificate_name' => 'OEKO-TEX Standard 100', 'notes' => 'Recycled polyester tape, invisible coil construction']);
        DppCertification::create(['passport_id' => $p3->id, 'certificate_name' => 'OEKO-TEX Standard 100 (Class II)', 'issuing_body' => 'Hohenstein Institute', 'valid_until' => '2027-07-22']);
        DppCertification::create(['passport_id' => $p3->id, 'certificate_name' => 'SEDEX — Supplier Ethical Data Exchange', 'issuing_body' => 'SEDEX / SMETA Audit', 'valid_until' => '2027-03-30']);
        DppCertification::create(['passport_id' => $p3->id, 'certificate_name' => 'ISO 9001:2015 Quality Management', 'issuing_body' => 'Bureau Veritas', 'valid_until' => '2027-11-15']);

        // --- Passport 4: Sweater for Decathlon ---
        $p4 = DppPassport::create([
            'passport_uid' => 'DPP-TX-26KNIT4',
            'buyer_id' => 4, 'product_id' => 4,
            'carbon_footprint' => 6.72,
            'water_footprint' => 189.30,
            'recycling_instructions' => 'Merino/acrylic blend — can be mechanically recycled. Return to Decathlon store take-back program. Fibers can be reprocessed into Sporteq recycled yarn line. Do not dispose in general waste.',
            'eu_representative' => 'TexEurop GmbH, Friedrichstraße 123, 10117 Berlin, Germany',
            'status' => 'active',
        ]);
        DppMaterial::create(['passport_id' => $p4->id, 'supplier_id' => 1, 'material_type' => 'yarn', 'material_name' => 'Merino Wool / Acrylic Vard — 7GG Gauge', 'origin_country' => 'Bangladesh', 'percentage' => 70.0, 'certificate_name' => 'RWS — Responsible Wool Standard', 'notes' => '70% mulesing-free Australian Merino / 30% recycled acrylic; 2-ply worsted']);
        DppMaterial::create(['passport_id' => $p4->id, 'supplier_id' => 1, 'material_type' => 'yarn', 'material_name' => 'Recycled Acrylic Vard — 7GG Gauge', 'origin_country' => 'Bangladesh', 'percentage' => 30.0, 'certificate_name' => 'GRS — Global Recycled Standard', 'notes' => 'Post-consumer recycled acrylic from PET bottle stream']);
        DppMaterial::create(['passport_id' => $p4->id, 'supplier_id' => 7, 'material_type' => 'label', 'material_name' => 'Heat-Transfer Care Label + Woven Brand Label', 'origin_country' => 'Bangladesh', 'percentage' => null, 'certificate_name' => '', 'notes' => 'Decathlon branded; care label heat-sealed to avoid skin irritation']);
        DppCertification::create(['passport_id' => $p4->id, 'certificate_name' => 'OEKO-TEX Standard 100 (Class II)', 'issuing_body' => 'Hohenstein Institute', 'valid_until' => '2027-09-12']);
        DppCertification::create(['passport_id' => $p4->id, 'certificate_name' => 'RWS — Responsible Wool Standard', 'issuing_body' => 'Textile Exchange / Control Union', 'valid_until' => '2027-08-01']);
        DppCertification::create(['passport_id' => $p4->id, 'certificate_name' => 'GRS — Global Recycled Standard v4.0', 'issuing_body' => 'Control Union Certifications', 'valid_until' => '2027-05-20']);
        DppCertification::create(['passport_id' => $p4->id, 'certificate_name' => 'WRAP — Worldwide Responsible Accredited Production', 'issuing_body' => 'WRAP', 'valid_until' => '2027-10-30']);
    }
}
