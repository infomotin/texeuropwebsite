<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Slider;
use App\Models\Post;
use App\Models\Notice;
use App\Models\HeaderBanner;
use App\Models\FooterContent;
use App\Models\ContactConfig;
use App\Models\JobCircular;
use App\Models\Menu;
use App\Models\Page;
use App\Models\Subscriber;
use App\Models\ContactSubmission;
use App\Models\ImageGallery;
use App\Models\VideoGallery;
use App\Models\LiveDataPlan;
use App\Models\ProductCategory;
use App\Models\Product;
use App\Models\DownloadableDocument;
use App\Models\HomepageSection;
use App\Models\SiteSetting;
use App\Models\CustomFieldDefinition;
use App\Models\Client;
use App\Models\AwardCertification;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- 1. Default Admin with RBAC ---
        $adminRole = Role::create(['name' => 'super-admin', 'display_name' => 'Super Admin', 'description' => 'Full system access']);

        $permissions = [
            'user.create', 'user.read', 'user.update', 'user.delete',
            'role.create', 'role.read', 'role.update', 'role.delete',
            'post.create', 'post.read', 'post.update', 'post.delete',
            'page.create', 'page.read', 'page.update', 'page.delete',
            'product.create', 'product.read', 'product.update', 'product.delete',
            'slider.create', 'slider.read', 'slider.update', 'slider.delete',
            'job.create', 'job.read', 'job.update', 'job.delete',
            'notice.create', 'notice.read', 'notice.update', 'notice.delete',
            'subscriber.read', 'subscriber.delete',
            'contact.read', 'contact.delete',
            'gallery.create', 'gallery.read', 'gallery.update', 'gallery.delete',
            'client.create', 'client.read', 'client.update', 'client.delete',
            'award.create', 'award.read', 'award.update', 'award.delete',
            'document.create', 'document.read', 'document.update', 'document.delete',
            'menu.create', 'menu.read', 'menu.update', 'menu.delete',
            'setting.read', 'setting.update',
            'translation.read', 'translation.update',
            'activity.read',
        ];
        foreach ($permissions as $permName) {
            Permission::create(['name' => $permName, 'display_name' => $permName]);
        }
        $adminRole->permissions()->sync(Permission::all());

        $user = User::create([
            'name' => 'Admin',
            'email' => 'admin@texeurop.com',
            'password' => bcrypt('password'),
        ]);
        $user->roles()->attach($adminRole->id);

        // --- 2. Custom Field Definitions ---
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
            'options' => "IT & Software\nGarment Production\nMarketing & Sales\nAdministration\nMerchandising\nQuality Assurance\nTextile Processing",
            'validation_rules' => 'required|string',
            'order' => 1
        ]);

        // --- 3. Comprehensive Bangladeshi Garment Factory Sample Data ---

        // === SLIDERS ===
        Slider::create([
            'title' => "TexEurop Group — Bangladesh's Trusted RMG Exporter Since 1995",
            'image' => 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=1600&auto=format&fit=crop',
            'link' => '/about',
            'order' => 1,
            'status' => 'active',
        ]);

        Slider::create([
            'title' => 'LEED Platinum Certified Green Factory in Narayanganj EPZ',
            'image' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=1600&auto=format&fit=crop',
            'link' => '/sustainability',
            'order' => 2,
            'status' => 'active',
        ]);

        Slider::create([
            'title' => 'Vertically Integrated — From Yarn to Finished Garment Under One Roof',
            'image' => 'https://images.unsplash.com/photo-1581783898377-1c85bf937427?q=80&w=1600&auto=format&fit=crop',
            'link' => '/products-page',
            'order' => 3,
            'status' => 'active',
        ]);

        Slider::create([
            'title' => 'Supplying Top Fashion Brands Across Europe, USA & Asia',
            'image' => 'https://images.unsplash.com/photo-1523362628745-0c100fb9f20b?q=80&w=1600&auto=format&fit=crop',
            'link' => '/clients',
            'order' => 4,
            'status' => 'active',
        ]);

        // === BLOG POSTS ===
        Post::create([
            'title' => 'TexEurop Achieves LEED Platinum Certification for Narayanganj EPZ Factory',
            'slug' => 'texeurop-achieves-leed-platinum-certification-narayanganj-epz',
            'content' => '<p>TexEurop Group proudly announces that our flagship garment manufacturing complex in Narayanganj Export Processing Zone has earned LEED Platinum certification — the highest rating from the U.S. Green Building Council. This makes us one of the top green garment factories in Bangladesh.</p><p>The facility features 2.2MW of rooftop solar panels generating 40% of our power needs, a rainwater harvesting system collecting 5 million litres annually, and a biological ETP achieving zero liquid discharge. Natural lighting and energy-efficient HVAC systems reduce overall energy consumption by 35%.</p><p>With this certification, TexEurop strengthens its position as a preferred sustainable sourcing partner for environmentally conscious global brands.</p>',
            'image' => 'https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?q=80&w=800&auto=format&fit=crop',
            'status' => 'published',
            'custom_fields' => ['subtitle' => 'Leading Bangladesh\'s Green Manufacturing Movement', 'read_time' => 5],
        ]);

        Post::create([
            'title' => 'Direct Organic Cotton Partnership with Farmers in Kushtia & Chuadanga',
            'slug' => 'direct-organic-cotton-partnership-kushtia-chuadanga',
            'content' => '<p>TexEurop has signed a landmark direct sourcing agreement with organic cotton farming cooperatives in Kushtia and Chuadanga districts of Bangladesh. This initiative bypasses intermediaries, ensuring traceability from field to factory while securing fair prices for farmers.</p><p>The partnership covers 1,200 acres of certified organic cotton land, supporting over 350 farming families with fair-trade premiums, technical training on sustainable agriculture, and guaranteed purchase agreements at premium rates. All cotton is GOTS certified and fully traceable via blockchain.</p><p>This initiative is part of TexEurop\'s commitment to sourcing 50% of our cotton requirements from certified organic and regenerative sources by 2028.</p>',
            'image' => 'https://images.unsplash.com/photo-1523362628745-0c100fb9f20b?q=80&w=800&auto=format&fit=crop',
            'status' => 'published',
            'custom_fields' => ['subtitle' => 'Empowering Farmers Through Fair Trade Direct Sourcing', 'read_time' => 4],
        ]);

        Post::create([
            'title' => 'Zero Liquid Discharge: How Our Narayanganj ETP Recycles Every Drop',
            'slug' => 'zero-liquid-discharge-narayanganj-etp',
            'content' => '<p>Water scarcity is a growing concern in Bangladesh\'s textile industry. At TexEurop\'s Narayanganj EPZ facility, our advanced Effluent Treatment Plant (ETP) processes 100% of industrial wastewater to potable quality standards, achieving true zero liquid discharge.</p><p>The multi-stage treatment system includes screening, equalization, activated sludge biological treatment, membrane bioreactors, ultrafiltration, and reverse osmosis. Treated water is recycled back into dyeing and finishing operations, reducing freshwater consumption by 85% — saving 200,000 litres per day.</p><p>Our closed-loop water system not only protects Bangladesh\'s rivers from industrial pollution but also significantly reduces operational costs, proving that sustainable manufacturing is economically viable.</p>',
            'image' => 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?q=80&w=800&auto=format&fit=crop',
            'status' => 'published',
            'custom_fields' => ['subtitle' => 'Protecting Bangladesh\'s Waterways Through Innovation', 'read_time' => 6],
        ]);

        Post::create([
            'title' => 'Industry 4.0: Smart Factory Transformation at TexEurop',
            'slug' => 'industry-4-smart-factory-transformation-texeurop',
            'content' => '<p>TexEurop is leading Bangladesh\'s RMG sector into the Fourth Industrial Revolution with a comprehensive smart factory deployment. Our IoT-enabled production monitoring system tracks real-time efficiency across 16 sewing lines, while AI-powered computer vision detects fabric defects at 60 metres per minute.</p><p>Automated fabric cutting systems from Gerber Technology have reduced fabric waste from 8% to 2.5%. Predictive maintenance algorithms analyze machine vibration data to prevent breakdowns before they occur, reducing downtime by 50%. Workers access production dashboards on shop-floor tablets, enabling real-time decision-making.</p>',
            'image' => 'https://images.unsplash.com/photo-1565043666747-69f6646db940?q=80&w=800&auto=format&fit=crop',
            'status' => 'published',
            'custom_fields' => ['subtitle' => 'Embracing Industry 4.0 in Bangladeshi RMG', 'read_time' => 3],
        ]);

        Post::create([
            'title' => 'BGMEA President Visits TexEurop, Praises Worker Safety Standards',
            'slug' => 'bgmea-president-visit-texeurop-worker-safety',
            'content' => '<p>The President of the Bangladesh Garment Manufacturers and Exporters Association (BGMEA) recently visited TexEurop\'s Narayanganj EPZ facility and commended the factory\'s exemplary safety standards. The visit included inspections of fire safety systems, electrical installations, and structural integrity — all of which exceed Accord and Alliance requirements.</p><p>TexEurop has invested BDT 25 crore in safety infrastructure over the past three years, including sprinkler systems on every floor, earthquake-resistant building reinforcements, and comprehensive worker safety training programs. The factory has maintained a zero major accident record for five consecutive years.</p>',
            'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85f82e?q=80&w=800&auto=format&fit=crop',
            'status' => 'published',
            'custom_fields' => ['subtitle' => 'Setting the Benchmark for Factory Safety in Bangladesh', 'read_time' => 4],
        ]);

        Post::create([
            'title' => 'TexEurop Export Revenue Crosses $60M Milestone in FY2025-26',
            'slug' => 'texeurop-export-revenue-60-million-fy2025-26',
            'content' => '<p>TexEurop Group has achieved a historic milestone, crossing $60 million in export revenue for the fiscal year 2025-26. This represents 18% year-on-year growth, driven by expansion into new markets in Japan, South Korea, and Australia, as well as increased orders from existing European and North American buyers.</p><p>The company\'s focus on value-added products — including organic cotton garments, sustainable denim, and performance activewear — has enabled higher average unit prices. New production lines installed in Q3 added 30% additional capacity for knitwear and formal shirts.</p>',
            'image' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?q=80&w=800&auto=format&fit=crop',
            'status' => 'published',
            'custom_fields' => ['subtitle' => 'Bangladesh RMG Sector Growth Story', 'read_time' => 3],
        ]);

        // === NOTICES ===
        Notice::create([
            'title' => 'Eid-ul-Adha Holiday Notice 2026',
            'content' => 'TexEurop factory will remain closed from June 5-10, 2026 for Eid-ul-Adha holidays. Production resumes June 11, 2026. All urgent shipments have been prioritized for dispatch before June 3.',
            'status' => 'active',
        ]);

        Notice::create([
            'title' => 'New Knitwear Line Inauguration — 20 New Machines Installed',
            'content' => 'We are pleased to announce the inauguration of our expanded knitwear division with 20 new circular knitting machines from Mayer & Cie (Germany) and 4 Shima Seiki Wholegarment flat knitting machines. Capacity increased by 15 tons of fabric per day. Buyers are welcome for a factory visit.',
            'status' => 'active',
        ]);

        Notice::create([
            'title' => 'Annual Health Camp for Workers — July 15-20, 2026',
            'content' => 'Annual comprehensive health screening camp for all 4,500+ workers will be held July 15-20 at our in-factory medical centre. Free eye tests, dental checkups, blood sugar screening, and gynaecological consultations will be provided in collaboration with Square Hospital, Dhaka.',
            'status' => 'active',
        ]);

        Notice::create([
            'title' => 'Pohela Boishakh Celebration — Factory Closed April 14',
            'content' => 'TexEurop will remain closed on April 14, 2026 in celebration of Pohela Boishakh (Bengali New Year 1433). Production staff will enjoy cultural programmes and a traditional Bengali lunch at the factory canteen on April 13.',
            'status' => 'active',
        ]);

        Notice::create([
            'title' => 'Compliance Training for All Supervisors — March 2026',
            'content' => 'Mandatory social compliance and workplace safety training for all supervisors and line chiefs will be conducted by our compliance team in partnership with BGMEA during March 2026. Attendance is compulsory.',
            'status' => 'active',
        ]);

        // === HEADER BANNER ===
        HeaderBanner::create([
            'title' => 'OEKO-TEX, GOTS & WRAP Certified Garment Manufacturer',
            'content' => 'Premium quality garments made in Bangladesh. Book your production capacity today! Minimum order 500 pieces.',
            'link' => '/contact',
            'status' => 'active',
        ]);

        // === FOOTER CONTENT ===
        FooterContent::create([
            'title' => 'Main Footer Config',
            'content_json' => [
                'copyright' => '© 2026 TexEurop Garments Ltd. All rights reserved. | A leading readymade garment exporter of Bangladesh.',
                'facebook_link' => 'https://facebook.com/texeurop',
                'twitter_link' => 'https://twitter.com/texeurop',
                'linkedin_link' => 'https://linkedin.com/company/texeurop',
            ],
            'status' => 'active',
        ]);

        // === CONTACT CONFIG ===
        ContactConfig::create([
            'title' => 'TexEurop Head Office & Factory',
            'address' => 'TexEurop Garments Ltd., Plot 22-25, Adamjee EPZ, Siddhirganj, Narayanganj-1431, Dhaka, Bangladesh',
            'phone' => '+880 2 7691234',
            'email' => 'info@texeurop.com',
            'map_iframe' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3651.822223223845!2d90.5177!3d23.7345!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b8a7b7a7a7a7%3A0x7a7a7a7a7a7a7a7a!2sAdamjee+Export+Processing+Zone!5e0!3m2!1sen!2sbd!4v1700000000000!5m2!1sen!2sbd" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>',
            'social_links' => [
                'facebook' => 'https://facebook.com/texeurop',
                'linkedin' => 'https://linkedin.com/company/texeurop',
            ],
        ]);

        // === JOB CIRCULARS ===
        JobCircular::create([
            'title' => 'Senior Merchandiser — Knitwear Division',
            'description' => 'TexEurop is seeking an experienced Senior Merchandiser to manage key European and North American buyer accounts for our knitwear division. The role involves end-to-end order management from development to shipment.',
            'requirements' => "5+ years experience in knitwear merchandising\nStrong English communication skills (written & verbal)\nIn-depth knowledge of fabric development, garment construction, and costing\nExperience with buyer compliance requirements (WRAP, BSCI, SEDEX)\nProficiency in MS Office and ERP systems",
            'salary_range' => 'BDT 85,000 - 130,000 / Month',
            'deadline' => now()->addDays(30),
            'status' => 'active',
            'custom_fields' => ['department' => 'Merchandising'],
        ]);

        JobCircular::create([
            'title' => 'Quality Assurance Manager — Woven Division',
            'description' => 'We are looking for a QA Manager to lead our quality control team for the woven garment division. The role oversees inline, final, and random AQL inspections, buyer quality audits, and continuous improvement initiatives.',
            'requirements' => "7+ years QA experience in woven garment manufacturing\nLead auditor certification (ISO 9001:2015)\nAQL 2.5 standard expertise\nStrong analytical and problem-solving abilities\nKnowledge of international quality standards (AATCC, ASTM, ISO)",
            'salary_range' => 'BDT 100,000 - 160,000 / Month',
            'deadline' => now()->addDays(45),
            'status' => 'active',
            'custom_fields' => ['department' => 'Quality Assurance'],
        ]);

        JobCircular::create([
            'title' => 'Production Planning Executive',
            'description' => 'Join our production planning team to coordinate production schedules, manage capacity allocation across 16 sewing lines, and ensure on-time delivery to international buyers.',
            'requirements' => "2-4 years experience in garment production planning\nStrong organizational and communication skills\nERP system experience preferred\nKnowledge of lean manufacturing principles",
            'salary_range' => 'BDT 45,000 - 70,000 / Month',
            'deadline' => now()->addDays(20),
            'status' => 'active',
            'custom_fields' => ['department' => 'Garment Production'],
        ]);

        JobCircular::create([
            'title' => 'Senior Dyeing Machine Operator — Fabric Processing Unit',
            'description' => 'Experienced dyeing machine operators required for our fabric processing unit. Must have hands-on experience with high-temperature jet dyeing machines and colour matching processes.',
            'requirements' => "3+ years operating jet dyeing machines (Then, Fongs, etc.)\nKnowledge of reactive and disperse dyes\nUnderstanding of colour matching and shade continuity\nETP operations knowledge is a plus\nDiploma in Textile Engineering preferred",
            'salary_range' => 'BDT 35,000 - 55,000 / Month',
            'deadline' => now()->addDays(15),
            'status' => 'active',
            'custom_fields' => ['department' => 'Textile Processing'],
        ]);

        JobCircular::create([
            'title' => 'Industrial Engineer — IE & Work Study',
            'description' => 'TexEurop is looking for an Industrial Engineer to optimize production processes, conduct time-motion studies, set SAM (Standard Allowed Minutes), and improve line efficiency across our sewing floors.',
            'requirements' => "B.Sc. in Industrial Engineering or Textile Engineering\n2+ years IE experience in garment manufacturing\nProficiency in GSD (General Sewing Data) or similar PMTS\nStrong analytical and problem-solving skills\nExperience with lean manufacturing and Kaizen",
            'salary_range' => 'BDT 50,000 - 80,000 / Month',
            'deadline' => now()->addDays(25),
            'status' => 'active',
            'custom_fields' => ['department' => 'Garment Production'],
        ]);

        JobCircular::create([
            'title' => 'Compliance Officer — Social & Environmental',
            'description' => 'We are hiring a Compliance Officer to manage social compliance, health & safety, and environmental standards across our factory. The role involves preparing for buyer audits and maintaining certification renewals.',
            'requirements' => "3+ years in compliance role in RMG sector\nIn-depth knowledge of WRAP, BSCI, SEDEX, and Accord standards\nStrong documentation and report-writing skills\nExcellent English communication\nNEBOSH certification preferred",
            'salary_range' => 'BDT 55,000 - 85,000 / Month',
            'deadline' => now()->addDays(35),
            'status' => 'active',
            'custom_fields' => ['department' => 'Administration'],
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
                        ['title' => 'Our Factories', 'url' => '/factory-tour', 'target' => '_self'],
                        ['title' => 'Certifications', 'url' => '/certifications', 'target' => '_self'],
                    ],
                ],
                [
                    'title' => 'Divisions',
                    'url' => '#',
                    'target' => '_self',
                    'children' => [
                        ['title' => 'Apparel Manufacturing', 'url' => '/products-page', 'target' => '_self'],
                        ['title' => 'Textiles & Spinning', 'url' => '/spinning-unit', 'target' => '_self'],
                        ['title' => 'R&D Innovation Lab', 'url' => '/innovation-lab', 'target' => '_self'],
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

        // === DYNAMIC PAGE: About ===
        Page::create([
            'title' => 'About TexEurop',
            'slug' => 'about',
            'status' => 'published',
            'content_layout' => [
                [
                    'type' => 'content_block',
                    'title' => 'Our Legacy — 30 Years of Bangladeshi Textile Excellence',
                    'content' => '<p>Established in 1995 by Mohammad Abdul Karim, TexEurop started as a small fabric trading house in old Dhaka\'s Islampur area. Today, we have grown into one of Bangladesh\'s most respected vertically integrated readymade garment (RMG) manufacturers, employing over 4,500 workers across our state-of-the-art facilities in Narayanganj EPZ.</p><p>Our 350,000 sq ft manufacturing complex houses spinning, knitting, dyeing, cutting, sewing, washing, and finishing operations under one roof — providing complete vertical integration from yarn to finished garment. We produce 40 million pieces annually for leading global brands across Europe, North America, and Asia.</p>',
                ],
                [
                    'type' => 'box',
                    'bg_color' => '#003849',
                    'text_color' => '#ffffff',
                    'padding' => '25',
                    'content' => 'ISO 9001:2015 | GOTS 7.0 | OEKO-TEX Standard 100 | WRAP Platinum | BSCI | SEDEX | LEED Platinum | BGMEA | EPB Registered',
                ],
                [
                    'type' => 'image',
                    'url' => 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=800&auto=format&fit=crop',
                    'caption' => 'TexEurop Main Manufacturing Complex — Adamjee EPZ, Narayanganj',
                ],
                [
                    'type' => 'content_block',
                    'title' => 'Our Manufacturing Capabilities',
                    'content' => '<p><strong>Spinning Unit:</strong> 40,000 spindles producing combed and carded cotton yarn (Ne 20s to Ne 60s) with GOTS and OCS certifications for organic cotton.</p><p><strong>Knitting Unit:</strong> 65 circular knitting machines (Mayer & Cie, Terrot) and 8 Shima Seiki flat knitting machines producing single jersey, pique, rib, interlock, fleece, and terry fabrics.</p><p><strong>Dyeing Unit:</strong> 25 high-temperature jet dyeing machines (Then, Fongs) with a capacity of 50 tons/day, featuring zero liquid discharge ETP.</p><p><strong>Garment Unit:</strong> 16 automated production lines with 500+ sewing machines, Gerber automatic cutting systems, and 40 million pieces annual capacity.</p>',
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
        Subscriber::create(['email' => 'sourcing.hm@hm.com', 'status' => 'subscribed']);
        Subscriber::create(['email' => 'purchase@zara.com', 'status' => 'subscribed']);
        Subscriber::create(['email' => 'supply.chain@primark.com', 'status' => 'subscribed']);
        Subscriber::create(['email' => 'procurement@decathlon.com', 'status' => 'subscribed']);
        Subscriber::create(['email' => 'vendor@marksandspencer.com', 'status' => 'subscribed']);

        // === CONTACT SUBMISSIONS ===
        ContactSubmission::create([
            'name' => 'Sajjad Hossain',
            'email' => 'sajjad.hossain@eurofashion.de',
            'subject' => 'Inquiry for GOTS Organic Cotton T-Shirt Production — 50,000 Units',
            'message' => 'Dear TexEurop Team, I am a sourcing manager at a German fashion brand looking for a reliable Bangladeshi manufacturing partner. We need 50,000 units of GOTS-certified organic cotton t-shirts in 6 colours. Please share your MOQ, FOB pricing, production lead time, and certification details. We would also like to schedule a factory audit visit.',
            'status' => 'unread',
        ]);

        ContactSubmission::create([
            'name' => 'Nusrat Jahan',
            'email' => 'nusrat@ecolabel.com',
            'subject' => 'Sustainable Denim Production Partnership Inquiry',
            'message' => 'Hello, I work for a US-based sustainable fashion brand focused on eco-friendly denim. We are looking for a manufacturing partner in Bangladesh with WRAP and BSCI certification. Do you have laser finishing and ozone washing capabilities? We need 15,000 units of slim-fit sustainable jeans per month. Please share your portfolio and pricing.',
            'status' => 'unread',
        ]);

        ContactSubmission::create([
            'name' => 'Rafiqul Islam',
            'email' => 'rafiqul@fashionhouse.com',
            'subject' => 'Uniform Supply for Middle East Contract',
            'message' => 'We are an apparel sourcing company in Dubai looking for a Bangladeshi supplier for 200,000 pieces of corporate uniforms (shirts and trousers) for a government contract. The order requires wrinkle-resistant fabric treatment, custom embroidery of logos, and compliance with international safety standards. Kindly quote FOB Chittagong with your best lead time.',
            'status' => 'unread',
        ]);

        // === IMAGE GALLERY ===
        ImageGallery::create([
            'title' => 'Spinning Unit — 40,000 Spindles',
            'image_path' => 'https://images.unsplash.com/photo-1581783898377-1c85bf937427?q=80&w=600&auto=format&fit=crop',
            'category' => 'Spinning',
            'status' => 'active',
        ]);

        ImageGallery::create([
            'title' => 'Circular Knitting Section — Mayer & Cie Machines',
            'image_path' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=600&auto=format&fit=crop',
            'category' => 'Knitting',
            'status' => 'active',
        ]);

        ImageGallery::create([
            'title' => 'Jet Dyeing Machines — Fabric Processing Unit',
            'image_path' => 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=600&auto=format&fit=crop',
            'category' => 'Dyeing',
            'status' => 'active',
        ]);

        ImageGallery::create([
            'title' => 'Garment Sewing Floor — 16 Production Lines',
            'image_path' => 'https://images.unsplash.com/photo-1523362628745-0c100fb9f20b?q=80&w=600&auto=format&fit=crop',
            'category' => 'Sewing',
            'status' => 'active',
        ]);

        ImageGallery::create([
            'title' => 'Quality Control — AQL 2.5 Final Inspection',
            'image_path' => 'https://images.unsplash.com/photo-1565043666747-69f6646db940?q=80&w=600&auto=format&fit=crop',
            'category' => 'Quality',
            'status' => 'active',
        ]);

        ImageGallery::create([
            'title' => 'Effluent Treatment Plant — Zero Liquid Discharge',
            'image_path' => 'https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?q=80&w=600&auto=format&fit=crop',
            'category' => 'Sustainability',
            'status' => 'active',
        ]);

        ImageGallery::create([
            'title' => 'Rooftop Solar Panels — 2.2MW Capacity',
            'image_path' => 'https://images.unsplash.com/photo-1509391366360-2e959784a276?q=80&w=600&auto=format&fit=crop',
            'category' => 'Sustainability',
            'status' => 'active',
        ]);

        // === VIDEO GALLERY ===
        VideoGallery::create([
            'title' => 'TexEurop Factory Tour 2026 — Narayanganj EPZ',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'thumbnail_path' => 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=500&auto=format&fit=crop',
            'category' => 'Factory Tour',
            'status' => 'active',
        ]);

        VideoGallery::create([
            'title' => 'Sustainability at TexEurop — Green Manufacturing in Bangladesh',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'thumbnail_path' => 'https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?q=80&w=500&auto=format&fit=crop',
            'category' => 'Sustainability',
            'status' => 'active',
        ]);

        VideoGallery::create([
            'title' => 'TexEurop Denim Collection — Sustainable Wash Technology',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'thumbnail_path' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?q=80&w=500&auto=format&fit=crop',
            'category' => 'Products',
            'status' => 'active',
        ]);

        // === SOCIAL MEDIA PLANS ===
        LiveDataPlan::create([
            'platform' => 'facebook',
            'title' => 'LEED Platinum Certification Announcement',
            'post_content' => 'Historic achievement! TexEurop becomes one of the few Bangladeshi RMG factories to achieve LEED Platinum certification at our Narayanganj EPZ complex. 2.2MW solar, zero liquid discharge, 35% energy reduction. #LEEDPlatinum #GreenBangladesh #SustainableFashion #TexEurop',
            'scheduled_at' => now()->addDays(2),
            'status' => 'planned',
        ]);

        LiveDataPlan::create([
            'platform' => 'linkedin',
            'title' => 'Organic Cotton Partnership — Kushtia Farmers',
            'post_content' => 'TexEurop is proud to announce a direct sourcing partnership with 350 organic cotton farmers in Kushtia & Chuadanga. Fair trade premiums, GOTS certification, and full blockchain traceability from field to fashion. #OrganicCotton #SustainableSupplyChain #MadeInBangladesh',
            'scheduled_at' => now()->addDays(5),
            'status' => 'planned',
        ]);

        LiveDataPlan::create([
            'platform' => 'facebook',
            'title' => 'Pohela Boishakh Celebration at Factory',
            'post_content' => 'Happy Bengali New Year 1433! Our factory workers celebrated Pohela Boishakh with traditional cultural programs, colourful attire, and a special Bengali feast. TexEurop family wishes everyone a prosperous new year! #PohelaBoishakh #BengaliNewYear #BangladeshiCulture #TexEuropFamily',
            'scheduled_at' => now()->addDays(10),
            'status' => 'planned',
        ]);

        // === PRODUCT CATEGORIES ===
        $catFormal = ProductCategory::create([
            'name' => 'Formal Wear',
            'slug' => 'formal-wear',
            'description' => 'Premium dress shirts, business shirts, suits, and trousers crafted from fine cotton, poplin, and twill. Wrinkle-free finishing available for easy-care corporate wear.',
            'image' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?q=80&w=600&auto=format&fit=crop',
            'order' => 1,
            'status' => 'active',
        ]);

        $catActive = ProductCategory::create([
            'name' => 'Active Wear',
            'slug' => 'active-wear',
            'description' => 'High-performance sportswear, gym wear, and athleisure. Moisture-wicking, anti-microbial, and 4-way stretch fabrics for active lifestyles.',
            'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?q=80&w=600&auto=format&fit=crop',
            'order' => 2,
            'status' => 'active',
        ]);

        $catDenim = ProductCategory::create([
            'name' => 'Denim Collection',
            'slug' => 'denim-collection',
            'description' => 'Premium denim jeans, jackets, shorts, and skirts. Sustainable washing techniques including laser finishing, ozone, and e-flow waterless technology.',
            'image' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?q=80&w=600&auto=format&fit=crop',
            'order' => 3,
            'status' => 'active',
        ]);

        $catKnitwear = ProductCategory::create([
            'name' => 'Knitwear',
            'slug' => 'knitwear',
            'description' => 'Circular and flat-knitted garments including t-shirts, polo shirts, hoodies, sweatshirts, and cardigans in organic and conventional cotton.',
            'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?q=80&w=600&auto=format&fit=crop',
            'order' => 4,
            'status' => 'active',
        ]);

        $catWorkwear = ProductCategory::create([
            'name' => 'Workwear & Uniforms',
            'slug' => 'workwear',
            'description' => 'Industrial uniforms, corporate workwear, medical scrubs, and safety garments. Custom branding, embroidery, and hi-vis options available.',
            'image' => 'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?q=80&w=600&auto=format&fit=crop',
            'order' => 5,
            'status' => 'active',
        ]);

        $catNightwear = ProductCategory::create([
            'name' => 'Nightwear & Loungewear',
            'slug' => 'night-wear',
            'description' => 'Comfortable sleepwear, pyjama sets, nightgowns, robes, and loungewear in soft cotton, modal, and bamboo fabrics.',
            'image' => 'https://images.unsplash.com/photo-1434389677669-e08b4cda3a89?q=80&w=600&auto=format&fit=crop',
            'order' => 6,
            'status' => 'active',
        ]);

        $catKids = ProductCategory::create([
            'name' => 'Kids Wear',
            'slug' => 'kids-wear',
            'description' => 'Children\'s clothing including t-shirts, bottoms, dresses, and sets. Soft, skin-friendly fabrics with fun prints and vibrant colours.',
            'image' => 'https://images.unsplash.com/photo-1503919545889-aef636e74ad4?q=80&w=600&auto=format&fit=crop',
            'order' => 7,
            'status' => 'active',
        ]);

        // === PRODUCTS ===
        Product::create([
            'product_category_id' => $catFormal->id,
            'name' => 'Classic Oxford Dress Shirt',
            'slug' => 'classic-oxford-dress-shirt',
            'description' => 'Traditional button-down Oxford shirt with structured collar, chest pocket, and box pleat. Available in 12 solid colours and 6 stripe patterns. Wrinkle-free finish optional.',
            'image' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?q=80&w=400&auto=format&fit=crop',
            'sku' => 'TE-FW-001',
            'fabric_type' => '100% Cotton Oxford, 40s/2',
            'moq' => '1,000 pcs',
            'lead_time' => '45-60 days',
            'order' => 1,
            'status' => 'active',
        ]);

        Product::create([
            'product_category_id' => $catFormal->id,
            'name' => 'Premium Poplin Business Shirt — Wrinkle-Free',
            'slug' => 'premium-poplin-business-shirt-wrinkle-free',
            'description' => 'Smooth poplin business shirt with permanent wrinkle-free finish. Slim-fit and regular-fit options. Mother-of-pearl buttons available on premium orders.',
            'image' => 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?q=80&w=400&auto=format&fit=crop',
            'sku' => 'TE-FW-002',
            'fabric_type' => '80s/2 Cotton Poplin, Wrinkle-Free Finish',
            'moq' => '500 pcs',
            'lead_time' => '30-45 days',
            'order' => 2,
            'status' => 'active',
        ]);

        Product::create([
            'product_category_id' => $catFormal->id,
            'name' => 'Herringbone Tweed Blazer',
            'slug' => 'herringbone-tweed-blazer',
            'description' => 'Classic single-breasted blazer in herringbone tweed. Fully canvassed construction, horn buttons, and inside pockets. Perfect for corporate and smart-casual wear.',
            'image' => 'https://images.unsplash.com/photo-1593030761757-71fae45fa0e7?q=80&w=400&auto=format&fit=crop',
            'sku' => 'TE-FW-003',
            'fabric_type' => 'Wool-Polyester Tweed, 280 GSM',
            'moq' => '500 pcs',
            'lead_time' => '50-70 days',
            'order' => 3,
            'status' => 'active',
        ]);

        Product::create([
            'product_category_id' => $catActive->id,
            'name' => 'Performance Dry-Fit Round Neck T-Shirt',
            'slug' => 'performance-dry-fit-round-neck-t-shirt',
            'description' => 'Lightweight moisture-wicking athletic t-shirt with flatlock seams, UV protection (UPF 50+), and anti-microbial finish. Ideal for running, gym, and training.',
            'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?q=80&w=400&auto=format&fit=crop',
            'sku' => 'TE-AW-001',
            'fabric_type' => '100% Polyester Micro-Mesh, 150 GSM',
            'moq' => '2,000 pcs',
            'lead_time' => '30-40 days',
            'order' => 1,
            'status' => 'active',
        ]);

        Product::create([
            'product_category_id' => $catActive->id,
            'name' => 'High-Waist Yoga Leggings with Side Pocket',
            'slug' => 'high-waist-yoga-leggings-side-pocket',
            'description' => 'High-compression yoga leggings with 4-way stretch, squat-proof fabric, and concealed side pocket. Moisture-wicking and anti-pilling finish.',
            'image' => 'https://images.unsplash.com/photo-1506629082955-511b1aa562c8?q=80&w=400&auto=format&fit=crop',
            'sku' => 'TE-AW-002',
            'fabric_type' => 'Nylon-Spandex (80/20), 280 GSM',
            'moq' => '1,000 pcs',
            'lead_time' => '35-50 days',
            'order' => 2,
            'status' => 'active',
        ]);

        Product::create([
            'product_category_id' => $catDenim->id,
            'name' => 'Slim Fit Stretch Denim Jeans',
            'slug' => 'slim-fit-stretch-denim-jeans',
            'description' => 'Modern slim-fit jeans with 2% elastane for comfort stretch. Available in indigo, black, grey, and stone-wash finishes. Laser finishing and ozone washing available.',
            'image' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?q=80&w=400&auto=format&fit=crop',
            'sku' => 'TE-DC-001',
            'fabric_type' => 'Cotton Denim 12oz with 2% Elastane',
            'moq' => '1,500 pcs',
            'lead_time' => '50-70 days',
            'order' => 1,
            'status' => 'active',
        ]);

        Product::create([
            'product_category_id' => $catDenim->id,
            'name' => 'Classic Denim Jacket — Unisex',
            'slug' => 'classic-denim-jacket-unisex',
            'description' => 'Timeless denim trucker jacket with button front, two chest pockets, and adjustable waist tabs. Available in light, medium, and dark indigo washes.',
            'image' => 'https://images.unsplash.com/photo-1576995853123-5a10305d93c0?q=80&w=400&auto=format&fit=crop',
            'sku' => 'TE-DC-002',
            'fabric_type' => 'Cotton Denim 14oz',
            'moq' => '1,000 pcs',
            'lead_time' => '45-60 days',
            'order' => 2,
            'status' => 'active',
        ]);

        Product::create([
            'product_category_id' => $catKnitwear->id,
            'name' => 'GOTS Organic Cotton Polo Shirt',
            'slug' => 'gots-organic-cotton-polo-shirt',
            'description' => 'Premium pique-knit polo shirt made from GOTS-certified organic cotton. Ribbed collar and cuffs, three-button placket, and side vents. Available in 20 colours.',
            'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?q=80&w=400&auto=format&fit=crop',
            'sku' => 'TE-KW-001',
            'fabric_type' => 'Organic Cotton Piqué, 220 GSM',
            'moq' => '1,000 pcs',
            'lead_time' => '30-45 days',
            'order' => 1,
            'status' => 'active',
        ]);

        Product::create([
            'product_category_id' => $catKnitwear->id,
            'name' => 'Heavyweight Fleece Hoodie',
            'slug' => 'heavyweight-fleece-hoodie',
            'description' => 'Brushed fleece hoodie with drawstring hood, kangaroo pocket, and ribbed hem and cuffs. Available in 15 colours. Puff-print embroidery available.',
            'image' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?q=80&w=400&auto=format&fit=crop',
            'sku' => 'TE-KW-002',
            'fabric_type' => '100% Cotton Brushed Fleece, 320 GSM',
            'moq' => '1,500 pcs',
            'lead_time' => '35-50 days',
            'order' => 2,
            'status' => 'active',
        ]);

        Product::create([
            'product_category_id' => $catWorkwear->id,
            'name' => 'Industrial Safety Coverall — Hi-Vis',
            'slug' => 'industrial-safety-coverall-hi-vis',
            'description' => 'Heavy-duty cotton-polyester blend coverall with reflective tape, multiple utility pockets, reinforced knees, and YKK zippers. Meets EN ISO 13688 and ANSI 107 standards.',
            'image' => 'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?q=80&w=400&auto=format&fit=crop',
            'sku' => 'TE-WW-001',
            'fabric_type' => 'Cotton-Polyester 65/35, 245 GSM',
            'moq' => '500 pcs',
            'lead_time' => '30-40 days',
            'order' => 1,
            'status' => 'active',
        ]);

        Product::create([
            'product_category_id' => $catKids->id,
            'name' => 'Kids Printed Cotton T-Shirt Set',
            'slug' => 'kids-printed-cotton-t-shirt-set',
            'description' => 'Pack of 3 printed cotton t-shirts for kids. Crew neck, short sleeves, and fun graphic prints. Azo-free dyes, OEKO-TEX certified. Sizes 2-12 years.',
            'image' => 'https://images.unsplash.com/photo-1503919545889-aef636e74ad4?q=80&w=400&auto=format&fit=crop',
            'sku' => 'TE-KD-001',
            'fabric_type' => '100% Combed Cotton Jersey, 180 GSM',
            'moq' => '2,000 pcs',
            'lead_time' => '30-45 days',
            'order' => 1,
            'status' => 'active',
        ]);

        // === DOWNLOADABLE DOCUMENTS ===
        DownloadableDocument::create([
            'title' => 'TexEurop Company Profile 2026',
            'slug' => 'company-profile-2026',
            'description' => 'Comprehensive company profile covering TexEurop\'s history, manufacturing capabilities, certifications, product range, and global clientele. Essential reading for potential buyers.',
            'file_path' => 'uploads/documents/company-profile.pdf',
            'file_type' => 'pdf',
            'category' => 'company_profile',
            'icon' => 'fa-solid fa-building',
            'order' => 1,
            'status' => 'active',
        ]);

        DownloadableDocument::create([
            'title' => 'Sustainability Report 2025',
            'slug' => 'sustainability-report-2025-texeurop',
            'description' => 'Annual sustainability report detailing environmental performance, social impact, governance practices, and progress toward 2030 carbon neutrality goals.',
            'file_path' => 'uploads/documents/sustainability-report.pdf',
            'file_type' => 'pdf',
            'category' => 'sustainability',
            'icon' => 'fa-solid fa-leaf',
            'order' => 2,
            'status' => 'active',
        ]);

        DownloadableDocument::create([
            'title' => 'Environmental Policy — Zero Discharge Commitment',
            'slug' => 'environmental-policy-zero-discharge',
            'description' => 'TexEurop\'s environmental policy outlining our commitment to zero liquid discharge, renewable energy adoption, waste reduction, and chemical management according to ZDHC MRSL.',
            'file_path' => 'uploads/documents/environmental-policy.pdf',
            'file_type' => 'pdf',
            'category' => 'environmental_policy',
            'icon' => 'fa-solid fa-seedling',
            'order' => 3,
            'status' => 'active',
        ]);

        DownloadableDocument::create([
            'title' => 'Product Catalog 2026 — Full Range',
            'slug' => 'product-catalog-2026-full-range',
            'description' => 'Complete product catalog showcasing our full range of textile and apparel manufacturing capabilities including formal wear, activewear, denim, knitwear, workwear, and kids wear.',
            'file_path' => 'uploads/documents/product-catalog.pdf',
            'file_type' => 'pdf',
            'category' => 'general',
            'icon' => 'fa-solid fa-book-open',
            'order' => 4,
            'status' => 'active',
        ]);

        DownloadableDocument::create([
            'title' => 'Certification Portfolio — All International Standards',
            'slug' => 'certification-portfolio',
            'description' => 'Complete portfolio of TexEurop\'s international certifications including ISO 9001, GOTS, OEKO-TEX 100, WRAP Platinum, BSCI, SEDEX, LEED Platinum, and BSTI.',
            'file_path' => 'uploads/documents/certifications.pdf',
            'file_type' => 'pdf',
            'category' => 'general',
            'icon' => 'fa-solid fa-certificate',
            'order' => 5,
            'status' => 'active',
        ]);

        // === HOMEPAGE SECTIONS ===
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

        // === THEME SETTINGS ===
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

        // === MAIL & SMS SETTINGS ===
        $mailSmsDefaults = [
            ['key' => 'mail_mailer', 'value' => 'smtp', 'group' => 'mail_sms', 'type' => 'text'],
            ['key' => 'mail_host', 'value' => 'sandbox.smtp.mailtrap.io', 'group' => 'mail_sms', 'type' => 'text'],
            ['key' => 'mail_port', 'value' => '2525', 'group' => 'mail_sms', 'type' => 'text'],
            ['key' => 'mail_username', 'value' => '5222b220dcdef4', 'group' => 'mail_sms', 'type' => 'text'],
            ['key' => 'mail_password', 'value' => '0f62b8b368e1f9', 'group' => 'mail_sms', 'type' => 'text'],
            ['key' => 'mail_encryption', 'value' => 'tls', 'group' => 'mail_sms', 'type' => 'text'],
            ['key' => 'mail_from_address', 'value' => 'info@texeurop.com', 'group' => 'mail_sms', 'type' => 'text'],
            ['key' => 'mail_from_name', 'value' => 'TexEurop Group', 'group' => 'mail_sms', 'type' => 'text'],
            ['key' => 'sms_gateway', 'value' => 'twilio', 'group' => 'mail_sms', 'type' => 'text'],
        ];
        foreach ($mailSmsDefaults as $setting) {
            SiteSetting::create($setting);
        }

        // === CLIENTS & PARTNERS ===
        \App\Models\Client::create([
            'name' => 'H&M Group',
            'description' => 'Leading Swedish fast-fashion retailer with strong sustainability commitments, sourcing from Bangladesh for over 20 years.',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/6/6b/H%26M-Logo.svg/1200px-H%26M-Logo.svg.png',
            'website_url' => 'https://www.hm.com',
            'url_link' => 'https://www.hm.com/sustainability',
            'sort_order' => 1,
            'status' => 'active',
        ]);

        \App\Models\Client::create([
            'name' => 'Zara (Inditex)',
            'description' => 'Spanish fashion giant, one of the world\'s largest clothing retailers with extensive sourcing operations in Bangladesh.',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/f/fd/Zara_Logo.svg/1200px-Zara_Logo.svg.png',
            'website_url' => 'https://www.zara.com',
            'url_link' => 'https://www.inditex.com',
            'sort_order' => 2,
            'status' => 'active',
        ]);

        \App\Models\Client::create([
            'name' => 'Primark',
            'description' => 'Irish-British value fashion retailer with strong European presence and long-term partnerships with Bangladeshi manufacturers.',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/9/93/Primark_logo.svg/1200px-Primark_logo.svg.png',
            'website_url' => 'https://www.primark.com',
            'url_link' => 'https://www.primark.com/en/our-values',
            'sort_order' => 3,
            'status' => 'active',
        ]);

        \App\Models\Client::create([
            'name' => 'C&A',
            'description' => 'European fashion retail chain with strong commitment to organic cotton and sustainable sourcing from Bangladesh.',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/9/9c/C%26A_Logo_2019.svg/1200px-C%26A_Logo_2019.svg.png',
            'website_url' => 'https://www.c-and-a.com',
            'url_link' => 'https://www.c-and-a.com/sustainability',
            'sort_order' => 4,
            'status' => 'active',
        ]);

        \App\Models\Client::create([
            'name' => 'Decathlon',
            'description' => 'French sporting goods retailer, one of the world\'s largest, sourcing high-performance activewear from Bangladesh.',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/f/f8/Decathlon_logo.svg/1200px-Decathlon_logo.svg.png',
            'website_url' => 'https://www.decathlon.com',
            'url_link' => 'https://sustainability.decathlon.com',
            'sort_order' => 5,
            'status' => 'active',
        ]);

        \App\Models\Client::create([
            'name' => 'Puma SE',
            'description' => 'German multinational sportswear brand manufacturing performance apparel and footwear in Bangladesh since the 1990s.',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/88/Puma_logo.svg/1200px-Puma_logo.svg.png',
            'website_url' => 'https://www.puma.com',
            'url_link' => 'https://about.puma.com/en/sustainability',
            'sort_order' => 6,
            'status' => 'active',
        ]);

        \App\Models\Client::create([
            'name' => 'Adidas AG',
            'description' => 'German sportswear giant, a major buyer of Bangladeshi apparel with strong focus on sustainable supply chains.',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/2/24/Adidas_logo.svg/1200px-Adidas_logo.svg.png',
            'website_url' => 'https://www.adidas.com',
            'url_link' => 'https://www.adidas-group.com/en/sustainability',
            'sort_order' => 7,
            'status' => 'active',
        ]);

        \App\Models\Client::create([
            'name' => 'Marks & Spencer',
            'description' => 'British multinational retailer with strong Plan A sustainability agenda, sourcing clothing from Bangladesh for decades.',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/3/37/M%26S_logo.svg/1200px-M%26S_logo.svg.png',
            'website_url' => 'https://www.marksandspencer.com',
            'url_link' => 'https://corporate.marksandspencer.com/sustainability',
            'sort_order' => 8,
            'status' => 'active',
        ]);

        \App\Models\Client::create([
            'name' => 'Next PLC',
            'description' => 'British fashion and homeware retailer sourcing high-quality garments from Bangladesh since the early 2000s.',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/af/Next_plc_logo.svg/1200px-Next_plc_logo.svg.png',
            'website_url' => 'https://www.next.co.uk',
            'url_link' => 'https://www.nextplc.co.uk/sustainability',
            'sort_order' => 9,
            'status' => 'active',
        ]);

        \App\Models\Client::create([
            'name' => 'Tommy Hilfiger (PVH)',
            'description' => 'American premium fashion brand, part of PVH Corp, with significant apparel sourcing from Bangladesh.',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/f/f4/Tommy_Hilfiger_logo.svg/1200px-Tommy_Hilfiger_logo.svg.png',
            'website_url' => 'https://www.tommy.com',
            'url_link' => 'https://pvh.com/sustainability',
            'sort_order' => 10,
            'status' => 'active',
        ]);

        \App\Models\Client::create([
            'name' => 'Calvin Klein (PVH)',
            'description' => 'American lifestyle fashion brand, part of PVH Corp, sourcing denim and apparel from Bangladeshi manufacturers.',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/1/1b/Calvin_Klein_logo.svg/1200px-Calvin_Klein_logo.svg.png',
            'website_url' => 'https://www.calvinklein.com',
            'url_link' => 'https://www.pvh.com/sustainability',
            'sort_order' => 11,
            'status' => 'active',
        ]);

        \App\Models\Client::create([
            'name' => 'Tesco F&F Clothing',
            'description' => 'British multinational retailer\'s in-house clothing brand with extensive sourcing from Bangladeshi RMG factories.',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/b/b9/Tesco_Logo.svg/1200px-Tesco_Logo.svg.png',
            'website_url' => 'https://www.tesco.com',
            'url_link' => 'https://www.tesco.com/sustainability',
            'sort_order' => 12,
            'status' => 'active',
        ]);

        \App\Models\Client::create([
            'name' => 'Uniqlo (Fast Retailing)',
            'description' => 'Japanese casual wear brand, one of the world\'s top apparel retailers, sourcing from select Bangladeshi factories.',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/9/92/UNIQLO_logo.svg/1200px-UNIQLO_logo.svg.png',
            'website_url' => 'https://www.uniqlo.com',
            'url_link' => 'https://www.fastretailing.com/en/sustainability',
            'sort_order' => 13,
            'status' => 'active',
        ]);

        \App\Models\Client::create([
            'name' => 'Kohl\'s',
            'description' => 'American department store chain with substantial apparel sourcing from Bangladesh for private label brands.',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/a0/Kohls_Logo.svg/1200px-Kohls_Logo.svg.png',
            'website_url' => 'https://www.kohls.com',
            'url_link' => 'https://corporate.kohls.com/sustainability',
            'sort_order' => 14,
            'status' => 'active',
        ]);

        // === AWARDS & CERTIFICATIONS ===
        \App\Models\AwardCertification::create([
            'name' => 'OEKO-TEX Standard 100',
            'description' => 'International certification ensuring textiles are free from harmful substances. TexEurop\'s entire production chain is OEKO-TEX Standard 100 certified, guaranteeing consumer safety.',
            'logo' => 'https://www.oeko-tex.com/static/images/oeko-tex-standard-100-logo.svg',
            'extranet_link' => 'https://www.oeko-tex.com/en/apply-here/standard-100',
            'sort_order' => 1,
            'status' => 'active',
        ]);

        \App\Models\AwardCertification::create([
            'name' => 'GOTS 7.0 Certification',
            'description' => 'Global Organic Textile Standard 7.0 certifying organic fiber processing from harvest to finished garment. TexEurop meets strict ecological and social criteria throughout the supply chain.',
            'logo' => 'https://www.global-standard.org/images/GOTS_Logo_RGB.jpg',
            'extranet_link' => 'https://www.global-standard.org',
            'sort_order' => 2,
            'status' => 'active',
        ]);

        \App\Models\AwardCertification::create([
            'name' => 'ISO 9001:2015',
            'description' => 'International quality management standard ensuring consistent product quality, continuous improvement, and customer satisfaction across all manufacturing operations at TexEurop.',
            'logo' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/5/5c/ISO_9001_logo.svg/1200px-ISO_9001_logo.svg.png',
            'extranet_link' => 'https://www.iso.org/iso-9001-quality-management.html',
            'sort_order' => 3,
            'status' => 'active',
        ]);

        \App\Models\AwardCertification::create([
            'name' => 'WRAP Platinum Certification',
            'description' => 'Worldwide Responsible Accredited Production — Platinum level certification, the highest tier, demonstrating TexEurop\'s exceptional commitment to ethical manufacturing and fair labor practices.',
            'logo' => 'https://wrapcompliance.org/wp-content/uploads/2020/01/WRAP-Logo.png',
            'extranet_link' => 'https://wrapcompliance.org',
            'sort_order' => 4,
            'status' => 'active',
        ]);

        \App\Models\AwardCertification::create([
            'name' => 'BSCI Certification',
            'description' => 'amfori Business Social Compliance Initiative certification ensuring ethical supply chain management and socially responsible manufacturing at TexEurop facilities.',
            'logo' => 'https://www.amfori.org/sites/default/files/amfori-bSCI-logo.png',
            'extranet_link' => 'https://www.amfori.org/content/bsci',
            'sort_order' => 5,
            'status' => 'active',
        ]);

        \App\Models\AwardCertification::create([
            'name' => 'SEDEX Members Ethical Trade Audit',
            'description' => 'SMETA audit demonstrating TexEurop\'s ethical trade practices, labor standards, health & safety, and environmental performance verified by independent third-party auditors.',
            'logo' => 'https://www.sedex.com/wp-content/uploads/2020/05/Sedex-Logo.png',
            'extranet_link' => 'https://www.sedex.com',
            'sort_order' => 6,
            'status' => 'active',
        ]);

        \App\Models\AwardCertification::create([
            'name' => 'LEED Platinum — Green Building',
            'description' => 'Leadership in Energy and Environmental Design — Platinum certification, the highest level, for TexEurop\'s eco-friendly factory complex with solar panels, rainwater harvesting, and natural lighting.',
            'logo' => 'https://www.usgbc.org/sites/default/files/2020-08/LEED_logo.png',
            'extranet_link' => 'https://www.usgbc.org/leed',
            'sort_order' => 7,
            'status' => 'active',
        ]);

        \App\Models\AwardCertification::create([
            'name' => 'BSTI Certification',
            'description' => 'Bangladesh Standards and Testing Institution certification confirming TexEurop products meet national quality and safety standards for textile and apparel products.',
            'logo' => 'https://www.bsti.gov.bd/sites/default/files/bsti-logo.png',
            'extranet_link' => 'https://www.bsti.gov.bd',
            'sort_order' => 8,
            'status' => 'active',
        ]);

        \App\Models\AwardCertification::create([
            'name' => 'BGMEA Membership',
            'description' => 'Bangladesh Garment Manufacturers and Exporters Association membership, representing the country\'s leading RMG sector manufacturers and exporters globally.',
            'logo' => 'https://www.bgmea.com.bd/img/bgmea-logo.png',
            'extranet_link' => 'https://www.bgmea.com.bd',
            'sort_order' => 9,
            'status' => 'active',
        ]);

        \App\Models\AwardCertification::create([
            'name' => 'EPB Registration — Approved Exporter',
            'description' => 'Export Promotion Bureau registration authorizing TexEurop as an approved readymade garment exporter from Bangladesh to international markets under EPB regulations.',
            'logo' => 'https://epb.gov.bd/sites/default/files/epb-logo.png',
            'extranet_link' => 'https://epb.gov.bd',
            'sort_order' => 10,
            'status' => 'active',
        ]);

        \App\Models\AwardCertification::create([
            'name' => 'ZDHC MRSL Compliance',
            'description' => 'Zero Discharge of Hazardous Chemicals — Manufacturing Restricted Substances List compliance, ensuring safe chemical management throughout TexEurop\'s wet processing operations.',
            'logo' => 'https://www.roadmaptozero.com/sites/default/files/zdhc-logo.png',
            'extranet_link' => 'https://www.roadmaptozero.com',
            'sort_order' => 11,
            'status' => 'active',
        ]);

        // === IMAGE ALBUMS ===
        $this->call(AlbumSeeder::class);

        // === CALL OTHER SEEDERS ===
        $this->call(PageSeeder::class);
        $this->call(HomepageTemplateSeeder::class);
        $this->call(ContentBlockSeeder::class);
        $this->call(GarmentPostSeeder::class);

        // === DPP (Digital Product Passport) ===
        $this->call(DppSeeder::class);
    }
}
