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
            ['group' => 'sustainability_pillar', 'key' => 'pillar_water', 'title' => 'Water Management', 'subtitle' => 'Zero Liquid Discharge', 'icon' => 'fa-droplet', 'content' => 'Advanced biological ETP treating 100% of industrial wastewater with membrane bioreactors and reverse osmosis, achieving zero liquid discharge and 85% water recycling at our Narayanganj EPZ factory.', 'sort_order' => 0],
            ['group' => 'sustainability_pillar', 'key' => 'pillar_energy', 'title' => 'Renewable Energy', 'subtitle' => '2.2MW Solar Capacity', 'icon' => 'fa-solar-panel', 'content' => '2.2MW rooftop solar arrays generating clean electricity, reducing 3,200 tonnes of CO2 emissions annually while powering 40% of our factory operations.', 'sort_order' => 1],
            ['group' => 'sustainability_pillar', 'key' => 'pillar_waste', 'title' => 'Waste Reduction', 'subtitle' => 'Zero Landfill Waste', 'icon' => 'fa-recycle', 'content' => 'Comprehensive waste management with 100% fabric scrap recycling, paperless office systems, and partnerships ensuring zero manufacturing waste goes to landfill.', 'sort_order' => 2],
            ['group' => 'sustainability_pillar', 'key' => 'pillar_chemical', 'title' => 'Chemical Management', 'subtitle' => 'ZDHC MRSL Compliant', 'icon' => 'fa-flask', 'content' => 'ZDHC compliant chemical management system with MRSL (Manufacturing Restricted Substances List) adherence, ensuring safer chemistry throughout dyeing and finishing operations.', 'sort_order' => 3],
            ['group' => 'sustainability_pillar', 'key' => 'pillar_social', 'title' => 'Social Compliance', 'subtitle' => 'WRAP Platinum Certified', 'icon' => 'fa-users', 'content' => 'Fair wages, safe working conditions, women empowerment programs, free health clinic, and community development initiatives benefiting 4,500+ workers and their families.', 'sort_order' => 4],
            ['group' => 'sustainability_pillar', 'key' => 'pillar_green', 'title' => 'Green Building', 'subtitle' => 'LEED Platinum Certified', 'icon' => 'fa-building', 'content' => 'LEED Platinum certified factory buildings with energy-efficient HVAC, natural lighting, rainwater harvesting, and green landscaping throughout our Narayanganj EPZ campus.', 'sort_order' => 5],

            // === CERTIFICATIONS ===
            ['group' => 'certification', 'key' => 'cert_oekotex', 'title' => 'OEKO-TEX Standard 100', 'icon' => 'fa-certificate', 'content' => 'All products tested for harmful substances, safe for human use. Certified since 2005.', 'sort_order' => 0],
            ['group' => 'certification', 'key' => 'cert_gots', 'title' => 'GOTS 7.0 Certified', 'icon' => 'fa-leaf', 'content' => 'Global Organic Textile Standard for organic fibers from harvest to finished garment.', 'sort_order' => 1],
            ['group' => 'certification', 'key' => 'cert_wrap', 'title' => 'WRAP Platinum Certified', 'icon' => 'fa-shield-halved', 'content' => 'Worldwide Responsible Accredited Production — highest level for ethical manufacturing.', 'sort_order' => 2],
            ['group' => 'certification', 'key' => 'cert_leed', 'title' => 'LEED Platinum Green Building', 'icon' => 'fa-building', 'content' => 'Energy-efficient factory design with solar power, rainwater harvesting, and zero discharge.', 'sort_order' => 3],

            // === OFFICE LOCATIONS ===
            ['group' => 'office_location', 'key' => 'office_head_bd', 'title' => 'Head Office — Dhaka, Bangladesh', 'icon' => 'fa-building', 'content' => "TexEurop Garments Ltd.\nPlot 22-25, Adamjee Export Processing Zone\nSiddhirganj, Narayanganj-1431, Dhaka, Bangladesh\nPhone: +880 2 7691234\nEmail: info@texeurop.com", 'sort_order' => 0],
            ['group' => 'office_location', 'key' => 'office_usa', 'title' => 'USA Liaison Office', 'icon' => 'fa-earth-americas', 'content' => "TexEurop USA LLC\n350 Fifth Avenue, Suite 2300\nNew York, NY 10118, USA\nPhone: +1 (212) 555-0198\nEmail: usa@texeurop.com", 'sort_order' => 1],
            ['group' => 'office_location', 'key' => 'office_europe', 'title' => 'Europe Sourcing Office', 'icon' => 'fa-earth-europe', 'content' => "TexEurop Europe GmbH\nFriedrichstraße 68\n10117 Berlin, Germany\nPhone: +49 30 2095 7800\nEmail: europe@texeurop.com", 'sort_order' => 2],
        ];

        foreach ($blocks as $block) {
            ContentBlock::updateOrCreate(
                ['key' => $block['key']],
                $block
            );
        }
    }
}
