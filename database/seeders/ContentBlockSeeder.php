<?php

namespace Database\Seeders;

use App\Models\ContentBlock;
use Illuminate\Database\Seeder;

class ContentBlockSeeder extends Seeder
{
    public function run(): void
    {
        $blocks = [
            // === SUSTAINABILITY PILLARS ===
            ['group' => 'sustainability_pillar', 'key' => 'pillar_water', 'title' => 'Water Management', 'subtitle' => 'Zero Liquid Discharge', 'icon' => 'fa-droplet', 'content' => 'Biological ETP treating 100% of industrial wastewater with advanced membrane technology, achieving zero liquid discharge and 85% water recycling.', 'sort_order' => 0],
            ['group' => 'sustainability_pillar', 'key' => 'pillar_energy', 'title' => 'Renewable Energy', 'subtitle' => '1.5MW Solar Capacity', 'icon' => 'fa-solar-panel', 'content' => '1.5MW rooftop solar arrays generating clean electricity, reducing 2,800 tonnes of CO2 emissions annually while powering 40% of our operations.', 'sort_order' => 1],
            ['group' => 'sustainability_pillar', 'key' => 'pillar_waste', 'title' => 'Waste Reduction', 'subtitle' => 'Zero Landfill Waste', 'icon' => 'fa-recycle', 'content' => 'Comprehensive waste management with fabric recycling, paperless operations, and partnerships ensuring zero waste goes to landfill from our facilities.', 'sort_order' => 2],
            ['group' => 'sustainability_pillar', 'key' => 'pillar_chemical', 'title' => 'Chemical Management', 'subtitle' => 'ZDHC Compliant', 'icon' => 'fa-flask', 'content' => 'ZDHC compliant chemical management system with MRSL adherence, ensuring safer chemistry throughout our dyeing and finishing operations.', 'sort_order' => 3],
            ['group' => 'sustainability_pillar', 'key' => 'pillar_social', 'title' => 'Social Compliance', 'subtitle' => 'WRAP & BSCI Certified', 'icon' => 'fa-users', 'content' => 'Fair wages, safe working conditions, women empowerment programs, and community health initiatives benefiting 2,500+ workers and their families.', 'sort_order' => 4],
            ['group' => 'sustainability_pillar', 'key' => 'pillar_green', 'title' => 'Green Building', 'subtitle' => 'LEED Certified', 'icon' => 'fa-building', 'content' => 'LEED certified factory buildings with energy-efficient HVAC, natural lighting, rainwater harvesting, and green landscaping throughout our campus.', 'sort_order' => 5],

            // === CERTIFICATIONS ===
            ['group' => 'certification', 'key' => 'cert_oekotex', 'title' => 'OEKO-TEX Standard 100', 'icon' => 'fa-certificate', 'content' => 'Products tested for harmful substances, safe for human use.', 'sort_order' => 0],
            ['group' => 'certification', 'key' => 'cert_gots', 'title' => 'GOTS Certified', 'icon' => 'fa-leaf', 'content' => 'Global Organic Textile Standard for organic fibers and eco-processing.', 'sort_order' => 1],
            ['group' => 'certification', 'key' => 'cert_wrap', 'title' => 'WRAP Certified', 'icon' => 'fa-shield-halved', 'content' => 'Worldwide Responsible Accredited Production for ethical manufacturing.', 'sort_order' => 2],
            ['group' => 'certification', 'key' => 'cert_leed', 'title' => 'LEED Green Building', 'icon' => 'fa-building', 'content' => 'Energy-efficient factory design with sustainable building practices.', 'sort_order' => 3],

            // === OFFICE LOCATIONS ===
            ['group' => 'office_location', 'key' => 'office_bangladesh', 'title' => 'Head Office - Bangladesh', 'icon' => 'fa-building', 'content' => "Plot 12, Sector 3, Uttara\nDhaka-1230, Bangladesh\nPhone: +880 2 8932456", 'sort_order' => 0],
            ['group' => 'office_location', 'key' => 'office_usa', 'title' => 'USA Representative', 'icon' => 'fa-earth-americas', 'content' => "New York Office, 5th Avenue\nManhattan\nPhone: +1 (212) 555-0123", 'sort_order' => 1],
            ['group' => 'office_location', 'key' => 'office_europe', 'title' => 'Europe Representative', 'icon' => 'fa-earth-europe', 'content' => "London Office, Oxford Street\nUK\nPhone: +44 20 7946 0958", 'sort_order' => 2],
        ];

        foreach ($blocks as $block) {
            ContentBlock::updateOrCreate(
                ['key' => $block['key']],
                $block
            );
        }
    }
}
