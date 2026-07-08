<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'Pacific Denim Mills',
                'description' => 'A state-of-the-art, vertically integrated denim facility featuring automated laser washing, sustainable indigo dyeing, and a biological ETP system that recycles 100% of wastewater. Known for premium washes and durable construction.',
                'logo' => null,
                'location' => 'Chittagong EPZ, Chittagong, Bangladesh',
                'capacity' => '1.8M pcs/month',
                'certifications' => ['WRAP Gold', 'BSCI', 'GOTS', 'LEED Platinum'],
                'product_categories' => ['Denim', 'Woven'],
                'sort_order' => 1,
                'status' => 'active',
            ],
            [
                'name' => 'Apex Knitwear Ltd',
                'description' => 'Specializing in fine knit apparel, t-shirts, polo shirts, and lightweight activewear. Apex operates advanced circular knitting machines and automated sewing lines, serving major fashion retailers across Europe and North America.',
                'logo' => null,
                'location' => 'Gazipur Industrial Zone, Dhaka, Bangladesh',
                'capacity' => '3.2M pcs/month',
                'certifications' => ['OEKO-TEX Standard 100', 'BSCI', 'GOTS', 'RSC Accord'],
                'product_categories' => ['Knitwear', 'Activewear'],
                'sort_order' => 2,
                'status' => 'active',
            ],
            [
                'name' => 'Decatur Accessories & Trims',
                'description' => 'One-stop supplier for premium trims, metal buttons, heat transfer labels, elastic bands, and eco-friendly packaging materials. Decatur ensures all accessories meet strict global chemical compliance standards.',
                'logo' => null,
                'location' => 'Adamjee EPZ, Narayanganj, Bangladesh',
                'capacity' => '5.0M pcs/month',
                'certifications' => ['ISO 9001', 'OEKO-TEX', 'BSCI', 'GRS (Global Recycled Standard)'],
                'product_categories' => ['Accessories', 'Trims'],
                'sort_order' => 3,
                'status' => 'active',
            ],
            [
                'name' => 'Vanguard Intimates Ltd',
                'description' => 'Focused on high-precision intimates, swimwear, and seamless lingerie. Vanguard operates clean-room standard sewing lines, bonding technology, and utilizes premium soft fabrics to ensure luxury comfort standards.',
                'logo' => null,
                'location' => 'Dhaka EPZ, Savar, Dhaka, Bangladesh',
                'capacity' => '1.5M pcs/month',
                'certifications' => ['WRAP Platinum', 'BSCI', 'LEED Gold', 'Sedex'],
                'product_categories' => ['Intimates', 'Knitwear'],
                'sort_order' => 4,
                'status' => 'active',
            ],
            [
                'name' => 'Elysian Wovens & Shirts',
                'description' => 'A premier formal wear and casual shirt manufacturer utilizing automated CAD/CAM pattern layout and high-speed assembly. Employs advanced wrinkle-free pressing ovens and strict inline quality assurance.',
                'logo' => null,
                'location' => 'Tejgaon Industrial Area, Dhaka, Bangladesh',
                'capacity' => '2.0M pcs/month',
                'certifications' => ['WRAP Gold', 'BSCI', 'Sedex', 'ISO 14001'],
                'product_categories' => ['Woven', 'Formal Wear'],
                'sort_order' => 5,
                'status' => 'active',
            ],
            [
                'name' => 'Greenfield Smart Apparel',
                'description' => 'A certified carbon-neutral factory equipped with solar roofs, rainwater harvesting, and smart energy monitoring. Greenfield specializes in sustainable outerwear, jackets, and performance activewear.',
                'logo' => null,
                'location' => 'Narayanganj Industrial Zone, Narayanganj, Bangladesh',
                'capacity' => '2.5M pcs/month',
                'certifications' => ['LEED Platinum (Top 10)', 'WRAP Gold', 'GOTS', 'OEKO-TEX'],
                'product_categories' => ['Activewear', 'Outerwear'],
                'sort_order' => 6,
                'status' => 'active',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::updateOrCreate(
                ['name' => $supplier['name']],
                $supplier
            );
        }
    }
}
