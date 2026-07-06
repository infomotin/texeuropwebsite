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
        $editorModules = ['posts', 'pages', 'sliders', 'menus', 'notices', 'header_banners', 'footer_contents', 'image_galleries', 'video_galleries', 'live_data_plans'];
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

        // --- 4. Create Default Users ---
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@texeurop.com',
            'password' => Hash::make('admin123'),
            'email_verified_at' => now(),
        ]);
        $superAdmin->roles()->attach($superAdminRole);

        $editorUser = User::create([
            'name' => 'John Editor',
            'email' => 'editor@texeurop.com',
            'password' => Hash::make('editor123'),
            'email_verified_at' => now(),
        ]);
        $editorUser->roles()->attach($editorRole);

        $moderatorUser = User::create([
            'name' => 'Sarah Moderator',
            'email' => 'moderator@texeurop.com',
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

        // --- 6. Create Initial Sample Data ---

        // Post
        Post::create([
            'title' => 'Welcome to TexEurop Website Control Panel',
            'slug' => 'welcome-to-texeurop-website-control-panel',
            'content' => '<p>We are excited to launch the new dynamic control panel for TexEurop. This system allows complete content management, granular roles/permissions, page builder layouts, and visual menus.</p>',
            'image' => null,
            'status' => 'published',
            'custom_fields' => ['subtitle' => 'Unlocking digital efficiency', 'read_time' => 3],
        ]);

        Post::create([
            'title' => 'Innovations in Textile Manufacturing 2026',
            'slug' => 'innovations-in-textile-manufacturing-2026',
            'content' => '<p>Sustainable fabrics, automated sewing systems, and smart supply chain trackers are taking center stage in the textile industry this year.</p>',
            'image' => null,
            'status' => 'draft',
            'custom_fields' => ['subtitle' => 'Green technology in design', 'read_time' => 5],
        ]);

        // Notice
        Notice::create([
            'title' => 'Annual General Meeting Scheduled',
            'content' => 'The Annual General Meeting of TexEurop will be held on August 15th, 2026 at the main conference hall and online via Zoom. All members are requested to attend.',
            'status' => 'active',
        ]);

        // Slider
        Slider::create([
            'title' => 'TexEurop Global Apparel Manufacturing',
            'image' => 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=1200&auto=format&fit=crop',
            'link' => '/about-us',
            'order' => 1,
            'status' => 'active',
        ]);

        Slider::create([
            'title' => 'Excellence in Sustainable Fashion',
            'image' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=1200&auto=format&fit=crop',
            'link' => '/sustainability',
            'order' => 2,
            'status' => 'active',
        ]);

        // Header Banner
        HeaderBanner::create([
            'title' => 'Special Summer Production Offer!',
            'content' => 'Book your clothing production batch today and receive 10% off logistics shipping.',
            'link' => '/contact',
            'status' => 'active',
        ]);

        // Footer Content
        FooterContent::create([
            'title' => 'Main Footer Config',
            'content_json' => [
                'copyright' => '© 2026 TexEurop Ltd. All rights reserved.',
                'facebook_link' => 'https://facebook.com/texeurop',
                'twitter_link' => 'https://twitter.com/texeurop',
                'linkedin_link' => 'https://linkedin.com/company/texeurop',
            ],
            'status' => 'active',
        ]);

        // Contact Config
        ContactConfig::create([
            'title' => 'TexEurop Head Office',
            'address' => 'House 12, Road 4, Sector 3, Uttara, Dhaka, Bangladesh',
            'phone' => '+880 2 8932456',
            'email' => 'info@texeurop.com',
            'map_iframe' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3648.384661783457!2d90.39755107612711!3d23.87599042456953!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755c43d6796cbb7%3A0xc39f83a45c792138!2sUttara%20Sector%203%20Park!5e0!3m2!1sen!2sbd!4v1700000000000!5m2!1sen!2sbd" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>',
            'social_links' => [
                'facebook' => 'https://facebook.com/texeurop',
                'linkedin' => 'https://linkedin.com/company/texeurop'
            ]
        ]);

        // Job Circular
        JobCircular::create([
            'title' => 'Senior Merchandiser (Apparel & Fashion)',
            'description' => 'We are seeking an experienced Senior Merchandiser to manage key European client accounts, coordinate with production floors, and oversee product development.',
            'requirements' => "5+ years in apparel merchandising.\nExcellent communication skills in English.\nStrong relationships with factory suppliers.",
            'salary_range' => '$1,200 - $1,800 / Month',
            'deadline' => now()->addDays(30),
            'status' => 'active',
            'custom_fields' => ['department' => 'Garment Production'],
        ]);

        // Subscriber
        Subscriber::create([
            'email' => 'newsletter_subscriber@gmail.com',
            'status' => 'subscribed',
        ]);

        // Contact Submission
        ContactSubmission::create([
            'name' => 'David Miller',
            'email' => 'david.m@buyergroup.com',
            'subject' => 'Inquiry for Knitwear Production Batch',
            'message' => 'Hello TexEurop team, we are interested in placing an order for 15,000 units of custom organic cotton t-shirts for our winter catalog. Please share your catalog and fabric specifications.',
            'status' => 'unread',
        ]);

        // Menu
        Menu::create([
            'name' => 'Main Navigation Menu',
            'slug' => 'main-navigation-menu',
            'location' => 'header',
            'items' => [
                ['title' => 'Home', 'url' => '/', 'target' => '_self', 'children' => []],
                ['title' => 'About Us', 'url' => '/about', 'target' => '_self', 'children' => [
                    ['title' => 'Our Factories', 'url' => '/about/factories', 'target' => '_self'],
                    ['title' => 'Sustainability', 'url' => '/about/sustainability', 'target' => '_self']
                ]],
                ['title' => 'Announcements', 'url' => '/notices', 'target' => '_self', 'children' => []],
                ['title' => 'Careers', 'url' => '/careers', 'target' => '_self', 'children' => []],
                ['title' => 'Contact Us', 'url' => '/contact', 'target' => '_self', 'children' => []]
            ]
        ]);

        // Page
        Page::create([
            'title' => 'About TexEurop',
            'slug' => 'about',
            'status' => 'published',
            'content_layout' => [
                [
                    'type' => 'content_block',
                    'title' => 'Our Legacy of Textile Production',
                    'content' => 'Established in 2008, TexEurop has grown to become a premium partner for European clothing labels. We operate state-of-the-art weaving and sewing facilities with over 2,500 skilled workers.'
                ],
                [
                    'type' => 'box',
                    'bg_color' => '#1b2a47',
                    'text_color' => '#ffffff',
                    'padding' => '20',
                    'content' => 'Highlight: We are certified under the Global Organic Textile Standard (GOTS) and Oeko-Tex Standard 100.'
                ],
                [
                    'type' => 'image',
                    'url' => 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=600&auto=format&fit=crop',
                    'caption' => 'TexEurop Production Facility - Weaving Hall A'
                ],
                [
                    'type' => 'link',
                    'text' => 'Get in Touch with our Reps',
                    'url' => '/contact',
                    'target' => '_self'
                ]
            ]
        ]);

        // Live Data Post
        LiveDataPlan::create([
            'platform' => 'facebook',
            'title' => 'Facebook Campaign - Sustainability 2026',
            'post_content' => 'Proud to announce that 85% of our production energy is now sourced from solar arrays at our Dhaka facility! #GoGreen #SustainableFashion #TexEurop',
            'scheduled_at' => now()->addDays(2),
            'status' => 'planned',
        ]);

        // Image Gallery
        ImageGallery::create([
            'title' => 'Knitting Unit Inspection',
            'image_path' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=500&auto=format&fit=crop',
            'category' => 'Factory Floor',
            'status' => 'active',
        ]);

        // Video Gallery
        VideoGallery::create([
            'title' => 'TexEurop Corporate Overview 2026',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'thumbnail_path' => 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=500&auto=format&fit=crop',
            'category' => 'Corporate',
            'status' => 'active',
        ]);
    }
}
