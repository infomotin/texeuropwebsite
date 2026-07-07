<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use App\Models\Slider;
use App\Models\ProductCategory;
use App\Models\Product;
use App\Models\Client;
use App\Models\AwardCertification;
use App\Models\Menu;
use App\Models\HomepageSection;
use App\Models\FooterContent;
use App\Models\ContactConfig;
use App\Models\HeaderBanner;
use App\Models\ContentBlock;
use Illuminate\Database\Seeder;

class TexeuropSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedBasicSettings();
        $this->seedThemeColors();
        $this->seedSliders();
        $this->seedProductCategories();
        $this->seedProducts();
        $this->seedAboutContent();
        $this->seedServices();
        $this->seedFacilities();
        $this->seedTeamMembers();
        $this->seedClients();
        $this->seedAwardsCertifications();
        $this->seedNavigationMenu();
        $this->seedFooterContent();
        $this->seedContactConfig();
        $this->seedHomepageSections();
        $this->seedHeaderBanner();
        $this->command->info('TexeuropSeeder completed successfully!');
    }

    private function copyAsset(string $from, string $to): void
    {
        $src = storage_path('app/public/' . $from);
        $dest = storage_path('app/public/' . $to);
        $destDir = dirname($dest);
        if (!is_dir($destDir)) mkdir($destDir, 0755, true);
        if (file_exists($src)) copy($src, $dest);
    }

    private function seedBasicSettings(): void
    {
        $this->command->info('Seeding basic settings...');
        $settings = [
            'website_name' => 'Texeurop (BD) Ltd.',
            'website_tagline' => 'A 100% Export Oriented Composite Knit Garments Manufacturer & Exporter',
            'industry_name' => 'Textile & Apparel Manufacturing',
            'motto' => 'Quality Without Compromise',
            'company_description' => 'Texeurop (BD) Ltd. is a private limited company. We are a full package knit wear manufacturer with the ability to provide solutions.',
            'contact_phone' => '+880 2 8932456',
            'contact_email' => 'info@texeuropbangladesh.com',
            'contact_address' => 'Texeurop (BD) Ltd., Adamjee Export Processing Zone, Siddhirganj, Narayanganj-1431, Dhaka, Bangladesh',
            'google_map_address' => 'Adamjee EPZ, Narayanganj, Dhaka, Bangladesh',
            'copyright_text' => 'Texeurop (BD) Ltd.',
        ];
        foreach ($settings as $key => $value) {
            SiteSetting::set($key, $value, 'basic_settings', 'text');
        }
        $this->copyAsset('uploads/texeurop_original/logo.png', 'uploads/branding/logo.png');
        SiteSetting::set('logo', 'uploads/branding/logo.png', 'basic_settings', 'image');
        $this->copyAsset('uploads/texeurop_original/favicon.ico', 'uploads/branding/favicon.ico');
        SiteSetting::set('favicon', 'uploads/branding/favicon.ico', 'basic_settings', 'image');
    }

    private function seedThemeColors(): void
    {
        $this->command->info('Seeding theme colors (green profile)...');
        $colors = [
            'color_primary' => '#1a5632',
            'color_accent' => '#2d8a4e',
            'color_accent_hover' => '#1e6b3a',
            'color_accent_light' => '#e8f5e9',
            'color_dark' => '#0d2818',
            'color_dark_alt' => '#143d26',
            'color_text_main' => '#2d3748',
            'color_text_muted' => '#6b7280',
            'color_gold' => '#c8a951',
        ];
        foreach ($colors as $key => $value) {
            SiteSetting::set($key, $value, 'colors', 'color');
        }
        SiteSetting::set('header_style', 'default', 'layout', 'select');
        SiteSetting::set('show_top_bar', '1', 'layout', 'toggle');
    }

    private function seedSliders(): void
    {
        $this->command->info('Seeding sliders...');
        $sliders = [
            ['title' => 'Texeurop (BD) Ltd. - A 100% Export Oriented Composite Knit Garments Manufacturer', 'image' => 'uploads/texeurop_original/slide1.jpg', 'link' => '#feature', 'order' => 1, 'status' => 'active'],
            ['title' => 'Welcome to Texeurop (BD) Ltd. - Full Package Knitwear Manufacturer', 'image' => 'uploads/texeurop_original/slide7.jpg', 'link' => '#about-us', 'order' => 2, 'status' => 'active'],
            ['title' => 'Texeurop (BD) Ltd - Vertically Integrated Knit Garments Production', 'image' => 'uploads/texeurop_original/slide8.jpg', 'link' => '#service', 'order' => 3, 'status' => 'active'],
            ['title' => 'Welcome to Texeurop (BD) Ltd. - Quality Manufacturing for Global Brands', 'image' => 'uploads/texeurop_original/slider18.jpg', 'link' => '#contact', 'order' => 4, 'status' => 'active'],
        ];
        foreach ($sliders as $data) {
            Slider::updateOrCreate(['title' => $data['title']], $data);
        }
    }

    private function seedProductCategories(): void
    {
        $this->command->info('Seeding product categories...');
        ProductCategory::updateOrCreate(['slug' => 'ss-polo'], ['name' => 'S/S Polo', 'slug' => 'ss-polo', 'description' => 'Short sleeve polo shirts in single jersey, pique, and la coste fabrics.', 'image' => 'uploads/texeurop_original/cat-polos.jpg', 'order' => 1, 'status' => 'active']);
        ProductCategory::updateOrCreate(['slug' => 'ls-polo'], ['name' => 'L/S Polo', 'slug' => 'ls-polo', 'description' => 'Long sleeve polo shirts with premium finishing.', 'image' => 'uploads/texeurop_original/cat-lspolo.jpg', 'order' => 2, 'status' => 'active']);
        ProductCategory::updateOrCreate(['slug' => 'ss-tshirt'], ['name' => 'S/S T-Shirt', 'slug' => 'ss-tshirt', 'description' => 'Short sleeve t-shirts in 100% cotton and blends.', 'image' => 'uploads/texeurop_original/cat-tshirt.jpg', 'order' => 3, 'status' => 'active']);
        ProductCategory::updateOrCreate(['slug' => 'ls-sweatshirt'], ['name' => 'L/S Sweatshirt', 'slug' => 'ls-sweatshirt', 'description' => 'Long sleeve sweatshirts and hoodies.', 'image' => 'uploads/texeurop_original/cat-sweat.jpg', 'order' => 4, 'status' => 'active']);
    }

    private function seedProducts(): void
    {
        $this->command->info('Seeding products...');
        Product::updateOrCreate(['slug' => 'classic-cotton-ss-polo'], ['product_category_id' => 1, 'name' => 'Classic Cotton S/S Polo', 'slug' => 'classic-cotton-ss-polo', 'description' => 'Premium cotton pique short sleeve polo shirt.', 'image' => 'uploads/texeurop_original/product1.jpg', 'fabric_type' => 'Cotton Pique', 'moq' => '500 pcs', 'lead_time' => '30-45 days', 'order' => 1, 'status' => 'active']);
        Product::updateOrCreate(['slug' => 'premium-ls-polo'], ['product_category_id' => 2, 'name' => 'Premium L/S Polo Shirt', 'slug' => 'premium-ls-polo', 'description' => 'Long sleeve polo shirt in cotton pique.', 'image' => 'uploads/texeurop_original/product2.jpg', 'fabric_type' => 'Cotton Pique', 'moq' => '500 pcs', 'lead_time' => '30-45 days', 'order' => 2, 'status' => 'active']);
        Product::updateOrCreate(['slug' => 'organic-cotton-ss-tshirt'], ['product_category_id' => 3, 'name' => 'Organic Cotton S/S T-Shirt', 'slug' => 'organic-cotton-ss-tshirt', 'description' => 'GOTS certified organic cotton crew neck t-shirt.', 'image' => 'uploads/texeurop_original/product3.jpg', 'fabric_type' => 'Organic Cotton Jersey', 'moq' => '300 pcs', 'lead_time' => '25-35 days', 'order' => 3, 'status' => 'active']);
        Product::updateOrCreate(['slug' => 'fleece-ls-sweatshirt'], ['product_category_id' => 4, 'name' => 'Fleece L/S Sweatshirt', 'slug' => 'fleece-ls-sweatshirt', 'description' => 'Brushed fleece long sleeve sweatshirt.', 'image' => 'uploads/texeurop_original/product4.jpg', 'fabric_type' => 'Cotton Fleece', 'moq' => '300 pcs', 'lead_time' => '30-40 days', 'order' => 4, 'status' => 'active']);
        Product::updateOrCreate(['slug' => 'striped-ss-polo'], ['product_category_id' => 1, 'name' => 'Striped S/S Polo', 'slug' => 'striped-ss-polo', 'description' => 'Yarn-dyed striped polo shirt.', 'image' => 'uploads/texeurop_original/product5.jpg', 'fabric_type' => 'Cotton La Coste', 'moq' => '500 pcs', 'lead_time' => '35-45 days', 'order' => 5, 'status' => 'active']);
        Product::updateOrCreate(['slug' => 'graphic-print-tshirt'], ['product_category_id' => 3, 'name' => 'Graphic Print T-Shirt', 'slug' => 'graphic-print-tshirt', 'description' => 'Custom graphic printed t-shirt.', 'image' => 'uploads/texeurop_original/product6.jpg', 'fabric_type' => 'Cotton Jersey', 'moq' => '300 pcs', 'lead_time' => '25-35 days', 'order' => 6, 'status' => 'active']);
    }

    private function seedAboutContent(): void
    {
        $this->command->info('Seeding about content blocks...');
        ContentBlock::updateOrCreate(['group' => 'about', 'key' => 'compliance'], ['title' => 'Compliance', 'content' => 'Our factory maintains full compliance of international laws, Human rights, Social compliance, Technical Compliance, C-Tpat, Labor Law.', 'icon' => 'fa-shield-halved', 'image' => 'uploads/texeurop_original/about-compliance.jpg', 'sort_order' => 1, 'is_active' => true]);
        ContentBlock::updateOrCreate(['group' => 'about', 'key' => 'employee_social'], ['title' => 'Employee & Social Commitment', 'content' => 'Our strength is focused on our employees and development of their skills, enabling us to offer the best products and services.', 'icon' => 'fa-users', 'image' => 'uploads/texeurop_original/about-employee.jpg', 'sort_order' => 2, 'is_active' => true]);
        ContentBlock::updateOrCreate(['group' => 'about', 'key' => 'sustainable_dev'], ['title' => 'Sustainable Development', 'content' => 'We have always strived to provide the best quality products sourced and manufactured ethically.', 'icon' => 'fa-leaf', 'image' => 'uploads/texeurop_original/about-sustainable.jpg', 'sort_order' => 3, 'is_active' => true]);
        ContentBlock::updateOrCreate(['group' => 'about', 'key' => 'design_studio'], ['title' => 'Design Studio', 'content' => 'Our state-of-the-art design studio is driven by the talents and skills of our brilliant designers.', 'icon' => 'fa-palette', 'image' => 'uploads/texeurop_original/design1.jpg', 'sort_order' => 4, 'is_active' => true]);
    }

    private function seedServices(): void
    {
        $this->command->info('Seeding services...');
        ContentBlock::updateOrCreate(['group' => 'services', 'key' => 'service_1'], ['title' => 'Order', 'icon' => 'fa-cogs', 'content' => 'From one piece to thousands, we welcome any order size.', 'sort_order' => 1, 'is_active' => true]);
        ContentBlock::updateOrCreate(['group' => 'services', 'key' => 'service_2'], ['title' => 'Design', 'icon' => 'fa-paint-brush', 'content' => 'We follow client provided style and design.', 'sort_order' => 2, 'is_active' => true]);
        ContentBlock::updateOrCreate(['group' => 'services', 'key' => 'service_3'], ['title' => 'Scale', 'icon' => 'fa-expand', 'content' => 'Efficient and cost-effective pattern cutting.', 'sort_order' => 3, 'is_active' => true]);
        ContentBlock::updateOrCreate(['group' => 'services', 'key' => 'service_4'], ['title' => 'Source', 'icon' => 'fa-link', 'content' => 'We procure raw materials locally and globally.', 'sort_order' => 4, 'is_active' => true]);
        ContentBlock::updateOrCreate(['group' => 'services', 'key' => 'service_5'], ['title' => 'Manufacture', 'icon' => 'fa-industry', 'content' => 'Knitting, Dyeing, Washing, Printing, Embroidery, Cutting, Sewing, Packaging.', 'sort_order' => 5, 'is_active' => true]);
        ContentBlock::updateOrCreate(['group' => 'services', 'key' => 'service_6'], ['title' => 'Deliver', 'icon' => 'fa-truck', 'content' => 'FOB, LDP, DDP delivery options.', 'sort_order' => 6, 'is_active' => true]);
    }

    private function seedFacilities(): void
    {
        $this->command->info('Seeding facilities...');
        $facilities = [
            ['title' => 'Knitting', 'content' => 'Capacity: 16 Ton/Day', 'icon' => 'fa-circle-nodes', 'image' => 'uploads/texeurop_original/icon-knitting.png', 'sort_order' => 1],
            ['title' => 'Dyeing', 'content' => 'Capacity: 30 Ton/Day', 'icon' => 'fa-droplet', 'image' => 'uploads/texeurop_original/icon-dyeing.png', 'sort_order' => 2],
            ['title' => 'Washing', 'content' => 'Capacity: 5 Ton/Day', 'icon' => 'fa-water', 'image' => 'uploads/texeurop_original/icon-washing.png', 'sort_order' => 3],
            ['title' => 'Yarn Dyeing', 'content' => 'Capacity: 7.5 Ton/Day', 'icon' => 'fa-palette', 'image' => 'uploads/texeurop_original/icon-yarndyeing.png', 'sort_order' => 4],
            ['title' => 'Placement Printing', 'content' => 'Capacity: 100,000 Pcs/Day', 'icon' => 'fa-print', 'image' => 'uploads/texeurop_original/icon-printing.png', 'sort_order' => 5],
            ['title' => 'All Over Printing', 'content' => 'Capacity: 5 Ton/Day', 'icon' => 'fa-clone', 'image' => 'uploads/texeurop_original/icon-alloverprinting.png', 'sort_order' => 6],
            ['title' => 'Embroidery', 'content' => 'Capacity: 30,000 Pcs/Day', 'icon' => 'fa-scissors', 'image' => 'uploads/texeurop_original/icon-embroidery.png', 'sort_order' => 7],
            ['title' => 'Cutting', 'content' => 'Capacity: 75,000 Pcs/Day', 'icon' => 'fa-cut', 'image' => 'uploads/texeurop_original/icon-cutting.png', 'sort_order' => 8],
            ['title' => 'Sewing', 'content' => 'Capacity: 70,000 Pcs/Day', 'icon' => 'fa-shirt', 'image' => 'uploads/texeurop_original/icon-sewing.png', 'sort_order' => 9],
            ['title' => 'Garment Dyeing', 'content' => 'Capacity: 5 Ton/Day', 'icon' => 'fa-fill-drip', 'image' => 'uploads/texeurop_original/icon-garmentdyeing.png', 'sort_order' => 10],
            ['title' => 'Packaging', 'content' => 'Capacity: 60,000 Pcs/Day', 'icon' => 'fa-box', 'image' => 'uploads/texeurop_original/icon-packaging.png', 'sort_order' => 11],
        ];
        foreach ($facilities as $f) {
            ContentBlock::updateOrCreate(['group' => 'facilities', 'key' => 'facility_' . $f['sort_order']], $f);
        }
    }

    private function seedTeamMembers(): void
    {
        $this->command->info('Seeding team members...');
        ContentBlock::updateOrCreate(['group' => 'team', 'key' => 'team_md'], ['title' => 'Md. Abdul Mozid Khan', 'subtitle' => 'Managing Director', 'content' => 'Mobile: +880-17-1153-5173 | Email: mozid@texeuropbangladesh.com', 'image' => 'uploads/texeurop_original/team-md.jpg', 'sort_order' => 1, 'is_active' => true]);
    }

    private function seedClients(): void
    {
        $this->command->info('Seeding clients...');
        Client::updateOrCreate(['name' => 'H&M'], ['description' => 'Swedish multinational fast-fashion retail.', 'website_url' => 'https://www.hm.com', 'sort_order' => 1, 'status' => 'active']);
        Client::updateOrCreate(['name' => 'Zara (Inditex)'], ['description' => 'Spanish fast-fashion retail chain.', 'website_url' => 'https://www.zara.com', 'sort_order' => 2, 'status' => 'active']);
        Client::updateOrCreate(['name' => 'Primark'], ['description' => 'Irish-British value fashion retailer.', 'website_url' => 'https://www.primark.com', 'sort_order' => 3, 'status' => 'active']);
        Client::updateOrCreate(['name' => 'C&A'], ['description' => 'European fashion retail chain.', 'website_url' => 'https://www.c-and-a.com', 'sort_order' => 4, 'status' => 'active']);
        Client::updateOrCreate(['name' => 'Decathlon'], ['description' => 'French sporting goods retailer.', 'website_url' => 'https://www.decathlon.com', 'sort_order' => 5, 'status' => 'active']);
        Client::updateOrCreate(['name' => 'Puma SE'], ['description' => 'German sportswear brand.', 'website_url' => 'https://www.puma.com', 'sort_order' => 6, 'status' => 'active']);
        Client::updateOrCreate(['name' => 'Adidas AG'], ['description' => 'German sportswear giant.', 'website_url' => 'https://www.adidas.com', 'sort_order' => 7, 'status' => 'active']);
        Client::updateOrCreate(['name' => 'Marks & Spencer'], ['description' => 'British multinational retailer.', 'website_url' => 'https://www.marksandspencer.com', 'sort_order' => 8, 'status' => 'active']);
        Client::updateOrCreate(['name' => 'Next PLC'], ['description' => 'British fashion retailer.', 'website_url' => 'https://www.next.co.uk', 'sort_order' => 9, 'status' => 'active']);
        Client::updateOrCreate(['name' => 'Tommy Hilfiger'], ['description' => 'American premium fashion brand.', 'website_url' => 'https://www.tommy.com', 'sort_order' => 10, 'status' => 'active']);
    }

    private function seedAwardsCertifications(): void
    {
        $this->command->info('Seeding awards...');
        AwardCertification::updateOrCreate(['name' => 'OEKO-TEX Standard 100'], ['description' => 'International certification for textile safety.', 'extranet_link' => 'https://www.oeko-tex.com', 'sort_order' => 1, 'status' => 'active']);
        AwardCertification::updateOrCreate(['name' => 'GOTS Certification'], ['description' => 'Global Organic Textile Standard.', 'extranet_link' => 'https://www.global-standard.org', 'sort_order' => 2, 'status' => 'active']);
        AwardCertification::updateOrCreate(['name' => 'ISO 9001:2015'], ['description' => 'Quality management standard.', 'extranet_link' => 'https://www.iso.org', 'sort_order' => 3, 'status' => 'active']);
        AwardCertification::updateOrCreate(['name' => 'WRAP Platinum'], ['description' => 'Responsible production certification.', 'extranet_link' => 'https://wrapcompliance.org', 'sort_order' => 4, 'status' => 'active']);
        AwardCertification::updateOrCreate(['name' => 'BSCI'], ['description' => 'Business Social Compliance.', 'extranet_link' => 'https://www.amfori.org', 'sort_order' => 5, 'status' => 'active']);
        AwardCertification::updateOrCreate(['name' => 'SEDEX'], ['description' => 'Ethical trade audit.', 'extranet_link' => 'https://www.sedex.com', 'sort_order' => 6, 'status' => 'active']);
        AwardCertification::updateOrCreate(['name' => 'LEED Platinum'], ['description' => 'Green Building certification.', 'extranet_link' => 'https://www.usgbc.org', 'sort_order' => 7, 'status' => 'active']);
        AwardCertification::updateOrCreate(['name' => 'BGMEA'], ['description' => 'Garment Manufacturers Association.', 'extranet_link' => 'https://www.bgmea.com.bd', 'sort_order' => 8, 'status' => 'active']);
    }

    private function seedNavigationMenu(): void
    {
        $this->command->info('Seeding navigation...');
        if (Menu::where('location', 'header')->exists()) return;
        Menu::create(['name' => 'Main Navigation', 'slug' => 'main-navigation', 'location' => 'header', 'items' => [
            ['title' => 'Home', 'url' => '/', 'target' => '_self', 'children' => []],
            ['title' => 'About Us', 'url' => '/about', 'target' => '_self', 'children' => [['title' => 'Company Overview', 'url' => '/about', 'target' => '_self'], ['title' => 'Certifications', 'url' => '/about#certifications', 'target' => '_self']]],
            ['title' => 'Divisions', 'url' => '/catalog', 'target' => '_self', 'children' => [['title' => 'Apparel Manufacturing', 'url' => '/catalog', 'target' => '_self'], ['title' => 'Textiles & Spinning', 'url' => '/catalog', 'target' => '_self']]],
            ['title' => 'Sustainability', 'url' => '/sustainability', 'target' => '_self', 'children' => []],
            ['title' => 'Catalog', 'url' => '/catalog', 'target' => '_self', 'children' => []],
            ['title' => 'Careers', 'url' => '/careers', 'target' => '_self', 'children' => []],
            ['title' => 'Contact', 'url' => '/contact', 'target' => '_self', 'children' => []],
        ]]);
    }

    private function seedFooterContent(): void
    {
        $this->command->info('Seeding footer...');
        $existing = FooterContent::where('status', 'active')->first();
        if (!$existing) {
            FooterContent::create(['title' => 'Footer', 'content_json' => ['about_title' => 'Texeurop (BD) Ltd.', 'about_text' => 'A leading vertically-integrated textile and apparel manufacturer from Bangladesh.', 'copyright' => date('Y') . ' Texeurop (BD) Ltd. All rights reserved.', 'facebook_link' => '#', 'linkedin_link' => '#', 'twitter_link' => '#'], 'status' => 'active']);
        }
    }

    private function seedContactConfig(): void
    {
        $this->command->info('Seeding contact config...');
        $existing = ContactConfig::first();
        if (!$existing) {
            ContactConfig::create(['title' => 'Corporate Headquarters', 'address' => 'Texeurop (BD) Ltd., Adamjee EPZ, Narayanganj-1431, Dhaka, Bangladesh', 'phone' => '+880 2 8932456', 'email' => 'info@texeuropbangladesh.com', 'map_iframe' => '', 'social_links' => ['facebook' => '#', 'linkedin' => '#']]);
        }
    }

    private function seedHomepageSections(): void
    {
        $this->command->info('Seeding homepage sections...');
        $sections = [
            ['key' => 'hero_slider', 'title' => 'Hero Slider', 'sort_order' => 1, 'is_active' => true, 'bg_type' => 'none', 'padding_top' => 0, 'padding_bottom' => 0],
            ['key' => 'statistics', 'title' => 'Statistics', 'sort_order' => 2, 'is_active' => true, 'bg_type' => 'dark', 'padding_top' => 60, 'padding_bottom' => 60],
            ['key' => 'about', 'title' => 'About', 'sort_order' => 3, 'is_active' => true, 'bg_type' => 'none', 'padding_top' => 100, 'padding_bottom' => 100],
            ['key' => 'divisions', 'title' => 'Divisions', 'sort_order' => 4, 'is_active' => true, 'bg_type' => 'light', 'padding_top' => 100, 'padding_bottom' => 100],
            ['key' => 'why_choose_us', 'title' => 'Why Choose Us', 'sort_order' => 5, 'is_active' => true, 'bg_type' => 'none', 'padding_top' => 100, 'padding_bottom' => 100],
            ['key' => 'sustainability', 'title' => 'Sustainability', 'sort_order' => 6, 'is_active' => true, 'bg_type' => 'dark', 'padding_top' => 100, 'padding_bottom' => 100],
            ['key' => 'news_notices', 'title' => 'News', 'sort_order' => 7, 'is_active' => true, 'bg_type' => 'none', 'padding_top' => 100, 'padding_bottom' => 100],
            ['key' => 'clients', 'title' => 'Clients', 'sort_order' => 8, 'is_active' => true, 'bg_type' => 'light', 'padding_top' => 100, 'padding_bottom' => 100],
            ['key' => 'awards', 'title' => 'Awards', 'sort_order' => 9, 'is_active' => true, 'bg_type' => 'none', 'padding_top' => 100, 'padding_bottom' => 100],
            ['key' => 'gallery', 'title' => 'Gallery', 'sort_order' => 10, 'is_active' => true, 'bg_type' => 'none', 'padding_top' => 100, 'padding_bottom' => 100],
            ['key' => 'cta', 'title' => 'CTA', 'sort_order' => 11, 'is_active' => true, 'bg_type' => 'dark', 'padding_top' => 80, 'padding_bottom' => 80],
        ];
        foreach ($sections as $s) {
            HomepageSection::updateOrCreate(['key' => $s['key']], $s);
        }
    }

    private function seedHeaderBanner(): void
    {
        $this->command->info('Seeding header banner...');
        $existing = HeaderBanner::where('status', 'active')->first();
        if (!$existing) {
            HeaderBanner::create(['title' => 'Welcome', 'content' => 'A 100% export oriented composite knit garments manufacturer & exporter', 'link' => '#feature', 'status' => 'active']);
        }
    }
}
