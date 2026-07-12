<?php

namespace Database\Seeders;

use App\Models\ContentBlock;
use Illuminate\Database\Seeder;

class HomepageContentBlockSeeder extends Seeder
{
    public function run(): void
    {
        $blocks = [
            // === HERO SECTION ===
            ['group' => 'home_hero', 'key' => 'hero_badge', 'title' => 'Trusted RMG Manufacturer', 'icon' => 'fa-solid fa-award', 'content' => '', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'home_hero', 'key' => 'hero_title', 'title' => 'Bangladesh\'s Premier', 'content' => 'Garment Manufacturer', 'subtitle' => 'Since 1995', 'sort_order' => 1, 'is_active' => true],
            ['group' => 'home_hero', 'key' => 'hero_desc', 'title' => 'Vertically integrated from yarn to finished garment. LEED Platinum certified, OEKO-TEX & GOTS approved. Serving global brands across 30+ countries.', 'sort_order' => 2, 'is_active' => true],
            ['group' => 'home_hero', 'key' => 'hero_btn1', 'title' => 'Explore Our Catalog', 'url' => '/catalog', 'icon' => 'fa-solid fa-arrow-right', 'sort_order' => 3, 'is_active' => true],
            ['group' => 'home_hero', 'key' => 'hero_btn2', 'title' => 'Request a Quote', 'url' => '/contact', 'icon' => 'fa-solid fa-envelope', 'sort_order' => 4, 'is_active' => true],

            // === HERO STATS (group: home_stats) ===
            ['group' => 'home_stats', 'key' => 'stat_1', 'title' => '40M+', 'content' => 'Pieces / Year', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'home_stats', 'key' => 'stat_2', 'title' => '4,500+', 'content' => 'Workers', 'sort_order' => 1, 'is_active' => true],
            ['group' => 'home_stats', 'key' => 'stat_3', 'title' => '30+', 'content' => 'Countries Served', 'sort_order' => 2, 'is_active' => true],
            ['group' => 'home_stats', 'key' => 'stat_4', 'title' => '30+', 'content' => 'Years Experience', 'sort_order' => 3, 'is_active' => true],
            ['group' => 'home_stats', 'key' => 'stat_5', 'title' => '350K', 'content' => 'Sq Ft Factory', 'sort_order' => 4, 'is_active' => true],
            ['group' => 'home_stats', 'key' => 'stat_6', 'title' => '16', 'content' => 'Production Lines', 'sort_order' => 5, 'is_active' => true],

            // === TRUST BAR (group: home_trust) ===
            ['group' => 'home_trust', 'key' => 'trust_1', 'title' => 'OEKO-TEX Certified', 'icon' => 'fa-solid fa-certificate', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'home_trust', 'key' => 'trust_2', 'title' => 'GOTS Approved', 'icon' => 'fa-solid fa-leaf', 'sort_order' => 1, 'is_active' => true],
            ['group' => 'home_trust', 'key' => 'trust_3', 'title' => 'WRAP Platinum', 'icon' => 'fa-solid fa-shield-halved', 'sort_order' => 2, 'is_active' => true],
            ['group' => 'home_trust', 'key' => 'trust_4', 'title' => 'LEED Platinum', 'icon' => 'fa-solid fa-building', 'sort_order' => 3, 'is_active' => true],
            ['group' => 'home_trust', 'key' => 'trust_5', 'title' => 'BSCI Compliant', 'icon' => 'fa-solid fa-handshake', 'sort_order' => 4, 'is_active' => true],
            ['group' => 'home_trust', 'key' => 'trust_6', 'title' => 'ISO 9001:2015', 'icon' => 'fa-solid fa-check-circle', 'sort_order' => 5, 'is_active' => true],
            ['group' => 'home_trust', 'key' => 'trust_7', 'title' => 'SEDEX Audited', 'icon' => 'fa-solid fa-magnifying-glass', 'sort_order' => 6, 'is_active' => true],

            // === ABOUT SECTION ===
            ['group' => 'home_about', 'key' => 'about_label', 'title' => 'About TexEurop', 'icon' => 'fa-solid fa-building', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'home_about', 'key' => 'about_title', 'title' => 'Three Decades of Textile Excellence from Bangladesh', 'sort_order' => 1, 'is_active' => true],
            ['group' => 'home_about', 'key' => 'about_desc1', 'title' => 'Established in 1995, TexEurop has grown from a small trading house into one of Bangladesh\'s most respected vertically integrated garment manufacturers. Our 350,000 sq ft manufacturing complex in Narayanganj EPZ houses spinning, knitting, dyeing, cutting, sewing, and finishing under one roof.', 'sort_order' => 2, 'is_active' => true],
            ['group' => 'home_about', 'key' => 'about_desc2', 'title' => 'We produce 40 million pieces annually for leading global brands across Europe, North America, and Asia. Our commitment to sustainability is reflected in our LEED Platinum certified factory, zero liquid discharge ETP, and 2.2MW rooftop solar installation.', 'sort_order' => 3, 'is_active' => true],
            ['group' => 'home_about', 'key' => 'about_feature_1', 'title' => 'Vertical Integration — Yarn to Garment', 'icon' => 'fa-solid fa-layer-group', 'sort_order' => 4, 'is_active' => true],
            ['group' => 'home_about', 'key' => 'about_feature_2', 'title' => 'LEED Platinum Green Factory', 'icon' => 'fa-solid fa-leaf', 'sort_order' => 5, 'is_active' => true],
            ['group' => 'home_about', 'key' => 'about_feature_3', 'title' => '40M+ Annual Production Capacity', 'icon' => 'fa-solid fa-industry', 'sort_order' => 6, 'is_active' => true],
            ['group' => 'home_about', 'key' => 'about_feature_4', 'title' => 'Global Certifications', 'icon' => 'fa-solid fa-award', 'sort_order' => 7, 'is_active' => true],
            ['group' => 'home_about', 'key' => 'about_btn1', 'title' => 'About Us', 'url' => '/about', 'icon' => 'fa-solid fa-arrow-right', 'sort_order' => 8, 'is_active' => true],
            ['group' => 'home_about', 'key' => 'about_btn2', 'title' => 'Our Certifications', 'url' => '/certifications', 'icon' => 'fa-solid fa-certificate', 'sort_order' => 9, 'is_active' => true],
            ['group' => 'home_about', 'key' => 'about_badge_num', 'title' => '30+', 'content' => 'Years of Excellence', 'sort_order' => 10, 'is_active' => true],

            // === WHY CHOOSE US / PROCESS (group: home_process) ===
            ['group' => 'home_process', 'key' => 'process_label', 'title' => 'Our Process', 'icon' => 'fa-solid fa-gears', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'home_process', 'key' => 'process_title', 'title' => 'From Concept to Delivery', 'sort_order' => 1, 'is_active' => true],
            ['group' => 'home_process', 'key' => 'process_subtitle', 'title' => 'End-to-end manufacturing with world-class quality at every stage.', 'sort_order' => 2, 'is_active' => true],
            ['group' => 'home_process', 'key' => 'process_1', 'title' => 'Design & Development', 'content' => 'Tech packs, sampling, fabric sourcing, and prototyping with your design team.', 'sort_order' => 3, 'is_active' => true],
            ['group' => 'home_process', 'key' => 'process_2', 'title' => 'Sourcing & Production', 'content' => 'In-house spinning, knitting, dyeing, cutting, and sewing across 16 production lines.', 'sort_order' => 4, 'is_active' => true],
            ['group' => 'home_process', 'key' => 'process_3', 'title' => 'Quality Assurance', 'content' => 'AQL 2.5 inline and final inspections, ISO 9001 certified QC processes.', 'sort_order' => 5, 'is_active' => true],
            ['group' => 'home_process', 'key' => 'process_4', 'title' => 'Logistics & Delivery', 'content' => 'FOB Chittagong, CIF, or DDP terms. On-time delivery with full documentation.', 'sort_order' => 6, 'is_active' => true],

            // === WHY BANGLADESH STATS (group: home_why_bd) ===
            ['group' => 'home_why_bd', 'key' => 'why_label', 'title' => 'Why TexEurop', 'icon' => 'fa-solid fa-bolt', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'home_why_bd', 'key' => 'why_title', 'title' => 'The TexEurop Advantage', 'sort_order' => 1, 'is_active' => true],
            ['group' => 'home_why_bd', 'key' => 'why_subtitle', 'title' => 'Competitive advantages that make us the preferred sourcing partner for global brands.', 'sort_order' => 2, 'is_active' => true],
            ['group' => 'home_why_bd', 'key' => 'why_card_1', 'title' => '40M+', 'content' => 'Annual Production Capacity', 'icon' => 'fa-solid fa-boxes-stacked', 'sort_order' => 3, 'is_active' => true],
            ['group' => 'home_why_bd', 'key' => 'why_card_2', 'title' => '45 Days', 'content' => 'Average Lead Time', 'icon' => 'fa-solid fa-clock', 'sort_order' => 4, 'is_active' => true],
            ['group' => 'home_why_bd', 'key' => 'why_card_3', 'title' => '8+', 'content' => 'International Certifications', 'icon' => 'fa-solid fa-award', 'sort_order' => 5, 'is_active' => true],
            ['group' => 'home_why_bd', 'key' => 'why_card_4', 'title' => '500+', 'content' => 'Sewing Machines', 'icon' => 'fa-solid fa-industry', 'sort_order' => 6, 'is_active' => true],

            // === SUSTAINABILITY SECTION ===
            ['group' => 'home_sustainability', 'key' => 'sust_label', 'title' => 'Sustainability', 'icon' => 'fa-solid fa-leaf', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'home_sustainability', 'key' => 'sust_title', 'title' => 'Committed to a Greener Future', 'sort_order' => 1, 'is_active' => true],
            ['group' => 'home_sustainability', 'key' => 'sust_desc', 'title' => 'Our LEED Platinum certified factory leads Bangladesh\'s green manufacturing movement with zero liquid discharge, 2.2MW solar power, and comprehensive waste management.', 'sort_order' => 2, 'is_active' => true],
            ['group' => 'home_sustainability', 'key' => 'sust_stat_1', 'title' => '85%', 'content' => 'Water Recycled', 'sort_order' => 3, 'is_active' => true],
            ['group' => 'home_sustainability', 'key' => 'sust_stat_2', 'title' => '3,200', 'content' => 'Tonnes CO2 Saved / Year', 'sort_order' => 4, 'is_active' => true],
            ['group' => 'home_sustainability', 'key' => 'sust_btn', 'title' => 'Learn More', 'url' => '/sustainability', 'icon' => 'fa-solid fa-arrow-right', 'sort_order' => 5, 'is_active' => true],

            // === CTA SECTION ===
            ['group' => 'home_cta', 'key' => 'cta_title', 'title' => 'Ready to Source from Bangladesh?', 'sort_order' => 0, 'is_active' => true],
            ['group' => 'home_cta', 'key' => 'cta_desc', 'title' => 'Partner with TexEurop for high-quality, sustainable garment manufacturing. MOQ from 500 pieces.', 'sort_order' => 1, 'is_active' => true],
            ['group' => 'home_cta', 'key' => 'cta_btn1', 'title' => 'Request a Quote', 'url' => '/contact', 'icon' => 'fa-solid fa-envelope', 'sort_order' => 2, 'is_active' => true],
            ['group' => 'home_cta', 'key' => 'cta_btn2', 'title' => 'Download Catalog', 'url' => '/resources', 'icon' => 'fa-solid fa-download', 'sort_order' => 3, 'is_active' => true],
        ];

        foreach ($blocks as $block) {
            ContentBlock::updateOrCreate(
                ['key' => $block['key']],
                $block
            );
        }

        $this->command->info('Homepage content blocks seeded successfully!');
    }
}
