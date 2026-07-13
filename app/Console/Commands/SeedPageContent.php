<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ContentBlock;

class SeedPageContent extends Command
{
    protected $signature = 'content:seed';
    protected $description = 'Seed all default page content blocks';

    public function handle()
    {
        $blocks = $this->getDefaultBlocks();
        $created = 0;
        $updated = 0;

        foreach ($blocks as $block) {
            $existing = ContentBlock::where('key', $block['key'])->first();
            if ($existing) {
                $existing->update($block);
                $updated++;
            } else {
                ContentBlock::create($block);
                $created++;
            }
        }

        $this->info("Content seeded: {$created} created, {$updated} updated.");
        return 0;
    }

    private function getDefaultBlocks(): array
    {
        return [
            // ===== CERTIFICATION BANNER =====
            ['group' => 'cert_banner', 'key' => 'cert_banner_text', 'title' => 'OEKO-TEX, GOTS & WRAP Certified Garment Manufacturer', 'content' => 'Premium quality garments made in Bangladesh. <strong>Book your production capacity today!</strong> Minimum order 500 pieces.', 'subtitle' => 'OEKO-TEX,GOTS,WRAP', 'icon' => 'fa-solid fa-shield-halved', 'url' => '/certifications', 'sort_order' => 0, 'is_active' => true],

            // ===== HOMEPAGE HERO =====
            ['group' => 'home_hero', 'key' => 'hero_badge', 'title' => 'Bangladesh Garment Industry', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-industry', 'url' => '', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'home_hero', 'key' => 'hero_title', 'title' => "The World's Premier", 'content' => 'Sourcing Destination', 'subtitle' => 'for Quality Apparel', 'icon' => '', 'url' => '', 'sort_order' => 1, 'is_active' => true],
            ['group' => 'home_hero', 'key' => 'hero_desc', 'title' => "Connecting global buyers with Bangladesh's 4,500+ garment manufacturers. Verified suppliers, certified factories, and world-class production capabilities.", 'content' => '', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 2, 'is_active' => true],
            ['group' => 'home_hero', 'key' => 'hero_btn1', 'title' => 'Browse Suppliers', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-magnifying-glass', 'url' => '/supplier-directory', 'sort_order' => 3, 'is_active' => true],
            ['group' => 'home_hero', 'key' => 'hero_btn2', 'title' => 'Request Quote', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-paper-plane', 'url' => '/contact', 'sort_order' => 4, 'is_active' => true],

            // ===== HOMEPAGE STATS =====
            ['group' => 'home_stats', 'key' => 'stat_1', 'title' => '$38.7B', 'content' => 'Annual Exports', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'home_stats', 'key' => 'stat_2', 'title' => '4,500+', 'content' => 'Active Factories', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 1, 'is_active' => true],
            ['group' => 'home_stats', 'key' => 'stat_3', 'title' => '4M+', 'content' => 'Skilled Workers', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 2, 'is_active' => true],
            ['group' => 'home_stats', 'key' => 'stat_4', 'title' => '230+', 'content' => 'LEED Factories', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 3, 'is_active' => true],
            ['group' => 'home_stats', 'key' => 'stat_5', 'title' => '160+', 'content' => 'Export Destinations', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 4, 'is_active' => true],
            ['group' => 'home_stats', 'key' => 'stat_6', 'title' => '7%', 'content' => 'Global Market Share', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 5, 'is_active' => true],

            // ===== HOMEPAGE TRUST BAR =====
            ['group' => 'home_trust', 'key' => 'trust_1', 'title' => 'BSCI', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-shield-halved', 'url' => '', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'home_trust', 'key' => 'trust_2', 'title' => 'OEKO-TEX', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-leaf', 'url' => '', 'sort_order' => 1, 'is_active' => true],
            ['group' => 'home_trust', 'key' => 'trust_3', 'title' => 'SEDEX', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-certificate', 'url' => '', 'sort_order' => 2, 'is_active' => true],
            ['group' => 'home_trust', 'key' => 'trust_4', 'title' => 'WRAP', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-check-double', 'url' => '', 'sort_order' => 3, 'is_active' => true],
            ['group' => 'home_trust', 'key' => 'trust_5', 'title' => 'LEED', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-building', 'url' => '', 'sort_order' => 4, 'is_active' => true],
            ['group' => 'home_trust', 'key' => 'trust_6', 'title' => 'GOTS', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-seedling', 'url' => '', 'sort_order' => 5, 'is_active' => true],
            ['group' => 'home_trust', 'key' => 'trust_7', 'title' => 'ISO 9001', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-award', 'url' => '', 'sort_order' => 6, 'is_active' => true],

            // ===== HOMEPAGE ABOUT =====
            ['group' => 'home_about', 'key' => 'about_label', 'title' => 'About TexEurop', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-info-circle', 'url' => '', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'home_about', 'key' => 'about_title', 'title' => "Bangladesh's Gateway to Global Apparel Sourcing", 'content' => '', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 1, 'is_active' => true],
            ['group' => 'home_about', 'key' => 'about_desc1', 'title' => "TexEurop is the premier B2B platform connecting international buyers with Bangladesh's world-class garment manufacturers. We simplify the sourcing process by providing verified suppliers, transparent capacity data, and comprehensive compliance information.", 'content' => '', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 2, 'is_active' => true],
            ['group' => 'home_about', 'key' => 'about_desc2', 'title' => "Bangladesh is the world's second-largest apparel exporter, producing $38.7 billion in annual exports. With 230+ LEED-certified green factories and 4 million skilled workers, the industry combines scale, quality, and sustainability.", 'content' => '', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 3, 'is_active' => true],
            ['group' => 'home_about', 'key' => 'about_feature_1', 'title' => 'Verified Manufacturers', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-check', 'url' => '', 'sort_order' => 4, 'is_active' => true],
            ['group' => 'home_about', 'key' => 'about_feature_2', 'title' => 'Certified Factories', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-check', 'url' => '', 'sort_order' => 5, 'is_active' => true],
            ['group' => 'home_about', 'key' => 'about_feature_3', 'title' => 'Compliance Verified', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-check', 'url' => '', 'sort_order' => 6, 'is_active' => true],
            ['group' => 'home_about', 'key' => 'about_feature_4', 'title' => 'Direct Factory Contact', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-check', 'url' => '', 'sort_order' => 7, 'is_active' => true],
            ['group' => 'home_about', 'key' => 'about_badge_num', 'title' => '30+', 'content' => 'Years of Excellence', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 8, 'is_active' => true],
            ['group' => 'home_about', 'key' => 'about_btn1', 'title' => 'Industry Overview', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-industry', 'url' => '/industry', 'sort_order' => 9, 'is_active' => true],
            ['group' => 'home_about', 'key' => 'about_btn2', 'title' => 'View Suppliers', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-eye', 'url' => '/supplier-directory', 'sort_order' => 10, 'is_active' => true],

            // ===== HOMEPAGE PROCESS =====
            ['group' => 'home_process', 'key' => 'process_label', 'title' => 'Capabilities', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-gears', 'url' => '', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'home_process', 'key' => 'process_title', 'title' => 'Manufacturing Excellence', 'content' => '', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 1, 'is_active' => true],
            ['group' => 'home_process', 'key' => 'process_subtitle', 'title' => 'From raw material to finished garment — vertically integrated production.', 'content' => '', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 2, 'is_active' => true],
            ['group' => 'home_process', 'key' => 'process_1', 'title' => 'Sourcing', 'content' => 'Certified raw materials with full traceability.', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 3, 'is_active' => true],
            ['group' => 'home_process', 'key' => 'process_2', 'title' => 'Spinning & Weaving', 'content' => 'Yarn production, knitting, and weaving.', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 4, 'is_active' => true],
            ['group' => 'home_process', 'key' => 'process_3', 'title' => 'Dyeing & Finishing', 'content' => 'Color matching, treatment, and quality control.', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 5, 'is_active' => true],
            ['group' => 'home_process', 'key' => 'process_4', 'title' => 'Cut-Make-Trim', 'content' => 'Precision cutting, sewing, and packaging.', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 6, 'is_active' => true],

            // ===== HOMEPAGE WHY BANGLADESH =====
            ['group' => 'home_why_bd', 'key' => 'why_label', 'title' => 'Competitive Edge', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-star', 'url' => '', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'home_why_bd', 'key' => 'why_title', 'title' => 'Why Source from Bangladesh', 'content' => '', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 1, 'is_active' => true],
            ['group' => 'home_why_bd', 'key' => 'why_subtitle', 'title' => 'Strategic advantages that make Bangladesh the preferred sourcing destination.', 'content' => '', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 2, 'is_active' => true],
            ['group' => 'home_why_bd', 'key' => 'why_card_1', 'title' => 'Cost', 'content' => 'Competitive Production', 'subtitle' => '', 'icon' => 'fa-solid fa-coins', 'url' => '', 'sort_order' => 3, 'is_active' => true],
            ['group' => 'home_why_bd', 'key' => 'why_card_2', 'title' => '4M+', 'content' => 'Skilled Workers', 'subtitle' => '', 'icon' => 'fa-solid fa-users', 'url' => '', 'sort_order' => 4, 'is_active' => true],
            ['group' => 'home_why_bd', 'key' => 'why_card_3', 'title' => 'Vertical', 'content' => 'Integrated Supply Chain', 'subtitle' => '', 'icon' => 'fa-solid fa-industry', 'url' => '', 'sort_order' => 5, 'is_active' => true],
            ['group' => 'home_why_bd', 'key' => 'why_card_4', 'title' => '230+', 'content' => 'LEED Green Factories', 'subtitle' => '', 'icon' => 'fa-solid fa-leaf', 'url' => '', 'sort_order' => 6, 'is_active' => true],

            // ===== HOMEPAGE SUSTAINABILITY =====
            ['group' => 'home_sustainability', 'key' => 'sust_label', 'title' => 'Sustainability', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-seedling', 'url' => '', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'home_sustainability', 'key' => 'sust_title', 'title' => 'Leading Green Manufacturing', 'content' => '', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 1, 'is_active' => true],
            ['group' => 'home_sustainability', 'key' => 'sust_desc', 'title' => "Bangladesh leads the world in green garment manufacturing with 230+ LEED-certified factories — the highest number of any country. Our commitment to sustainability is verified by international standards.", 'content' => '', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 2, 'is_active' => true],
            ['group' => 'home_sustainability', 'key' => 'sust_stat_1', 'title' => '92', 'content' => 'Platinum LEED', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 3, 'is_active' => true],
            ['group' => 'home_sustainability', 'key' => 'sust_stat_2', 'title' => '124', 'content' => 'Gold LEED', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 4, 'is_active' => true],
            ['group' => 'home_sustainability', 'key' => 'sust_btn', 'title' => 'Learn More', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-arrow-right', 'url' => '/sustainability', 'sort_order' => 5, 'is_active' => true],

            // ===== HOMEPAGE CTA =====
            ['group' => 'home_cta', 'key' => 'cta_title', 'title' => 'Ready to Source from Bangladesh?', 'content' => '', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'home_cta', 'key' => 'cta_desc', 'title' => 'Connect with verified manufacturers. Get quotes within 24 hours. Start your sourcing journey today.', 'content' => '', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 1, 'is_active' => true],
            ['group' => 'home_cta', 'key' => 'cta_btn1', 'title' => 'Browse Suppliers', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-magnifying-glass', 'url' => '/supplier-directory', 'sort_order' => 2, 'is_active' => true],
            ['group' => 'home_cta', 'key' => 'cta_btn2', 'title' => 'Request Quote', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-paper-plane', 'url' => '/contact', 'sort_order' => 3, 'is_active' => true],

            // ===== FOOTER STATS =====
            ['group' => 'footer_stat', 'key' => 'footer_stat_1', 'title' => '$38.7B', 'content' => 'Annual Exports', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'footer_stat', 'key' => 'footer_stat_2', 'title' => '230+', 'content' => 'LEED Factories', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 1, 'is_active' => true],
            ['group' => 'footer_stat', 'key' => 'footer_stat_3', 'title' => '4,500+', 'content' => 'Active Factories', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 2, 'is_active' => true],
            ['group' => 'footer_stat', 'key' => 'footer_stat_4', 'title' => '4M+', 'content' => 'Skilled Workers', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 3, 'is_active' => true],

            // ===== INDUSTRY PAGE =====
            ['group' => 'industry_hero', 'key' => 'ind_hero_title', 'title' => 'Bangladesh Garment Industry', 'content' => "The world's second-largest apparel exporter, combining scale, skilled labor, competitive pricing, and a growing commitment to sustainability.", 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'industry_hero', 'key' => 'ind_hero_label', 'title' => 'Industry at a Glance', 'content' => '', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 1, 'is_active' => true],
            ['group' => 'industry_hero', 'key' => 'ind_hero_heading', 'title' => 'Bangladesh RMG by the Numbers', 'content' => 'A powerhouse driving global fashion supply chains with unmatched scale and value.', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 2, 'is_active' => true],

            // ===== INDUSTRY TIMELINE =====
            ['group' => 'industry_timeline', 'key' => 'tl_label', 'title' => 'Our Journey', 'content' => '', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'industry_timeline', 'key' => 'tl_title', 'title' => 'Industry Evolution', 'content' => 'From modest beginnings to a global manufacturing leader.', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 1, 'is_active' => true],
            ['group' => 'industry_timeline', 'key' => 'tl_1', 'title' => '1977', 'content' => 'First Export Order', 'subtitle' => 'Bangladesh ships its first garment export, opening the door to global trade.', 'icon' => '', 'url' => '', 'sort_order' => 2, 'is_active' => true],
            ['group' => 'industry_timeline', 'key' => 'tl_2', 'title' => '1985', 'content' => 'EPZ Era', 'subtitle' => 'Export Processing Zones attract foreign investment and boost manufacturing.', 'icon' => '', 'url' => '', 'sort_order' => 3, 'is_active' => true],
            ['group' => 'industry_timeline', 'key' => 'tl_3', 'title' => '2005', 'content' => 'Post-MFA Adaptation', 'subtitle' => 'End of the Multi-Fiber Arrangement drives industry modernization.', 'icon' => '', 'url' => '', 'sort_order' => 4, 'is_active' => true],
            ['group' => 'industry_timeline', 'key' => 'tl_4', 'title' => '2013', 'content' => 'Safety Revolution', 'subtitle' => 'Rana Plaza transforms the industry with unprecedented safety reforms.', 'icon' => '', 'url' => '', 'sort_order' => 5, 'is_active' => true],
            ['group' => 'industry_timeline', 'key' => 'tl_5', 'title' => '2020s', 'content' => 'Green Factory Revolution', 'subtitle' => 'Bangladesh leads with 230+ LEED-certified green factories worldwide.', 'icon' => '', 'url' => '', 'sort_order' => 6, 'is_active' => true],

            // ===== INDUSTRY CTA =====
            ['group' => 'industry_cta', 'key' => 'ind_cta_title', 'title' => 'Ready to Source from Bangladesh?', 'content' => 'Connect with verified manufacturers and explore Bangladesh\'s garment capabilities.', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'industry_cta', 'key' => 'ind_cta_btn1', 'title' => 'Browse Suppliers', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-magnifying-glass', 'url' => '/supplier-directory', 'sort_order' => 1, 'is_active' => true],
            ['group' => 'industry_cta', 'key' => 'ind_cta_btn2', 'title' => 'Contact Us', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-envelope', 'url' => '/contact', 'sort_order' => 2, 'is_active' => true],

            // ===== SUPPLY CHAIN =====
            ['group' => 'supply_hero', 'key' => 'sup_hero_title', 'title' => 'Supply Chain & Process', 'content' => 'Transparent, efficient, and quality-driven manufacturing from raw material to final delivery.', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'supply_hero', 'key' => 'sup_hero_label', 'title' => 'How We Work', 'content' => '', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 1, 'is_active' => true],
            ['group' => 'supply_hero', 'key' => 'sup_hero_heading', 'title' => 'Manufacturing Process', 'content' => 'A structured 8-step process ensuring quality and timely delivery.', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 2, 'is_active' => true],

            // ===== SUPPLY PROCESS STEPS =====
            ['group' => 'supply_process', 'key' => 'sup_proc_1', 'title' => 'Sourcing', 'content' => 'Raw material procurement from certified suppliers.', 'subtitle' => '', 'icon' => 'fa-solid fa-truck', 'url' => '', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'supply_process', 'key' => 'sup_proc_2', 'title' => 'Sampling', 'content' => 'Proto, fit, and pre-production sample development.', 'subtitle' => '', 'icon' => 'fa-solid fa-ruler', 'url' => '', 'sort_order' => 1, 'is_active' => true],
            ['group' => 'supply_process', 'key' => 'sup_proc_3', 'title' => 'Cutting', 'content' => 'Precision fabric cutting with automated markers.', 'subtitle' => '', 'icon' => 'fa-solid fa-scissors', 'url' => '', 'sort_order' => 2, 'is_active' => true],
            ['group' => 'supply_process', 'key' => 'sup_proc_4', 'title' => 'Sewing', 'content' => 'Assembly with inline quality checkpoints.', 'subtitle' => '', 'icon' => 'fa-solid fa-shirt', 'url' => '', 'sort_order' => 3, 'is_active' => true],
            ['group' => 'supply_process', 'key' => 'sup_proc_5', 'title' => 'Finishing', 'content' => 'Washing, pressing, and final touches.', 'subtitle' => '', 'icon' => 'fa-solid fa-star', 'url' => '', 'sort_order' => 4, 'is_active' => true],
            ['group' => 'supply_process', 'key' => 'sup_proc_6', 'title' => 'Quality Control', 'content' => 'Multi-stage inspection and AQL testing.', 'subtitle' => '', 'icon' => 'fa-solid fa-magnifying-glass', 'url' => '', 'sort_order' => 5, 'is_active' => true],
            ['group' => 'supply_process', 'key' => 'sup_proc_7', 'title' => 'Packing', 'content' => 'Custom packaging and labeling.', 'subtitle' => '', 'icon' => 'fa-solid fa-box', 'url' => '', 'sort_order' => 6, 'is_active' => true],
            ['group' => 'supply_process', 'key' => 'sup_proc_8', 'title' => 'Delivery', 'content' => 'FCL/LCL shipping to global destinations.', 'subtitle' => '', 'icon' => 'fa-solid fa-ship', 'url' => '', 'sort_order' => 7, 'is_active' => true],

            // ===== SUPPLY CTA =====
            ['group' => 'supply_cta', 'key' => 'sup_cta_title', 'title' => "Let's Build Your Supply Chain", 'content' => 'Partner with us for a reliable, transparent, and quality-driven manufacturing supply chain.', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'supply_cta', 'key' => 'sup_cta_btn1', 'title' => 'Start Your Order', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-rocket', 'url' => '/contact', 'sort_order' => 1, 'is_active' => true],
            ['group' => 'supply_cta', 'key' => 'sup_cta_btn2', 'title' => 'Browse Products', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-eye', 'url' => '/catalog', 'sort_order' => 2, 'is_active' => true],

            // ===== CERTIFICATIONS =====
            ['group' => 'cert_hero', 'key' => 'cert_hero_title', 'title' => 'Certifications & Compliance', 'content' => 'Internationally recognized standards validating our commitment to quality, safety, and ethical manufacturing.', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'cert_hero', 'key' => 'cert_hero_label', 'title' => 'Our Certifications', 'content' => '', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 1, 'is_active' => true],
            ['group' => 'cert_hero', 'key' => 'cert_hero_heading', 'title' => 'Verified & Accredited', 'content' => 'Every certification represents a commitment to international standards.', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 2, 'is_active' => true],

            // ===== CERT CTA =====
            ['group' => 'cert_cta', 'key' => 'cert_cta_title', 'title' => 'Compliance You Can Trust', 'content' => 'Request our compliance documentation or schedule a factory visit to verify our standards firsthand.', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'cert_cta', 'key' => 'cert_cta_btn', 'title' => 'Request Documentation', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-file-lines', 'url' => '/contact', 'sort_order' => 1, 'is_active' => true],

            // ===== CONTACT =====
            ['group' => 'contact_hero', 'key' => 'contact_hero_title', 'title' => 'Get in Touch', 'content' => 'Connect with us for inquiries, quotes, and partnership opportunities.', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'contact_hero', 'key' => 'contact_form_title', 'title' => 'Send Us a Message', 'content' => 'Fill out the form below and our team will respond within 24 hours.', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 1, 'is_active' => true],

            // ===== CATALOG =====
            ['group' => 'catalog_hero', 'key' => 'cat_hero_title', 'title' => 'Product Catalog', 'content' => 'Explore our complete range of garment categories and find the right products for your market.', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'catalog_cta', 'key' => 'cat_cta_title', 'title' => 'Need Custom Products?', 'content' => 'We manufacture to your exact specifications. Get in touch for a custom quote.', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'catalog_cta', 'key' => 'cat_cta_btn', 'title' => 'Request Quote', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-paper-plane', 'url' => '/contact', 'sort_order' => 1, 'is_active' => true],

            // ===== RESOURCES =====
            ['group' => 'resource_hero', 'key' => 'res_hero_title', 'title' => 'News & Resources', 'content' => 'Industry insights, company news, and downloadable documents.', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'resource_cta', 'key' => 'res_cta_title', 'title' => 'Stay Informed', 'content' => 'Subscribe for the latest industry insights and company updates.', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'resource_cta', 'key' => 'res_cta_btn', 'title' => 'Subscribe', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-bell', 'url' => '', 'sort_order' => 1, 'is_active' => true],

            // ===== SUSTAINABILITY =====
            ['group' => 'sustain_hero', 'key' => 'sus_hero_title', 'title' => 'Sustainability', 'content' => 'Our commitment to environmental stewardship and social responsibility.', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'sustain_cta', 'key' => 'sus_cta_title', 'title' => 'Partner With Us for Sustainable Fashion', 'content' => 'Join leading global brands who choose responsible, sustainable manufacturing.', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 0, 'is_active' => true],

            // ===== SUPPLIER DIRECTORY =====
            ['group' => 'supplier_hero', 'key' => 'sup_dir_hero_title', 'title' => 'RMG Supplier Directory', 'content' => 'Direct access to verified garment manufacturers and vertical factories in Bangladesh.', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'supplier_cta', 'key' => 'sup_dir_cta_title', 'title' => 'Leading Global Green Manufacturing', 'content' => 'Our factories are checked regularly to maintain international safety and quality standards.', 'subtitle' => '', 'icon' => '', 'url' => '', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'supplier_cta', 'key' => 'sup_dir_cta_btn', 'title' => 'Initiate Global Sourcing RFQ', 'content' => '', 'subtitle' => '', 'icon' => 'fa-solid fa-paper-plane', 'url' => '/contact', 'sort_order' => 1, 'is_active' => true],
        ];
    }
}
