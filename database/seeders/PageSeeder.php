<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            // 1. Home Page - 1 Column
            [
                'title' => 'Home',
                'slug' => 'home-page',
                'status' => 'published',
                'selected_layout' => '1col',
                'meta_description' => 'TexEurop - Leading Garment Manufacturer in Bangladesh',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Welcome to TexEurop', 'subtitle' => 'Bangladesh\'s Premier Textile & Apparel Manufacturer', 'bg_color' => '#003849', 'text_color' => '#ffffff', 'height' => '400', 'bg_image' => 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=1600&auto=format&fit=crop'],
                    ['type' => 'description', 'content' => '<p>From yarn to finished garments, TexEurop delivers vertically integrated manufacturing excellence with LEED-certified sustainable practices.</p>', 'alignment' => 'center', 'font_size' => '18'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-industry', 'title' => '30+ Years Experience', 'content' => 'Three decades of textile excellence since 1995', 'icon_color' => '#107eb6', 'icon_size' => '48'],
                    ['type' => 'box', 'content' => '<strong>ISO 9001 | GOTS | Oeko-Tex | WRAP | BSCI | LEED</strong>', 'bg_color' => '#003849', 'text_color' => '#ffffff', 'padding' => '20'],
                    ['type' => 'button_design', 'text' => 'Explore Our Factory', 'url' => '/about', 'icon' => 'fa-solid fa-arrow-right', 'bg_color' => '#107eb6', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],
            // 2. About Us - 2 Column
            [
                'title' => 'About TexEurop',
                'slug' => 'about-us',
                'status' => 'published',
                'selected_layout' => '2col',
                'meta_description' => 'Learn about TexEurop - 30 years of textile excellence',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Our Story', 'content' => '<p>Established in 1995, TexEurop has grown from a small weaving unit to one of Bangladesh\'s leading vertically integrated textile manufacturers.</p><p>Our state-of-the-art facility in Uttara, Dhaka houses spinning, knitting, dyeing, cutting, sewing, and finishing under one roof.</p>'],
                    ['type' => 'image', 'url' => 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=800&auto=format&fit=crop', 'caption' => 'TexEurop Manufacturing Complex'],
                    ['type' => 'content_block', 'title' => 'Our Capabilities', 'content' => '<p><strong>Spinning:</strong> 30,000 spindles producing combed and carded yarn.</p><p><strong>Knitting:</strong> Circular and flat knitting machines for all fabric types.</p><p><strong>Dyeing:</strong> Zero liquid discharge with 40 tons/day capacity.</p>'],
                    ['type' => 'team_member', 'name' => 'Mohammad Rahman', 'role' => 'Managing Director', 'photo' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=400&auto=format&fit=crop', 'bio' => '30+ years in textile industry', 'email' => 'rahman@texeurop.com', 'phone' => '+880 2 8932456'],
                ],
            ],
            // 3. Sustainability - 3 Row
            [
                'title' => 'Sustainability',
                'slug' => 'sustainability',
                'status' => 'published',
                'selected_layout' => '3row',
                'meta_description' => 'TexEurop sustainable manufacturing practices',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Sustainability at TexEurop', 'subtitle' => 'Leading Green Manufacturing in Bangladesh', 'bg_color' => '#065f46', 'text_color' => '#ffffff', 'height' => '350'],
                    ['type' => 'description', 'content' => '<p>We are committed to zero discharge, renewable energy, and carbon neutrality by 2030. Our LEED-certified factory features 1.5MW rooftop solar and rainwater harvesting.</p>', 'alignment' => 'center', 'font_size' => '16'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-solar-panel', 'title' => '1.5MW Solar Power', 'content' => 'Rooftop solar panels generating clean energy for our operations', 'icon_color' => '#f59e0b', 'icon_size' => '64'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-droplet', 'title' => 'Zero Liquid Discharge', 'content' => 'Advanced ETP processes 100% wastewater to potable standards', 'icon_color' => '#3b82f6', 'icon_size' => '64'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-leaf', 'title' => 'LEED Green Building', 'content' => 'Certified green manufacturing facility with natural lighting', 'icon_color' => '#22c55e', 'icon_size' => '64'],
                    ['type' => 'testimonial', 'quote' => 'TexEurop is a model for sustainable garment manufacturing in South Asia.', 'author' => 'LEED Certification Board', 'role' => 'U.S. Green Building Council', 'avatar' => '', 'bg_color' => '#f0fdf4', 'text_color' => '#333333'],
                ],
            ],
            // 4. Services - 2 Col 1:2
            [
                'title' => 'Our Services',
                'slug' => 'services',
                'status' => 'published',
                'selected_layout' => '2col-1-2',
                'meta_description' => 'Comprehensive textile manufacturing services',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Manufacturing Services', 'content' => '<p>We offer end-to-end textile manufacturing solutions from yarn production to finished garments.</p>'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-scissors', 'title' => 'Garment Manufacturing', 'content' => '35 million pieces annually across all categories', 'icon_color' => '#107eb6', 'icon_size' => '40'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-palette', 'title' => 'Dyeing & Finishing', 'content' => 'Custom dyeing with OEKO-TEX certified dyes', 'icon_color' => '#8b5cf6', 'icon_size' => '40'],
                    ['type' => 'divider', 'color' => '#e5e7eb', 'thickness' => '1', 'divider_style' => 'solid'],
                    ['type' => 'banner', 'title' => 'Quality You Can Trust', 'subtitle' => 'ISO 9001:2015 Certified', 'bg_color' => '#1e3a5f', 'text_color' => '#ffffff', 'height' => '200'],
                    ['type' => 'table', 'title' => 'Our Capabilities', 'columns' => ['Unit', 'Capacity', 'Machines'], 'rows' => [['Spinning', '30,000 spindles', 'Autoconer'], ['Knitting', '50 tons/day', 'Mayer & Cie'], ['Dyeing', '40 tons/day', 'Then Fabric']]],
                ],
            ],
            // 5. Product Catalog - 2 Col 2:1
            [
                'title' => 'Product Catalog',
                'slug' => 'product-catalog',
                'status' => 'published',
                'selected_layout' => '2col-2-1',
                'meta_description' => 'Browse our comprehensive product catalog',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Product Catalog 2026', 'subtitle' => 'From Yarn to Finished Garments', 'bg_color' => '#003849', 'text_color' => '#ffffff', 'height' => '250'],
                    ['type' => 'description', 'content' => '<p>Explore our complete range of textile and apparel products manufactured with international quality standards.</p>', 'alignment' => 'left', 'font_size' => '16'],
                    ['type' => 'detail_images', 'title' => 'Formal Wear Collection', 'content' => 'Premium dress shirts and business attire.', 'images' => [['url' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?q=80&w=400&auto=format&fit=crop', 'title' => 'Oxford Shirt'], ['url' => 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?q=80&w=400&auto=format&fit=crop', 'title' => 'Poplin Shirt']]],
                    ['type' => 'pricing_table', 'title' => 'Basic Package', 'price' => '$5.50', 'period' => 'per piece', 'features' => ['1,000 pcs MOQ', '30-45 day lead time', 'Standard packaging'], 'bg_color' => '#ffffff', 'text_color' => '#333333', 'highlight' => false, 'button_text' => 'Get Quote', 'button_url' => '/contact'],
                    ['type' => 'pricing_table', 'title' => 'Premium Package', 'price' => '$8.00', 'period' => 'per piece', 'features' => ['500 pcs MOQ', '25-35 day lead time', 'Custom labeling', 'Priority support'], 'bg_color' => '#003849', 'text_color' => '#ffffff', 'highlight' => true, 'button_text' => 'Get Quote', 'button_url' => '/contact'],
                ],
            ],
            // 6. Factory Tour - 3 Col
            [
                'title' => 'Factory Tour',
                'slug' => 'factory-tour',
                'status' => 'published',
                'selected_layout' => '3col',
                'meta_description' => 'Virtual tour of TexEurop manufacturing facilities',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Inside Our Factory', 'subtitle' => 'State-of-the-Art Manufacturing', 'bg_color' => '#1a1a2e', 'text_color' => '#ffffff', 'height' => '280'],
                    ['type' => 'content_block', 'title' => 'Spinning Unit', 'content' => '<p>30,000 spindles producing Ne 20s to Ne 60s combed and carded yarn with organic cotton certifications.</p>'],
                    ['type' => 'content_block', 'title' => 'Knitting Unit', 'content' => '<p>Circular and flat knitting machines producing single jersey, rib, pique, interlock, fleece, and terry fabrics.</p>'],
                    ['type' => 'content_block', 'title' => 'Dyeing Unit', 'content' => '<p>High-temperature jet dyeing with zero liquid discharge, processing 40 tons of fabric daily.</p>'],
                    ['type' => 'slider', 'images' => [['url' => 'https://images.unsplash.com/photo-1581783898377-1c85bf937427?q=80&w=800&auto=format&fit=crop', 'caption' => 'Spinning'], ['url' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=800&auto=format&fit=crop', 'caption' => 'Knitting'], ['url' => 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=800&auto=format&fit=crop', 'caption' => 'Dyeing']], 'autoplay' => '3000'],
                ],
            ],
            // 7. Contact - Canvas
            [
                'title' => 'Contact Us',
                'slug' => 'contact-page',
                'status' => 'published',
                'selected_layout' => 'canvas',
                'meta_description' => 'Get in touch with TexEurop',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Contact Us', 'subtitle' => 'We\'d Love to Hear From You', 'bg_color' => '#003849', 'text_color' => '#ffffff', 'height' => '250'],
                    ['type' => 'content_block', 'title' => 'Head Office', 'content' => '<p><strong>Address:</strong> Plot 12, Sector 3, Uttara, Dhaka-1230, Bangladesh</p><p><strong>Phone:</strong> +880 2 8932456</p><p><strong>Email:</strong> info@texeurop.com</p>'],
                    ['type' => 'map_embed', 'address' => 'Uttara Sector 3, Dhaka, Bangladesh', 'zoom' => '15', 'height' => '350'],
                    ['type' => 'social_links', 'platforms' => [['name' => 'Facebook', 'url' => 'https://facebook.com/texeurop', 'icon' => 'fa-brands fa-facebook'], ['name' => 'LinkedIn', 'url' => 'https://linkedin.com/company/texeurop', 'icon' => 'fa-brands fa-linkedin'], ['name' => 'Twitter', 'url' => 'https://twitter.com/texeurop', 'icon' => 'fa-brands fa-twitter']], 'style' => 'icons'],
                ],
            ],
            // 8. Careers - 2 Col
            [
                'title' => 'Careers',
                'slug' => 'careers',
                'status' => 'published',
                'selected_layout' => '2col',
                'meta_description' => 'Join TexEurop - Career opportunities',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Join Our Team', 'subtitle' => 'Build Your Career at TexEurop', 'bg_color' => '#7c3aed', 'text_color' => '#ffffff', 'height' => '300'],
                    ['type' => 'faq', 'items' => [['question' => 'What benefits do you offer?', 'answer' => 'We offer competitive salary, health insurance, provident fund, annual bonus, and skill development training.'], ['question' => 'Do you provide accommodation?', 'answer' => 'Yes, we provide factory accommodation for relocating employees.'], ['question' => 'What is the work schedule?', 'answer' => 'Standard 8-hour shifts with overtime opportunities. Weekend shifts are voluntary.']]],
                    ['type' => 'content_block', 'title' => 'Current Openings', 'content' => '<p>We are actively hiring for positions in Production, Quality Assurance, Merchandising, and Administration.</p><p>Send your resume to <strong>hr@texeurop.com</strong></p>'],
                    ['type' => 'button_design', 'text' => 'Apply Now', 'url' => 'mailto:hr@texeurop.com', 'icon' => 'fa-solid fa-paper-plane', 'bg_color' => '#7c3aed', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'pill', 'target' => '_self'],
                ],
            ],
            // 9. Certifications - 3 Row
            [
                'title' => 'Certifications',
                'slug' => 'certifications',
                'status' => 'published',
                'selected_layout' => '3row',
                'meta_description' => 'TexEurop international certifications',
                'content_layout' => [
                    ['type' => 'box', 'content' => '<h2>Our International Certifications</h2>', 'bg_color' => '#003849', 'text_color' => '#ffffff', 'padding' => '30'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-certificate', 'title' => 'ISO 9001:2015', 'content' => 'Quality Management System certified', 'icon_color' => '#f59e0b', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-leaf', 'title' => 'GOTS Certified', 'content' => 'Global Organic Textile Standard for organic products', 'icon_color' => '#22c55e', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-shield-halved', 'title' => 'OEKO-TEX 100', 'content' => 'Tested for harmful substances - safe for consumers', 'icon_color' => '#3b82f6', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-building', 'title' => 'LEED Green', 'content' => 'Green building certification for our facility', 'icon_color' => '#16a34a', 'icon_size' => '48'],
                    ['type' => 'divider', 'color' => '#003849', 'thickness' => '2', 'divider_style' => 'solid'],
                    ['type' => 'testimonial', 'quote' => 'TexEurop consistently meets the highest international standards in quality and sustainability.', 'author' => 'BSCI Audit Team', 'role' => 'Business Social Compliance Initiative', 'avatar' => '', 'bg_color' => '#f8fafc', 'text_color' => '#333333'],
                ],
            ],
            // 10. Products - 2 Col 1:2
            [
                'title' => 'Products',
                'slug' => 'products-page',
                'status' => 'published',
                'selected_layout' => '2col-1-2',
                'meta_description' => 'TexEurop product categories',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Product Categories', 'content' => '<ul><li>Formal Wear</li><li>Active Wear</li><li>Denim Collection</li><li>Knitwear</li><li>Workwear</li><li>Night Wear</li></ul>'],
                    ['type' => 'detail_images', 'title' => 'Active Wear Collection', 'content' => 'High-performance sportswear and gym apparel.', 'images' => [['url' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?q=80&w=400&auto=format&fit=crop', 'title' => 'Dry-Fit T-Shirt'], ['url' => 'https://images.unsplash.com/photo-1506629082955-511b1aa562c8?q=80&w=400&auto=format&fit=crop', 'title' => 'Yoga Leggings']]],
                    ['type' => 'button_design', 'text' => 'Request Catalog', 'url' => '/contact', 'icon' => 'fa-solid fa-download', 'bg_color' => '#107eb6', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],
            // 11. Blog - 1 Col
            [
                'title' => 'Blog',
                'slug' => 'blog',
                'status' => 'published',
                'selected_layout' => '1col',
                'meta_description' => 'TexEurop news and articles',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'TexEurop Blog', 'subtitle' => 'Industry Insights & Company News', 'bg_color' => '#1e293b', 'text_color' => '#ffffff', 'height' => '200'],
                    ['type' => 'content_block', 'title' => 'LEED Green Factory Certification', 'content' => '<p>We are proud to announce that TexEurop has achieved LEED certification from the U.S. Green Building Council. Our Uttara manufacturing complex features 1.5MW rooftop solar panels and rainwater harvesting systems.</p>'],
                    ['type' => 'content_block', 'title' => 'Organic Cotton Partnership', 'content' => '<p>TexEurop has signed a landmark partnership with organic cotton farming cooperatives in Chittagong Hill Tracts, supporting 200+ farming families through fair-trade premiums.</p>'],
                    ['type' => 'countdown', 'title' => 'Upcoming Factory Open Day', 'end_date' => '2026-08-15', 'bg_color' => '#003849', 'text_color' => '#ffffff'],
                ],
            ],
            // 12. FAQ - 2 Col
            [
                'title' => 'FAQ',
                'slug' => 'faq',
                'status' => 'published',
                'selected_layout' => '2col',
                'meta_description' => 'Frequently asked questions about TexEurop',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Frequently Asked Questions', 'content' => '<p>Find answers to common questions about our manufacturing capabilities, certifications, and partnership process.</p>'],
                    ['type' => 'faq', 'items' => [['question' => 'What is your minimum order quantity?', 'answer' => 'MOQ varies by product type. For t-shirts, MOQ is 1,000 pieces. For formal shirts, 500 pieces. Contact us for specific requirements.'], ['question' => 'What certifications do you have?', 'answer' => 'We hold ISO 9001, GOTS, OEKO-TEX 100, WRAP, BSCI, and LEED Green Building certifications.'], ['question' => 'What is your production lead time?', 'answer' => 'Standard lead time is 30-60 days depending on order complexity and fabric availability.'], ['question' => 'Do you offer sampling?', 'answer' => 'Yes, we provide pre-production samples within 7-10 business days. Sample cost is credited against bulk orders.'], ['question' => 'Can you handle custom designs?', 'answer' => 'Absolutely. We have an in-house design team that can develop custom patterns, prints, and washes based on your specifications.']]],
                    ['type' => 'content_block', 'title' => 'Still Have Questions?', 'content' => '<p>Contact our team at <strong>info@texeurop.com</strong> or call <strong>+880 2 8932456</strong></p>'],
                    ['type' => 'button_design', 'text' => 'Contact Sales', 'url' => '/contact', 'icon' => 'fa-solid fa-envelope', 'bg_color' => '#107eb6', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],
            // 13. Team - 3 Col
            [
                'title' => 'Our Team',
                'slug' => 'team',
                'status' => 'published',
                'selected_layout' => '3col',
                'meta_description' => 'Meet the TexEurop leadership team',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Leadership Team', 'subtitle' => 'Experienced Professionals Driving Excellence', 'bg_color' => '#0f172a', 'text_color' => '#ffffff', 'height' => '250'],
                    ['type' => 'team_member', 'name' => 'Mohammad Rahman', 'role' => 'Managing Director', 'photo' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=400&auto=format&fit=crop', 'bio' => '30+ years in textile industry', 'email' => 'rahman@texeurop.com', 'phone' => '+880 2 8932456'],
                    ['type' => 'team_member', 'name' => 'Fatima Khan', 'role' => 'Head of Operations', 'photo' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=400&auto=format&fit=crop', 'bio' => '15 years in manufacturing management', 'email' => 'fatima@texeurop.com', 'phone' => '+880 2 8932456'],
                    ['type' => 'team_member', 'name' => 'Abdul Karim', 'role' => 'Quality Director', 'photo' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?q=80&w=400&auto=format&fit=crop', 'bio' => 'ISO and compliance expert', 'email' => 'karim@texeurop.com', 'phone' => '+880 2 8932456'],
                ],
            ],
            // 14. Why Choose Us - 2 Col 2:1
            [
                'title' => 'Why Choose Us',
                'slug' => 'why-choose-us',
                'status' => 'published',
                'selected_layout' => '2col-2-1',
                'meta_description' => 'Why global brands choose TexEurop',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Why Global Brands Choose TexEurop', 'subtitle' => 'Quality | Reliability | Sustainability', 'bg_color' => '#003849', 'text_color' => '#ffffff', 'height' => '280'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-ranking-star', 'title' => 'Quality Excellence', 'content' => 'AQL 2.5 standard with 100% inline inspection', 'icon_color' => '#f59e0b', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-truck-fast', 'title' => 'On-Time Delivery', 'content' => '98.5% on-time delivery rate over 5 years', 'icon_color' => '#10b981', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-leaf', 'title' => 'Sustainable Practices', 'content' => 'LEED certified, zero discharge ETP, solar powered', 'icon_color' => '#22c55e', 'icon_size' => '48'],
                    ['type' => 'faq', 'items' => [['question' => 'What makes TexEurop different?', 'answer' => 'Vertical integration from yarn to garment under one roof, ensuring quality control at every stage.'], ['question' => 'Do you work with startups?', 'answer' => 'Yes, we offer flexible MOQ for emerging brands and startups.']]],
                ],
            ],
            // 15. Innovation - 3 Row
            [
                'title' => 'Innovation Lab',
                'slug' => 'innovation',
                'status' => 'published',
                'selected_layout' => '3row',
                'meta_description' => 'TexEurop R&D and innovation lab',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Innovation & R&D Lab', 'subtitle' => 'Pushing Boundaries in Textile Technology', 'bg_color' => '#581c87', 'text_color' => '#ffffff', 'height' => '300'],
                    ['type' => 'code_block', 'code' => '// Smart Factory IoT Dashboard\nconst sensors = await IoT.query("production-floor");\nsensors.forEach(sensor => {\n  monitorTemperature(sensor.id);\n  alertIfAbove(sensor.id, 85);\n});', 'language' => 'javascript'],
                    ['type' => 'table', 'title' => 'R&D Projects', 'columns' => ['Project', 'Status', 'Impact'], 'rows' => [['AI Quality Control', 'Active', '40% defect reduction'], ['Smart Dyeing', 'Pilot', '20% water savings'], ['Bio-fibers', 'Research', 'New material development']]],
                    ['type' => 'button_design', 'text' => 'Partner With Us', 'url' => '/contact', 'icon' => 'fa-solid fa-handshake', 'bg_color' => '#581c87', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],
            // 16. Pricing - 2 Col
            [
                'title' => 'Pricing',
                'slug' => 'pricing',
                'status' => 'published',
                'selected_layout' => '2col',
                'meta_description' => 'TexEurop manufacturing pricing',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Transparent Pricing', 'subtitle' => 'Competitive Rates for Quality Manufacturing', 'bg_color' => '#003849', 'text_color' => '#ffffff', 'height' => '250'],
                    ['type' => 'pricing_table', 'title' => 'Starter', 'price' => '$4.50', 'period' => 'per piece', 'features' => ['5,000+ pcs MOQ', '60 day lead time', 'Standard fabric', 'Basic labeling'], 'bg_color' => '#ffffff', 'text_color' => '#333333', 'highlight' => false, 'button_text' => 'Get Started', 'button_url' => '/contact'],
                    ['type' => 'pricing_table', 'title' => 'Professional', 'price' => '$6.50', 'period' => 'per piece', 'features' => ['2,000+ pcs MOQ', '45 day lead time', 'Premium fabric options', 'Custom labeling', 'Priority support'], 'bg_color' => '#003849', 'text_color' => '#ffffff', 'highlight' => true, 'button_text' => 'Contact Us', 'button_url' => '/contact'],
                    ['type' => 'pricing_table', 'title' => 'Enterprise', 'price' => 'Custom', 'period' => 'negotiable', 'features' => ['500+ pcs MOQ', 'Flexible lead time', 'Full customization', 'Dedicated manager', 'Priority production'], 'bg_color' => '#ffffff', 'text_color' => '#333333', 'highlight' => false, 'button_text' => 'Contact Sales', 'button_url' => '/contact'],
                ],
            ],
            // 17. Events - 1 Col
            [
                'title' => 'Events',
                'slug' => 'events',
                'status' => 'published',
                'selected_layout' => '1col',
                'meta_description' => 'TexEurop events and trade shows',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Events & Trade Shows', 'subtitle' => 'Connect With Us at Industry Events', 'bg_color' => '#dc2626', 'text_color' => '#ffffff', 'height' => '250'],
                    ['type' => 'content_block', 'title' => 'Upcoming Events', 'content' => '<p><strong>August 2026:</strong> TexEurop Factory Open Day - Visit our Uttara manufacturing complex</p><p><strong>September 2026:</strong> Texworld Paris - Booth #H45</p><p><strong>October 2026:</strong> Dhaka International Textile Expo</p>'],
                    ['type' => 'countdown', 'title' => 'Factory Open Day', 'end_date' => '2026-08-15', 'bg_color' => '#dc2626', 'text_color' => '#ffffff'],
                    ['type' => 'button_design', 'text' => 'Register for Open Day', 'url' => '/contact', 'icon' => 'fa-solid fa-calendar-check', 'bg_color' => '#dc2626', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],
            // 18. Quality - 2 Col 1:2
            [
                'title' => 'Quality Assurance',
                'slug' => 'quality',
                'status' => 'published',
                'selected_layout' => '2col-1-2',
                'meta_description' => 'TexEurop quality assurance processes',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Quality Process', 'content' => '<p>Our 5-step quality process ensures every garment meets international standards.</p>'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-magnifying-glass', 'title' => 'Incoming Inspection', 'content' => 'Fabric and trim testing before production', 'icon_color' => '#3b82f6', 'icon_size' => '40'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-clipboard-check', 'title' => 'Inline Inspection', 'content' => '100% inline checks at every 15-piece interval', 'icon_color' => '#10b981', 'icon_size' => '40'],
                    ['type' => 'banner', 'title' => 'AQL 2.5 Standard', 'subtitle' => 'Zero Defect Philosophy', 'bg_color' => '#003849', 'text_color' => '#ffffff', 'height' => '200'],
                    ['type' => 'table', 'title' => 'Quality Metrics', 'columns' => ['Metric', 'Target', 'Achieved'], 'rows' => [['First Pass Yield', '98%', '99.2%'], ['Customer Complaints', '<0.5%', '0.3%'], ['On-Time Delivery', '95%', '98.5%']]],
                ],
            ],
            // 19. Partners - Canvas
            [
                'title' => 'Our Partners',
                'slug' => 'partners',
                'status' => 'published',
                'selected_layout' => 'canvas',
                'meta_description' => 'TexEurop global brand partners',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Trusted by Global Brands', 'subtitle' => 'Manufacturing Excellence for Leading Fashion Houses', 'bg_color' => '#0f172a', 'text_color' => '#ffffff', 'height' => '300'],
                    ['type' => 'description', 'content' => '<p>We are proud to manufacture for some of the world\'s most recognized fashion brands, delivering consistent quality and reliability.</p>', 'alignment' => 'center', 'font_size' => '18'],
                    ['type' => 'testimonial', 'quote' => 'TexEurop has been our manufacturing partner for over 10 years. Their commitment to quality and sustainability aligns perfectly with our brand values.', 'author' => 'Erik Johansson', 'role' => 'Supply Chain Director, Nordic Fashion Group', 'avatar' => '', 'bg_color' => '#f8fafc', 'text_color' => '#333333'],
                    ['type' => 'button_design', 'text' => 'Become a Partner', 'url' => '/contact', 'icon' => 'fa-solid fa-handshake', 'bg_color' => '#107eb6', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],
            // 20. Download Center - 2 Col 2:1
            [
                'title' => 'Download Center',
                'slug' => 'downloads',
                'status' => 'published',
                'selected_layout' => '2col-2-1',
                'meta_description' => 'Download TexEurop documents and catalogs',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Download Center', 'subtitle' => 'Documents, Catalogs & Reports', 'bg_color' => '#1e40af', 'text_color' => '#ffffff', 'height' => '250'],
                    ['type' => 'content_block', 'title' => 'Available Downloads', 'content' => '<p>Access our company profile, product catalogs, sustainability reports, and certification documents.</p>'],
                    ['type' => 'file', 'path' => '/uploads/documents/company-profile.pdf', 'label' => 'Company Profile 2026 (PDF)'],
                    ['type' => 'file', 'path' => '/uploads/documents/product-catalog.pdf', 'label' => 'Product Catalog 2026 (PDF)'],
                    ['type' => 'file', 'path' => '/uploads/documents/sustainability-report.pdf', 'label' => 'Sustainability Report 2025 (PDF)'],
                    ['type' => 'file', 'path' => '/uploads/documents/environmental-policy.pdf', 'label' => 'Environmental Policy (PDF)'],
                    ['type' => 'file', 'path' => '/uploads/documents/certifications.pdf', 'label' => 'All Certifications (PDF)'],
                ],
            ],

            // ==================== 30 MORE PAGES ====================

            // 21. Supply Chain - 3 Row
            [
                'title' => 'Supply Chain',
                'slug' => 'supply-chain',
                'status' => 'published',
                'selected_layout' => '3row',
                'meta_description' => 'TexEurop transparent supply chain from cotton to garment',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Our Supply Chain', 'subtitle' => 'Transparent, Ethical, Efficient', 'bg_color' => '#0f766e', 'text_color' => '#ffffff', 'height' => '300', 'bg_image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85f82e?q=80&w=1600&auto=format&fit=crop'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-seedling', 'title' => 'Raw Materials', 'content' => 'Certified organic and BCI cotton sourced from ethical farming cooperatives', 'icon_color' => '#22c55e', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-industry', 'title' => 'Manufacturing', 'content' => 'Vertically integrated production in our LEED-certified facility', 'icon_color' => '#3b82f6', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-truck', 'title' => 'Distribution', 'content' => 'Direct shipping to 30+ countries with real-time tracking', 'icon_color' => '#f59e0b', 'icon_size' => '48'],
                    ['type' => 'table', 'title' => 'Supply Chain Timeline', 'columns' => ['Stage', 'Duration', 'Key Metric'], 'rows' => [['Yarn Procurement', '5-7 days', '100% certified'], ['Fabric Production', '10-15 days', '40 tons/day'], ['Cut & Sew', '7-12 days', '35M pcs/year'], ['Quality Check', '2-3 days', 'AQL 2.5'], ['Shipping', '5-14 days', '98.5% on-time']]],
                    ['type' => 'testimonial', 'quote' => 'Their supply chain transparency gives us complete visibility from raw material to finished product.', 'author' => 'Sarah Mitchell', 'role' => 'Procurement Director, European Fashion House', 'avatar' => '', 'bg_color' => '#f0fdfa', 'text_color' => '#333333'],
                ],
            ],

            // 22. Environmental Policy - 2 Col
            [
                'title' => 'Environmental Policy',
                'slug' => 'environmental-policy',
                'status' => 'published',
                'selected_layout' => '2col',
                'meta_description' => 'TexEurop environmental responsibility and green initiatives',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Our Green Commitment', 'content' => '<p>At TexEurop, environmental stewardship is embedded in every process. We have set ambitious targets to achieve carbon neutrality by 2030 through renewable energy adoption, water recycling, and waste reduction.</p><p>Our LEED-certified facility is a testament to our commitment to sustainable manufacturing.</p>'],
                    ['type' => 'image', 'url' => 'https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?q=80&w=800&auto=format&fit=crop', 'caption' => 'Rooftop Solar Installation'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-recycle', 'title' => 'Zero Waste to Landfill', 'content' => '99.7% of production waste recycled or repurposed', 'icon_color' => '#22c55e', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-wind', 'title' => 'Carbon Reduction', 'content' => '45% reduction in carbon emissions since 2020', 'icon_color' => '#0ea5e9', 'icon_size' => '48'],
                    ['type' => 'divider', 'color' => '#22c55e', 'thickness' => '2', 'divider_style' => 'dashed'],
                    ['type' => 'content_block', 'title' => 'Environmental Targets 2030', 'content' => '<ul><li>100% renewable energy by 2028</li><li>Carbon neutral operations by 2030</li><li>50% water reduction per kg of fabric</li><li>Zero hazardous chemical discharge</li></ul>'],
                    ['type' => 'button_design', 'text' => 'Read Full Report', 'url' => '/downloads', 'icon' => 'fa-solid fa-file-pdf', 'bg_color' => '#22c55e', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],

            // 23. CSR Initiatives - 3 Col
            [
                'title' => 'CSR Initiatives',
                'slug' => 'csr',
                'status' => 'published',
                'selected_layout' => '3col',
                'meta_description' => 'TexEurop corporate social responsibility',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Corporate Social Responsibility', 'subtitle' => 'Giving Back to Communities', 'bg_color' => '#be185d', 'text_color' => '#ffffff', 'height' => '280'],
                    ['type' => 'content_block', 'title' => 'Healthcare', 'content' => '<p>We operate a free health clinic serving 5,000+ workers and their families annually, providing primary care, eye exams, and maternal health services.</p>'],
                    ['type' => 'content_block', 'title' => 'Education', 'content' => '<p>Our on-site learning center offers literacy programs, technical skills training, and scholarship opportunities for workers\' children.</p>'],
                    ['type' => 'content_block', 'title' => 'Community', 'content' => '<p>We partner with local NGOs to support clean water initiatives, vocational training, and micro-entrepreneurship in surrounding communities.</p>'],
                    ['type' => 'slider', 'images' => [['url' => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?q=80&w=800&auto=format&fit=crop', 'caption' => 'Community Education'], ['url' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?q=80&w=800&auto=format&fit=crop', 'caption' => 'Healthcare Services'], ['url' => 'https://images.unsplash.com/photo-1593113646441-04a652fb44a9?q=80&w=800&auto=format&fit=crop', 'caption' => 'Food Distribution']], 'autoplay' => '4000'],
                    ['type' => 'testimonial', 'quote' => 'TexEurop\'s healthcare program has significantly improved the well-being of our families. We are grateful for their commitment.', 'author' => 'Rashida Begum', 'role' => 'Worker Representative', 'avatar' => '', 'bg_color' => '#fdf2f8', 'text_color' => '#333333'],
                ],
            ],

            // 24. Water Management - 2 Col 1:2
            [
                'title' => 'Water Management',
                'slug' => 'water-management',
                'status' => 'published',
                'selected_layout' => '2col-1-2',
                'meta_description' => 'TexEurop water conservation and zero liquid discharge',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Zero Liquid Discharge', 'content' => '<p>Our advanced ETP achieves 100% water recycling through multi-stage treatment and reverse osmosis. Every drop of water used in our dyeing process is recovered and reused.</p>'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-water', 'title' => '100% Recycling', 'content' => 'Complete wastewater recovery with zero discharge', 'icon_color' => '#0ea5e9', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-gauge-high', 'title' => '40 Tons/Day', 'content' => 'Treatment capacity exceeding production needs', 'icon_color' => '#06b6d4', 'icon_size' => '48'],
                    ['type' => 'table', 'title' => 'Water Metrics', 'columns' => ['Metric', 'Before', 'After ETP'], 'rows' => [['Water Usage', '200 L/kg fabric', '85 L/kg fabric'], ['Recycling Rate', '40%', '100%'], ['Discharge', '15,000 L/day', 'Zero'], ['Energy Cost', 'High', '40% reduction']]],
                    ['type' => 'image', 'url' => 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?q=80&w=800&auto=format&fit=crop', 'caption' => 'Rainwater Harvesting System'],
                    ['type' => 'content_block', 'title' => 'Rainwater Harvesting', 'content' => '<p>Our facility collects and stores rainwater from 50,000 sq ft of rooftop area, supplementing our water supply during monsoon seasons and reducing groundwater dependence.</p>'],
                ],
            ],

            // 25. Spinning Unit - 2 Col 2:1
            [
                'title' => 'Spinning Unit',
                'slug' => 'spinning-unit',
                'status' => 'published',
                'selected_layout' => '2col-2-1',
                'meta_description' => 'TexEurop spinning capabilities - 30,000 spindles',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Spinning Division', 'subtitle' => '30,000 Spindles of Excellence', 'bg_color' => '#1e3a5f', 'text_color' => '#ffffff', 'height' => '280', 'bg_image' => 'https://images.unsplash.com/photo-1581783898377-1c85bf937427?q=80&w=1600&auto=format&fit=crop'],
                    ['type' => 'content_block', 'title' => 'Capabilities', 'content' => '<p>Our spinning unit produces high-quality combed and carded yarn from Ne 20s to Ne 60s. We process 100% organic cotton, BCI cotton, and cotton-polyester blends.</p><p>With 30,000 spindles running 24/7, we produce 25 tons of yarn daily for both internal use and external customers.</p>'],
                    ['type' => 'table', 'title' => 'Yarn Specifications', 'columns' => ['Type', 'Count Range', 'Daily Output'], 'rows' => [['Combed Cotton', 'Ne 40s - Ne 60s', '8 tons'], ['Carded Cotton', 'Ne 20s - Ne 40s', '12 tons'], ['Blended Yarn', 'Ne 30s - Ne 50s', '5 tons']]],
                    ['type' => 'pricing_table', 'title' => 'Yarn Supply', 'price' => 'Custom', 'period' => 'per kg', 'features' => ['Bulk supply available', 'Custom counts', 'Lab testing included', 'Export packaging'], 'bg_color' => '#ffffff', 'text_color' => '#333333', 'highlight' => false, 'button_text' => 'Request Quote', 'button_url' => '/contact'],
                ],
            ],

            // 26. Knitting Unit - 3 Row
            [
                'title' => 'Knitting Unit',
                'slug' => 'knitting-unit',
                'status' => 'published',
                'selected_layout' => '3row',
                'meta_description' => 'TexEurop circular and flat knitting capabilities',
                'content_layout' => [
                    ['type' => 'box', 'content' => '<h2>Knitting Division</h2><p>State-of-the-art circular and flat knitting machines</p>', 'bg_color' => '#003849', 'text_color' => '#ffffff', 'padding' => '40'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-circle-nodes', 'title' => 'Circular Knitting', 'content' => 'Mayer & Cie machines producing single jersey, rib, pique, interlock, fleece, and terry', 'icon_color' => '#8b5cf6', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-table-cells', 'title' => 'Flat Knitting', 'content' => 'Shima Seiki Wholegarment machines for seamless knitwear and 3D knitting', 'icon_color' => '#ec4899', 'icon_size' => '48'],
                    ['type' => 'detail_images', 'title' => 'Fabric Types', 'content' => 'Our knitting unit produces a wide range of fabrics for every application.', 'images' => [['url' => 'https://images.unsplash.com/photo-1558171813-4c088753af8f?q=80&w=400&auto=format&fit=crop', 'title' => 'Single Jersey'], ['url' => 'https://images.unsplash.com/photo-1620799140408-edc6dcb6d633?q=80&w=400&auto=format&fit=crop', 'title' => 'French Terry'], ['url' => 'https://images.unsplash.com/photo-1604871000636-074fa5117945?q=80&w=400&auto=format&fit=crop', 'title' => 'Rib Knit']]],
                    ['type' => 'button_design', 'text' => 'Request Fabric Swatches', 'url' => '/contact', 'icon' => 'fa-solid fa-palette', 'bg_color' => '#8b5cf6', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],

            // 27. Dyeing Unit - 2 Col
            [
                'title' => 'Dyeing & Finishing',
                'slug' => 'dyeing-unit',
                'status' => 'published',
                'selected_layout' => '2col',
                'meta_description' => 'TexEurop dyeing and finishing with zero liquid discharge',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Advanced Dyeing', 'content' => '<p>Our dyeing unit features high-temperature jet dyeing machines with computerized color matching. We use OEKO-TEX certified dyes and achieve 99.5% color consistency across batches.</p><p>Daily capacity of 40 tons with zero liquid discharge treatment.</p>'],
                    ['type' => 'image', 'url' => 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=800&auto=format&fit=crop', 'caption' => 'Jet Dyeing Machines'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-droplet', 'title' => 'Reactive Dyeing', 'content' => 'Cellulose fiber dyeing with excellent wash and light fastness', 'icon_color' => '#3b82f6', 'icon_size' => '40'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-fire', 'title' => 'Disperse Dyeing', 'content' => 'High-temperature processing for polyester and blends', 'icon_color' => '#ef4444', 'icon_size' => '40'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-wind', 'title' => 'Finishing', 'content' => 'Compacting, sanforizing, and special finishes (anti-pilling, moisture-wicking)', 'icon_color' => '#22c55e', 'icon_size' => '40'],
                    ['type' => 'content_block', 'title' => 'Color Lab', 'content' => '<p>Our spectrophotometer-equipped color lab ensures precise color matching and provides lab dips within 48 hours.</p>'],
                ],
            ],

            // 28. Cut & Sew - 2 Col 1:2
            [
                'title' => 'Cut & Sew',
                'slug' => 'cut-and-sew',
                'status' => 'published',
                'selected_layout' => '2col-1-2',
                'meta_description' => 'TexEurop cutting and sewing production lines',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Production Lines', 'content' => '<p>16 production lines with 2,000 skilled operators producing 35 million garments annually. Our modern CAD/CAM system ensures precision cutting with minimum fabric wastage.</p>'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-scissors', 'title' => 'Auto Cutting', 'content' => 'Gerber and Lectra automated cutting systems', 'icon_color' => '#f59e0b', 'icon_size' => '40'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-shirt', 'title' => '16 Lines', 'content' => 'Fully equipped lines for all garment categories', 'icon_color' => '#3b82f6', 'icon_size' => '40'],
                    ['type' => 'banner', 'title' => '35 Million Pieces Annually', 'subtitle' => 'From T-Shirts to Formal Shirts', 'bg_color' => '#107eb6', 'text_color' => '#ffffff', 'height' => '200'],
                    ['type' => 'table', 'title' => 'Production Categories', 'columns' => ['Category', 'Lines', 'Annual Output'], 'rows' => [['T-Shirts & Polo', '6', '15M pcs'], ['Formal Shirts', '4', '10M pcs'], ['Trousers & Chinos', '3', '5M pcs'], ['Jackets & Outerwear', '3', '5M pcs']]],
                    ['type' => 'button_design', 'text' => 'Schedule Factory Visit', 'url' => '/contact', 'icon' => 'fa-solid fa-calendar', 'bg_color' => '#107eb6', 'text_color' => '#ffffff', 'size' => 'medium', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],

            // 29. Organic Cotton - 3 Row
            [
                'title' => 'Organic Cotton',
                'slug' => 'organic-cotton',
                'status' => 'published',
                'selected_layout' => '3row',
                'meta_description' => 'TexEurop organic cotton sourcing and GOTS certification',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Organic Cotton Program', 'subtitle' => 'From Seed to Sustainable Fashion', 'bg_color' => '#166534', 'text_color' => '#ffffff', 'height' => '350', 'bg_image' => 'https://images.unsplash.com/photo-1595351298020-038700609285?q=80&w=1600&auto=format&fit=crop'],
                    ['type' => 'description', 'content' => '<p>We source 100% certified organic cotton from farming cooperatives in Bangladesh, India, and Pakistan. Our GOTS certification ensures the entire supply chain meets strict organic standards from field to finished garment.</p>', 'alignment' => 'center', 'font_size' => '16'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-seedling', 'title' => '200+ Farming Families', 'content' => 'Direct partnerships ensuring fair-trade premiums and community development', 'icon_color' => '#22c55e', 'icon_size' => '64'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-certificate', 'title' => 'GOTS Certified', 'content' => 'Global Organic Textile Standard certification for full supply chain traceability', 'icon_color' => '#f59e0b', 'icon_size' => '64'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-hand-holding-heart', 'title' => 'Fair Trade', 'content' => '10% premium above market price paid directly to farming communities', 'icon_color' => '#ec4899', 'icon_size' => '64'],
                    ['type' => 'testimonial', 'quote' => 'The partnership with TexEurop has transformed our community. We now have access to education and healthcare.', 'author' => 'Kamala Devi', 'role' => 'Organic Cotton Farmer, Chittagong', 'avatar' => '', 'bg_color' => '#f0fdf4', 'text_color' => '#333333'],
                ],
            ],

            // 30. Denim Collection - 2 Col 2:1
            [
                'title' => 'Denim Collection',
                'slug' => 'denim-collection',
                'status' => 'published',
                'selected_layout' => '2col-2-1',
                'meta_description' => 'TexEurop premium denim manufacturing',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Denim Excellence', 'subtitle' => 'Premium Denim for Global Brands', 'bg_color' => '#1e3a5f', 'text_color' => '#ffffff', 'height' => '300', 'bg_image' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?q=80&w=1600&auto=format&fit=crop'],
                    ['type' => 'content_block', 'title' => 'Denim Capabilities', 'content' => '<p>From raw denim to garment-dyed finishes, our dedicated denim division handles ring spinning, rope dyeing, and advanced washing techniques. We produce 5 million denim pieces annually.</p>'],
                    ['type' => 'detail_images', 'title' => 'Denim Washes', 'content' => 'Our laundry unit specializes in premium finishes.', 'images' => [['url' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?q=80&w=400&auto=format&fit=crop', 'title' => 'Raw Denim'], ['url' => 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?q=80&w=400&auto=format&fit=crop', 'title' => 'Stone Wash'], ['url' => 'https://images.unsplash.com/photo-1475178626620-a4d074967571?q=80&w=400&auto=format&fit=crop', 'title' => 'Vintage Fade']]],
                    ['type' => 'pricing_table', 'title' => 'Denim Program', 'price' => '$7.50', 'period' => 'per piece', 'features' => ['Minimum 2,000 pcs', 'Custom wash development', 'Wet & dry processing', 'Distressing & embellishment'], 'bg_color' => '#1e3a5f', 'text_color' => '#ffffff', 'highlight' => true, 'button_text' => 'Start Denim Project', 'button_url' => '/contact'],
                ],
            ],

            // 31. Sustainability Report - 1 Col
            [
                'title' => 'Sustainability Report 2025',
                'slug' => 'sustainability-report-2025',
                'status' => 'published',
                'selected_layout' => '1col',
                'meta_description' => 'TexEurop annual sustainability report 2025',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Sustainability Report 2025', 'subtitle' => 'Progress Toward Our 2030 Goals', 'bg_color' => '#065f46', 'text_color' => '#ffffff', 'height' => '320', 'bg_image' => 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?q=80&w=1600&auto=format&fit=crop'],
                    ['type' => 'table', 'title' => 'Key Metrics 2025', 'columns' => ['Indicator', '2024', '2025', 'Target 2030'], 'rows' => [['Renewable Energy', '38%', '52%', '100%'], ['Water Recycling', '92%', '100%', '100%'], ['Carbon Emissions', '-30%', '-45%', 'Net Zero'], ['Waste to Landfill', '2%', '0.3%', 'Zero'], ['Worker Satisfaction', '82%', '89%', '95%']]],
                    ['type' => 'description', 'content' => '<p>2025 was a milestone year for TexEurop. We achieved 100% water recycling, surpassed 50% renewable energy, and reduced carbon emissions by 45% compared to our 2020 baseline.</p><p>Our worker welfare programs reached 8,000+ beneficiaries, and we invested $2.5 million in community development projects.</p>', 'alignment' => 'left', 'font_size' => '16'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-trophy', 'title' => 'LEED Platinum', 'content' => 'Upgraded from Gold to Platinum certification in 2025', 'icon_color' => '#f59e0b', 'icon_size' => '48'],
                    ['type' => 'button_design', 'text' => 'Download Full Report', 'url' => '/downloads', 'icon' => 'fa-solid fa-file-pdf', 'bg_color' => '#065f46', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],

            // 32. Global Markets - 3 Col
            [
                'title' => 'Global Markets',
                'slug' => 'global-markets',
                'status' => 'published',
                'selected_layout' => '3col',
                'meta_description' => 'TexEurop export markets worldwide',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Serving 30+ Countries', 'subtitle' => 'From Bangladesh to the World', 'bg_color' => '#0f172a', 'text_color' => '#ffffff', 'height' => '280'],
                    ['type' => 'content_block', 'title' => 'North America', 'content' => '<p>Major retail partners in USA and Canada. We supply major department stores and fast-fashion brands with consistent quality and competitive pricing.</p>'],
                    ['type' => 'content_block', 'title' => 'Europe', 'content' => '<p>Strong presence in UK, Germany, France, and Scandinavia. We meet strict EU environmental and social compliance standards.</p>'],
                    ['type' => 'content_block', 'title' => 'Asia Pacific', 'content' => '<p>Growing markets in Japan, Australia, and South Korea. We specialize in premium knitwear and active wear for this region.</p>'],
                    ['type' => 'table', 'title' => 'Export Revenue by Region', 'columns' => ['Region', 'Revenue Share', 'Key Products'], 'rows' => [['North America', '40%', 'T-Shirts, Polos'], ['Europe', '35%', 'Formal Wear, Denim'], ['Asia Pacific', '15%', 'Active Wear, Knitwear'], ['Others', '10%', 'Workwear, Night Wear']]],
                    ['type' => 'button_design', 'text' => 'Become a Distributor', 'url' => '/contact', 'icon' => 'fa-solid fa-globe', 'bg_color' => '#107eb6', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],

            // 33. Tech Pack Guidelines - 2 Col
            [
                'title' => 'Tech Pack Guidelines',
                'slug' => 'tech-pack-guidelines',
                'status' => 'published',
                'selected_layout' => '2col',
                'meta_description' => 'TexEurop tech pack submission guidelines',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Submission Requirements', 'content' => '<p>To ensure accurate sampling and production, please submit tech packs with the following specifications. Our merchandising team will review within 48 hours.</p>'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-file-lines', 'title' => 'Technical Drawings', 'content' => 'Flat sketches with measurements, construction details, and stitch specifications', 'icon_color' => '#3b82f6', 'icon_size' => '40'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-ruler', 'title' => 'Size Specifications', 'content' => 'Complete grading from XS to 3XL with tolerances', 'icon_color' => '#8b5cf6', 'icon_size' => '40'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-palette', 'title' => 'Colorways', 'content' => 'Pantone references, lab dips, and approved color standards', 'icon_color' => '#f59e0b', 'icon_size' => '40'],
                    ['type' => 'banner', 'title' => 'Tech Pack Checklist', 'subtitle' => 'Complete submissions = faster sampling', 'bg_color' => '#003849', 'text_color' => '#ffffff', 'height' => '180'],
                    ['type' => 'faq', 'items' => [['question' => 'What file formats do you accept?', 'answer' => 'We accept PDF, AI, and CLO3D files. PDF is preferred for tech packs.'], ['question' => 'How long does sampling take?', 'answer' => 'First sample in 7-10 business days. Revisions typically 3-5 days.'], ['question' => 'Can you develop from a photo?', 'answer' => 'Yes, we can develop a tech pack from reference photos for an additional development fee.']]],
                ],
            ],

            // 34. Active Wear - 2 Col 1:2
            [
                'title' => 'Active Wear',
                'slug' => 'active-wear',
                'status' => 'published',
                'selected_layout' => '2col-1-2',
                'meta_description' => 'TexEurop high-performance active wear manufacturing',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Performance Apparel', 'content' => '<p>Our dedicated active wear line features moisture-wicking, anti-microbial, and 4-way stretch fabrics. We manufacture for leading sports and athleisure brands worldwide.</p>'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-person-running', 'title' => 'Dry-Fit Technology', 'content' => 'Advanced moisture management for athletic performance', 'icon_color' => '#0ea5e9', 'icon_size' => '40'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-wind', 'title' => 'Breathable Fabrics', 'content' => 'Mesh panels and ventilation zones for optimal airflow', 'icon_color' => '#22c55e', 'icon_size' => '40'],
                    ['type' => 'detail_images', 'title' => 'Product Range', 'content' => 'From gym essentials to performance gear.', 'images' => [['url' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?q=80&w=400&auto=format&fit=crop', 'title' => 'Gym T-Shirts'], ['url' => 'https://images.unsplash.com/photo-1506629082955-511b1aa562c8?q=80&w=400&auto=format&fit=crop', 'title' => 'Yoga Leggings'], ['url' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?q=80&w=400&auto=format&fit=crop', 'title' => 'Sports Bras']]],
                    ['type' => 'pricing_table', 'title' => 'Active Wear Program', 'price' => '$6.00', 'period' => 'per piece', 'features' => ['MOQ 1,000 pcs', 'Custom prints & sublimation', 'Performance testing', 'Quick-dry finishes'], 'bg_color' => '#0ea5e9', 'text_color' => '#ffffff', 'highlight' => true, 'button_text' => 'Get Started', 'button_url' => '/contact'],
                ],
            ],

            // 35. Workwear - 3 Row
            [
                'title' => 'Workwear',
                'slug' => 'workwear',
                'status' => 'published',
                'selected_layout' => '3row',
                'meta_description' => 'TexEurop industrial and corporate workwear manufacturing',
                'content_layout' => [
                    ['type' => 'box', 'content' => '<h2>Industrial & Corporate Workwear</h2>', 'bg_color' => '#1e293b', 'text_color' => '#ffffff', 'padding' => '30'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-hard-hat', 'title' => 'Safety Apparel', 'content' => 'Hi-vis, fire-retardant, and chemical-resistant workwear with certified protection ratings', 'icon_color' => '#f59e0b', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-building', 'title' => 'Corporate Uniforms', 'content' => 'Custom-branded uniforms for hotels, hospitals, and corporate offices', 'icon_color' => '#3b82f6', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-shirt', 'title' => 'Medical Scrubs', 'content' => 'Anti-microbial, comfortable scrubs in various colors and styles', 'icon_color' => '#22c55e', 'icon_size' => '48'],
                    ['type' => 'table', 'title' => 'Workwear Categories', 'columns' => ['Category', 'Features', 'Certifications'], 'rows' => [['Safety Wear', 'Hi-vis, FR, ARC rated', 'NFPA 2112, EN ISO 11612'], ['Medical', 'Anti-microbial, 4-way stretch', 'AAMI Level 3-4'], ['Hospitality', 'Wrinkle-resistant, branded', 'OEKO-TEX 100'], ['Industrial', 'Reinforced, cargo pockets', 'EN 13682']]],
                    ['type' => 'button_design', 'text' => 'Custom Workwear Inquiry', 'url' => '/contact', 'icon' => 'fa-solid fa-hard-hat', 'bg_color' => '#f59e0b', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],

            // 36. Night Wear - 2 Col
            [
                'title' => 'Night Wear',
                'slug' => 'night-wear',
                'status' => 'published',
                'selected_layout' => '2col',
                'meta_description' => 'TexEurop comfortable night wear and loungewear',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Night Wear Collection', 'content' => '<p>Our night wear line combines comfort with style, featuring soft-touch fabrics and modern silhouettes. We manufacture pajama sets, nightgowns, robes, and loungewear for leading retail brands.</p>'],
                    ['type' => 'image', 'url' => 'https://images.unsplash.com/photo-1434389677669-e08b4cda3a0a?q=80&w=800&auto=format&fit=crop', 'caption' => 'Premium Loungewear Collection'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-moon', 'title' => 'Soft Touch Fabrics', 'content' => 'Modal, bamboo, and brushed cotton for ultimate comfort', 'icon_color' => '#8b5cf6', 'icon_size' => '40'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-wand-magic-sparkles', 'title' => 'Print Design', 'content' => 'Custom prints, embroidery, and all-over sublimation', 'icon_color' => '#ec4899', 'icon_size' => '40'],
                    ['type' => 'divider', 'color' => '#8b5cf6', 'thickness' => '1', 'divider_style' => 'dotted'],
                    ['type' => 'content_block', 'title' => 'Popular Styles', 'content' => '<ul><li>Pajama sets (cotton, modal, silk blends)</li><li>Nightgowns and sleepshirts</li><li>Robes (waffle, terry, plush)</li><li>Loungewear sets</li><li>Maternity night wear</li></ul>'],
                    ['type' => 'button_design', 'text' => 'View Lookbook', 'url' => '/contact', 'icon' => 'fa-solid fa-book-open', 'bg_color' => '#8b5cf6', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],

            // 37. Quality Lab - 2 Col 1:2
            [
                'title' => 'Quality Lab',
                'slug' => 'quality-lab',
                'status' => 'published',
                'selected_layout' => '2col-1-2',
                'meta_description' => 'TexEurop in-house quality testing laboratory',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Testing Capabilities', 'content' => '<p>Our ISO 17025-accredited laboratory conducts 50+ tests on every fabric and garment, ensuring compliance with international standards.</p>'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-flask', 'title' => 'Fabric Testing', 'content' => 'Tensile strength, pilling, shrinkage, color fastness', 'icon_color' => '#3b82f6', 'icon_size' => '40'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-vial', 'title' => 'Chemical Testing', 'content' => 'AZO dyes, formaldehyde, pH levels, heavy metals', 'icon_color' => '#ef4444', 'icon_size' => '40'],
                    ['type' => 'table', 'title' => 'Test Categories', 'columns' => ['Test Type', 'Standard', 'Frequency'], 'rows' => [['Shrinkage', 'AATCC 135', 'Every lot'], ['Color Fastness', 'ISO 105', 'Every batch'], ['Pilling', 'ASTM D4970', 'Weekly'], ['Tensile Strength', 'ASTM D5034', 'Monthly'], ['Formaldehyde', 'ISO 14184', 'Every order']]],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-clipboard-check', 'title' => 'AQL Inspection', 'content' => '100% inline inspection with AQL 2.5 sampling', 'icon_color' => '#22c55e', 'icon_size' => '40'],
                    ['type' => 'content_block', 'title' => 'Third-Party Audits', 'content' => '<p>We welcome third-party audits from SGS, Bureau Veritas, and Intertek. Our lab is equipped to co-test alongside external auditors.</p>'],
                ],
            ],

            // 38. Leadership - Canvas
            [
                'title' => 'Leadership Team',
                'slug' => 'leadership',
                'status' => 'published',
                'selected_layout' => 'canvas',
                'meta_description' => 'TexEurop senior leadership team',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Our Leadership', 'subtitle' => 'Guiding TexEurop to Excellence', 'bg_color' => '#0f172a', 'text_color' => '#ffffff', 'height' => '280'],
                    ['type' => 'team_member', 'name' => 'Mohammad Rahman', 'role' => 'Managing Director', 'photo' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=400&auto=format&fit=crop', 'bio' => '30+ years in textile industry. Founded TexEurop in 1995 with a vision for sustainable manufacturing.', 'email' => 'rahman@texeurop.com', 'phone' => '+880 2 8932456'],
                    ['type' => 'team_member', 'name' => 'Fatima Khan', 'role' => 'Head of Operations', 'photo' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=400&auto=format&fit=crop', 'bio' => '15 years in manufacturing management. Oversees 4,000+ workers across all production units.', 'email' => 'fatima@texeurop.com', 'phone' => '+880 2 8932456'],
                    ['type' => 'team_member', 'name' => 'Abdul Karim', 'role' => 'Quality Director', 'photo' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?q=80&w=400&auto=format&fit=crop', 'bio' => 'ISO and compliance expert. Maintains 12 international certifications.', 'email' => 'karim@texeurop.com', 'phone' => '+880 2 8932456'],
                    ['type' => 'team_member', 'name' => 'Nadia Akter', 'role' => 'Finance Director', 'photo' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?q=80&w=400&auto=format&fit=crop', 'bio' => 'CPA with 12 years in textile finance. Manages $50M+ annual revenue operations.', 'email' => 'nadia@texeurop.com', 'phone' => '+880 2 8932456'],
                    ['type' => 'team_member', 'name' => 'Rafiq Hasan', 'role' => 'Head of Merchandising', 'photo' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=400&auto=format&fit=crop', 'bio' => '10+ years managing relationships with global retail brands.', 'email' => 'rafiq@texeurop.com', 'phone' => '+880 2 8932456'],
                    ['type' => 'team_member', 'name' => 'Sumaiya Haque', 'role' => 'Sustainability Manager', 'photo' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?q=80&w=400&auto=format&fit=crop', 'bio' => 'Environmental engineer leading our LEED and carbon neutrality initiatives.', 'email' => 'sumaiya@texeurop.com', 'phone' => '+880 2 8932456'],
                ],
            ],

            // 39. Training Academy - 2 Col
            [
                'title' => 'Training Academy',
                'slug' => 'training-academy',
                'status' => 'published',
                'selected_layout' => '2col',
                'meta_description' => 'TexEurop worker training and skill development',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Worker Development', 'content' => '<p>Our Training Academy upskills 500+ workers annually through structured programs covering machine operation, quality awareness, safety protocols, and leadership development.</p>'],
                    ['type' => 'image', 'url' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=800&auto=format&fit=crop', 'caption' => 'Skills Training Session'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-graduation-cap', 'title' => '500+ Workers/Year', 'content' => 'Structured training programs for all skill levels', 'icon_color' => '#3b82f6', 'icon_size' => '40'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-users', 'title' => 'Leadership Program', 'content' => 'Supervisor and line leader development for career growth', 'icon_color' => '#f59e0b', 'icon_size' => '40'],
                    ['type' => 'content_block', 'title' => 'Programs Offered', 'content' => '<ul><li>Machine Operation (3 months)</li><li>Quality Inspector Certification (6 weeks)</li><li>Safety Officer Training (1 month)</li><li>Supervisor Leadership (3 months)</li><li>English Language Basics (ongoing)</li></ul>'],
                    ['type' => 'button_design', 'text' => 'Join Our Team', 'url' => '/careers', 'icon' => 'fa-solid fa-graduation-cap', 'bg_color' => '#3b82f6', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],

            // 40. Merchandising Process - 3 Col
            [
                'title' => 'Merchandising Process',
                'slug' => 'merchandising-process',
                'status' => 'published',
                'selected_layout' => '3col',
                'meta_description' => 'TexEurop merchandising and order process',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'How We Work', 'subtitle' => 'Our Streamlined Merchandising Process', 'bg_color' => '#1e3a5f', 'text_color' => '#ffffff', 'height' => '260'],
                    ['type' => 'content_block', 'title' => 'Step 1: Inquiry', 'content' => '<p>Submit your design, tech pack, or concept. Our team reviews within 48 hours and provides initial pricing and feasibility assessment.</p>'],
                    ['type' => 'content_block', 'title' => 'Step 2: Sampling', 'content' => '<p>We develop pre-production samples based on your specifications. Revisions are included until you approve the final sample.</p>'],
                    ['type' => 'content_block', 'title' => 'Step 3: Production', 'content' => '<p>Upon sample approval and order confirmation, production begins with weekly progress updates and milestone photos.</p>'],
                    ['type' => 'table', 'title' => 'Timeline Overview', 'columns' => ['Phase', 'Duration', 'Deliverable'], 'rows' => [['Inquiry Review', '2-3 days', 'Quotation'], ['Sampling', '7-14 days', 'PP Sample'], ['Bulk Production', '30-45 days', 'Finished Goods'], ['Quality Check', '3-5 days', 'QC Report'], ['Shipping', '5-14 days', 'Delivery']]],
                    ['type' => 'button_design', 'text' => 'Start Your Order', 'url' => '/contact', 'icon' => 'fa-solid fa-paper-plane', 'bg_color' => '#1e3a5f', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],

            // 41. Brand Story - 2 Col 2:1
            [
                'title' => 'Our Story',
                'slug' => 'our-story',
                'status' => 'published',
                'selected_layout' => '2col-2-1',
                'meta_description' => 'The TexEurop story - 30 years of textile excellence',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'The TexEurop Journey', 'subtitle' => '30 Years of Textile Excellence', 'bg_color' => '#003849', 'text_color' => '#ffffff', 'height' => '350', 'bg_image' => 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?q=80&w=1600&auto=format&fit=crop'],
                    ['type' => 'content_block', 'title' => 'The Beginning', 'content' => '<p>In 1995, Mohammad Rahman founded TexEurop with 50 looms and a dream. From a small unit in Chittagong, we began weaving fabric for local garment manufacturers.</p><p>By 2000, we had expanded into knitting and dyeing, becoming one of the first vertically integrated textile units in Bangladesh.</p>'],
                    ['type' => 'content_block', 'title' => 'Growth & Innovation', 'content' => '<p>The 2010s marked rapid expansion: we moved to our current 250,000 sq ft facility in Uttara, installed 30,000 spindles, and achieved LEED Gold certification.</p><p>Today, TexEurop produces 35 million garments annually for brands across 30+ countries.</p>'],
                    ['type' => 'slider', 'images' => [['url' => 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=800&auto=format&fit=crop', 'caption' => 'Original Facility (1995)'], ['url' => 'https://images.unsplash.com/photo-1581783898377-1c85bf937427?q=80&w=800&auto=format&fit=crop', 'caption' => 'Expansion (2005)'], ['url' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=800&auto=format&fit=crop', 'caption' => 'Modern Facility (2020)']], 'autoplay' => '5000'],
                    ['type' => 'testimonial', 'quote' => 'From 50 looms to 35 million garments - TexEurop proves that quality and sustainability drive long-term success.', 'author' => 'The Daily Star', 'role' => 'Bangladesh Leading Newspaper', 'avatar' => '', 'bg_color' => '#f0f9ff', 'text_color' => '#333333'],
                ],
            ],

            // 42. Safety & Compliance - 1 Col
            [
                'title' => 'Safety & Compliance',
                'slug' => 'safety-compliance',
                'status' => 'published',
                'selected_layout' => '1col',
                'meta_description' => 'TexEurop workplace safety and social compliance',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Safety & Compliance', 'subtitle' => 'Zero Tolerance for Compromise', 'bg_color' => '#dc2626', 'text_color' => '#ffffff', 'height' => '300'],
                    ['type' => 'description', 'content' => '<p>Worker safety and social compliance are non-negotiable at TexEurop. We maintain WRAP, BSCI, and SEDEX certifications, with regular third-party audits ensuring full compliance.</p>', 'alignment' => 'center', 'font_size' => '18'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-shield-halved', 'title' => 'WRAP Certified', 'content' => 'Worldwide Responsible Accredited Production', 'icon_color' => '#3b82f6', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-people-group', 'title' => 'BSCI Compliant', 'content' => 'Business Social Compliance Initiative member since 2012', 'icon_color' => '#22c55e', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-building-shield', 'title' => 'SEDEX Member', 'content' => 'Ethical trade and supply chain transparency', 'icon_color' => '#8b5cf6', 'icon_size' => '48'],
                    ['type' => 'content_block', 'title' => 'Safety Features', 'content' => '<ul><li>Fire safety systems with sprinklers and alarms on every floor</li><li>Earthquake-resistant building design (Zone 3)</li><li>Adequate ventilation and natural lighting</li><li>Clean drinking water stations on every floor</li><li>Emergency evacuation drills quarterly</li></ul>'],
                    ['type' => 'button_design', 'text' => 'View Audit Reports', 'url' => '/downloads', 'icon' => 'fa-solid fa-file-shield', 'bg_color' => '#dc2626', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],

            // 43. Innovation Lab - 3 Row
            [
                'title' => 'Innovation Lab',
                'slug' => 'innovation-lab',
                'status' => 'published',
                'selected_layout' => '3row',
                'meta_description' => 'TexEurop research and development lab',
                'content_layout' => [
                    ['type' => 'box', 'content' => '<h2>Textile Innovation Lab</h2>', 'bg_color' => '#581c87', 'text_color' => '#ffffff', 'padding' => '30'],
                    ['type' => 'content_block', 'title' => 'Research Areas', 'content' => '<p>Our R&D team explores cutting-edge textile technologies including smart fabrics, bio-based materials, AI-powered quality control, and sustainable dyeing processes.</p>'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-microchip', 'title' => 'Smart Fabrics', 'content' => 'Embedded sensors, conductive yarns, and wearable technology', 'icon_color' => '#8b5cf6', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-brain', 'title' => 'AI Quality Control', 'content' => 'Computer vision systems detecting defects in real-time', 'icon_color' => '#ec4899', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-leaf', 'title' => 'Bio-Materials', 'content' => 'Algae-based dyes, mushroom leather, and recycled fibers', 'icon_color' => '#22c55e', 'icon_size' => '48'],
                    ['type' => 'slider', 'images' => [['url' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?q=80&w=800&auto=format&fit=crop', 'caption' => 'Smart Fabric Testing'], ['url' => 'https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?q=80&w=800&auto=format&fit=crop', 'caption' => 'Lab Equipment'], ['url' => 'https://images.unsplash.com/photo-1576086213369-97a306d36557?q=80&w=800&auto=format&fit=crop', 'caption' => 'Material Testing']], 'autoplay' => '4000'],
                    ['type' => 'button_design', 'text' => 'Collaborate With Us', 'url' => '/contact', 'icon' => 'fa-solid fa-flask', 'bg_color' => '#581c87', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],

            // 44. Location & Directions - 2 Col
            [
                'title' => 'Find Us',
                'slug' => 'find-us',
                'status' => 'published',
                'selected_layout' => '2col',
                'meta_description' => 'TexEurop factory location and directions',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Our Location', 'content' => '<p><strong>Factory Address:</strong><br>Plot 12, Sector 3<br>Uttara Export Processing Zone<br>Dhaka 1230, Bangladesh</p><p><strong>Coordinates:</strong> 23.8695° N, 90.3986° E</p><p><strong>Visiting Hours:</strong> Sunday-Thursday, 9:00 AM - 5:00 PM</p>'],
                    ['type' => 'map_embed', 'address' => 'Uttara Sector 3, Dhaka, Bangladesh', 'zoom' => '16', 'height' => '400'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-plane', 'title' => 'From Airport', 'content' => '20 minutes from Hazrat Shahjalal International Airport', 'icon_color' => '#3b82f6', 'icon_size' => '40'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-road', 'title' => 'By Road', 'content' => '45 minutes from Dhaka city center via Airport Road', 'icon_color' => '#f59e0b', 'icon_size' => '40'],
                    ['type' => 'button_design', 'text' => 'Schedule a Visit', 'url' => '/contact', 'icon' => 'fa-solid fa-calendar-check', 'bg_color' => '#107eb6', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],

            // 45. Terms & Conditions - 1 Col
            [
                'title' => 'Terms & Conditions',
                'slug' => 'terms-conditions',
                'status' => 'published',
                'selected_layout' => '1col',
                'meta_description' => 'TexEurop terms and conditions of business',
                'content_layout' => [
                    ['type' => 'box', 'content' => '<h2>Terms & Conditions</h2><p>Last updated: January 2026</p>', 'bg_color' => '#1e293b', 'text_color' => '#ffffff', 'padding' => '30'],
                    ['type' => 'content_block', 'title' => '1. General', 'content' => '<p>These terms govern all business relationships between TexEurop Garments Ltd. ("Seller") and its customers ("Buyer"). Placing an order constitutes acceptance of these terms.</p>'],
                    ['type' => 'content_block', 'title' => '2. Orders & Pricing', 'content' => '<p>All orders are subject to written confirmation. Prices are quoted in USD and valid for 30 days unless otherwise stated. Price adjustments may apply for fabric cost fluctuations exceeding 10%.</p>'],
                    ['type' => 'content_block', 'title' => '3. Payment Terms', 'content' => '<p>Standard payment: 30% advance, 70% against B/L copy. Letters of Credit accepted for orders above $50,000. Wire transfer fees are Buyer\'s responsibility.</p>'],
                    ['type' => 'content_block', 'title' => '4. Delivery', 'content' => '<p>Lead times begin from order confirmation and fabric approval. Delays due to force majeure, buyer-requested changes, or delayed approvals are not Seller\'s liability.</p>'],
                    ['type' => 'content_block', 'title' => '5. Quality & Claims', 'content' => '<p>Claims must be raised within 14 days of delivery with photographic evidence. Our liability is limited to replacement or credit for defective goods, not exceeding invoice value.</p>'],
                    ['type' => 'content_block', 'title' => '6. Confidentiality', 'content' => '<p>Designs, patterns, and technical specifications shared by Buyer remain confidential. Seller will not reproduce or share with third parties without written consent.</p>'],
                ],
            ],

            // 46. Privacy Policy - 1 Col
            [
                'title' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'status' => 'published',
                'selected_layout' => '1col',
                'meta_description' => 'TexEurop data privacy and protection policy',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Privacy Policy', 'subtitle' => 'Your Data, Our Responsibility', 'bg_color' => '#0f172a', 'text_color' => '#ffffff', 'height' => '250'],
                    ['type' => 'content_block', 'title' => 'Data Collection', 'content' => '<p>We collect business contact information (name, email, phone, company) for the purpose of fulfilling orders and providing customer support. We do not sell or share personal data with third parties for marketing purposes.</p>'],
                    ['type' => 'content_block', 'title' => 'Data Usage', 'content' => '<p>Collected data is used for: order processing, communication, quality assurance, and regulatory compliance. We retain business records for 7 years as required by Bangladesh trade regulations.</p>'],
                    ['type' => 'content_block', 'title' => 'Data Security', 'content' => '<p>All data is stored on encrypted servers with access restricted to authorized personnel. We implement industry-standard security measures including SSL encryption and regular audits.</p>'],
                    ['type' => 'content_block', 'title' => 'Contact', 'content' => '<p>For privacy-related inquiries, contact our Data Protection Officer at <strong>privacy@texeurop.com</strong></p>'],
                    ['type' => 'divider', 'color' => '#e5e7eb', 'thickness' => '1', 'divider_style' => 'solid'],
                    ['type' => 'button_design', 'text' => 'Contact Us', 'url' => '/contact', 'icon' => 'fa-solid fa-envelope', 'bg_color' => '#0f172a', 'text_color' => '#ffffff', 'size' => 'medium', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],

            // 47. Production Capacity - 2 Col 2:1
            [
                'title' => 'Production Capacity',
                'slug' => 'production-capacity',
                'status' => 'published',
                'selected_layout' => '2col-2-1',
                'meta_description' => 'TexEurop manufacturing capacity and capabilities',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Our Manufacturing Power', 'subtitle' => '35 Million Pieces Annually', 'bg_color' => '#003849', 'text_color' => '#ffffff', 'height' => '280'],
                    ['type' => 'description', 'content' => '<p>Vertically integrated from yarn to finished garment, our facility processes every stage of production under one roof, ensuring quality control and efficiency.</p>', 'alignment' => 'left', 'font_size' => '16'],
                    ['type' => 'table', 'title' => 'Production Capacity', 'columns' => ['Division', 'Machines', 'Daily Output'], 'rows' => [['Spinning', '30,000 spindles', '25 tons yarn'], ['Knitting', '50 circular + 10 flat', '40 tons fabric'], ['Dyeing', '20 jet dyeing machines', '40 tons fabric'], ['Cut & Sew', '16 lines / 2,000 operators', '100,000 pcs/day'], ['Laundry', '8 machines', '10,000 pcs/day']]],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-clock', 'title' => '24/7 Operations', 'content' => 'Three shifts ensuring maximum utilization', 'icon_color' => '#f59e0b', 'icon_size' => '40'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-warehouse', 'title' => '250,000 sq ft', 'content' => 'Manufacturing, warehousing, and office space', 'icon_color' => '#3b82f6', 'icon_size' => '40'],
                    ['type' => 'button_design', 'text' => 'Request Capacity Details', 'url' => '/contact', 'icon' => 'fa-solid fa-chart-line', 'bg_color' => '#107eb6', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],

            // 48. Investor Relations - 3 Row
            [
                'title' => 'Investor Relations',
                'slug' => 'investor-relations',
                'status' => 'published',
                'selected_layout' => '3row',
                'meta_description' => 'TexEurop investor relations and financial information',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Investor Relations', 'subtitle' => 'Transparent Financial Reporting', 'bg_color' => '#0f172a', 'text_color' => '#ffffff', 'height' => '280'],
                    ['type' => 'table', 'title' => 'Financial Highlights (USD)', 'columns' => ['Year', 'Revenue', 'EBITDA', 'Export %'], 'rows' => [['2023', '$42M', '$6.3M', '95%'], ['2024', '$48M', '$7.2M', '96%'], ['2025', '$55M', '$8.8M', '97%'], ['2026 (Proj)', '$62M', '$10.5M', '97%']]],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-chart-line', 'title' => '15% CAGR', 'content' => 'Compound annual growth rate over last 5 years', 'icon_color' => '#22c55e', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-coins', 'title' => '$55M Revenue', 'content' => 'FY2025 annual revenue with 16% YoY growth', 'icon_color' => '#f59e0b', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-hand-holding-dollar', 'title' => '16% EBITDA', 'content' => 'Strong margins through vertical integration', 'icon_color' => '#3b82f6', 'icon_size' => '48'],
                    ['type' => 'button_design', 'text' => 'Request Financial Reports', 'url' => 'mailto:investor@texeurop.com', 'icon' => 'fa-solid fa-file-invoice-dollar', 'bg_color' => '#0f172a', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],

            // 49. CSR Report - 2 Col
            [
                'title' => 'CSR Report 2025',
                'slug' => 'csr-report-2025',
                'status' => 'published',
                'selected_layout' => '2col',
                'meta_description' => 'TexEurop corporate social responsibility report 2025',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Impact Summary', 'content' => '<p>In 2025, TexEurop invested $2.5 million in community development, healthcare, and education programs benefiting over 8,000 individuals.</p>'],
                    ['type' => 'image', 'url' => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?q=80&w=800&auto=format&fit=crop', 'caption' => 'Community Education Program'],
                    ['type' => 'table', 'title' => 'CSR Metrics 2025', 'columns' => ['Program', 'Investment', 'Beneficiaries'], 'rows' => [['Healthcare Clinic', '$800K', '5,000'], ['Education Scholarships', '$500K', '120 students'], ['Clean Water Project', '$400K', '3 villages'], ['Vocational Training', '$600K', '200 youth'], ['Disaster Relief', '$200K', '1,000 families']]],
                    ['type' => 'testimonial', 'quote' => 'TexEurop\'s healthcare clinic transformed our community. We now have access to quality medical care.', 'author' => 'Rashida Begum', 'role' => 'Community Leader, Uttara', 'avatar' => '', 'bg_color' => '#f0fdf4', 'text_color' => '#333333'],
                    ['type' => 'button_design', 'text' => 'Download Report', 'url' => '/downloads', 'icon' => 'fa-solid fa-file-pdf', 'bg_color' => '#22c55e', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],

            // 50. Trade Show Schedule - Canvas
            [
                'title' => 'Trade Shows 2026',
                'slug' => 'trade-shows-2026',
                'status' => 'published',
                'selected_layout' => 'canvas',
                'meta_description' => 'TexEurop trade show and exhibition schedule 2026',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Trade Shows 2026', 'subtitle' => 'Meet Us at Global Industry Events', 'bg_color' => '#dc2626', 'text_color' => '#ffffff', 'height' => '300'],
                    ['type' => 'description', 'content' => '<p>Visit our booth at these upcoming trade shows and exhibitions. Our team will be available for product demonstrations, partnership discussions, and factory tour arrangements.</p>', 'alignment' => 'center', 'font_size' => '18'],
                    ['type' => 'table', 'title' => '2026 Schedule', 'columns' => ['Event', 'Date', 'Location', 'Booth'], 'rows' => [['Texworld Paris', 'Sep 15-17', 'Paris, France', 'H45'], ['ITMA Milan', 'Sep 22-28', 'Milan, Italy', 'A12'], ['Dhaka Textile Expo', 'Oct 8-10', 'Dhaka, Bangladesh', 'Main Hall'], ['Magic Las Vegas', 'Nov 4-6', 'Las Vegas, USA', 'S201'], ['Canton Fair', 'Nov 1-5', 'Guangzhou, China', 'Hall 3']]],
                    ['type' => 'countdown', 'title' => 'Next Show: Texworld Paris', 'end_date' => '2026-09-15', 'bg_color' => '#dc2626', 'text_color' => '#ffffff'],
                    ['type' => 'button_design', 'text' => 'Book a Meeting', 'url' => '/contact', 'icon' => 'fa-solid fa-calendar-check', 'bg_color' => '#dc2626', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],
        ];

        foreach ($pages as $pageData) {
            Page::create($pageData);
        }
    }
}
