<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            // 1. Home Page — 1 Column
            [
                'title' => 'Home',
                'slug' => 'home-page',
                'status' => 'published',
                'selected_layout' => '1col',
                'meta_description' => 'TexEurop — Leading Readymade Garment Manufacturer in Bangladesh',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Welcome to TexEurop', 'subtitle' => "Bangladesh's Premier RMG Exporter Since 1995", 'bg_color' => '#003849', 'text_color' => '#ffffff', 'height' => '400', 'bg_image' => 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=1600&auto=format&fit=crop'],
                    ['type' => 'description', 'content' => '<p>From yarn to finished garment — TexEurop delivers vertically integrated manufacturing excellence from our LEED Platinum certified factory in Narayanganj EPZ, Bangladesh.</p>', 'alignment' => 'center', 'font_size' => '18'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-industry', 'title' => '30+ Years Excellence', 'content' => 'Three decades of RMG leadership since 1995', 'icon_color' => '#107eb6', 'icon_size' => '48'],
                    ['type' => 'box', 'content' => '<strong>ISO 9001:2015 | GOTS 7.0 | OEKO-TEX Standard 100 | WRAP Platinum | BSCI | SEDEX | LEED Platinum</strong>', 'bg_color' => '#003849', 'text_color' => '#ffffff', 'padding' => '20'],
                    ['type' => 'button_design', 'text' => 'Explore Our Factory', 'url' => '/factory-tour', 'icon' => 'fa-solid fa-arrow-right', 'bg_color' => '#107eb6', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],
            // 2. About Us — 2 Column
            [
                'title' => 'About TexEurop',
                'slug' => 'about-us',
                'status' => 'published',
                'selected_layout' => '2col',
                'meta_description' => 'Learn about TexEurop — 30 years of Bangladeshi textile manufacturing excellence',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Our Story', 'content' => '<p>Founded in 1995 by Mohammad Abdul Karim in old Dhaka\'s Islampur, TexEurop has grown from a small fabric trading house to one of Bangladesh\'s leading vertically integrated RMG manufacturers.</p><p>Our state-of-the-art 350,000 sq ft facility in Adamjee EPZ, Narayanganj houses spinning, knitting, dyeing, cutting, sewing, and finishing under one roof. We employ 4,500+ workers and produce 40 million garments annually for global brands.</p>'],
                    ['type' => 'image', 'url' => 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=800&auto=format&fit=crop', 'caption' => 'TexEurop Manufacturing Complex — Adamjee EPZ, Narayanganj'],
                    ['type' => 'content_block', 'title' => 'Our Capabilities', 'content' => '<p><strong>Spinning:</strong> 40,000 spindles producing combed and carded yarn Ne 20s to Ne 60s.</p><p><strong>Knitting:</strong> 65 circular + 8 flat knitting machines for all fabric types.</p><p><strong>Dyeing:</strong> Zero liquid discharge ETP with 50 tons/day capacity.</p><p><strong>Garment:</strong> 16 production lines, 500+ sewing machines, 40M pieces/year.</p>'],
                    ['type' => 'team_member', 'name' => 'Mohammad Abdul Karim', 'role' => 'Founder & Managing Director', 'photo' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=400&auto=format&fit=crop', 'bio' => '35+ years in Bangladeshi textile industry. Founded TexEurop in 1995.', 'email' => 'karim@texeurop.com', 'phone' => '+880 2 7691234'],
                ],
            ],
            // 3. Sustainability — 3 Row
            [
                'title' => 'Sustainability',
                'slug' => 'sustainability',
                'status' => 'published',
                'selected_layout' => '3row',
                'meta_description' => 'TexEurop sustainable manufacturing practices in Bangladesh',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Sustainability at TexEurop', 'subtitle' => 'Leading Green Manufacturing in Bangladesh', 'bg_color' => '#065f46', 'text_color' => '#ffffff', 'height' => '350'],
                    ['type' => 'description', 'content' => '<p>We are committed to zero discharge, 100% renewable energy, and carbon neutrality by 2030. Our LEED Platinum certified factory features 2.2MW rooftop solar and a zero-liquid discharge ETP.</p>', 'alignment' => 'center', 'font_size' => '16'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-solar-panel', 'title' => '2.2MW Solar Power', 'content' => 'Rooftop solar panels generating 40% of our energy needs', 'icon_color' => '#f59e0b', 'icon_size' => '64'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-droplet', 'title' => 'Zero Liquid Discharge', 'content' => 'Advanced ETP treats 100% wastewater to potable standards', 'icon_color' => '#3b82f6', 'icon_size' => '64'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-leaf', 'title' => 'LEED Platinum Certified', 'content' => 'Highest green building certification for our factory', 'icon_color' => '#22c55e', 'icon_size' => '64'],
                    ['type' => 'testimonial', 'quote' => 'TexEurop sets the benchmark for sustainable garment manufacturing in South Asia.', 'author' => 'LEED Certification Board', 'role' => 'U.S. Green Building Council', 'avatar' => '', 'bg_color' => '#f0fdf4', 'text_color' => '#333333'],
                ],
            ],
            // 4. Services — 2 Col 1:2
            [
                'title' => 'Our Services',
                'slug' => 'services',
                'status' => 'published',
                'selected_layout' => '2col-1-2',
                'meta_description' => 'Comprehensive textile and RMG manufacturing services in Bangladesh',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Manufacturing Services', 'content' => '<p>We offer end-to-end garment manufacturing solutions from yarn production to finished goods, all under one roof from our Narayanganj EPZ facility.</p>'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-scissors', 'title' => 'Garment Manufacturing', 'content' => '40 million pieces annually across all categories', 'icon_color' => '#107eb6', 'icon_size' => '40'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-palette', 'title' => 'Dyeing & Finishing', 'content' => 'OEKO-TEX certified dyes with zero liquid discharge', 'icon_color' => '#8b5cf6', 'icon_size' => '40'],
                    ['type' => 'divider', 'color' => '#e5e7eb', 'thickness' => '1', 'divider_style' => 'solid'],
                    ['type' => 'banner', 'title' => 'Quality You Can Trust', 'subtitle' => 'ISO 9001:2015 & WRAP Platinum Certified', 'bg_color' => '#1e3a5f', 'text_color' => '#ffffff', 'height' => '200'],
                    ['type' => 'table', 'title' => 'Our Capabilities', 'columns' => ['Unit', 'Capacity', 'Machinery'], 'rows' => [['Spinning', '40,000 spindles', 'Autoconer X6'], ['Knitting', '65 machines', 'Mayer & Cie, Terrot'], ['Dyeing', '50 tons/day', 'Then, Fongs']]],
                ],
            ],
            // 5. Product Catalog — 2 Col 2:1
            [
                'title' => 'Product Catalog',
                'slug' => 'product-catalog',
                'status' => 'published',
                'selected_layout' => '2col-2-1',
                'meta_description' => 'Browse TexEurop comprehensive product catalog — made in Bangladesh',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Product Catalog 2026', 'subtitle' => 'From Yarn to Finished Garments — Made in Bangladesh', 'bg_color' => '#003849', 'text_color' => '#ffffff', 'height' => '250'],
                    ['type' => 'description', 'content' => '<p>Explore our complete range of textile and apparel products manufactured with international quality standards at our Narayanganj EPZ factory.</p>', 'alignment' => 'left', 'font_size' => '16'],
                    ['type' => 'detail_images', 'title' => 'Formal Wear Collection', 'content' => 'Premium dress shirts and business attire.', 'images' => [['url' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?q=80&w=400&auto=format&fit=crop', 'title' => 'Oxford Shirt'], ['url' => 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?q=80&w=400&auto=format&fit=crop', 'title' => 'Poplin Shirt']]],
                    ['type' => 'pricing_table', 'title' => 'Basic Package', 'price' => '$5.50', 'period' => 'FOB per piece', 'features' => ['1,000 pcs MOQ', '30-45 day lead time', 'Standard packaging', 'FOB Chittagong'], 'bg_color' => '#ffffff', 'text_color' => '#333333', 'highlight' => false, 'button_text' => 'Get Quote', 'button_url' => '/contact'],
                    ['type' => 'pricing_table', 'title' => 'Premium Package', 'price' => '$8.00', 'period' => 'FOB per piece', 'features' => ['500 pcs MOQ', '25-35 day lead time', 'Custom labeling', 'Priority support', 'Free sample development'], 'bg_color' => '#003849', 'text_color' => '#ffffff', 'highlight' => true, 'button_text' => 'Get Quote', 'button_url' => '/contact'],
                ],
            ],
            // 6. Factory Tour — 3 Col
            [
                'title' => 'Factory Tour',
                'slug' => 'factory-tour',
                'status' => 'published',
                'selected_layout' => '3col',
                'meta_description' => 'Virtual tour of TexEurop manufacturing facilities in Narayanganj EPZ, Bangladesh',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Inside Our Factory', 'subtitle' => 'State-of-the-Art Manufacturing in Narayanganj EPZ', 'bg_color' => '#1a1a2e', 'text_color' => '#ffffff', 'height' => '280'],
                    ['type' => 'content_block', 'title' => 'Spinning Unit — 40,000 Spindles', 'content' => '<p>State-of-the-art spinning with Autoconer X6 winding machines producing Ne 20s to Ne 60s combed and carded cotton yarn with GOTS and OCS organic certifications.</p>'],
                    ['type' => 'content_block', 'title' => 'Knitting Unit — 65 Machines', 'content' => '<p>Mayer & Cie and Terrot circular knitting machines plus Shima Seiki Wholegarment flat knitting producing single jersey, pique, rib, interlock, fleece, and terry fabrics.</p>'],
                    ['type' => 'content_block', 'title' => 'Dyeing Unit — Zero Discharge', 'content' => '<p>25 high-temperature jet dyeing machines with computerized colour matching, processing 50 tons of fabric daily with zero liquid discharge ETP.</p>'],
                    ['type' => 'slider', 'images' => [['url' => 'https://images.unsplash.com/photo-1581783898377-1c85bf937427?q=80&w=800&auto=format&fit=crop', 'caption' => 'Spinning Floor'], ['url' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=800&auto=format&fit=crop', 'caption' => 'Knitting Section'], ['url' => 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=800&auto=format&fit=crop', 'caption' => 'Dyeing Machines']], 'autoplay' => '3000'],
                ],
            ],
            // 7. Contact — Canvas
            [
                'title' => 'Contact Us',
                'slug' => 'contact-page',
                'status' => 'published',
                'selected_layout' => 'canvas',
                'meta_description' => 'Get in touch with TexEurop — Bangladesh RMG manufacturer',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Contact Us', 'subtitle' => 'We\'d Love to Hear From You', 'bg_color' => '#003849', 'text_color' => '#ffffff', 'height' => '250'],
                    ['type' => 'content_block', 'title' => 'Head Office & Factory', 'content' => '<p><strong>Address:</strong> Plot 22-25, Adamjee EPZ, Siddhirganj, Narayanganj-1431, Dhaka, Bangladesh</p><p><strong>Phone:</strong> +880 2 7691234</p><p><strong>Email:</strong> info@texeurop.com</p><p><strong>Factory Visit:</strong> Sunday-Thursday, 9:00 AM - 5:00 PM (by appointment)</p>'],
                    ['type' => 'map_embed', 'address' => 'Adamjee Export Processing Zone, Narayanganj, Bangladesh', 'zoom' => '15', 'height' => '350'],
                    ['type' => 'social_links', 'platforms' => [['name' => 'Facebook', 'url' => 'https://facebook.com/texeurop', 'icon' => 'fa-brands fa-facebook'], ['name' => 'LinkedIn', 'url' => 'https://linkedin.com/company/texeurop', 'icon' => 'fa-brands fa-linkedin'], ['name' => 'Twitter', 'url' => 'https://twitter.com/texeurop', 'icon' => 'fa-brands fa-twitter']], 'style' => 'icons'],
                ],
            ],
            // 8. Careers — 2 Col
            [
                'title' => 'Careers',
                'slug' => 'careers',
                'status' => 'published',
                'selected_layout' => '2col',
                'meta_description' => 'Join TexEurop — career opportunities in Bangladesh RMG sector',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Join Our Team', 'subtitle' => 'Build Your Career at TexEurop — Bangladesh\'s Leading RMG Exporter', 'bg_color' => '#7c3aed', 'text_color' => '#ffffff', 'height' => '300'],
                    ['type' => 'faq', 'items' => [['question' => 'What benefits do you offer?', 'answer' => 'We offer competitive salary, government-compliant provident fund, annual festival bonus (2 months), health insurance, free lunch, and transport facilities for female workers.'], ['question' => 'Do you provide accommodation?', 'answer' => 'Yes, we provide dormitory accommodation for outstation employees with subsidised rent. Separate facilities for male and female workers with 24/7 security.'], ['question' => 'What is the work schedule?', 'answer' => 'Standard 8-hour shifts (6 days/week), Friday weekly holiday. Overtime as per Bangladesh Labour Law with 2x hourly rate. Two prayer breaks included.']]],
                    ['type' => 'content_block', 'title' => 'Current Openings', 'content' => '<p>We are actively hiring for positions in Merchandising, Production, Quality Assurance, Industrial Engineering, and Compliance.</p><p>Send your CV to <strong>hr@texeurop.com</strong> with subject line: "Application — [Position Name]"</p>'],
                    ['type' => 'button_design', 'text' => 'Apply Now', 'url' => 'mailto:hr@texeurop.com', 'icon' => 'fa-solid fa-paper-plane', 'bg_color' => '#7c3aed', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'pill', 'target' => '_self'],
                ],
            ],
            // 9. Certifications — 3 Row
            [
                'title' => 'Certifications',
                'slug' => 'certifications',
                'status' => 'published',
                'selected_layout' => '3row',
                'meta_description' => 'TexEurop international certifications — ISO, GOTS, OEKO-TEX, WRAP, LEED',
                'content_layout' => [
                    ['type' => 'box', 'content' => '<h2>Our International Certifications</h2>', 'bg_color' => '#003849', 'text_color' => '#ffffff', 'padding' => '30'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-certificate', 'title' => 'ISO 9001:2015', 'content' => 'Quality Management System certified since 2008', 'icon_color' => '#f59e0b', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-leaf', 'title' => 'GOTS 7.0 Certified', 'content' => 'Global Organic Textile Standard for organic cotton processing', 'icon_color' => '#22c55e', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-shield-halved', 'title' => 'OEKO-TEX Standard 100', 'content' => 'Every garment tested for harmful substances — safe for consumers', 'icon_color' => '#3b82f6', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-building', 'title' => 'LEED Platinum', 'content' => 'Highest green building certification for our Narayanganj factory', 'icon_color' => '#16a34a', 'icon_size' => '48'],
                    ['type' => 'divider', 'color' => '#003849', 'thickness' => '2', 'divider_style' => 'solid'],
                    ['type' => 'testimonial', 'quote' => 'TexEurop consistently meets the highest international standards in quality, social compliance, and environmental sustainability.', 'author' => 'BSCI Audit Team', 'role' => 'amfori Business Social Compliance Initiative', 'avatar' => '', 'bg_color' => '#f8fafc', 'text_color' => '#333333'],
                ],
            ],
            // 10. Products — 2 Col 1:2
            [
                'title' => 'Products',
                'slug' => 'products-page',
                'status' => 'published',
                'selected_layout' => '2col-1-2',
                'meta_description' => 'TexEurop product categories — made in Bangladesh',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Product Categories', 'content' => '<ul><li>Formal Wear — Oxford, Poplin, Twill Shirts</li><li>Active Wear — Dry-Fit, Yoga, Sports Bras</li><li>Denim Collection — Jeans, Jackets, Shorts</li><li>Knitwear — T-Shirts, Polos, Hoodies</li><li>Workwear & Uniforms — Industrial, Corporate, Medical</li><li>Nightwear & Loungewear — Pyjamas, Robes</li><li>Kids Wear — T-Shirts, Sets, Dresses</li></ul>'],
                    ['type' => 'detail_images', 'title' => 'Active Wear Collection', 'content' => 'High-performance sportswear made in Bangladesh.', 'images' => [['url' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?q=80&w=400&auto=format&fit=crop', 'title' => 'Dry-Fit T-Shirt'], ['url' => 'https://images.unsplash.com/photo-1506629082955-511b1aa562c8?q=80&w=400&auto=format&fit=crop', 'title' => 'Yoga Leggings']]],
                    ['type' => 'button_design', 'text' => 'Request Full Catalog', 'url' => '/contact', 'icon' => 'fa-solid fa-download', 'bg_color' => '#107eb6', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],
            // 11. Blog — 1 Col
            [
                'title' => 'Blog',
                'slug' => 'blog',
                'status' => 'published',
                'selected_layout' => '1col',
                'meta_description' => 'TexEurop news, industry insights, and Bangladesh RMG sector updates',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'TexEurop Blog', 'subtitle' => 'Industry Insights & Company News', 'bg_color' => '#1e293b', 'text_color' => '#ffffff', 'height' => '200'],
                    ['type' => 'content_block', 'title' => 'LEED Platinum Certification Achieved', 'content' => '<p>TexEurop has earned LEED Platinum certification — the highest level — for our Narayanganj EPZ manufacturing complex. Features include 2.2MW rooftop solar, zero-liquid discharge ETP, and rainwater harvesting saving 5 million litres annually.</p>'],
                    ['type' => 'content_block', 'title' => 'Organic Cotton Partnership with Kushtia Farmers', 'content' => '<p>TexEurop has signed a landmark partnership with 350 organic cotton farmers in Kushtia and Chuadanga districts, supporting fair-trade premiums and GOTS-certified cotton with full blockchain traceability.</p>'],
                    ['type' => 'countdown', 'title' => 'Upcoming: Texworld Paris 2026', 'end_date' => '2026-09-15', 'bg_color' => '#003849', 'text_color' => '#ffffff'],
                ],
            ],
            // 12. FAQ — 2 Col
            [
                'title' => 'FAQ',
                'slug' => 'faq',
                'status' => 'published',
                'selected_layout' => '2col',
                'meta_description' => 'Frequently asked questions about TexEurop and Bangladesh RMG manufacturing partnerships',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Frequently Asked Questions', 'content' => '<p>Find answers to common questions about our manufacturing capabilities, certifications, and partnership process for international buyers.</p>'],
                    ['type' => 'faq', 'items' => [['question' => 'What is your minimum order quantity?', 'answer' => 'MOQ varies by product: t-shirts 1,000 pcs, formal shirts 500 pcs, denim 1,500 pcs, workwear 500 pcs. Contact us for specific requirements.'], ['question' => 'What certifications do you hold?', 'answer' => 'We hold ISO 9001:2015, GOTS 7.0, OEKO-TEX Standard 100, WRAP Platinum, BSCI, SEDEX SMETA, LEED Platinum, and BSTI certifications.'], ['question' => 'What is your production lead time?', 'answer' => 'Standard lead time is 30-60 days depending on order complexity and fabric availability. Premium express service available at +15% for 20-25 day delivery.'], ['question' => 'Do you offer pre-production samples?', 'answer' => 'Yes, we provide PP samples within 7-10 business days. Sample cost is credited against bulk order. Courier cost is borne by buyer.'], ['question' => 'Can you handle custom designs and tech packs?', 'answer' => 'Absolutely. Our in-house design team can develop custom patterns, prints, washes, and embroidery based on your tech packs or reference photos.']]],
                    ['type' => 'content_block', 'title' => 'Still Have Questions?', 'content' => '<p>Contact our merchandising team at <strong>info@texeurop.com</strong> or call <strong>+880 2 7691234</strong></p>'],
                    ['type' => 'button_design', 'text' => 'Contact Sales', 'url' => '/contact', 'icon' => 'fa-solid fa-envelope', 'bg_color' => '#107eb6', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],
            // 13. Team — 3 Col
            [
                'title' => 'Our Team',
                'slug' => 'team',
                'status' => 'published',
                'selected_layout' => '3col',
                'meta_description' => 'Meet the TexEurop leadership team — experienced Bangladeshi RMG professionals',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Leadership Team', 'subtitle' => 'Experienced Professionals Driving Excellence in Bangladeshi RMG', 'bg_color' => '#0f172a', 'text_color' => '#ffffff', 'height' => '250'],
                    ['type' => 'team_member', 'name' => 'Mohammad Abdul Karim', 'role' => 'Founder & Managing Director', 'photo' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=400&auto=format&fit=crop', 'bio' => '35+ years in the Bangladeshi textile and RMG industry. Founded the company in 1995.', 'email' => 'karim@texeurop.com', 'phone' => '+880 2 7691234'],
                    ['type' => 'team_member', 'name' => 'Farzana Akhter', 'role' => 'Chief Operating Officer', 'photo' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=400&auto=format&fit=crop', 'bio' => '18 years in RMG operations management. Oversees 4,500+ workers across all production units.', 'email' => 'farzana@texeurop.com', 'phone' => '+880 2 7691234'],
                    ['type' => 'team_member', 'name' => 'Md. Shahidul Islam', 'role' => 'Director — Quality & Compliance', 'photo' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?q=80&w=400&auto=format&fit=crop', 'bio' => '15 years in quality management. Maintains 11 international certifications.', 'email' => 'shahidul@texeurop.com', 'phone' => '+880 2 7691234'],
                ],
            ],
            // 14. Why Choose Us — 2 Col 2:1
            [
                'title' => 'Why Choose Us',
                'slug' => 'why-choose-us',
                'status' => 'published',
                'selected_layout' => '2col-2-1',
                'meta_description' => 'Why global brands choose TexEurop as their Bangladesh manufacturing partner',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Why Global Brands Choose TexEurop', 'subtitle' => 'Quality | Reliability | Sustainability | Made in Bangladesh', 'bg_color' => '#003849', 'text_color' => '#ffffff', 'height' => '280'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-ranking-star', 'title' => 'Quality Excellence', 'content' => 'AQL 2.5 standard with 100% inline inspection and ISO 17025 lab', 'icon_color' => '#f59e0b', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-truck-fast', 'title' => 'On-Time Delivery', 'content' => '98.5% on-time delivery rate over 7 consecutive years', 'icon_color' => '#10b981', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-leaf', 'title' => 'Sustainable Practices', 'content' => 'LEED Platinum, zero discharge ETP, 2.2MW solar powered', 'icon_color' => '#22c55e', 'icon_size' => '48'],
                    ['type' => 'faq', 'items' => [['question' => 'What makes TexEurop different from other Bangladeshi factories?', 'answer' => 'Full vertical integration from yarn to garment under one roof in a LEED Platinum certified facility. We control every stage of production, ensuring consistent quality and competitive pricing.'], ['question' => 'Do you work with startups and small brands?', 'answer' => 'Yes, we offer flexible MOQ options for emerging brands. Our product development team can guide you through sampling and bulk production.']]],
                ],
            ],
            // 15. Innovation — 3 Row
            [
                'title' => 'Innovation Lab',
                'slug' => 'innovation',
                'status' => 'published',
                'selected_layout' => '3row',
                'meta_description' => 'TexEurop R&D and innovation lab — advancing Bangladeshi textile technology',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Innovation & R&D Lab', 'subtitle' => 'Pushing Boundaries in Textile Technology — Made in Bangladesh', 'bg_color' => '#581c87', 'text_color' => '#ffffff', 'height' => '300'],
                    ['type' => 'code_block', 'code' => '// Smart Factory IoT Dashboard — Narayanganj EPZ\nconst sensors = await IoT.query("production-floor");\nsensors.forEach(sensor => {\n  monitorEfficiency(sensor.lineId);\n  alertIfDefectRateAbove(sensor.lineId, 2.5);\n});', 'language' => 'javascript'],
                    ['type' => 'table', 'title' => 'R&D Projects', 'columns' => ['Project', 'Status', 'Impact'], 'rows' => [['AI Computer Vision QC', 'Active', '40% defect reduction'], ['Smart Dyeing Automation', 'Pilot', '20% water savings'], ['Recycled Fiber Blends', 'Research', 'New sustainable materials']]],
                    ['type' => 'button_design', 'text' => 'Partner With Us', 'url' => '/contact', 'icon' => 'fa-solid fa-handshake', 'bg_color' => '#581c87', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],
            // 16. Pricing — 2 Col
            [
                'title' => 'Pricing',
                'slug' => 'pricing',
                'status' => 'published',
                'selected_layout' => '2col',
                'meta_description' => 'TexEurop manufacturing pricing — competitive FOB rates from Bangladesh',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Transparent Pricing', 'subtitle' => 'Competitive FOB Rates from Bangladesh', 'bg_color' => '#003849', 'text_color' => '#ffffff', 'height' => '250'],
                    ['type' => 'pricing_table', 'title' => 'Starter', 'price' => '$4.50', 'period' => 'FOB per piece', 'features' => ['5,000+ pcs MOQ', '60 day lead time', 'Standard fabric', 'Basic labeling', 'FOB Chittagong'], 'bg_color' => '#ffffff', 'text_color' => '#333333', 'highlight' => false, 'button_text' => 'Get Started', 'button_url' => '/contact'],
                    ['type' => 'pricing_table', 'title' => 'Professional', 'price' => '$6.50', 'period' => 'FOB per piece', 'features' => ['2,000+ pcs MOQ', '45 day lead time', 'Premium fabric options', 'Custom labeling', 'Priority support'], 'bg_color' => '#003849', 'text_color' => '#ffffff', 'highlight' => true, 'button_text' => 'Contact Us', 'button_url' => '/contact'],
                    ['type' => 'pricing_table', 'title' => 'Enterprise', 'price' => 'Custom', 'period' => 'negotiable', 'features' => ['500+ pcs MOQ', 'Flexible lead time', 'Full customization', 'Dedicated account manager', 'Priority production line'], 'bg_color' => '#ffffff', 'text_color' => '#333333', 'highlight' => false, 'button_text' => 'Contact Sales', 'button_url' => '/contact'],
                ],
            ],
            // 17. Events — 1 Col
            [
                'title' => 'Events',
                'slug' => 'events',
                'status' => 'published',
                'selected_layout' => '1col',
                'meta_description' => 'TexEurop events and trade show schedule 2026',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Events & Trade Shows', 'subtitle' => 'Connect With Us at Global Industry Events', 'bg_color' => '#dc2626', 'text_color' => '#ffffff', 'height' => '250'],
                    ['type' => 'content_block', 'title' => 'Upcoming Events', 'content' => '<p><strong>September 15-17, 2026:</strong> Texworld Paris — Booth #H45</p><p><strong>October 8-10, 2026:</strong> Dhaka International Textile & Garment Expo — ICCB, Dhaka</p><p><strong>November 4-6, 2026:</strong> Magic Show Las Vegas — Booth #S201</p>'],
                    ['type' => 'countdown', 'title' => 'Next Show: Texworld Paris', 'end_date' => '2026-09-15', 'bg_color' => '#dc2626', 'text_color' => '#ffffff'],
                    ['type' => 'button_design', 'text' => 'Book a Meeting at Texworld', 'url' => '/contact', 'icon' => 'fa-solid fa-calendar-check', 'bg_color' => '#dc2626', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],
            // 18. Quality — 2 Col 1:2
            [
                'title' => 'Quality Assurance',
                'slug' => 'quality',
                'status' => 'published',
                'selected_layout' => '2col-1-2',
                'meta_description' => 'TexEurop quality assurance — AQL 2.5, ISO 17025 lab, made in Bangladesh',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Our 5-Step Quality Process', 'content' => '<p>Every garment that leaves our factory passes through a rigorous 5-step quality assurance process meeting international AQL 2.5 standards.</p>'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-magnifying-glass', 'title' => 'Incoming Inspection', 'content' => '100% fabric and trim testing before production release', 'icon_color' => '#3b82f6', 'icon_size' => '40'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-clipboard-check', 'title' => 'Inline Inspection', 'content' => '100% inline checks at every 15-piece interval on each line', 'icon_color' => '#10b981', 'icon_size' => '40'],
                    ['type' => 'banner', 'title' => 'AQL 2.5 Standard — Zero Defect Philosophy', 'subtitle' => 'ISO 17025 Accredited In-House Laboratory', 'bg_color' => '#003849', 'text_color' => '#ffffff', 'height' => '200'],
                    ['type' => 'table', 'title' => 'Quality Metrics', 'columns' => ['Metric', 'Target', 'Achieved'], 'rows' => [['First Pass Yield', '98%', '99.2%'], ['Customer Complaints', '<0.5%', '0.3%'], ['On-Time Delivery', '95%', '98.5%']]],
                ],
            ],
            // 19. Partners — Canvas
            [
                'title' => 'Our Partners',
                'slug' => 'partners',
                'status' => 'published',
                'selected_layout' => 'canvas',
                'meta_description' => 'TexEurop global brand partners — trusted by leading fashion houses worldwide',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Trusted by Global Brands', 'subtitle' => 'Manufacturing Excellence for Leading Fashion Houses — Made in Bangladesh', 'bg_color' => '#0f172a', 'text_color' => '#ffffff', 'height' => '300'],
                    ['type' => 'description', 'content' => '<p>We are proud to manufacture for some of the world\'s most recognized fashion brands, delivering consistent quality, reliability, and sustainable practices from our Narayanganj EPZ facility.</p>', 'alignment' => 'center', 'font_size' => '18'],
                    ['type' => 'testimonial', 'quote' => 'TexEurop has been our trusted manufacturing partner in Bangladesh for over a decade. Their quality, compliance, and on-time delivery are exceptional.', 'author' => 'Klaus Weber', 'role' => 'Supply Chain Director, European Fashion Group', 'avatar' => '', 'bg_color' => '#f8fafc', 'text_color' => '#333333'],
                    ['type' => 'button_design', 'text' => 'Become a Partner', 'url' => '/contact', 'icon' => 'fa-solid fa-handshake', 'bg_color' => '#107eb6', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],
            // 20. Download Center — 2 Col 2:1
            [
                'title' => 'Download Center',
                'slug' => 'downloads',
                'status' => 'published',
                'selected_layout' => '2col-2-1',
                'meta_description' => 'Download TexEurop company profile, catalogs, and sustainability reports',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Download Center', 'subtitle' => 'Company Profile, Product Catalogs & Sustainability Reports', 'bg_color' => '#1e40af', 'text_color' => '#ffffff', 'height' => '250'],
                    ['type' => 'content_block', 'title' => 'Available Downloads', 'content' => '<p>Access our company profile, product catalogs, sustainability reports, certification portfolio, and environmental policy documents.</p>'],
                    ['type' => 'file', 'path' => '/uploads/documents/company-profile.pdf', 'label' => 'TexEurop Company Profile 2026 (PDF)'],
                    ['type' => 'file', 'path' => '/uploads/documents/product-catalog.pdf', 'label' => 'Product Catalog 2026 — Full Range (PDF)'],
                    ['type' => 'file', 'path' => '/uploads/documents/sustainability-report.pdf', 'label' => 'Sustainability Report 2025 (PDF)'],
                    ['type' => 'file', 'path' => '/uploads/documents/environmental-policy.pdf', 'label' => 'Environmental Policy — Zero Discharge (PDF)'],
                    ['type' => 'file', 'path' => '/uploads/documents/certifications.pdf', 'label' => 'Certification Portfolio (PDF)'],
                ],
            ],

            // ==================== 30 MORE PAGES ====================

            // 21. Supply Chain — 3 Row
            [
                'title' => 'Supply Chain',
                'slug' => 'supply-chain',
                'status' => 'published',
                'selected_layout' => '3row',
                'meta_description' => 'TexEurop transparent supply chain — from cotton field in Bangladesh to finished garment',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Our Supply Chain', 'subtitle' => 'Transparent, Ethical, Efficient — From Bangladesh to the World', 'bg_color' => '#0f766e', 'text_color' => '#ffffff', 'height' => '300', 'bg_image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85f82e?q=80&w=1600&auto=format&fit=crop'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-seedling', 'title' => 'Raw Materials', 'content' => 'Certified organic and BCI cotton from farming cooperatives in Kushtia, Chuadanga, and Rajshahi', 'icon_color' => '#22c55e', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-industry', 'title' => 'Manufacturing', 'content' => 'Vertically integrated production in our LEED Platinum certified Narayanganj EPZ facility', 'icon_color' => '#3b82f6', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-truck', 'title' => 'Export Distribution', 'content' => 'Direct container shipping from Chittagong Sea Port to 30+ countries worldwide', 'icon_color' => '#f59e0b', 'icon_size' => '48'],
                    ['type' => 'table', 'title' => 'Supply Chain Timeline', 'columns' => ['Stage', 'Duration', 'Key Metric'], 'rows' => [['Yarn Procurement', '5-7 days', '100% certified cotton'], ['Fabric Production', '10-15 days', '50 tons/day capacity'], ['Cut, Sew & Finish', '7-12 days', '40M pcs/year'], ['Quality Check', '2-3 days', 'AQL 2.5 standard'], ['Shipping to Port', '5-14 days', '98.5% on-time delivery']]],
                    ['type' => 'testimonial', 'quote' => 'Their supply chain transparency gives us complete visibility from raw material to finished product.', 'author' => 'Sarah Chen', 'role' => 'Procurement Director, Global Fashion Group', 'avatar' => '', 'bg_color' => '#f0fdfa', 'text_color' => '#333333'],
                ],
            ],
            // 22. Environmental Policy — 2 Col
            [
                'title' => 'Environmental Policy',
                'slug' => 'environmental-policy',
                'status' => 'published',
                'selected_layout' => '2col',
                'meta_description' => 'TexEurop environmental policy — zero discharge, solar energy, green manufacturing in Bangladesh',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Our Green Commitment', 'content' => '<p>At TexEurop, environmental stewardship is embedded in every process. We have set ambitious targets to achieve carbon neutrality by 2030 through renewable energy, water recycling, and zero waste.</p><p>Our LEED Platinum certified facility in Narayanganj EPZ is a testament to our commitment to sustainable manufacturing in Bangladesh.</p>'],
                    ['type' => 'image', 'url' => 'https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?q=80&w=800&auto=format&fit=crop', 'caption' => '2.2MW Rooftop Solar Installation at Narayanganj EPZ'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-recycle', 'title' => 'Zero Waste to Landfill', 'content' => '99.7% of production waste recycled or repurposed', 'icon_color' => '#22c55e', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-wind', 'title' => 'Carbon Reduction', 'content' => '45% reduction in carbon emissions since 2020 baseline', 'icon_color' => '#0ea5e9', 'icon_size' => '48'],
                    ['type' => 'divider', 'color' => '#22c55e', 'thickness' => '2', 'divider_style' => 'dashed'],
                    ['type' => 'content_block', 'title' => 'Environmental Targets 2030', 'content' => '<ul><li>100% renewable energy by 2028</li><li>Carbon neutral operations by 2030</li><li>50% water reduction per kg of fabric produced</li><li>Zero hazardous chemical discharge — ZDHC MRSL compliant</li></ul>'],
                    ['type' => 'button_design', 'text' => 'Read Full Report', 'url' => '/downloads', 'icon' => 'fa-solid fa-file-pdf', 'bg_color' => '#22c55e', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],
            // 23. CSR Initiatives — 3 Col
            [
                'title' => 'CSR Initiatives',
                'slug' => 'csr',
                'status' => 'published',
                'selected_layout' => '3col',
                'meta_description' => 'TexEurop corporate social responsibility — supporting Bangladeshi communities',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Corporate Social Responsibility', 'subtitle' => 'Giving Back to Our Bangladeshi Communities', 'bg_color' => '#be185d', 'text_color' => '#ffffff', 'height' => '280'],
                    ['type' => 'content_block', 'title' => 'Free Healthcare for Workers', 'content' => '<p>We operate a free in-factory medical centre serving 4,500+ workers and their families. Services include primary care, eye tests, dental checkups, gynaecology, and health awareness programs.</p>'],
                    ['type' => 'content_block', 'title' => 'Education & Literacy', 'content' => '<p>Our on-site learning centre offers free literacy programs, technical skills training in sewing and machine operation, and scholarships for workers\' children pursuing higher education.</p>'],
                    ['type' => 'content_block', 'title' => 'Community Development', 'content' => '<p>We partner with local NGOs in Siddhirganj and surrounding areas to support clean drinking water projects, vocational training for youth, and disaster relief during cyclones and floods.</p>'],
                    ['type' => 'slider', 'images' => [['url' => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?q=80&w=800&auto=format&fit=crop', 'caption' => 'Community Education Program'], ['url' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?q=80&w=800&auto=format&fit=crop', 'caption' => 'Free Health Checkup Camp'], ['url' => 'https://images.unsplash.com/photo-1593113646441-04a652fb44a9?q=80&w=800&auto=format&fit=crop', 'caption' => 'Food Distribution Program']], 'autoplay' => '4000'],
                    ['type' => 'testimonial', 'quote' => 'TexEurop\'s free health clinic has transformed our community. We now have access to quality medical care without leaving our homes.', 'author' => 'Rashida Begum', 'role' => 'Worker Representative, Narayanganj', 'avatar' => '', 'bg_color' => '#fdf2f8', 'text_color' => '#333333'],
                ],
            ],
            // 24. Water Management — 2 Col 1:2
            [
                'title' => 'Water Management',
                'slug' => 'water-management',
                'status' => 'published',
                'selected_layout' => '2col-1-2',
                'meta_description' => 'TexEurop water conservation — zero liquid discharge ETP in Narayanganj, Bangladesh',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Zero Liquid Discharge — Our Commitment to Bangladesh\'s Rivers', 'content' => '<p>Our advanced biological ETP achieves 100% water recycling through multi-stage treatment including activated sludge, membrane bioreactors, ultrafiltration, and reverse osmosis. Every drop of water used in our dyeing process is recovered and reused.</p>'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-water', 'title' => '100% Recycling', 'content' => 'Complete wastewater recovery with zero discharge to environment', 'icon_color' => '#0ea5e9', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-gauge-high', 'title' => '50 Tons/Day Capacity', 'content' => 'Treatment capacity exceeds production needs with buffer', 'icon_color' => '#06b6d4', 'icon_size' => '48'],
                    ['type' => 'table', 'title' => 'Water Performance Metrics', 'columns' => ['Metric', 'Before ETP', 'After ETP'], 'rows' => [['Water Usage', '200 L/kg fabric', '85 L/kg fabric'], ['Recycling Rate', '40%', '100%'], ['Discharge to River', '15,000 L/day', 'Zero'], ['Energy Cost', 'High', '40% reduction']]],
                    ['type' => 'image', 'url' => 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?q=80&w=800&auto=format&fit=crop', 'caption' => 'Rainwater Harvesting — 5 Million Litres Annual Capacity'],
                    ['type' => 'content_block', 'title' => 'Rainwater Harvesting', 'content' => '<p>Our facility collects and stores rainwater from 80,000 sq ft of rooftop area, supplementing our water supply during monsoon season and reducing groundwater dependence in water-stressed Narayanganj.</p>'],
                ],
            ],
            // 25. Spinning Unit — 2 Col 2:1
            [
                'title' => 'Spinning Unit',
                'slug' => 'spinning-unit',
                'status' => 'published',
                'selected_layout' => '2col-2-1',
                'meta_description' => 'TexEurop spinning capabilities — 40,000 spindles, organic cotton yarn made in Bangladesh',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Spinning Division', 'subtitle' => '40,000 Spindles of Excellence — Made in Bangladesh', 'bg_color' => '#1e3a5f', 'text_color' => '#ffffff', 'height' => '280', 'bg_image' => 'https://images.unsplash.com/photo-1581783898377-1c85bf937427?q=80&w=1600&auto=format&fit=crop'],
                    ['type' => 'content_block', 'title' => 'Capabilities', 'content' => '<p>Our spinning unit produces high-quality combed and carded yarn from Ne 20s to Ne 60s. We process 100% organic cotton (GOTS certified), BCI cotton, and cotton-polyester blends.</p><p>With 40,000 spindles running 24/7, we produce 35 tons of yarn daily for both internal consumption and external customers across Bangladesh.</p>'],
                    ['type' => 'table', 'title' => 'Yarn Specifications', 'columns' => ['Type', 'Count Range', 'Daily Output'], 'rows' => [['Combed Organic Cotton', 'Ne 40s — Ne 60s', '12 tons'], ['Carded Cotton', 'Ne 20s — Ne 40s', '16 tons'], ['Polyester/Cotton Blend', 'Ne 30s — Ne 50s', '7 tons']]],
                    ['type' => 'pricing_table', 'title' => 'Yarn Supply Program', 'price' => 'Custom', 'period' => 'per kg', 'features' => ['Bulk supply available', 'Custom count range', 'Lab testing included', 'Export packaging', 'GOTS certified available'], 'bg_color' => '#ffffff', 'text_color' => '#333333', 'highlight' => false, 'button_text' => 'Request Quote', 'button_url' => '/contact'],
                ],
            ],
            // 26. Knitting Unit — 3 Row
            [
                'title' => 'Knitting Unit',
                'slug' => 'knitting-unit',
                'status' => 'published',
                'selected_layout' => '3row',
                'meta_description' => 'TexEurop circular and flat knitting — 65 machines, made in Bangladesh',
                'content_layout' => [
                    ['type' => 'box', 'content' => '<h2>Knitting Division — 65 Machines</h2><p>State-of-the-art circular and flat knitting machines from Germany and Japan</p>', 'bg_color' => '#003849', 'text_color' => '#ffffff', 'padding' => '40'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-circle-nodes', 'title' => 'Circular Knitting', 'content' => 'Mayer & Cie and Terrot machines producing single jersey, pique, rib, interlock, fleece, and terry', 'icon_color' => '#8b5cf6', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-table-cells', 'title' => 'Flat Knitting', 'content' => 'Shima Seiki Wholegarment machines for seamless knitwear and 3D knitting', 'icon_color' => '#ec4899', 'icon_size' => '48'],
                    ['type' => 'detail_images', 'title' => 'Fabric Types We Produce', 'content' => 'Our knitting unit produces a wide range of fabrics for every application.', 'images' => [['url' => 'https://images.unsplash.com/photo-1558171813-4c088753af8f?q=80&w=400&auto=format&fit=crop', 'title' => 'Single Jersey'], ['url' => 'https://images.unsplash.com/photo-1620799140408-edc6dcb6d633?q=80&w=400&auto=format&fit=crop', 'title' => 'French Terry'], ['url' => 'https://images.unsplash.com/photo-1604871000636-074fa5117945?q=80&w=400&auto=format&fit=crop', 'title' => 'Rib Knit']]],
                    ['type' => 'button_design', 'text' => 'Request Fabric Swatches', 'url' => '/contact', 'icon' => 'fa-solid fa-palette', 'bg_color' => '#8b5cf6', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],
            // 27. Dyeing Unit — 2 Col
            [
                'title' => 'Dyeing & Finishing',
                'slug' => 'dyeing-unit',
                'status' => 'published',
                'selected_layout' => '2col',
                'meta_description' => 'TexEurop dyeing and finishing — zero liquid discharge, OEKO-TEX certified, made in Bangladesh',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Advanced Dyeing — Zero Liquid Discharge', 'content' => '<p>Our dyeing unit features 25 high-temperature jet dyeing machines (Then, Fongs) with computerized colour matching using Datacolor spectrophotometer. We use OEKO-TEX certified dyes and achieve 99.5% colour consistency across batches.</p><p>Daily capacity of 50 tons with zero liquid discharge ETP treating 100% of wastewater.</p>'],
                    ['type' => 'image', 'url' => 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=800&auto=format&fit=crop', 'caption' => 'Jet Dyeing Machines — Fabric Processing Unit'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-droplet', 'title' => 'Reactive Dyeing', 'content' => 'Cellulose fiber dyeing with excellent wash and light fastness — OEKO-TEX Class 1', 'icon_color' => '#3b82f6', 'icon_size' => '40'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-fire', 'title' => 'Disperse Dyeing', 'content' => 'High-temperature processing for polyester and blended fabrics', 'icon_color' => '#ef4444', 'icon_size' => '40'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-wind', 'title' => 'Specialty Finishing', 'content' => 'Compacting, sanforizing, anti-pilling, moisture-wicking, and wrinkle-free finishes', 'icon_color' => '#22c55e', 'icon_size' => '40'],
                    ['type' => 'content_block', 'title' => 'Colour Lab — 48 Hour Lab Dip Service', 'content' => '<p>Our spectrophotometer-equipped colour lab ensures precise colour matching. Lab dips provided within 48 hours with 3 shade options (A, B, C) per colour standard.</p>'],
                ],
            ],
            // 28. Cut & Sew — 2 Col 1:2
            [
                'title' => 'Cut & Sew',
                'slug' => 'cut-and-sew',
                'status' => 'published',
                'selected_layout' => '2col-1-2',
                'meta_description' => 'TexEurop cutting and sewing — 16 production lines, 40 million pieces annually, made in Bangladesh',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Production Lines — 40 Million Pieces Annually', 'content' => '<p>16 automated production lines with 500+ industrial sewing machines and 2,000 skilled operators producing 40 million garments annually. Our Gerber automated cutting system ensures precision cutting with minimum fabric wastage.</p>'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-scissors', 'title' => 'Automated Cutting', 'content' => 'Gerber Z1 and Lectra automated cutting systems with 2.5% waste target', 'icon_color' => '#f59e0b', 'icon_size' => '40'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-shirt', 'title' => '16 Production Lines', 'content' => 'Dedicated lines for knits, wovens, denim, and specialty garments', 'icon_color' => '#3b82f6', 'icon_size' => '40'],
                    ['type' => 'banner', 'title' => '40 Million Garments Annually', 'subtitle' => 'From T-Shirts to Formal Shirts — Made in Bangladesh', 'bg_color' => '#107eb6', 'text_color' => '#ffffff', 'height' => '200'],
                    ['type' => 'table', 'title' => 'Production Categories', 'columns' => ['Category', 'Lines', 'Annual Output'], 'rows' => [['T-Shirts & Polos', '6', '18M pcs'], ['Formal Shirts & Blouses', '4', '12M pcs'], ['Trousers, Shorts & Chinos', '3', '6M pcs'], ['Jackets, Hoodies & Outerwear', '3', '4M pcs']]],
                    ['type' => 'button_design', 'text' => 'Schedule Factory Visit', 'url' => '/contact', 'icon' => 'fa-solid fa-calendar', 'bg_color' => '#107eb6', 'text_color' => '#ffffff', 'size' => 'medium', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],
            // 29. Organic Cotton — 3 Row
            [
                'title' => 'Organic Cotton Program',
                'slug' => 'organic-cotton',
                'status' => 'published',
                'selected_layout' => '3row',
                'meta_description' => 'TexEurop organic cotton — GOTS 7.0 certified, direct from Bangladeshi farmers',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Organic Cotton Program', 'subtitle' => 'From Bangladeshi Fields to Sustainable Fashion', 'bg_color' => '#166534', 'text_color' => '#ffffff', 'height' => '350', 'bg_image' => 'https://images.unsplash.com/photo-1595351298020-038700609285?q=80&w=1600&auto=format&fit=crop'],
                    ['type' => 'description', 'content' => '<p>We source 100% GOTS 7.0 certified organic cotton from farming cooperatives in Kushtia, Chuadanga, and Rajshahi districts of Bangladesh. Our direct sourcing model ensures fair prices for farmers and full traceability from field to garment.</p>', 'alignment' => 'center', 'font_size' => '16'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-seedling', 'title' => '350+ Farming Families', 'content' => 'Direct partnerships with fair-trade premiums and community development programs', 'icon_color' => '#22c55e', 'icon_size' => '64'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-certificate', 'title' => 'GOTS 7.0 Certified', 'content' => 'Global Organic Textile Standard for full supply chain traceability from field to finished garment', 'icon_color' => '#f59e0b', 'icon_size' => '64'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-hand-holding-heart', 'title' => 'Fair Trade Pricing', 'content' => '15% premium above market price paid directly to farming communities', 'icon_color' => '#ec4899', 'icon_size' => '64'],
                    ['type' => 'testimonial', 'quote' => 'The partnership with TexEurop has transformed our community. We now have stable income, access to education, and healthcare.', 'author' => 'Abdur Rashid', 'role' => 'Organic Cotton Farmer, Kushtia', 'avatar' => '', 'bg_color' => '#f0fdf4', 'text_color' => '#333333'],
                ],
            ],
            // 30. Denim Collection — 2 Col 2:1
            [
                'title' => 'Denim Collection',
                'slug' => 'denim-collection',
                'status' => 'published',
                'selected_layout' => '2col-2-1',
                'meta_description' => 'TexEurop premium denim — sustainable washing, laser finishing, made in Bangladesh',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Denim Excellence', 'subtitle' => 'Premium Denim for Global Brands — Made in Bangladesh', 'bg_color' => '#1e3a5f', 'text_color' => '#ffffff', 'height' => '300', 'bg_image' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?q=80&w=1600&auto=format&fit=crop'],
                    ['type' => 'content_block', 'title' => 'Denim Capabilities', 'content' => '<p>From raw denim to garment-dyed finishes, our dedicated denim division handles ring spinning, rope dyeing, and advanced washing techniques. We produce 5 million denim pieces annually in our Narayanganj facility.</p>'],
                    ['type' => 'detail_images', 'title' => 'Denim Washes & Finishes', 'content' => 'Our laundry unit specializes in sustainable premium finishes.', 'images' => [['url' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?q=80&w=400&auto=format&fit=crop', 'title' => 'Raw Denim'], ['url' => 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?q=80&w=400&auto=format&fit=crop', 'title' => 'Stone Wash'], ['url' => 'https://images.unsplash.com/photo-1475178626620-a4d074967571?q=80&w=400&auto=format&fit=crop', 'title' => 'Vintage Fade']]],
                    ['type' => 'pricing_table', 'title' => 'Denim Program', 'price' => '$7.50', 'period' => 'FOB per piece', 'features' => ['Minimum 2,000 pcs', 'Custom wash development', 'Laser & ozone finishing', 'E-flow waterless technology', 'Sustainable packaging'], 'bg_color' => '#1e3a5f', 'text_color' => '#ffffff', 'highlight' => true, 'button_text' => 'Start Denim Project', 'button_url' => '/contact'],
                ],
            ],
            // 31. Sustainability Report — 1 Col
            [
                'title' => 'Sustainability Report 2025',
                'slug' => 'sustainability-report-2025',
                'status' => 'published',
                'selected_layout' => '1col',
                'meta_description' => 'TexEurop annual sustainability report 2025 — progress toward 2030 goals',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Sustainability Report 2025', 'subtitle' => 'Progress Toward Our 2030 Goals — Narayanganj EPZ, Bangladesh', 'bg_color' => '#065f46', 'text_color' => '#ffffff', 'height' => '320', 'bg_image' => 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?q=80&w=1600&auto=format&fit=crop'],
                    ['type' => 'table', 'title' => 'Key Metrics 2025 vs Targets', 'columns' => ['Indicator', '2024', '2025', 'Target 2030'], 'rows' => [['Renewable Energy', '38%', '52%', '100%'], ['Water Recycling Rate', '92%', '100%', '100%'], ['Carbon Emissions vs 2020', '-30%', '-45%', 'Net Zero'], ['Waste to Landfill', '2%', '0.3%', 'Zero'], ['Worker Satisfaction Score', '82%', '89%', '95%']]],
                    ['type' => 'description', 'content' => '<p>2025 was a milestone year for TexEurop. We achieved 100% water recycling, surpassed 50% renewable energy, and reduced carbon emissions by 45% compared to our 2020 baseline. Our worker welfare programs reached 8,000+ beneficiaries in Narayanganj and surrounding communities.</p>', 'alignment' => 'left', 'font_size' => '16'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-trophy', 'title' => 'LEED Platinum Achieved', 'content' => 'Upgraded from LEED Gold to Platinum certification in 2025', 'icon_color' => '#f59e0b', 'icon_size' => '48'],
                    ['type' => 'button_design', 'text' => 'Download Full Report', 'url' => '/downloads', 'icon' => 'fa-solid fa-file-pdf', 'bg_color' => '#065f46', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],
            // 32. Global Markets — 3 Col
            [
                'title' => 'Global Markets',
                'slug' => 'global-markets',
                'status' => 'published',
                'selected_layout' => '3col',
                'meta_description' => 'TexEurop export markets — serving 30+ countries from Bangladesh',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Serving 30+ Countries', 'subtitle' => 'From Bangladesh to the World', 'bg_color' => '#0f172a', 'text_color' => '#ffffff', 'height' => '280'],
                    ['type' => 'content_block', 'title' => 'North America', 'content' => '<p>Major retail partners in USA and Canada. We supply department stores, fast-fashion brands, and specialty retailers with consistent quality and competitive FOB pricing from Chittagong port.</p>'],
                    ['type' => 'content_block', 'title' => 'Europe', 'content' => '<p>Strong presence in the UK, Germany, France, Belgium, and Scandinavia. We meet strict EU environmental and social compliance standards including REACH, EU Ecolabel, and PEFC packaging.</p>'],
                    ['type' => 'content_block', 'title' => 'Asia Pacific', 'content' => '<p>Growing markets in Japan, South Korea, Australia, and New Zealand. We specialize in premium knitwear and high-value garments for this quality-conscious region.</p>'],
                    ['type' => 'table', 'title' => 'Export Revenue by Region (FY2025-26)', 'columns' => ['Region', 'Revenue Share', 'Key Products'], 'rows' => [['North America', '40%', 'T-Shirts, Polos, Denim'], ['Europe', '35%', 'Formal Wear, Knitwear'], ['Asia Pacific', '15%', 'Active Wear, Premium Knitwear'], ['Middle East & Others', '10%', 'Workwear, Uniforms']]],
                    ['type' => 'button_design', 'text' => 'Become a Buyer', 'url' => '/contact', 'icon' => 'fa-solid fa-globe', 'bg_color' => '#107eb6', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],
            // 33. Tech Pack Guidelines — 2 Col
            [
                'title' => 'Tech Pack Guidelines',
                'slug' => 'tech-pack-guidelines',
                'status' => 'published',
                'selected_layout' => '2col',
                'meta_description' => 'TexEurop tech pack submission guidelines for buyers',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Submission Requirements', 'content' => '<p>To ensure accurate sampling and efficient production, please submit complete tech packs including the following specifications. Our merchandising team reviews and responds within 48 hours.</p>'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-file-lines', 'title' => 'Technical Drawings', 'content' => 'Flat sketches with measurements, construction details, stitch type, and seam specifications', 'icon_color' => '#3b82f6', 'icon_size' => '40'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-ruler', 'title' => 'Size Specification Sheet', 'content' => 'Complete grading from XS to 3XL with point-of-measurement tolerances', 'icon_color' => '#8b5cf6', 'icon_size' => '40'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-palette', 'title' => 'Colour & Trim Standards', 'content' => 'Pantone references, lab dip standards, thread, button, zipper, and label specifications', 'icon_color' => '#f59e0b', 'icon_size' => '40'],
                    ['type' => 'banner', 'title' => 'Complete Tech Pack = Faster Sampling', 'subtitle' => 'Standard sampling: 7-10 business days from approved tech pack', 'bg_color' => '#003849', 'text_color' => '#ffffff', 'height' => '180'],
                    ['type' => 'faq', 'items' => [['question' => 'What file formats do you accept?', 'answer' => 'We accept PDF, Adobe Illustrator (AI), CLO 3D, and Gerber files. PDF with measurements table is preferred for quick turnaround.'], ['question' => 'How long does sampling take?', 'answer' => 'First prototype sample: 7-10 business days. Fit revisions: 3-5 business days. Counter samples: 5-7 business days.'], ['question' => 'Can you develop a tech pack from a reference photo?', 'answer' => 'Yes, our design team can reverse-engineer a tech pack from reference photos for an additional product development fee.']]],
                ],
            ],
            // 34. Active Wear — 2 Col 1:2
            [
                'title' => 'Active Wear',
                'slug' => 'active-wear',
                'status' => 'published',
                'selected_layout' => '2col-1-2',
                'meta_description' => 'TexEurop high-performance activewear manufacturing — made in Bangladesh',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Performance Apparel Manufacturing', 'content' => '<p>Our dedicated activewear line features moisture-wicking, anti-microbial, UPF 50+, and 4-way stretch fabrics. We manufacture for leading sports and athleisure brands worldwide from our Narayanganj facility.</p>'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-person-running', 'title' => 'Moisture-Wicking Technology', 'content' => 'Advanced moisture management for athletic performance and comfort', 'icon_color' => '#0ea5e9', 'icon_size' => '40'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-wind', 'title' => 'Breathable Mesh Fabrics', 'content' => 'Engineered ventilation zones and mesh panel inserts for optimal airflow', 'icon_color' => '#22c55e', 'icon_size' => '40'],
                    ['type' => 'detail_images', 'title' => 'Product Range', 'content' => 'From gym essentials to performance gear.', 'images' => [['url' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?q=80&w=400&auto=format&fit=crop', 'title' => 'Gym T-Shirts'], ['url' => 'https://images.unsplash.com/photo-1506629082955-511b1aa562c8?q=80&w=400&auto=format&fit=crop', 'title' => 'Yoga Leggings'], ['url' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?q=80&w=400&auto=format&fit=crop', 'title' => 'Sports Bras']]],
                    ['type' => 'pricing_table', 'title' => 'Activewear Program', 'price' => '$6.00', 'period' => 'FOB per piece', 'features' => ['MOQ 1,000 pcs per style', 'Custom prints & sublimation', 'Performance lab testing', 'Quick-dry & anti-odor finishes', 'Branded packaging'], 'bg_color' => '#0ea5e9', 'text_color' => '#ffffff', 'highlight' => true, 'button_text' => 'Get Started', 'button_url' => '/contact'],
                ],
            ],
            // 35. Workwear — 3 Row
            [
                'title' => 'Workwear & Uniforms',
                'slug' => 'workwear',
                'status' => 'published',
                'selected_layout' => '3row',
                'meta_description' => 'TexEurop industrial and corporate workwear — made in Bangladesh for global clients',
                'content_layout' => [
                    ['type' => 'box', 'content' => '<h2>Industrial & Corporate Workwear Manufacturing</h2>', 'bg_color' => '#1e293b', 'text_color' => '#ffffff', 'padding' => '30'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-hard-hat', 'title' => 'Safety Workwear', 'content' => 'Hi-vis, flame-retardant, and chemical-resistant apparel with certified protection ratings', 'icon_color' => '#f59e0b', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-building', 'title' => 'Corporate Uniforms', 'content' => 'Custom-branded uniforms for hotels, hospitals, airlines, and corporate offices', 'icon_color' => '#3b82f6', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-shirt', 'title' => 'Medical Scrubs', 'content' => 'Anti-microbial, comfortable medical scrubs, lab coats, and patient gowns', 'icon_color' => '#22c55e', 'icon_size' => '48'],
                    ['type' => 'table', 'title' => 'Workwear Categories', 'columns' => ['Category', 'Key Features', 'Certifications'], 'rows' => [['Safety Wear', 'Hi-vis, FR, ARC rated, reflective tape', 'NFPA 2112, EN ISO 11612, ANSI 107'], ['Medical Scrubs', 'Anti-microbial, fluid-repellent, 4-way stretch', 'AAMI Level 3 & 4, OEKO-TEX 100'], ['Hospitality Uniforms', 'Wrinkle-resistant, stain-release, custom embroidery', 'OEKO-TEX 100, BSCI'], ['Industrial Coveralls', 'Reinforced knees, multiple pockets, durable zippers', 'EN 13682, ISO 9001']]],
                    ['type' => 'button_design', 'text' => 'Custom Workwear Inquiry', 'url' => '/contact', 'icon' => 'fa-solid fa-hard-hat', 'bg_color' => '#f59e0b', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],
            // 36. Nightwear — 2 Col
            [
                'title' => 'Nightwear & Loungewear',
                'slug' => 'night-wear',
                'status' => 'published',
                'selected_layout' => '2col',
                'meta_description' => 'TexEurop comfortable nightwear and loungewear — soft cotton, modal, bamboo fabrics',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Nightwear Collection', 'content' => '<p>Our nightwear line combines comfort with style, featuring soft-touch fabrics and modern silhouettes. We manufacture pyjama sets, nightgowns, robes, and loungewear for leading retail brands worldwide.</p>'],
                    ['type' => 'image', 'url' => 'https://images.unsplash.com/photo-1434389677669-e08b4cda3a0a?q=80&w=800&auto=format&fit=crop', 'caption' => 'Premium Loungewear Collection — Made in Bangladesh'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-moon', 'title' => 'Premium Fabrics', 'content' => 'Cotton, organic cotton, modal, bamboo, and brushed poly for ultimate softness', 'icon_color' => '#8b5cf6', 'icon_size' => '40'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-wand-magic-sparkles', 'title' => 'Custom Design', 'content' => 'All-over prints, embroidered details, lace trims, and custom piping', 'icon_color' => '#ec4899', 'icon_size' => '40'],
                    ['type' => 'divider', 'color' => '#8b5cf6', 'thickness' => '1', 'divider_style' => 'dotted'],
                    ['type' => 'content_block', 'title' => 'Popular Styles', 'content' => '<ul><li>Pyjama sets — cotton, modal, and bamboo</li><li>Nightgowns and sleepshirts</li><li>Robes — waffle, terry, plush, and silk blends</li><li>Loungewear sets — joggers + matching top</li><li>Maternity and nursing nightwear</li></ul>'],
                    ['type' => 'button_design', 'text' => 'View Lookbook', 'url' => '/contact', 'icon' => 'fa-solid fa-book-open', 'bg_color' => '#8b5cf6', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],
            // 37. Quality Lab — 2 Col 1:2
            [
                'title' => 'Quality Lab',
                'slug' => 'quality-lab',
                'status' => 'published',
                'selected_layout' => '2col-1-2',
                'meta_description' => 'TexEurop in-house quality testing laboratory — ISO 17025, 50+ tests',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'In-House Testing Capabilities', 'content' => '<p>Our ISO 17025-accredited laboratory conducts 50+ physical, chemical, and colour fastness tests on every fabric and garment lot, ensuring compliance with AATCC, ASTM, ISO, and EN standards.</p>'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-flask', 'title' => 'Physical Fabric Testing', 'content' => 'Tensile strength, tear strength, pilling, seam slippage, shrinkage', 'icon_color' => '#3b82f6', 'icon_size' => '40'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-vial', 'title' => 'Chemical Testing', 'content' => 'AZO dyes, formaldehyde, pH levels, heavy metals, APEO, PFC screening', 'icon_color' => '#ef4444', 'icon_size' => '40'],
                    ['type' => 'table', 'title' => 'Test Categories & Standards', 'columns' => ['Test Type', 'Standard', 'Frequency'], 'rows' => [['Shrinkage', 'AATCC 135 / ISO 6330', 'Every production lot'], ['Colour Fastness', 'ISO 105 C06', 'Every batch per colour'], ['Pilling Resistance', 'ASTM D4970 / ISO 12945', 'Weekly random sampling'], ['Tensile Strength', 'ASTM D5034', 'Monthly per fabric type'], ['Formaldehyde Content', 'ISO 14184-1', 'Every order compliance']]],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-clipboard-check', 'title' => 'AQL 2.5 Final Inspection', 'content' => '100% inline inspection with AQL 2.5 normal level II sampling per ISO 2859', 'icon_color' => '#22c55e', 'icon_size' => '40'],
                    ['type' => 'content_block', 'title' => 'Third-Party Audits Welcome', 'content' => '<p>We welcome third-party inspections from SGS, Bureau Veritas, Intertek, and QIMA. Our lab is equipped for co-testing alongside external auditors in real-time.</p>'],
                ],
            ],
            // 38. Leadership Team — Canvas
            [
                'title' => 'Leadership Team',
                'slug' => 'leadership',
                'status' => 'published',
                'selected_layout' => 'canvas',
                'meta_description' => 'TexEurop senior leadership — experienced Bangladeshi RMG professionals',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Our Leadership', 'subtitle' => 'Guiding TexEurop — Bangladesh\'s Trusted RMG Exporter', 'bg_color' => '#0f172a', 'text_color' => '#ffffff', 'height' => '280'],
                    ['type' => 'team_member', 'name' => 'Mohammad Abdul Karim', 'role' => 'Founder & Managing Director', 'photo' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=400&auto=format&fit=crop', 'bio' => '35+ years in Bangladeshi textile industry. Founded TexEurop in 1995 in Islampur, old Dhaka.', 'email' => 'karim@texeurop.com', 'phone' => '+880 2 7691234'],
                    ['type' => 'team_member', 'name' => 'Farzana Akhter', 'role' => 'Chief Operating Officer', 'photo' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=400&auto=format&fit=crop', 'bio' => '18 years in RMG operations. Oversees 4,500+ workers across all production units in Narayanganj EPZ.', 'email' => 'farzana@texeurop.com', 'phone' => '+880 2 7691234'],
                    ['type' => 'team_member', 'name' => 'Md. Shahidul Islam', 'role' => 'Director — Quality & Compliance', 'photo' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?q=80&w=400&auto=format&fit=crop', 'bio' => '15 years in quality management. Maintains 11 international certifications.', 'email' => 'shahidul@texeurop.com', 'phone' => '+880 2 7691234'],
                    ['type' => 'team_member', 'name' => 'Nadia Sultana', 'role' => 'Finance Director', 'photo' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?q=80&w=400&auto=format&fit=crop', 'bio' => 'CPA with 12 years in textile finance. Manages $60M+ annual revenue operations.', 'email' => 'nadia@texeurop.com', 'phone' => '+880 2 7691234'],
                    ['type' => 'team_member', 'name' => 'Rafiq Hasan', 'role' => 'Head of Merchandising & Marketing', 'photo' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=400&auto=format&fit=crop', 'bio' => '10+ years managing relationships with H&M, Zara, Primark, and other global brands.', 'email' => 'rafiq@texeurop.com', 'phone' => '+880 2 7691234'],
                    ['type' => 'team_member', 'name' => 'Sumaiya Akhter', 'role' => 'Head of Sustainability', 'photo' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?q=80&w=400&auto=format&fit=crop', 'bio' => 'Environmental engineer leading LEED Platinum, carbon neutrality, and ZDHC initiatives.', 'email' => 'sumaiya@texeurop.com', 'phone' => '+880 2 7691234'],
                ],
            ],
            // 39. Training Academy — 2 Col
            [
                'title' => 'Training Academy',
                'slug' => 'training-academy',
                'status' => 'published',
                'selected_layout' => '2col',
                'meta_description' => 'TexEurop worker training and skill development academy — Narayanganj, Bangladesh',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Worker Skill Development', 'content' => '<p>Our on-site Training Academy upskills 600+ workers annually through structured programs covering machine operation, quality awareness, safety protocols, and supervisory leadership. All training is conducted in Bengali with bilingual materials.</p>'],
                    ['type' => 'image', 'url' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=800&auto=format&fit=crop', 'caption' => 'Skills Training Session — Narayanganj Factory'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-graduation-cap', 'title' => '600+ Workers/Year', 'content' => 'Structured training programs for all skill levels — beginner to advanced', 'icon_color' => '#3b82f6', 'icon_size' => '40'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-users', 'title' => 'Supervisor Leadership', 'content' => 'Management development program for line leaders and supervisors', 'icon_color' => '#f59e0b', 'icon_size' => '40'],
                    ['type' => 'content_block', 'title' => 'Training Programs Offered', 'content' => '<ul><li>Industrial Sewing Machine Operation (3 months)</li><li>Quality Inspector Certification (6 weeks)</li><li>Fire Safety & First Aid (1 month)</li><li>Supervisor & Line Leader Development (3 months)</li><li>Basic English for Garment Workers (ongoing evening classes)</li></ul>'],
                    ['type' => 'button_design', 'text' => 'Join Our Team', 'url' => '/careers', 'icon' => 'fa-solid fa-graduation-cap', 'bg_color' => '#3b82f6', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],
            // 40. Merchandising Process — 3 Col
            [
                'title' => 'Merchandising Process',
                'slug' => 'merchandising-process',
                'status' => 'published',
                'selected_layout' => '3col',
                'meta_description' => 'TexEurop merchandising process — from inquiry to shipment from Bangladesh',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'How We Work', 'subtitle' => 'Our Streamlined Order Process — From Inquiry to Shipment', 'bg_color' => '#1e3a5f', 'text_color' => '#ffffff', 'height' => '260'],
                    ['type' => 'content_block', 'title' => 'Step 1: Inquiry & Quotation', 'content' => '<p>Submit your tech pack, reference design, or product concept. Our merchandising team reviews within 48 hours and provides FOB pricing, MOQ, and preliminary lead time.</p>'],
                    ['type' => 'content_block', 'title' => 'Step 2: Sampling & Approval', 'content' => '<p>We develop pre-production samples (fit sample, counter sample, PP sample) based on your specifications. Unlimited revisions until you approve the final sealed sample.</p>'],
                    ['type' => 'content_block', 'title' => 'Step 3: Bulk Production & Shipment', 'content' => '<p>Upon sample approval and LC confirmation, bulk production begins. We provide weekly progress reports with milestone photos. Shipment FOB from Chittagong Sea Port or Dhaka Airport.</p>'],
                    ['type' => 'table', 'title' => 'Timeline Overview', 'columns' => ['Phase', 'Duration', 'Deliverable'], 'rows' => [['Inquiry & Quotation', '2-3 business days', 'FOB Price Quotation'], ['Pre-Production Sampling', '7-14 days', 'Sealed Sample Approval'], ['Bulk Production', '30-50 days', 'Finishing & Packing'], ['Final Inspection (AQL 2.5)', '3-5 days', 'QC Pass Report'], ['Shipping — FOB Chittagong', '5-14 days', 'B/L + Shipping Docs']]],
                    ['type' => 'button_design', 'text' => 'Start Your Order', 'url' => '/contact', 'icon' => 'fa-solid fa-paper-plane', 'bg_color' => '#1e3a5f', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],
            // 41. Company History — 2 Col 2:1
            [
                'title' => 'Our Story',
                'slug' => 'our-story',
                'status' => 'published',
                'selected_layout' => '2col-2-1',
                'meta_description' => 'The TexEurop story — from a small fabric trader in old Dhaka to global RMG exporter',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'The TexEurop Journey', 'subtitle' => 'From Old Dhaka to Global RMG Exporter — 30 Years of Textile Excellence', 'bg_color' => '#003849', 'text_color' => '#ffffff', 'height' => '350', 'bg_image' => 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?q=80&w=1600&auto=format&fit=crop'],
                    ['type' => 'content_block', 'title' => 'The Beginning (1995)', 'content' => '<p>In 1995, Mohammad Abdul Karim founded TexEurop with just 3 employees and a small fabric trading office in Islampur, old Dhaka. He began by sourcing and supplying fabrics to local garment factories in the rapidly growing Bangladeshi RMG sector.</p><p>By 2000, seeing the potential in vertical integration, he invested in 10 knitting machines and a small dyeing unit, becoming a fabric manufacturer rather than just a trader.</p>'],
                    ['type' => 'content_block', 'title' => 'Growth & Expansion (2010-2026)', 'content' => '<p>The 2010s marked rapid expansion. We moved to our current 350,000 sq ft LEED Platinum facility in Adamjee EPZ, Narayanganj, installed 40,000 spindles, 65 knitting machines, and 25 dyeing machines.</p><p>Today, TexEurop produces 40 million garments annually for leading brands across 30+ countries, employs 4,500+ workers, and exports over $60 million worth of garments each year.</p>'],
                    ['type' => 'slider', 'images' => [['url' => 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=800&auto=format&fit=crop', 'caption' => 'Original Office in Islampur (1995)'], ['url' => 'https://images.unsplash.com/photo-1581783898377-1c85bf937427?q=80&w=800&auto=format&fit=crop', 'caption' => 'First Knitting Unit (2005)'], ['url' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=800&auto=format&fit=crop', 'caption' => 'Narayanganj EPZ Facility (2020)']], 'autoplay' => '5000'],
                    ['type' => 'testimonial', 'quote' => 'From a small office in old Dhaka to one of Bangladesh\'s most respected RMG exporters — TexEurop proves that vision and hard work drive success.', 'author' => 'The Daily Star', 'role' => 'Leading English-Language Daily of Bangladesh', 'avatar' => '', 'bg_color' => '#f0f9ff', 'text_color' => '#333333'],
                ],
            ],
            // 42. Safety & Compliance — 1 Col
            [
                'title' => 'Safety & Compliance',
                'slug' => 'safety-compliance',
                'status' => 'published',
                'selected_layout' => '1col',
                'meta_description' => 'TexEurop workplace safety — Accord compliant, WRAP Platinum, BSCI certified',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Safety & Compliance', 'subtitle' => 'Zero Tolerance for Compromise — Worker Safety First', 'bg_color' => '#dc2626', 'text_color' => '#ffffff', 'height' => '300'],
                    ['type' => 'description', 'content' => '<p>Worker safety and social compliance are non-negotiable at TexEurop. We maintain WRAP Platinum, BSCI, SEDEX SMETA, and Accord certifications, with regular third-party audits ensuring 100% compliance.</p>', 'alignment' => 'center', 'font_size' => '18'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-shield-halved', 'title' => 'WRAP Platinum Certified', 'content' => 'Worldwide Responsible Accredited Production — highest tier since 2019', 'icon_color' => '#3b82f6', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-people-group', 'title' => 'BSCI Compliant', 'content' => 'amfori Business Social Compliance Initiative member since 2012', 'icon_color' => '#22c55e', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-building-shield', 'title' => 'SEDEX SMETA Audited', 'content' => '4-pillar ethical trade audit — labour, health & safety, environment, business ethics', 'icon_color' => '#8b5cf6', 'icon_size' => '48'],
                    ['type' => 'content_block', 'title' => 'Safety Infrastructure & Practices', 'content' => '<ul><li>Complete fire safety system: sprinklers, smoke detectors, fire alarms, and extinguishers on every floor</li><li>Earthquake-resistant building design per Bangladesh National Building Code (Zone 3)</li><li>Adequate ventilation, cooling, and natural lighting on all production floors</li><li>Clean drinking water stations + RO water dispensers on every floor</li><li>Emergency evacuation drills conducted quarterly with full floor participation</li><li>In-factory medical centre with registered nurse and doctor on-call</li></ul>'],
                    ['type' => 'button_design', 'text' => 'View Audit Reports', 'url' => '/downloads', 'icon' => 'fa-solid fa-file-shield', 'bg_color' => '#dc2626', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],
            // 43. Innovation Lab — 3 Row
            [
                'title' => 'Innovation Lab',
                'slug' => 'innovation-lab',
                'status' => 'published',
                'selected_layout' => '3row',
                'meta_description' => 'TexEurop textile research and development lab — innovation in Bangladeshi RMG',
                'content_layout' => [
                    ['type' => 'box', 'content' => '<h2>Textile Innovation Lab — R&D Centre</h2>', 'bg_color' => '#581c87', 'text_color' => '#ffffff', 'padding' => '30'],
                    ['type' => 'content_block', 'title' => 'Research & Development', 'content' => '<p>Our R&D team explores cutting-edge textile technologies including smart wearable fabrics, bio-based sustainable materials, AI-powered computer vision quality control, and waterless dyeing processes.</p>'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-microchip', 'title' => 'Smart Textiles', 'content' => 'Embedded conductive yarns, wearable sensors, and IoT-enabled fabric development', 'icon_color' => '#8b5cf6', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-brain', 'title' => 'AI Computer Vision QC', 'content' => 'Deep learning defect detection system identifying faults at 60 m/min', 'icon_color' => '#ec4899', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-leaf', 'title' => 'Sustainable Materials', 'content' => 'Algae-based natural dyes, recycled polyester from PET bottles, and hemp-cotton blends', 'icon_color' => '#22c55e', 'icon_size' => '48'],
                    ['type' => 'slider', 'images' => [['url' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?q=80&w=800&auto=format&fit=crop', 'caption' => 'Smart Fabric Testing'], ['url' => 'https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?q=80&w=800&auto=format&fit=crop', 'caption' => 'Colour Lab Equipment'], ['url' => 'https://images.unsplash.com/photo-1576086213369-97a306d36557?q=80&w=800&auto=format&fit=crop', 'caption' => 'Material Testing Lab']], 'autoplay' => '4000'],
                    ['type' => 'button_design', 'text' => 'Collaborate With Our R&D Team', 'url' => '/contact', 'icon' => 'fa-solid fa-flask', 'bg_color' => '#581c87', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],
            // 44. Location & Directions — 2 Col
            [
                'title' => 'Find Us',
                'slug' => 'find-us',
                'status' => 'published',
                'selected_layout' => '2col',
                'meta_description' => 'TexEurop factory location — Adamjee EPZ, Narayanganj, Bangladesh',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Our Factory Location', 'content' => '<p><strong>Factory Address:</strong><br>TexEurop Garments Ltd.<br>Plot 22-25, Adamjee Export Processing Zone<br>Siddhirganj, Narayanganj-1431, Dhaka, Bangladesh</p><p><strong>Coordinates:</strong> 23.7345° N, 90.5177° E</p><p><strong>Visiting Hours:</strong> Sunday-Thursday, 9:00 AM - 5:00 PM (by appointment only)</p><p><strong>Nearest Airport:</strong> Hazrat Shahjalal International Airport (DAC) — 35 km</p><p><strong>Nearest Port:</strong> Chittagong Sea Port — 200 km (trucking 4-5 hours)</p>'],
                    ['type' => 'map_embed', 'address' => 'Adamjee Export Processing Zone, Narayanganj, Bangladesh', 'zoom' => '15', 'height' => '400'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-plane', 'title' => 'From Dhaka Airport', 'content' => 'Approximately 45 minutes from Hazrat Shahjalal International Airport via Dhaka-Narayanganj Link Road', 'icon_color' => '#3b82f6', 'icon_size' => '40'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-road', 'title' => 'From Dhaka City Centre', 'content' => 'Approximately 1 hour from Motijheel commercial area via Dhaka-Chittagong Highway', 'icon_color' => '#f59e0b', 'icon_size' => '40'],
                    ['type' => 'button_design', 'text' => 'Schedule a Factory Visit', 'url' => '/contact', 'icon' => 'fa-solid fa-calendar-check', 'bg_color' => '#107eb6', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],
            // 45. Terms & Conditions — 1 Col
            [
                'title' => 'Terms & Conditions',
                'slug' => 'terms-conditions',
                'status' => 'published',
                'selected_layout' => '1col',
                'meta_description' => 'TexEurop terms and conditions of business — garment manufacturing and export',
                'content_layout' => [
                    ['type' => 'box', 'content' => '<h2>Terms & Conditions of Business</h2><p>Last updated: January 2026</p>', 'bg_color' => '#1e293b', 'text_color' => '#ffffff', 'padding' => '30'],
                    ['type' => 'content_block', 'title' => '1. General', 'content' => '<p>These terms govern all business relationships between TexEurop Garments Ltd. ("Seller", registered in Bangladesh) and its customers ("Buyer"). Placing a purchase order constitutes full acceptance of these terms.</p>'],
                    ['type' => 'content_block', 'title' => '2. Orders, Pricing & Quotations', 'content' => '<p>All orders are subject to written confirmation. Prices are quoted in USD FOB Chittagong and valid for 30 days from quotation date unless otherwise stated. Price adjustments may apply for significant raw material cost fluctuations exceeding 10%.</p>'],
                    ['type' => 'content_block', 'title' => '3. Payment Terms', 'content' => '<p>Standard terms: 30% advance payment, 70% against scanned B/L copy. Irrevocable confirmed L/C at sight accepted for orders above $50,000. All bank charges outside Bangladesh are Buyer\'s responsibility.</p>'],
                    ['type' => 'content_block', 'title' => '4. Delivery & Lead Time', 'content' => '<p>Lead time begins from order confirmation and fabric/trim approval. Force majeure events, buyer-requested design changes, or delayed approvals extend lead time proportionally.</p>'],
                    ['type' => 'content_block', 'title' => '5. Quality & Claims', 'content' => '<p>Quality claims must be submitted within 14 days of goods receipt with photographic/video evidence. Seller\'s liability is limited to replacement or credit for defective goods, not exceeding the invoice value of the affected lot.</p>'],
                    ['type' => 'content_block', 'title' => '6. Confidentiality & Intellectual Property', 'content' => '<p>Buyer designs, patterns, and technical specifications remain confidential. Seller agrees not to reproduce or share designs with third parties without the Buyer\'s written consent for a period of 3 years.</p>'],
                ],
            ],
            // 46. Privacy Policy — 1 Col
            [
                'title' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'status' => 'published',
                'selected_layout' => '1col',
                'meta_description' => 'TexEurop data privacy and protection policy — GDPR compliant',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Privacy Policy', 'subtitle' => 'Your Data, Our Responsibility', 'bg_color' => '#0f172a', 'text_color' => '#ffffff', 'height' => '250'],
                    ['type' => 'content_block', 'title' => 'Information We Collect', 'content' => '<p>We collect business contact information (name, email, phone, company name, job title) for the purpose of processing orders, providing quotations, and delivering customer support. We do not sell or share personal data with third parties for marketing purposes.</p>'],
                    ['type' => 'content_block', 'title' => 'How We Use Your Data', 'content' => '<p>Collected information is used exclusively for: order processing and fulfilment, communication regarding orders and quotations, quality assurance follow-ups, and regulatory compliance with Bangladesh EPB and BGMEA export requirements.</p>'],
                    ['type' => 'content_block', 'title' => 'Data Retention & Security', 'content' => '<p>Business records are retained for 7 years as required by Bangladesh trade and tax regulations. All data is stored on encrypted servers in Bangladesh with access restricted to authorized personnel only.</p>'],
                    ['type' => 'content_block', 'title' => 'Contact Our Data Protection Officer', 'content' => '<p>For privacy-related inquiries, data access requests, or deletion requests, contact our Data Protection Officer at <strong>privacy@texeurop.com</strong>. We respond within 30 days as per Bangladesh data protection guidelines.</p>'],
                    ['type' => 'divider', 'color' => '#e5e7eb', 'thickness' => '1', 'divider_style' => 'solid'],
                    ['type' => 'button_design', 'text' => 'Contact Our DPO', 'url' => '/contact', 'icon' => 'fa-solid fa-envelope', 'bg_color' => '#0f172a', 'text_color' => '#ffffff', 'size' => 'medium', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],
            // 47. Production Capacity — 2 Col 2:1
            [
                'title' => 'Production Capacity',
                'slug' => 'production-capacity',
                'status' => 'published',
                'selected_layout' => '2col-2-1',
                'meta_description' => 'TexEurop manufacturing capacity — 40 million pieces, 350,000 sq ft factory in Narayanganj, Bangladesh',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Our Manufacturing Capacity', 'subtitle' => '40 Million Garments Annually — Made in Bangladesh', 'bg_color' => '#003849', 'text_color' => '#ffffff', 'height' => '280'],
                    ['type' => 'description', 'content' => '<p>Vertically integrated from yarn spinning to finished garment, our 350,000 sq ft facility in Narayanganj EPZ processes every stage of production under one roof, ensuring quality control, efficiency, and competitive pricing.</p>', 'alignment' => 'left', 'font_size' => '16'],
                    ['type' => 'table', 'title' => 'Production Capacity Overview', 'columns' => ['Division', 'Machines / Lines', 'Daily Output'], 'rows' => [['Spinning', '40,000 spindles (Autoconer X6)', '35 tons of yarn'], ['Knitting', '65 circular + 8 flat knitting', '50 tons of fabric'], ['Dyeing & Finishing', '25 jet dyeing machines', '50 tons of fabric'], ['Cut, Sew & Finish', '16 lines / 500+ machines', '120,000 pcs/day'], ['Garment Washing', '8 washing machines + 3 lasers', '12,000 pcs/day'], ['Packaging', '4 auto-packing lines', '120,000 pcs/day']]],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-clock', 'title' => '24/7 Three-Shift Operations', 'content' => 'Sunday-Thursday production with Friday maintenance and Saturday optional', 'icon_color' => '#f59e0b', 'icon_size' => '40'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-warehouse', 'title' => '350,000 sq ft Facility', 'content' => 'Manufacturing, warehousing, admin offices, and worker amenities', 'icon_color' => '#3b82f6', 'icon_size' => '40'],
                    ['type' => 'button_design', 'text' => 'Request Capacity Availability', 'url' => '/contact', 'icon' => 'fa-solid fa-chart-line', 'bg_color' => '#107eb6', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],
            // 48. Investor Relations — 3 Row
            [
                'title' => 'Investor Relations',
                'slug' => 'investor-relations',
                'status' => 'published',
                'selected_layout' => '3row',
                'meta_description' => 'TexEurop investor relations — financial performance and growth',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Investor Relations', 'subtitle' => 'Transparent Financial Reporting — Growing Bangladeshi RMG Exporter', 'bg_color' => '#0f172a', 'text_color' => '#ffffff', 'height' => '280'],
                    ['type' => 'table', 'title' => 'Financial Highlights (USD)', 'columns' => ['Fiscal Year', 'Revenue', 'EBITDA', 'Export %'], 'rows' => [['FY2022-23', '$42M', '$6.3M', '95%'], ['FY2023-24', '$48M', '$7.2M', '96%'], ['FY2024-25', '$55M', '$8.8M', '97%'], ['FY2025-26 (Projected)', '$63M', '$11M', '97%']]],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-chart-line', 'title' => '15% CAGR', 'content' => 'Compound annual growth rate over the last 5 fiscal years', 'icon_color' => '#22c55e', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-coins', 'title' => '$55M Revenue (FY25)', 'content' => 'Annual revenue with 14.6% year-on-year growth', 'icon_color' => '#f59e0b', 'icon_size' => '48'],
                    ['type' => 'icon_text', 'icon' => 'fa-solid fa-hand-holding-dollar', 'title' => '16% EBITDA Margin', 'content' => 'Strong profitability through vertical integration and operational efficiency', 'icon_color' => '#3b82f6', 'icon_size' => '48'],
                    ['type' => 'button_design', 'text' => 'Request Financial Reports', 'url' => 'mailto:investors@texeurop.com', 'icon' => 'fa-solid fa-file-invoice-dollar', 'bg_color' => '#0f172a', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],
            // 49. CSR Report — 2 Col
            [
                'title' => 'CSR Report 2025',
                'slug' => 'csr-report-2025',
                'status' => 'published',
                'selected_layout' => '2col',
                'meta_description' => 'TexEurop corporate social responsibility report 2025 — community impact in Bangladesh',
                'content_layout' => [
                    ['type' => 'content_block', 'title' => 'Community Impact Summary 2025', 'content' => '<p>In 2025, TexEurop invested BDT 28 crore ($2.5M) in community development, healthcare, education, and environmental programs benefiting over 10,000 individuals in Narayanganj and surrounding districts.</p>'],
                    ['type' => 'image', 'url' => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?q=80&w=800&auto=format&fit=crop', 'caption' => 'Community Education Program — Siddhirganj, Narayanganj'],
                    ['type' => 'table', 'title' => 'CSR Investment & Impact 2025', 'columns' => ['Program', 'Investment (BDT)', 'Beneficiaries'], 'rows' => [['Free Workers\' Health Clinic', '2 Cr', '5,500 workers + families'], ['Education Scholarships', '50 Lakh', '150 students'], ['Clean Drinking Water Project', '30 Lakh', '3 villages'], ['Vocational Skills Training', '25 Lakh', '250 youth'], ['Cyclone/Flood Disaster Relief', '15 Lakh', '1,200 families']]],
                    ['type' => 'testimonial', 'quote' => 'TexEurop\'s free health clinic and clean water project have transformed our community\'s quality of life.', 'author' => 'Mst. Shahida Begum', 'role' => 'Community Leader, Siddhirganj, Narayanganj', 'avatar' => '', 'bg_color' => '#f0fdf4', 'text_color' => '#333333'],
                    ['type' => 'button_design', 'text' => 'Download CSR Report', 'url' => '/downloads', 'icon' => 'fa-solid fa-file-pdf', 'bg_color' => '#22c55e', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],
            // 50. Trade Show Schedule — Canvas
            [
                'title' => 'Trade Shows 2026',
                'slug' => 'trade-shows-2026',
                'status' => 'published',
                'selected_layout' => 'canvas',
                'meta_description' => 'TexEurop trade show schedule 2026 — meet us at global industry events',
                'content_layout' => [
                    ['type' => 'banner', 'title' => 'Trade Shows 2026', 'subtitle' => 'Meet TexEurop at Global Industry Events', 'bg_color' => '#dc2626', 'text_color' => '#ffffff', 'height' => '300'],
                    ['type' => 'description', 'content' => '<p>Visit our booth at these upcoming international trade shows and exhibitions. Our merchandising and management team will be available for product demonstrations, partnership discussions, and factory tour arrangements in Bangladesh.</p>', 'alignment' => 'center', 'font_size' => '18'],
                    ['type' => 'table', 'title' => '2026 Trade Show Schedule', 'columns' => ['Event', 'Date', 'Location', 'Booth #'], 'rows' => [['Texworld Paris', 'Sep 15-17', 'Paris, France', 'Hall 5 — H45'], ['Dhaka Textile & Garment Expo', 'Oct 8-10', 'ICCB, Dhaka, Bangladesh', 'Main Hall — A12'], ['Magic Show Las Vegas', 'Nov 4-6', 'Las Vegas, USA', 'Sourcing Pavilion — S201'], ['Canton Fair — Phase 3', 'Nov 1-5', 'Guangzhou, China', 'Textile Hall — 3.2']]],
                    ['type' => 'countdown', 'title' => 'Next Show: Texworld Paris 2026', 'end_date' => '2026-09-15', 'bg_color' => '#dc2626', 'text_color' => '#ffffff'],
                    ['type' => 'button_design', 'text' => 'Book a Meeting at Our Booth', 'url' => '/contact', 'icon' => 'fa-solid fa-calendar-check', 'bg_color' => '#dc2626', 'text_color' => '#ffffff', 'size' => 'large', 'style' => 'rounded', 'target' => '_self'],
                ],
            ],
        ];

        foreach ($pages as $pageData) {
            Page::create($pageData);
        }
    }
}
