<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use App\Models\CustomFieldDefinition;
use App\Models\Post;
use App\Models\Slider;
use App\Models\Menu;
use App\Models\Page;
use App\Models\Notice;
use App\Models\HeaderBanner;
use App\Models\FooterContent;
use App\Models\ContactConfig;
use App\Models\Subscriber;
use App\Models\ContactSubmission;
use App\Models\JobCircular;
use App\Models\LiveDataPlan;
use App\Models\ImageGallery;
use App\Models\VideoGallery;
use App\Models\ProductCategory;
use App\Models\Product;
use App\Models\DownloadableDocument;
use App\Models\HomepageSection;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // --- 1. Create Permissions ---
        $modules = [
            'roles' => ['view', 'create', 'edit', 'delete'],
            'users' => ['view', 'create', 'edit', 'delete'],
            'custom_fields' => ['view', 'create', 'edit', 'delete'],
            'posts' => ['view', 'create', 'edit', 'delete', 'publish'],
            'pages' => ['view', 'create', 'edit', 'delete', 'publish'],
            'sliders' => ['view', 'create', 'edit', 'delete'],
            'menus' => ['view', 'create', 'edit', 'delete'],
            'notices' => ['view', 'create', 'edit', 'delete'],
            'header_banners' => ['view', 'manage'],
            'footer_contents' => ['view', 'manage'],
            'contact_configs' => ['view', 'manage'],
            'subscribers' => ['view', 'manage'],
            'contact_submissions' => ['view', 'reply', 'delete'],
            'job_circulars' => ['view', 'create', 'edit', 'delete'],
            'resumes' => ['view', 'manage', 'download'],
            'live_data_plans' => ['view', 'create', 'edit', 'delete', 'execute'],
            'image_galleries' => ['view', 'create', 'edit', 'delete'],
            'video_galleries' => ['view', 'create', 'edit', 'delete'],
            'bans' => ['view', 'create', 'revoke'],
            'product_categories' => ['view', 'create', 'edit', 'delete'],
            'products' => ['view', 'create', 'edit', 'delete'],
            'downloadable_documents' => ['view', 'create', 'edit', 'delete'],
            'clients' => ['view', 'create', 'edit', 'delete'],
            'award_certifications' => ['view', 'create', 'edit', 'delete'],
        ];

        $permissionInstances = [];
        foreach ($modules as $module => $actions) {
            foreach ($actions as $action) {
                $permName = "{$action}-{$module}";
                $displayName = ucwords(str_replace('-', ' ', $permName));
                $permissionInstances[$permName] = Permission::create([
                    'name' => $permName,
                    'display_name' => $displayName,
                    'description' => "Allows user to {$action} {$module}",
                ]);
            }
        }

        // --- 2. Create Roles ---
        $superAdminRole = Role::create([
            'name' => 'super-admin',
            'display_name' => 'Super Administrator',
            'description' => 'Unrestricted access to all modules and configurations.',
        ]);

        $editorRole = Role::create([
            'name' => 'editor',
            'display_name' => 'Content Editor',
            'description' => 'Can manage posts, pages, sliders, notices, galleries, and content planning.',
        ]);

        $moderatorRole = Role::create([
            'name' => 'moderator',
            'display_name' => 'Community Moderator',
            'description' => 'Can manage banned items, contact submissions, job resumes, and subscribers.',
        ]);

        // --- 3. Assign Permissions to Roles ---
        // Super Admin gets all permissions (though model bypassed, let's link them explicitly too)
        $superAdminRole->permissions()->attach(Permission::all());

        // Editor permissions
        $editorModules = ['posts', 'pages', 'sliders', 'menus', 'notices', 'header_banners', 'footer_contents', 'image_galleries', 'video_galleries', 'live_data_plans', 'product_categories', 'products', 'downloadable_documents'];
        foreach ($editorModules as $mod) {
            foreach ($modules[$mod] as $act) {
                $editorRole->permissions()->attach($permissionInstances["{$act}-{$mod}"]);
            }
        }

        // Moderator permissions
        $moderatorModules = ['bans', 'contact_submissions', 'subscribers', 'resumes', 'job_circulars'];
        foreach ($moderatorModules as $mod) {
            foreach ($modules[$mod] as $act) {
                $moderatorRole->permissions()->attach($permissionInstances["{$act}-{$mod}"]);
            }
        }
        // Also give view access to standard content for reference
        $moderatorRole->permissions()->attach($permissionInstances['view-posts']);
        $moderatorRole->permissions()->attach($permissionInstances['view-pages']);
        $moderatorRole->permissions()->attach($permissionInstances['view-clients']);
        $moderatorRole->permissions()->attach($permissionInstances['view-award_certifications']);

        // --- 4. Create Default Users ---
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@texeurop.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $superAdmin->roles()->attach($superAdminRole);

        $editorUser = User::create([
            'name' => 'John Editor',
            'email' => 'editor@gmail.com',
            'password' => Hash::make('editor123'),
            'email_verified_at' => now(),
        ]);
        $editorUser->roles()->attach($editorRole);

        $moderatorUser = User::create([
            'name' => 'Sarah Moderator',
            'email' => 'moderator@gmail.com',
            'password' => Hash::make('moderator123'),
            'email_verified_at' => now(),
        ]);
        $moderatorUser->roles()->attach($moderatorRole);

        // --- 5. Create Sample Custom Field Definitions ---
        CustomFieldDefinition::create([
            'module' => 'posts',
            'field_name' => 'subtitle',
            'field_label' => 'Sub Title',
            'field_type' => 'text',
            'validation_rules' => 'nullable|string|max:255',
            'order' => 1
        ]);

        CustomFieldDefinition::create([
            'module' => 'posts',
            'field_name' => 'read_time',
            'field_label' => 'Read Time (Minutes)',
            'field_type' => 'number',
            'validation_rules' => 'nullable|integer|min:1',
            'order' => 2
        ]);

        CustomFieldDefinition::create([
            'module' => 'job_circulars',
            'field_name' => 'department',
            'field_label' => 'Department',
            'field_type' => 'select',
            'options' => "IT & Software\nGarment Production\nMarketing & Sales\nAdministration",
            'validation_rules' => 'required|string',
            'order' => 1
        ]);

        // --- 6. Create Comprehensive Bangladeshi Garment Factory Sample Data ---

        // === SLIDERS ===
        Slider::create([
            'title' => "Bangladesh's Premier Textile & Apparel Manufacturer",
            'image' => 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=1600&auto=format&fit=crop',
            'link' => '/sustainability',
            'order' => 1,
            'status' => 'active',
        ]);

        Slider::create([
            'title' => 'Excellence in Sustainable Garment Production',
            'image' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=1600&auto=format&fit=crop',
            'link' => '/sustainability',
            'order' => 2,
            'status' => 'active',
        ]);

        Slider::create([
            'title' => 'Vertically Integrated From Yarn to Garment',
            'image' => 'https://images.unsplash.com/photo-1581783898377-1c85bf937427?q=80&w=1600&auto=format&fit=crop',
            'link' => '/about',
            'order' => 3,
            'status' => 'active',
        ]);

        // === BLOG POSTS ===
        Post::create([
            'title' => 'TexEurop Achieves LEED Green Factory Certification',
            'slug' => 'texeurop-achieves-leed-green-factory-certification',
            'content' => '<p>We are proud to announce that TexEurop\'s primary manufacturing complex in Uttara, Dhaka has achieved LEED (Leadership in Energy and Environmental Design) certification from the U.S. Green Building Council.</p><p>This milestone reflects our commitment to sustainable manufacturing practices, energy-efficient building design, and environmental stewardship. Our facility features 1.5MW of rooftop solar panels, rainwater harvesting systems, and natural lighting throughout the production floors.</p><p>As one of the few garment factories in Bangladesh with LEED certification, TexEurop continues to lead the industry in green manufacturing initiatives. This achievement positions us as a preferred partner for global brands seeking environmentally responsible supply chain partners.</p>',
            'image' => 'https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?q=80&w=800&auto=format&fit=crop',
            'status' => 'published',
            'custom_fields' => ['subtitle' => 'Leading Bangladesh\'s Green Manufacturing Revolution', 'read_time' => 5],
        ]);

        Post::create([
            'title' => 'New Organic Cotton Sourcing Partnership with Chittagong Farmers',
            'slug' => 'new-organic-cotton-sourcing-partnership',
            'content' => '<p>TexEurop has signed a landmark partnership with organic cotton farming cooperatives in the Chittagong Hill Tracts region of Bangladesh. This direct sourcing initiative ensures traceability from farm to factory while supporting local farming communities.</p><p>The partnership covers over 500 acres of certified organic cotton cultivation, providing fair-trade premiums to more than 200 farming families. This initiative supports our GOTS certification and ensures our customers receive fully traceable, ethically sourced organic textiles.</p><p>Under this agreement, TexEurop will provide technical assistance and training to farmers on sustainable agriculture practices, while guaranteeing purchase of their certified organic cotton harvest at premium prices.</p>',
            'image' => 'https://images.unsplash.com/photo-1523362628745-0c100fb9f20b?q=80&w=800&auto=format&fit=crop',
            'status' => 'published',
            'custom_fields' => ['subtitle' => 'Supporting Local Communities Through Fair Trade', 'read_time' => 4],
        ]);

        Post::create([
            'title' => 'Zero Discharge ETP: Our Water Stewardship Journey',
            'slug' => 'zero-discharge-etp-water-stewardship',
            'content' => '<p>Water is a precious resource, and in the textile industry, responsible water management is critical. At TexEurop, our biological Effluent Treatment Plant (ETP) processes 100% of our industrial wastewater, achieving zero liquid discharge.</p><p>Our advanced ETP uses biological treatment processes including activated sludge, membrane bioreactors, and reverse osmosis to treat dyeing wastewater to potable water standards. The treated water is recycled back into our dyeing operations, reducing freshwater consumption by 85%.</p><p>This closed-loop water system not only eliminates toxic discharges into Bangladesh\'s waterways but also significantly reduces our operational costs, making sustainable manufacturing economically viable.</p>',
            'image' => 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?q=80&w=800&auto=format&fit=crop',
            'status' => 'published',
            'custom_fields' => ['subtitle' => 'Achieving Zero Liquid Discharge in Dyeing Operations', 'read_time' => 6],
        ]);

        Post::create([
            'title' => 'Industry 4.0: Smart Factory Automation at TexEurop',
            'slug' => 'industry-4-smart-factory-automation',
            'content' => '<p>TexEurop is embracing Industry 4.0 with the deployment of IoT-enabled production monitoring, AI-powered quality control, and automated fabric cutting systems across our manufacturing floors.</p><p>Our new smart factory initiative includes real-time production dashboards, automated defect detection using machine vision, and predictive maintenance systems that reduce downtime by 40%.</p>',
            'image' => 'https://images.unsplash.com/photo-1565043666747-69f6646db940?q=80&w=800&auto=format&fit=crop',
            'status' => 'published',
            'custom_fields' => ['subtitle' => 'Embracing Smart Manufacturing', 'read_time' => 3],
        ]);

        // === NOTICES ===
        Notice::create([
            'title' => 'Eid Ul Adha Holiday Notice 2026',
            'content' => 'TexEurop factory will remain closed from June 5-10, 2026 for Eid Ul Adha holidays. Production will resume on June 11, 2026. All urgent orders will be prioritized upon reopening.',
            'status' => 'active',
        ]);

        Notice::create([
            'title' => 'New Production Line Inauguration',
            'content' => 'We are pleased to announce the inauguration of our new denim production line with capacity of 2 million pieces per year. The new facility features automated washing, laser finishing, and sustainable indigo dyeing technology.',
            'status' => 'active',
        ]);

        Notice::create([
            'title' => 'Annual Worker Health Camp',
            'content' => 'Annual health screening camp for all factory workers will be held on July 20-25, 2026 at our in-factory medical center. Free health checkups, eye tests, and dental consultations will be provided.',
            'status' => 'active',
        ]);

        // === HEADER BANNER ===
        HeaderBanner::create([
            'title' => 'OEKO-TEX & GOTS Certified Manufacturing',
            'content' => 'Premium quality garments with international certifications. Book your production batch today!',
            'link' => '/contact',
            'status' => 'active',
        ]);

        // === FOOTER CONTENT ===
        FooterContent::create([
            'title' => 'Main Footer Config',
            'content_json' => [
                'copyright' => '© 2026 TexEurop Ltd. All rights reserved. | A leading textile manufacturer of Bangladesh.',
                'facebook_link' => 'https://facebook.com/texeurop',
                'twitter_link' => 'https://twitter.com/texeurop',
                'linkedin_link' => 'https://linkedin.com/company/texeurop',
            ],
            'status' => 'active',
        ]);

        // === CONTACT CONFIG ===
        ContactConfig::create([
            'title' => 'TexEurop Head Office',
            'address' => 'Plot 12, Sector 3, Uttara, Dhaka-1230, Bangladesh',
            'phone' => '+880 2 8932456',
            'email' => 'info@texeurop.com',
            'map_iframe' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3648.384661783457!2d90.39755107612711!3d23.87599042456953!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755c43d6796cbb7%3A0xc39f83a45c792138!2sUttara%20Sector%203%20Park!5e0!3m2!1sen!2sbd!4v1700000000000!5m2!1sen!2sbd" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>',
            'social_links' => [
                'facebook' => 'https://facebook.com/texeurop',
                'linkedin' => 'https://linkedin.com/company/texeurop',
            ],
        ]);

        // === JOB CIRCULARS ===
        JobCircular::create([
            'title' => 'Senior Merchandiser - Knitwear Division',
            'description' => 'TexEurop is seeking an experienced Senior Merchandiser to manage key European and North American client accounts for our knitwear division. The role involves product development, production planning, and quality assurance coordination.',
            'requirements' => "5+ years experience in knitwear merchandising\nExcellent English communication skills\nStrong knowledge of fabric development and garment construction\nExperience with international buyer compliance requirements\nProficiency in MS Office and merchandising software",
            'salary_range' => 'BDT 80,000 - 120,000 / Month',
            'deadline' => now()->addDays(30),
            'status' => 'active',
            'custom_fields' => ['department' => 'Merchandising'],
        ]);

        JobCircular::create([
            'title' => 'Quality Assurance Manager',
            'description' => 'We are looking for a Quality Assurance Manager to lead our quality control team. The role oversees inline and final inspections, AQL standards compliance, and continuous improvement initiatives.',
            'requirements' => "7+ years QA experience in garment manufacturing\nLead auditor certification (ISO 9001, Oeko-Tex)\nStrong analytical and problem-solving skills\nKnowledge of international quality standards",
            'salary_range' => 'BDT 100,000 - 150,000 / Month',
            'deadline' => now()->addDays(45),
            'status' => 'active',
            'custom_fields' => ['department' => 'Quality Assurance'],
        ]);

        JobCircular::create([
            'title' => 'Production Planning Executive',
            'description' => 'Join our production planning team to coordinate production schedules, manage capacity allocation, and ensure on-time delivery of orders to international buyers.',
            'requirements' => "2-4 years experience in garment production planning\nStrong organizational and communication skills\nKnowledge of ERP systems and production workflow management",
            'salary_range' => 'BDT 45,000 - 65,000 / Month',
            'deadline' => now()->addDays(20),
            'status' => 'active',
            'custom_fields' => ['department' => 'Garment Production'],
        ]);

        JobCircular::create([
            'title' => 'Dyeing Machine Operator - Senior',
            'description' => 'Experienced dyeing machine operators required for our fabric processing unit. Must have experience with jet dyeing machines and color matching processes.',
            'requirements' => "3+ years operating jet dyeing machines\nKnowledge of reactive and disperse dyes\nUnderstanding of color matching and shade continuity\nExperience with ETP operations is a plus",
            'salary_range' => 'BDT 35,000 - 50,000 / Month',
            'deadline' => now()->addDays(15),
            'status' => 'active',
            'custom_fields' => ['department' => 'Textile Processing'],
        ]);

        // === NAVIGATION MENU ===
        Menu::create([
            'name' => 'Main Navigation Menu',
            'slug' => 'main-navigation-menu',
            'location' => 'header',
            'items' => [
                [
                    'title' => 'Home',
                    'url' => '/',
                    'target' => '_self',
                    'children' => [],
                ],
                [
                    'title' => 'About Us',
                    'url' => '#',
                    'target' => '_self',
                    'children' => [
                        ['title' => 'Company Overview', 'url' => '/about', 'target' => '_self'],
                        ['title' => 'Our Factories', 'url' => '/factories', 'target' => '_self'],
                        ['title' => 'Certifications', 'url' => '/certifications', 'target' => '_self'],
                    ],
                ],
                [
                    'title' => 'Divisions',
                    'url' => '#',
                    'target' => '_self',
                    'children' => [
                        ['title' => 'Apparel Manufacturing', 'url' => '/apparel', 'target' => '_self'],
                        ['title' => 'Textiles & Spinning', 'url' => '/textiles', 'target' => '_self'],
                        ['title' => 'R&D Innovation Lab', 'url' => '/innovation', 'target' => '_self'],
                    ],
                ],
                [
                    'title' => 'Sustainability',
                    'url' => '/sustainability',
                    'target' => '_self',
                    'children' => [],
                ],
                [
                    'title' => 'Catalog',
                    'url' => '/catalog',
                    'target' => '_self',
                    'children' => [],
                ],
                [
                    'title' => 'Careers',
                    'url' => '/careers',
                    'target' => '_self',
                    'children' => [],
                ],
                [
                    'title' => 'Contact',
                    'url' => '/contact',
                    'target' => '_self',
                    'children' => [],
                ],
            ],
        ]);

        // === DYNAMIC PAGES ===
        Page::create([
            'title' => 'About TexEurop',
            'slug' => 'about',
            'status' => 'published',
            'content_layout' => [
                [
                    'type' => 'content_block',
                    'title' => 'Our Legacy of Textile Excellence',
                    'content' => '<p>Established in 1995, TexEurop has grown from a small weaving unit to one of Bangladesh\'s leading vertically integrated textile and apparel manufacturers. Over 30 years, we have built a reputation for quality, reliability, and sustainable manufacturing practices.</p><p>Our state-of-the-art manufacturing complex in Uttara, Dhaka houses spinning, knitting, dyeing, cutting, sewing, and finishing operations under one roof, providing complete vertical integration from yarn to finished garments.</p>',
                ],
                [
                    'type' => 'box',
                    'bg_color' => '#003849',
                    'text_color' => '#ffffff',
                    'padding' => '25',
                    'content' => 'ISO 9001:2015 | GOTS Certified | Oeko-Tex Standard 100 | WRAP | BSCI | SEDEX | LEED Green Building',
                ],
                [
                    'type' => 'image',
                    'url' => 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=800&auto=format&fit=crop',
                    'caption' => 'TexEurop Main Manufacturing Complex - Uttara, Dhaka',
                ],
                [
                    'type' => 'content_block',
                    'title' => 'Our Manufacturing Capabilities',
                    'content' => '<p><strong>Spinning Unit:</strong> 30,000 spindles producing combed and carded cotton yarn (Ne 20s to Ne 60s) with organic and BCI cotton certifications.</p><p><strong>Knitting Unit:</strong> Circular and flat knitting machines producing single jersey, rib, pique, interlock, fleece, and terry fabrics.</p><p><strong>Dyeing Unit:</strong> High-temperature jet dyeing machines with capacity of 40 tons/day, certified for zero liquid discharge.</p><p><strong>Garment Unit:</strong> 400+ sewing machines, automated cutting systems, and CAD marking producing 35 million pieces annually.</p>',
                ],
                [
                    'type' => 'link',
                    'text' => 'View Our Sustainability Report',
                    'url' => '/sustainability',
                    'target' => '_self',
                ],
            ],
        ]);

        // === SUBSCRIBERS ===
        Subscriber::create(['email' => 'textile.buyer@european-retail.com', 'status' => 'subscribed']);
        Subscriber::create(['email' => 'sourcing.manager@globalfashion.co', 'status' => 'subscribed']);

        // === CONTACT SUBMISSIONS ===
        ContactSubmission::create([
            'name' => 'Marcus Weber',
            'email' => 'm.weber@european-fashion.de',
            'subject' => 'Inquiry for Organic Cotton T-Shirt Production',
            'message' => 'Hello TexEurop team, we are a German fashion retailer looking for a reliable manufacturing partner for 50,000 units of GOTS-certified organic cotton t-shirts. We would like to know your MOQ, production lead time, and pricing structure. Please share your product catalog and certification documents.',
            'status' => 'unread',
        ]);

        ContactSubmission::create([
            'name' => 'Sarah Johnson',
            'email' => 'sarah.j@usapparel.com',
            'subject' => 'Sustainable Denim Production Partnership',
            'message' => 'We are interested in establishing a long-term manufacturing partnership for sustainable denim jeans. Our brand focuses on eco-friendly products and we require WRAP and BSCI certified production facilities. Could you please provide information about your denim washing capabilities and sustainable finishing options?',
            'status' => 'unread',
        ]);

        // === IMAGE GALLERY ===
        ImageGallery::create([
            'title' => 'Spinning Unit - 30,000 Spindles',
            'image_path' => 'https://images.unsplash.com/photo-1581783898377-1c85bf937427?q=80&w=600&auto=format&fit=crop',
            'category' => 'Spinning',
            'status' => 'active',
        ]);

        ImageGallery::create([
            'title' => 'Circular Knitting Section',
            'image_path' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=600&auto=format&fit=crop',
            'category' => 'Knitting',
            'status' => 'active',
        ]);

        ImageGallery::create([
            'title' => 'Jet Dyeing Machines',
            'image_path' => 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=600&auto=format&fit=crop',
            'category' => 'Dyeing',
            'status' => 'active',
        ]);

        ImageGallery::create([
            'title' => 'Garment Sewing Floor',
            'image_path' => 'https://images.unsplash.com/photo-1523362628745-0c100fb9f20b?q=80&w=600&auto=format&fit=crop',
            'category' => 'Sewing',
            'status' => 'active',
        ]);

        ImageGallery::create([
            'title' => 'Quality Control Inspection',
            'image_path' => 'https://images.unsplash.com/photo-1565043666747-69f6646db940?q=80&w=600&auto=format&fit=crop',
            'category' => 'Quality',
            'status' => 'active',
        ]);

        ImageGallery::create([
            'title' => 'Effluent Treatment Plant (ETP)',
            'image_path' => 'https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?q=80&w=600&auto=format&fit=crop',
            'category' => 'Sustainability',
            'status' => 'active',
        ]);

        // === VIDEO GALLERY ===
        VideoGallery::create([
            'title' => 'TexEurop Factory Tour 2026',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'thumbnail_path' => 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=500&auto=format&fit=crop',
            'category' => 'Factory Tour',
            'status' => 'active',
        ]);

        VideoGallery::create([
            'title' => 'Sustainability at TexEurop',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'thumbnail_path' => 'https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?q=80&w=500&auto=format&fit=crop',
            'category' => 'Sustainability',
            'status' => 'active',
        ]);

        // === SOCIAL MEDIA PLANS ===
        LiveDataPlan::create([
            'platform' => 'facebook',
            'title' => 'LEED Green Certification Announcement',
            'post_content' => 'Exciting news! TexEurop has achieved LEED Green Building certification for our Uttara manufacturing complex. We are now one of the few garment factories in Bangladesh with this prestigious international certification. #SustainableFashion #GreenManufacturing #BangladeshTextile #TexEurop',
            'scheduled_at' => now()->addDays(2),
            'status' => 'planned',
        ]);

        LiveDataPlan::create([
            'platform' => 'linkedin',
            'title' => 'New Organic Cotton Partnership',
            'post_content' => 'TexEurop is proud to announce a direct sourcing partnership with organic cotton farming cooperatives in Chittagong. This initiative supports 200+ farming families while ensuring full traceability in our supply chain. #OrganicCotton #SustainableSupplyChain #FairTrade',
            'scheduled_at' => now()->addDays(5),
            'status' => 'planned',
        ]);

        // === PRODUCT CATEGORIES ===
        $catFormal = ProductCategory::create([
            'name' => 'Formal Wear',
            'slug' => 'formal-wear',
            'description' => 'Premium formal dress shirts, suits, and business attire crafted with fine cotton and modern tailoring for corporate professionals worldwide.',
            'image' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?q=80&w=600&auto=format&fit=crop',
            'order' => 1,
            'status' => 'active',
        ]);

        $catActive = ProductCategory::create([
            'name' => 'Active Wear',
            'slug' => 'active-wear',
            'description' => 'High-performance sportswear, gym apparel, and outdoor clothing featuring moisture-wicking fabrics and ergonomic designs.',
            'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?q=80&w=600&auto=format&fit=crop',
            'order' => 2,
            'status' => 'active',
        ]);

        $catDenim = ProductCategory::create([
            'name' => 'Denim Collection',
            'slug' => 'denim-collection',
            'description' => 'Premium denim jeans, jackets, and shorts with sustainable washing techniques and modern fits for global fashion brands.',
            'image' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?q=80&w=600&auto=format&fit=crop',
            'order' => 3,
            'status' => 'active',
        ]);

        $catKnitwear = ProductCategory::create([
            'name' => 'Knitwear',
            'slug' => 'knitwear',
            'description' => 'Circular and flat knitted garments including t-shirts, polos, hoodies, and sweatshirts in organic and conventional cotton.',
            'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?q=80&w=600&auto=format&fit=crop',
            'order' => 4,
            'status' => 'active',
        ]);

        $catWorkwear = ProductCategory::create([
            'name' => 'Workwear',
            'slug' => 'workwear',
            'description' => 'Durable industrial uniforms, safety garments, and protective work clothing meeting international safety standards.',
            'image' => 'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?q=80&w=600&auto=format&fit=crop',
            'order' => 5,
            'status' => 'active',
        ]);

        $catNightwear = ProductCategory::create([
            'name' => 'Night Wear',
            'slug' => 'night-wear',
            'description' => 'Comfortable pajamas, loungewear, and sleepwear collections designed for comfort with soft-touch fabrics.',
            'image' => 'https://images.unsplash.com/photo-1434389677669-e08b4cda3a89?q=80&w=600&auto=format&fit=crop',
            'order' => 6,
            'status' => 'active',
        ]);

        // === PRODUCTS ===
        Product::create([
            'product_category_id' => $catFormal->id,
            'name' => 'Classic Oxford Dress Shirt',
            'slug' => 'classic-oxford-dress-shirt',
            'description' => 'Traditional Oxford cloth button-down shirt with a structured collar and single chest pocket. Available in solids and stripes.',
            'image' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?q=80&w=400&auto=format&fit=crop',
            'sku' => 'TE-FW-001',
            'fabric_type' => '100% Cotton Oxford',
            'moq' => '1,000 pcs',
            'lead_time' => '45-60 days',
            'order' => 1,
            'status' => 'active',
        ]);

        Product::create([
            'product_category_id' => $catFormal->id,
            'name' => 'Premium Poplin Business Shirt',
            'slug' => 'premium-poplin-business-shirt',
            'description' => 'Smooth poplin weave business shirt with wrinkle-free finish. Slim and regular fit options available.',
            'image' => 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?q=80&w=400&auto=format&fit=crop',
            'sku' => 'TE-FW-002',
            'fabric_type' => 'Cotton Poplin',
            'moq' => '500 pcs',
            'lead_time' => '30-45 days',
            'order' => 2,
            'status' => 'active',
        ]);

        Product::create([
            'product_category_id' => $catActive->id,
            'name' => 'Performance Dry-Fit T-Shirt',
            'slug' => 'performance-dry-fit-t-shirt',
            'description' => 'Lightweight moisture-wicking athletic t-shirt with flatlock seams and reflective details for running and training.',
            'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?q=80&w=400&auto=format&fit=crop',
            'sku' => 'TE-AW-001',
            'fabric_type' => 'Polyester Mesh',
            'moq' => '2,000 pcs',
            'lead_time' => '30-40 days',
            'order' => 1,
            'status' => 'active',
        ]);

        Product::create([
            'product_category_id' => $catActive->id,
            'name' => 'Yoga Leggings with Pocket',
            'slug' => 'yoga-leggings-with-pocket',
            'description' => 'High-waist compression yoga leggings with side pocket, 4-way stretch fabric, and squat-proof design.',
            'image' => 'https://images.unsplash.com/photo-1506629082955-511b1aa562c8?q=80&w=400&auto=format&fit=crop',
            'sku' => 'TE-AW-002',
            'fabric_type' => 'Nylon Spandex',
            'moq' => '1,000 pcs',
            'lead_time' => '35-50 days',
            'order' => 2,
            'status' => 'active',
        ]);

        Product::create([
            'product_category_id' => $catDenim->id,
            'name' => 'Slim Fit Stretch Jeans',
            'slug' => 'slim-fit-stretch-jeans',
            'description' => 'Modern slim-fit jeans with 2% elastane for comfort stretch. Available in indigo, black, and stone wash finishes.',
            'image' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?q=80&w=400&auto=format&fit=crop',
            'sku' => 'TE-DC-001',
            'fabric_type' => 'Cotton Denim 12oz',
            'moq' => '1,500 pcs',
            'lead_time' => '50-70 days',
            'order' => 1,
            'status' => 'active',
        ]);

        Product::create([
            'product_category_id' => $catKnitwear->id,
            'name' => 'Organic Cotton Polo Shirt',
            'slug' => 'organic-cotton-polo-shirt',
            'description' => 'GOTS certified organic cotton polo with ribbed collar and cuffs. Piqué knit construction for breathable comfort.',
            'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?q=80&w=400&auto=format&fit=crop',
            'sku' => 'TE-KW-001',
            'fabric_type' => 'Organic Cotton Piqué',
            'moq' => '1,000 pcs',
            'lead_time' => '30-45 days',
            'order' => 1,
            'status' => 'active',
        ]);

        Product::create([
            'product_category_id' => $catWorkwear->id,
            'name' => 'Industrial Safety Coverall',
            'slug' => 'industrial-safety-coverall',
            'description' => 'Heavy-duty cotton-polyester blend coverall with reflective tape, multiple tool pockets, and reinforced knees.',
            'image' => 'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?q=80&w=400&auto=format&fit=crop',
            'sku' => 'TE-WW-001',
            'fabric_type' => 'Cotton Polyester 65/35',
            'moq' => '500 pcs',
            'lead_time' => '30-40 days',
            'order' => 1,
            'status' => 'active',
        ]);

        // === DOWNLOADABLE DOCUMENTS ===
        DownloadableDocument::create([
            'title' => 'Company Profile',
            'slug' => 'company-profile',
            'description' => 'Get a detailed insight about TexEurop from our comprehensive company profile. Learn about our history, capabilities, certifications, and global presence.',
            'file_path' => 'uploads/documents/company-profile.pdf',
            'file_type' => 'pdf',
            'category' => 'company_profile',
            'icon' => 'fa-solid fa-building',
            'order' => 1,
            'status' => 'active',
        ]);

        DownloadableDocument::create([
            'title' => 'Sustainability Report 2024',
            'slug' => 'sustainability-report-2024',
            'description' => 'Download TexEurop sustainability report detailing our environmental initiatives, social responsibility programs, and governance practices.',
            'file_path' => 'uploads/documents/sustainability-report.pdf',
            'file_type' => 'pdf',
            'category' => 'sustainability',
            'icon' => 'fa-solid fa-leaf',
            'order' => 2,
            'status' => 'active',
        ]);

        DownloadableDocument::create([
            'title' => 'Environmental Policy',
            'slug' => 'environmental-policy',
            'description' => 'Download TexEurop Environmental Policy document outlining our commitment to zero discharge, renewable energy, and carbon neutrality.',
            'file_path' => 'uploads/documents/environmental-policy.pdf',
            'file_type' => 'pdf',
            'category' => 'environmental_policy',
            'icon' => 'fa-solid fa-seedling',
            'order' => 3,
            'status' => 'active',
        ]);

        DownloadableDocument::create([
            'title' => 'Product Catalog 2024',
            'slug' => 'product-catalog-2024',
            'description' => 'Complete product catalog showcasing our full range of textile and apparel manufacturing capabilities.',
            'file_path' => 'uploads/documents/product-catalog.pdf',
            'file_type' => 'pdf',
            'category' => 'general',
            'icon' => 'fa-solid fa-book-open',
            'order' => 4,
            'status' => 'active',
        ]);

        // === HOMEPAGE SECTIONS (Default Layout) ===
        $defaultSections = [
            ['key' => 'hero_slider', 'title' => 'Hero Slider', 'sort_order' => 0, 'is_active' => true, 'bg_type' => 'default', 'padding_top' => '0', 'padding_bottom' => '0'],
            ['key' => 'statistics', 'title' => 'Statistics Bar', 'sort_order' => 1, 'is_active' => true, 'bg_type' => 'default', 'padding_top' => '0', 'padding_bottom' => '0'],
            ['key' => 'about', 'title' => 'About / Corporate At Glance', 'sort_order' => 2, 'is_active' => true, 'bg_type' => 'default', 'padding_top' => '100', 'padding_bottom' => '100'],
            ['key' => 'divisions', 'title' => 'Business Divisions', 'sort_order' => 3, 'is_active' => true, 'bg_type' => 'alt', 'padding_top' => '100', 'padding_bottom' => '100'],
            ['key' => 'why_choose_us', 'title' => 'Why Choose Us', 'sort_order' => 4, 'is_active' => true, 'bg_type' => 'default', 'padding_top' => '100', 'padding_bottom' => '100'],
            ['key' => 'sustainability', 'title' => 'Sustainability Preview', 'sort_order' => 5, 'is_active' => true, 'bg_type' => 'dark', 'padding_top' => '100', 'padding_bottom' => '100'],
            ['key' => 'news_notices', 'title' => 'News & Notices', 'sort_order' => 6, 'is_active' => true, 'bg_type' => 'default', 'padding_top' => '100', 'padding_bottom' => '100'],
            ['key' => 'clients', 'title' => 'Clients & Partners', 'sort_order' => 7, 'is_active' => true, 'bg_type' => 'alt', 'padding_top' => '100', 'padding_bottom' => '100'],
            ['key' => 'awards', 'title' => 'Awards & Certifications', 'sort_order' => 8, 'is_active' => true, 'bg_type' => 'default', 'padding_top' => '100', 'padding_bottom' => '100'],
            ['key' => 'gallery', 'title' => 'Media Gallery', 'sort_order' => 9, 'is_active' => true, 'bg_type' => 'default', 'padding_top' => '100', 'padding_bottom' => '100'],
            ['key' => 'cta', 'title' => 'Call To Action', 'sort_order' => 10, 'is_active' => true, 'bg_type' => 'dark', 'padding_top' => '80', 'padding_bottom' => '80'],
        ];
        foreach ($defaultSections as $sec) {
            HomepageSection::create($sec);
        }

        // === DEFAULT THEME SETTINGS ===
        $themeDefaults = [
            ['key' => 'color_primary', 'value' => '#003849', 'group' => 'colors', 'type' => 'color'],
            ['key' => 'color_accent', 'value' => '#107eb6', 'group' => 'colors', 'type' => 'color'],
            ['key' => 'color_accent_hover', 'value' => '#0d6a9a', 'group' => 'colors', 'type' => 'color'],
            ['key' => 'color_accent_light', 'value' => '#e8f4f8', 'group' => 'colors', 'type' => 'color'],
            ['key' => 'color_dark', 'value' => '#1a1a2e', 'group' => 'colors', 'type' => 'color'],
            ['key' => 'color_dark_alt', 'value' => '#16213e', 'group' => 'colors', 'type' => 'color'],
            ['key' => 'color_text_main', 'value' => '#2d3748', 'group' => 'colors', 'type' => 'color'],
            ['key' => 'color_text_muted', 'value' => '#6b7a8d', 'group' => 'colors', 'type' => 'color'],
            ['key' => 'color_gold', 'value' => '#c8a951', 'group' => 'colors', 'type' => 'color'],
            ['key' => 'header_style', 'value' => 'default', 'group' => 'layout', 'type' => 'select'],
            ['key' => 'header_layout', 'value' => 'standard', 'group' => 'layout', 'type' => 'select'],
            ['key' => 'footer_style', 'value' => 'default', 'group' => 'layout', 'type' => 'select'],
            ['key' => 'show_top_bar', 'value' => '1', 'group' => 'layout', 'type' => 'toggle'],
            ['key' => 'hero_height', 'value' => '600', 'group' => 'layout', 'type' => 'number'],
            ['key' => 'section_spacing', 'value' => '100', 'group' => 'layout', 'type' => 'number'],
        ];
        foreach ($themeDefaults as $setting) {
            SiteSetting::create($setting);
        }

        // === CLIENTS & PARTNERS ===
        \App\Models\Client::create([
            'name' => 'H&M Group',
            'description' => 'Leading Swedish fashion retailer with global presence, sourcing sustainable garments from Bangladesh.',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/6/6b/H%26M-Logo.svg/1200px-H%26M-Logo.svg.png',
            'website_url' => 'https://www.hm.com',
            'url_link' => 'https://www.hm.com/sustainability',
            'sort_order' => 1,
            'status' => 'active',
        ]);

        \App\Models\Client::create([
            'name' => 'Zara (Inditex)',
            'description' => 'Spanish fashion giant, one of the world\'s largest clothing retailers with fast-fashion supply chain.',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/f/fd/Zara_Logo.svg/1200px-Zara_Logo.svg.png',
            'website_url' => 'https://www.zara.com',
            'url_link' => 'https://www.inditex.com',
            'sort_order' => 2,
            'status' => 'active',
        ]);

        \App\Models\Client::create([
            'name' => 'Primark',
            'description' => 'Irish-British fast-fashion retailer with strong presence in Europe and the US.',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/9/93/Primark_logo.svg/1200px-Primark_logo.svg.png',
            'website_url' => 'https://www.primark.com',
            'url_link' => 'https://www.primark.com/en/our-values',
            'sort_order' => 3,
            'status' => 'active',
        ]);

        \App\Models\Client::create([
            'name' => 'C&A',
            'description' => 'European fashion retail chain with commitment to sustainable and organic cotton sourcing.',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/9/9c/C%26A_Logo_2019.svg/1200px-C%26A_Logo_2019.svg.png',
            'website_url' => 'https://www.c-and-a.com',
            'url_link' => 'https://www.c-and-a.com/sustainability',
            'sort_order' => 4,
            'status' => 'active',
        ]);

        \App\Models\Client::create([
            'name' => 'Decathlon',
            'description' => 'French sporting goods retailer, one of the largest in the world with extensive sourcing from Bangladesh.',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/f/f8/Decathlon_logo.svg/1200px-Decathlon_logo.svg.png',
            'website_url' => 'https://www.decathlon.com',
            'url_link' => 'https://sustainability.decathlon.com',
            'sort_order' => 5,
            'status' => 'active',
        ]);

        \App\Models\Client::create([
            'name' => 'Puma SE',
            'description' => 'German multinational sportswear brand manufacturing performance apparel and footwear.',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/88/Puma_logo.svg/1200px-Puma_logo.svg.png',
            'website_url' => 'https://www.puma.com',
            'url_link' => 'https://about.puma.com/en/sustainability',
            'sort_order' => 6,
            'status' => 'active',
        ]);

        \App\Models\Client::create([
            'name' => 'Adidas AG',
            'description' => 'German sportswear giant sourcing high-performance apparel and footwear from Bangladesh factories.',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/2/24/Adidas_logo.svg/1200px-Adidas_logo.svg.png',
            'website_url' => 'https://www.adidas.com',
            'url_link' => 'https://www.adidas-group.com/en/sustainability',
            'sort_order' => 7,
            'status' => 'active',
        ]);

        \App\Models\Client::create([
            'name' => 'Marks & Spencer',
            'description' => 'British multinational retailer specializing in clothing, home products, and luxury food.',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/3/37/M%26S_logo.svg/1200px-M%26S_logo.svg.png',
            'website_url' => 'https://www.marksandspencer.com',
            'url_link' => 'https://corporate.marksandspencer.com/sustainability',
            'sort_order' => 8,
            'status' => 'active',
        ]);

        \App\Models\Client::create([
            'name' => 'Next PLC',
            'description' => 'British fashion and homeware retailer sourcing quality garments from Bangladesh.',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/af/Next_plc_logo.svg/1200px-Next_plc_logo.svg.png',
            'website_url' => 'https://www.next.co.uk',
            'url_link' => 'https://www.nextplc.co.uk/sustainability',
            'sort_order' => 9,
            'status' => 'active',
        ]);

        \App\Models\Client::create([
            'name' => 'Tommy Hilfiger',
            'description' => 'American premium fashion brand sourcing apparel from Bangladesh for global markets.',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/f/f4/Tommy_Hilfiger_logo.svg/1200px-Tommy_Hilfiger_logo.svg.png',
            'website_url' => 'https://www.tommy.com',
            'url_link' => 'https://pvh.com/sustainability',
            'sort_order' => 10,
            'status' => 'active',
        ]);

        \App\Models\Client::create([
            'name' => 'Calvin Klein (PVH)',
            'description' => 'American lifestyle fashion brand, part of PVH Corp, sourcing from Bangladesh.',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/1/1b/Calvin_Klein_logo.svg/1200px-Calvin_Klein_logo.svg.png',
            'website_url' => 'https://www.calvinklein.com',
            'url_link' => 'https://www.pvh.com/sustainability',
            'sort_order' => 11,
            'status' => 'active',
        ]);

        \App\Models\Client::create([
            'name' => 'Tesco F&F',
            'description' => 'British multinational grocery retailer with in-house F&F clothing brand sourcing from Bangladesh.',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/b/b9/Tesco_Logo.svg/1200px-Tesco_Logo.svg.png',
            'website_url' => 'https://www.tesco.com',
            'url_link' => 'https://www.tesco.com/sustainability',
            'sort_order' => 12,
            'status' => 'active',
        ]);

        // === AWARDS & CERTIFICATIONS ===
        \App\Models\AwardCertification::create([
            'name' => 'OEKO-TEX Standard 100',
            'description' => 'International certification ensuring textiles are free from harmful substances. TexEurop\'s entire production chain is OEKO-TEX Standard 100 certified, guaranteeing consumer safety and product quality.',
            'logo' => 'https://www.oeko-tex.com/static/images/oeko-tex-standard-100-logo.svg',
            'extranet_link' => 'https://www.oeko-tex.com/en/apply-here/standard-100',
            'sort_order' => 1,
            'status' => 'active',
        ]);

        \App\Models\AwardCertification::create([
            'name' => 'GOTS Certification',
            'description' => 'Global Organic Textile Standard certification for organic fiber processing. TexEurop meets strict ecological and social criteria throughout the entire textile supply chain.',
            'logo' => 'https://www.global-standard.org/images/GOTS_Logo_RGB.jpg',
            'extranet_link' => 'https://www.global-standard.org',
            'sort_order' => 2,
            'status' => 'active',
        ]);

        \App\Models\AwardCertification::create([
            'name' => 'ISO 9001:2015',
            'description' => 'International quality management standard ensuring consistent product quality and continuous improvement across all manufacturing operations at TexEurop.',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/5/5c/ISO_9001_logo.svg/1200px-ISO_9001_logo.svg.png',
            'extranet_link' => 'https://www.iso.org/iso-9001-quality-management.html',
            'sort_order' => 3,
            'status' => 'active',
        ]);

        \App\Models\AwardCertification::create([
            'name' => 'WRAP Certification',
            'description' => 'Worldwide Responsible Accredited Production certification demonstrating TexEurop\'s commitment to ethical manufacturing, fair labor practices, and workplace safety.',
            'logo' => 'https://wrapcompliance.org/wp-content/uploads/2020/01/WRAP-Logo.png',
            'extranet_link' => 'https://wrapcompliance.org',
            'sort_order' => 4,
            'status' => 'active',
        ]);

        \App\Models\AwardCertification::create([
            'name' => 'BSCI Certification',
            'description' => 'Business Social Compliance Initiative certification ensuring ethical supply chain management and socially responsible manufacturing at TexEurop facilities.',
            'logo' => 'https://www.amfori.org/sites/default/files/amfori-bSCI-logo.png',
            'extranet_link' => 'https://www.amfori.org/content/bsci',
            'sort_order' => 5,
            'status' => 'active',
        ]);

        \App\Models\AwardCertification::create([
            'name' => 'SEDEX Certification',
            'description' => 'Supplier Ethical Data Exchange membership demonstrating TexEurop\'s ethical trade practices, labor standards, health & safety, and environmental performance.',
            'logo' => 'https://www.sedex.com/wp-content/uploads/2020/05/Sedex-Logo.png',
            'extranet_link' => 'https://www.sedex.com',
            'sort_order' => 6,
            'status' => 'active',
        ]);

        \App\Models\AwardCertification::create([
            'name' => 'LEED Green Building',
            'description' => 'Leadership in Energy and Environmental Design certification for TexEurop\'s eco-friendly factory complex featuring solar panels, rainwater harvesting, and natural lighting.',
            'logo' => 'https://www.usgbc.org/sites/default/files/2020-08/LEED_logo.png',
            'extranet_link' => 'https://www.usgbc.org/leed',
            'sort_order' => 7,
            'status' => 'active',
        ]);

        \App\Models\AwardCertification::create([
            'name' => 'BSTI Certification',
            'description' => 'Bangladesh Standards and Testing Institution certification confirming TexEurop products meet national quality and safety standards for textile products.',
            'logo' => 'https://www.bsti.gov.bd/sites/default/files/bsti-logo.png',
            'extranet_link' => 'https://www.bsti.gov.bd',
            'sort_order' => 8,
            'status' => 'active',
        ]);

        \App\Models\AwardCertification::create([
            'name' => 'BGMEA Member',
            'description' => 'Bangladesh Garment Manufacturers and Exporters Association membership, representing the country\'s leading RMG sector manufacturers and exporters.',
            'logo' => 'https://www.bgmea.com.bd/img/bgmea-logo.png',
            'extranet_link' => 'https://www.bgmea.com.bd',
            'sort_order' => 9,
            'status' => 'active',
        ]);

        \App\Models\AwardCertification::create([
            'name' => 'EPB Registration',
            'description' => 'Export Promotion Bureau registration authorizing TexEurop as an approved garment exporter from Bangladesh to international markets.',
            'logo' => 'https://epb.gov.bd/sites/default/files/epb-logo.png',
            'extranet_link' => 'https://epb.gov.bd',
            'sort_order' => 10,
            'status' => 'active',
        ]);

        // === 20 PAGE BUILDER PAGES ===
        $this->call(PageSeeder::class);

        // === 15 HOMEPAGE LAYOUT TEMPLATES ===
        $this->call(HomepageTemplateSeeder::class);

        // === CONTENT BLOCKS (pillars, certifications, offices) ===
        $this->call(ContentBlockSeeder::class);
    }
}
