@extends('layouts/admin')

@section('title', 'Website User & Developer Manual')

@section('content')
<div style="margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
    <div>
        <h2 style="font-weight: 600; color: #ffffff;"><i class="fa-solid fa-book" style="color: var(--primary); margin-right: 10px;"></i> Website Documentation Portal</h2>
        <p style="color: var(--text-muted); font-size: 14px;"> Bilingually detailed guidance manual for Website Content Administrators & System Developers.</p>
    </div>
    
    <!-- Language Toggle Tabs -->
    <div style="display: flex; gap: 8px; background: rgba(255,255,255,0.05); padding: 5px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.08);">
        <button type="button" class="btn btn-sm doc-lang-btn active" data-lang="en" style="padding: 6px 16px; border-radius: 4px; font-weight: 600; border: none; outline: none; cursor: pointer; transition: all 0.3s;" onclick="switchDocLang('en')">
            🇺🇸 English Guide
        </button>
        <button type="button" class="btn btn-sm doc-lang-btn" data-lang="bn" style="padding: 6px 16px; border-radius: 4px; font-weight: 600; border: none; outline: none; cursor: pointer; transition: all 0.3s;" onclick="switchDocLang('bn')">
            🇧🇩 বাংলা গাইড
        </button>
    </div>
</div>

<!-- COMMON NAV LAYOUT -->
<div style="display: grid; grid-template-columns: 280px 1fr; gap: 30px; align-items: start;">
    <!-- Navigation Menu (Works for both EN/BN since IDs are identical) -->
    <aside class="card" style="position: sticky; top: 20px; padding: 15px; background: #152036; border: 1px solid rgba(255,255,255,0.08);">
        <h4 style="color: var(--primary); font-size: 13px; font-weight: 700; text-transform: uppercase; margin-bottom: 15px; border-bottom: 1px solid rgba(255,255,255,0.08); padding-bottom: 8px;">Documentation Sections</h4>
        <div style="display: flex; flex-direction: column; gap: 6px;" id="doc-nav-wrapper">
            <a href="#sec-system" class="doc-nav-link active" onclick="scrollToSec('sec-system')">1. System Section</a>
            <a href="#sec-content" class="doc-nav-link" onclick="scrollToSec('sec-content')">2. Content Section</a>
            <a href="#sec-appearance" class="doc-nav-link" onclick="scrollToSec('sec-appearance')">3. Appearance Section</a>
            <a href="#sec-media" class="doc-nav-link" onclick="scrollToSec('sec-media')">4. Media Section</a>
            <a href="#sec-products" class="doc-nav-link" onclick="scrollToSec('sec-products')">5. Product Catalog</a>
            <a href="#sec-communications" class="doc-nav-link" onclick="scrollToSec('sec-communications')">6. Communications</a>
            <a href="#sec-careers" class="doc-nav-link" onclick="scrollToSec('sec-careers')">7. Careers Section</a>
            <a href="#sec-design" class="doc-nav-link" onclick="scrollToSec('sec-design')">8. Design & Layout</a>
            <a href="#sec-integrations" class="doc-nav-link" onclick="scrollToSec('sec-integrations')">9. Integrations Section</a>
            <a href="#sec-developer" class="doc-nav-link" onclick="scrollToSec('sec-developer')">10. Developer & Security</a>
        </div>
    </aside>

    <!-- Content Containers -->
    <div style="display: flex; flex-direction: column; gap: 30px;">
        
        <!-- ==============================================
             ENGLISH GUIDE
             ============================================== -->
        <div id="doc-en-container" class="doc-lang-container">
            <!-- System -->
            <section id="en-sec-system" class="card doc-card-section">
                <div class="card-header"><span class="card-title"><i class="fa-solid fa-gears"></i> 1. System Menu Guides</span></div>
                <div class="card-body">
                    <div class="menu-item-doc">
                        <h5>Dashboard Overview</h5>
                        <p>Provides a portal-wide statistics panel displaying total posts, unread submissions, received CVs, subscribers, active notices, and Ban logs. Also contains a real-time AJAX Global Search bar in the header.</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>User Management</h5>
                        <p>Allows system super-admins to create administrative backend users, update profiles, change account emails/passwords, and delete admin panel access.</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>Roles & RBAC</h5>
                        <p>Configure permission groups (Roles like Administrator, Editor, Careers Manager). Assign specific checkboxes (read, create, edit, delete) to different models.</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>Form Builder</h5>
                        <p>Design dynamic custom metadata variables (e.g., text, dates, numbers, checkboxes) to attach onto other CRUD modules (e.g. Sliders, Posts).</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>Ban Manager</h5>
                        <p>Locks and blocks malicious request addresses, IPs, or accounts from accessing the portal, logging access records in the ban database table.</p>
                    </div>
                </div>
            </section>

            <!-- Content -->
            <section id="en-sec-content" class="card doc-card-section">
                <div class="card-header"><span class="card-title"><i class="fa-solid fa-file-signature"></i> 2. Content Menu Guides</span></div>
                <div class="card-body">
                    <div class="menu-item-doc">
                        <h5>Posts</h5>
                        <p>Blog and article editor supporting rich-text summaries, cover image file uploads, and status parameters (Draft / Published). Includes multi-language tabs to save translations.</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>Page Builder</h5>
                        <p>Enables drag-and-drop structural design of static landing pages using 1 Column, 2 Columns, or Sidebar layouts. Includes title translations and SEO metadata fields.</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>Menu Builder</h5>
                        <p>Organize frontend navigation structures. Create multi-level dropdown relationships for top-header menu links, which are auto-translated dynamically.</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>Notices</h5>
                        <p>Create board alerts and text notices. Displays scrolling information and urgent news alert tickers on the site layout header.</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>Translation Manager</h5>
                        <p>Scan layouts for text templates, translate keys dynamically, or copy default English values to translation dictionaries (`de.json`, `ru.json`, `fr.json`, `it.json`).</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>Content Blocks</h5>
                        <p>Manage raw text snippets (such as homepage statistic numbers, LEED labels, Solar labels). Loaded via key helper `cbGroup('home_stats')` or `contentBlock('key')` on the front-end layout.</p>
                    </div>
                </div>
            </section>

            <!-- Appearance -->
            <section id="en-sec-appearance" class="card doc-card-section">
                <div class="card-header"><span class="card-title"><i class="fa-solid fa-palette"></i> 3. Appearance Menu Guides</span></div>
                <div class="card-body">
                    <div class="menu-item-doc">
                        <h5>Website Setup</h5>
                        <p>Upload primary corporate logos, footer logos, and tab favicons. Configure contact telephone, company motto, map embeds, and branding accent color codes.</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>Sliders Carousel</h5>
                        <p>Configure homepage hero slider. Upload high-res images and customize title, subtitle/badge text, main slide description, and target links with language translation tabs.</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>Header Banner</h5>
                        <p>Toggle and configure secondary notice top header bars containing simple texts, links, and buttons.</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>Footer Layout</h5>
                        <p>Manage the copyright text and layout block content rendered in the footer.</p>
                    </div>
                </div>
            </section>

            <!-- Media -->
            <section id="en-sec-media" class="card doc-card-section">
                <div class="card-header"><span class="card-title"><i class="fa-solid fa-photo-film"></i> 4. Media Menu Guides</span></div>
                <div class="card-body">
                    <div class="menu-item-doc">
                        <h5>Image Albums</h5>
                        <p>Define gallery directories (e.g. "Factory Premises", "Events") to organize client-facing images.</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>Single Images</h5>
                        <p>Upload individual pictures under defined albums with captions and sort numbers.</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>Video Gallery</h5>
                        <p>Bind YouTube URLs or host MP4 paths showing compliance, factory walk-throughs, or corporate videos.</p>
                    </div>
                </div>
            </section>

            <!-- Products -->
            <section id="en-sec-products" class="card doc-card-section">
                <div class="card-header"><span class="card-title"><i class="fa-solid fa-tags"></i> 5. Product Catalog Guides</span></div>
                <div class="card-body">
                    <div class="menu-item-doc">
                        <h5>Categories</h5>
                        <p>Define product categories (e.g., "Knitwear", "Activewear", "Denim") to group products on the frontend catalog.</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>Products</h5>
                        <p>Manage apparel catalog items. Add code labels, names, description texts, categories, and cover images.</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>Documents</h5>
                        <p>Upload compliance standards sheets, certificates (ISO, GOTS, WRAP), and corporate brochures as downloadable PDFs.</p>
                    </div>
                </div>
            </section>

            <!-- Communications -->
            <section id="en-sec-communications" class="card doc-card-section">
                <div class="card-header"><span class="card-title"><i class="fa-regular fa-comments"></i> 6. Communications Guides</span></div>
                <div class="card-body">
                    <div class="menu-item-doc">
                        <h5>Clients & Partners</h5>
                        <p>Upload buyer logos (e.g., global fashion brands) to display in the homepage scroll widget.</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>Awards & Certifications</h5>
                        <p>Upload certification badge files (LEED Green, ISO 9001) displayed in verification panels.</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>Contact Details</h5>
                        <p>Configure address structures, map coordinates, and contact details for the '/contact' page.</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>Subscribers</h5>
                        <p>View and manage emails submitted to the footer newsletter sign-up form.</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>Submissions</h5>
                        <p>Read inquiry messages and contact requests submitted through the frontend contact forms.</p>
                    </div>
                </div>
            </section>

            <!-- Careers -->
            <section id="en-sec-careers" class="card doc-card-section">
                <div class="card-header"><span class="card-title"><i class="fa-solid fa-user-doctor"></i> 7. Careers Menu Guides</span></div>
                <div class="card-body">
                    <div class="menu-item-doc">
                        <h5>Job Circulars</h5>
                        <p>Create vacancies and recruitment postings with job titles, departments, deadlines, content requirements, and status.</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>Resumes / CVs</h5>
                        <p>Download candidate application PDF files, details, cover letters, and review applicant status (Pending, Hired, Rejected).</p>
                    </div>
                </div>
            </section>

            <!-- Design -->
            <section id="en-sec-design" class="card doc-card-section">
                <div class="card-header"><span class="card-title"><i class="fa-solid fa-compass"></i> 8. Design & Layout Guides</span></div>
                <div class="card-body">
                    <div class="menu-item-doc">
                        <h5>Section Manager</h5>
                        <p>Toggle display and reorder main homepage layout sections (About, Products, Stats, Notices, Clients, Certifications) dynamically.</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>Theme Customizer</h5>
                        <p>Adjust template layouts, select corporate styles, or toggle navigation display parameters.</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>Image Optimization</h5>
                        <p>Optimizes media files to webp format, resizing assets to reduce page weight and load times.</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>Developer Dashboard</h5>
                        <p>Manage application logs, clean up directories, view environment settings, and handle route tables.</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>Layout Templates</h5>
                        <p>Load predefined wireframes and boilerplate layouts to apply onto newly constructed landing pages.</p>
                    </div>
                </div>
            </section>

            <!-- Integrations -->
            <section id="en-sec-integrations" class="card doc-card-section">
                <div class="card-header"><span class="card-title"><i class="fa-solid fa-calendar-check"></i> 9. Integrations Guides</span></div>
                <div class="card-body">
                    <div class="menu-item-doc">
                        <h5>Social Planner</h5>
                        <p>Schedule campaign content and social posts for Facebook, LinkedIn, or X (Twitter) directly from the admin panel calendar widget.</p>
                    </div>
                </div>
            </section>

            <!-- Developer & Security -->
            <section id="en-sec-developer" class="card doc-card-section">
                <div class="card-header"><span class="card-title"><i class="fa-solid fa-code"></i> 10. Developer Architecture & Security Policies</span></div>
                <div class="card-body">
                    <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 15px;">Detailed specifications for backend modifications and security layers:</p>
                    <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); padding: 15px; border-radius: 6px; margin-bottom: 15px;">
                        <h5 style="color: var(--primary); font-size: 13px; font-weight: 600;"><i class="fa-solid fa-arrows-spin"></i> Trait Interception (`Translatable.php`)</h5>
                        <p style="font-size: 12px; color: var(--text-muted); margin-top: 5px;">Overrides `getAttribute($key)`. Non-admin HTTP requests redirect the lookup key to search the current locale JSON (e.g. `de.json`). Missing values fallback to default English records.</p>
                    </div>
                    <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); padding: 15px; border-radius: 6px;">
                        <h5 style="color: var(--primary); font-size: 13px; font-weight: 600;"><i class="fa-solid fa-shield-halved"></i> Security Middleware & Honeypot</h5>
                        <p style="font-size: 12px; color: var(--text-muted); margin-top: 5px;">Includes automatic permission mapping (`view-sliders` -> `slider.read`), HoneyPot fields against web crawlers, account IP ban restrictions, and CSP header guards against XSS injection.</p>
                    </div>
                </div>
            </section>
        </div>


        <!-- ==============================================
             BENGALI GUIDE
             ============================================== -->
        <div id="doc-bn-container" class="doc-lang-container" style="display: none; font-family: sans-serif;">
            <!-- System (BN) -->
            <section id="bn-sec-system" class="card doc-card-section">
                <div class="card-header"><span class="card-title"><i class="fa-solid fa-gears"></i> ১. সিস্টেম মেনু গাইড</span></div>
                <div class="card-body">
                    <div class="menu-item-doc">
                        <h5>ড্যাশবোর্ড (Dashboard)</h5>
                        <p>পুরো ওয়েবসাইটের পরিসংখ্যান প্যানেল। এখানে পোস্ট সংখ্যা, অপঠিত মেসেজ, জমা হওয়া সিডিডি, সাবস্ক্রাইবার, একটিভ নোটিশ এবং ব্যান লগ দেখা যায়। হেডারে রয়েছে গ্লোবাল AJAX সার্চ বার।</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>ইউজার ম্যানেজমেন্ট (User Management)</h5>
                        <p>সিস্টেমের সুপার-অ্যাডমিনরা এখান থেকে অ্যাডমিন ব্যবহারকারী তৈরি করতে পারেন, পাসওয়ার্ড/ইমেইল পরিবর্তন করতে পারেন এবং অ্যাকাউন্ট মুছে দিতে পারেন।</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>রোল ও আরব্যাক (Roles & RBAC)</h5>
                        <p>কমিউনিটি ইউজারদের অ্যাক্সেস রোল (অ্যাডমিনিস্ট্রেটর, এডিটর, ক্যারিয়ার ম্যানেজার) নির্ধারণ করুন এবং তাদের পারমিশন সিলেক্ট করুন।</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>ফরম বিল্ডার (Form Builder)</h5>
                        <p>বিভিন্ন কন্টেন্ট মডিউলের জন্য ডাইনামিক কাস্টম মেটাডাটা ফিল্ড (যেমন: নতুন ফাইল আপলোড, ইনপুট বক্স, চেকবক্স) ডিজাইন ও পরিচালনা করুন।</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>ব্যান ম্যানেজার (Ban Manager)</h5>
                        <p>ক্ষতিকারক আইপি বা সাসপেক্ট অ্যাকাউন্টগুলোকে ড্যাশবোর্ডে প্রবেশ করা থেকে লক ও ব্লক করুন।</p>
                    </div>
                </div>
            </section>

            <!-- Content (BN) -->
            <section id="bn-sec-content" class="card doc-card-section">
                <div class="card-header"><span class="card-title"><i class="fa-solid fa-file-signature"></i> ২. কন্টেন্ট মেনু গাইড</span></div>
                <div class="card-body">
                    <div class="menu-item-doc">
                        <h5>পোস্টস (Posts)</h5>
                        <p>ব্লগ এবং নিউজ আর্টিকেল এডিটর। কভার ইমেজ আপলোড, মূল কনটেন্ট রাইটিং এবং মাল্টি-ল্যাঙ্গুয়েজ ট্যাবে স্লাইডিং ভাষা অনুবাদ সাপোর্ট করে।</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>পেজ বিল্ডার (Page Builder)</h5>
                        <p>ড্র্যাগ-অ্যান্ড-ড্রপের মাধ্যমে হোম বা ল্যান্ডিং পেজ লেআউট তৈরি করুন। প্রতিটি পেজের জন্য SEO মেটাডাটা ও থিম লেআউট সেট করতে পারবেন।</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>মেনু বিল্ডার (Menu Builder)</h5>
                        <p>ওয়েবসাইটের উপরের মূল মেনু ও সাব-মেনুগুলো লিংক এবং ড্রপডাউন আকারে ড্র্যাগ করে সাজাতে পারবেন।</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>নোটিশ (Notices)</h5>
                        <p>জরুরি ঘোষণা ও নোটিশ বোর্ড তৈরি করুন। এটি সাইটের হেডার লাইনে টিঙ্কার অ্যানিমেশন আকারে স্ক্রোল করবে।</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>অনুবাদ ম্যানেজার (Translation Manager)</h5>
                        <p>ওয়েবসাইট ব্লেড ফাইলের লেখা অটো-স্ক্যান করুন এবং ভাষা ডিকশনারিতে (`de.json`, `ru.json`) নতুন অনুবাদ সেভ করুন।</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>কন্টেন্ট ব্লগ (Content Blocks)</h5>
                        <p>হোমপেজের মূল স্ট্যাটিস্টিক সংখ্যা বা বিশেষ কার্ড কন্টেন্ট সেট করুন। এটি `cbGroup('home_stats')` এর মাধ্যমে ফ্রন্টএন্ডে রেন্ডার হয়।</p>
                    </div>
                </div>
            </section>

            <!-- Appearance (BN) -->
            <section id="bn-sec-appearance" class="card doc-card-section">
                <div class="card-header"><span class="card-title"><i class="fa-solid fa-palette"></i> ৩. অ্যাপিয়ারেন্স মেনু গাইড</span></div>
                <div class="card-body">
                    <div class="menu-item-doc">
                        <h5>ওয়েবসাইট সেটআপ (Website Setup)</h5>
                        <p>লোগো, ফ্যভিকন আইকন আপলোড করুন। সাইটের মোবাইল নম্বর, মেইল, গুগুল ম্যাপ কোড এবং থিম কালার কাস্টমাইজেশন করুন।</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>স্লাইডার ক্যারোজেল (Sliders Carousel)</h5>
                        <p>হোমপেজ হিরো স্লাইডার তৈরি করুন। স্লাইডের ছবি, টাইটেল, সাবটাইটেল (ব্যাজ), স্লাইডারের মূল বর্ণনা ও বাটন টেক্সট সেট করুন।</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>হেডার ব্যানার (Header Banner)</h5>
                        <p>ওয়েবসাইটের একদম উপরে একটি নোটিফিকেশন ব্যানার চালু বা বন্ধ করার সেটিংস ও বাটন লিংক কাস্টমাইজ করুন।</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>ফুটার লেআউট (Footer Layout)</h5>
                        <p>ফুটারের কপিরাইট টেক্সট এবং ফুটার ব্লকের কন্টেন্টগুলো ডাইনামিকালি মডিফাই করুন।</p>
                    </div>
                </div>
            </section>

            <!-- Media (BN) -->
            <section id="bn-sec-media" class="card doc-card-section">
                <div class="card-header"><span class="card-title"><i class="fa-solid fa-photo-film"></i> ৪. মিডিয়া মেনু গাইড</span></div>
                <div class="card-body">
                    <div class="menu-item-doc">
                        <h5>ইমেজ অ্যালবাম (Image Albums)</h5>
                        <p>গ্যালারির জন্য ক্যাটাগরি ফোল্ডার বা অ্যালবাম তৈরি করুন (যেমন: "ফ্যাক্টরি ভিজিট", "অফিস প্রোগ্রামস")।</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>সিঙ্গেল ইমেজ (Single Images)</h5>
                        <p>তৈরিকৃত অ্যালবামের আন্ডারে নতুন ছবি, ক্যাপশন এবং সিরিয়াল নম্বর দিয়ে আপলোড করুন।</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>ভিডিও গ্যালারি (Video Gallery)</h5>
                        <p>হোমপেজে প্রদর্শনের জন্য ইউটিউব ভিডিও লিংক অথবা লোকাল MP4 ফাইল পাথ যুক্ত করুন।</p>
                    </div>
                </div>
            </section>

            <!-- Products (BN) -->
            <section id="bn-sec-products" class="card doc-card-section">
                <div class="card-header"><span class="card-title"><i class="fa-solid fa-tags"></i> ৫. প্রোডাক্ট ক্যাটালগ গাইড</span></div>
                <div class="card-body">
                    <div class="menu-item-doc">
                        <h5>ক্যাটাগরি (Categories)</h5>
                        <p>প্রোডাক্টের প্রকারভেদ নির্ধারণ করুন (যেমন: "নিটওয়্যার", "ডেনিম", "অ্যাক্টিভওয়্যার") যা দিয়ে ফ্রন্টএন্ড ক্যাটালগ ফিল্টার করা যায়।</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>প্রোডাক্টস (Products)</h5>
                        <p>তৈরিকৃত ক্যাটালগে নতুন গার্মেন্ট প্রোডাক্ট যুক্ত করুন। প্রোডাক্ট কোড, কভার ছবি এবং বিবরণ সেট করুন।</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>ডকুমেন্টস (Documents)</h5>
                        <p>গার্মেন্টস কমপ্লায়েন্স সার্টিফিকেট (WRAP, GOTS, ISO) এবং ব্রোশিওর ডাউনলোডযোগ্য PDF ফাইল হিসেবে আপলোড করুন।</p>
                    </div>
                </div>
            </section>

            <!-- Communications (BN) -->
            <section id="bn-sec-communications" class="card doc-card-section">
                <div class="card-header"><span class="card-title"><i class="fa-regular fa-comments"></i> ৬. কমিউনিকেশন গাইড</span></div>
                <div class="card-body">
                    <div class="menu-item-doc">
                        <h5>ক্লায়েন্ট ও পার্টনার্স (Clients & Partners)</h5>
                        <p>গ্লোবাল বায়ারদের লোগো আপলোড করুন যা হোমপেজের নিচে অ্যানিমেশন আকারে স্ক্রোল করে।</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>পুরস্কার ও সার্টিফিকেট (Awards & Certifications)</h5>
                        <p>কোম্পানির প্রাপ্ত আন্তর্জাতিক মেডেল ও LEED সার্টিফিকেশন লোগোগুলো যুক্ত করুন।</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>যোগাযোগের বিবরণ (Contact Details)</h5>
                        <p>যোগাযোগ পেজের ঠিকানা, মানচিত্রের পজিশন এবং হেড অফিস ডেটা মডিফাই করুন।</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>সাবস্ক্রাইবারস (Subscribers)</h5>
                        <p>ওয়েবসাইটের ফুটার থেকে যারা নিউজলেটার সাবস্ক্রাইব করেছেন তাদের ইমেইল লিস্ট ম্যানেজ করুন।</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>সাবমিশনস (Submissions)</h5>
                        <p>ওয়েবসাইটের কন্টাক্ট ফরম পূরণ করে ভিজিটররা যে মেসেজগুলো পাঠিয়েছেন তা এখান থেকে পড়ুন ও উত্তর দিন।</p>
                    </div>
                </div>
            </section>

            <!-- Careers (BN) -->
            <section id="bn-sec-careers" class="card doc-card-section">
                <div class="card-header"><span class="card-title"><i class="fa-solid fa-user-doctor"></i> ৭. ক্যারিয়ার মেনু গাইড</span></div>
                <div class="card-body">
                    <div class="menu-item-doc">
                        <h5>জব সার্কুলার (Job Circulars)</h5>
                        <p>নতুন চাকরির বিজ্ঞপ্তি বা সার্কুলার তৈরি করুন। শিক্ষাগত যোগ্যতা, অভিজ্ঞতা এবং আবেদনের ডেডলাইন সেট করুন।</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>সিভি / রিজিউম (Resumes / CVs)</h5>
                        <p>চাকরিপ্রার্থীদের পাঠানো আবেদনপত্র, কভার লেটার এবং আপলোড করা পিডিএফ রিজিউম ফাইলগুলো ডাউনলোড ও রিভিউ করুন।</p>
                    </div>
                </div>
            </section>

            <!-- Design (BN) -->
            <section id="bn-sec-design" class="card doc-card-section">
                <div class="card-header"><span class="card-title"><i class="fa-solid fa-compass"></i> ৮. ডিজাইন ও লেআউট গাইড</span></div>
                <div class="card-body">
                    <div class="menu-item-doc">
                        <h5>সেকশন ম্যানেজার (Section Manager)</h5>
                        <p>হোমপেজের বিভিন্ন সেকশন (যেমন: স্লাইডার, প্রোডাক্ট, নোটিশ, পার্টনার্স) অন বা অফ করুন এবং সেগুলোর সিরিয়াল রি-অর্ডার করুন।</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>থিম কাস্টমাইজার (Theme Customizer)</h5>
                        <p>ওয়েবসাইটের থিম অপশন, নেভিগেশন সেটিংস এবং বডি উইডথ কাস্টমাইজ করুন।</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>ইমেজ অপ্টিমাইজেশন (Image Optimization)</h5>
                        <p>আপলোড করা ছবিগুলোকে স্বয়ংক্রিয়ভাবে সংকুচিত ও webp ফরম্যাটে কনভার্ট করে সাইট স্পিড বাড়ান।</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>ডেভেলপার ড্যাশবোর্ড (Developer Dashboard)</h5>
                        <p>সিস্টেমের রাউট কনফিগারেশন, এরর লগ, এনভায়রনমেন্ট স্ট্যাটাস ও সিস্টেম ডাটা মনিটর করুন।</p>
                    </div>
                    <div class="menu-item-doc">
                        <h5>লেআউট টেমপ্লেটস (Layout Templates)</h5>
                        <p>নতুন পেজ বিল্ড করার জন্য আগে থেকে তৈরি বয়লারপ্লেট বা ডেমো লেআউট লোড ও ব্যবহার করুন।</p>
                    </div>
                </div>
            </section>

            <!-- Integrations (BN) -->
            <section id="bn-sec-integrations" class="card doc-card-section">
                <div class="card-header"><span class="card-title"><i class="fa-solid fa-calendar-check"></i> ৯. ইন্টিগ্রেশন মেনু গাইড</span></div>
                <div class="card-body">
                    <div class="menu-item-doc">
                        <h5>সোশ্যাল প্ল্যানার (Social Planner)</h5>
                        <p>ফেসবুক, টুইটার বা লিঙ্কডইনের জন্য পোস্ট ক্যাম্পেইন তৈরি ও ক্যালেন্ডারে শিডিউল করে রাখুন।</p>
                    </div>
                </div>
            </section>

            <!-- Developer & Security (BN) -->
            <section id="bn-sec-developer" class="card doc-card-section">
                <div class="card-header"><span class="card-title"><i class="fa-solid fa-code"></i> ১০. ডেভেলপার আর্কিটেকচার ও সিকিউরিটি পলিসি</span></div>
                <div class="card-body">
                    <p style="font-size: 13px; color: var(--text-muted); margin-bottom: 15px;">নিরাপত্তা ও ডেভেলপার ডক্স সম্পর্কিত সারসংক্ষেপ:</p>
                    <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); padding: 15px; border-radius: 6px; margin-bottom: 15px;">
                        <h5 style="color: var(--primary); font-size: 13px; font-weight: 600;"><i class="fa-solid fa-arrows-spin"></i> ট্রেইট রিডাইরেকশন (`Translatable.php`)</h5>
                        <p style="font-size: 12px; color: var(--text-muted); margin-top: 5px;">মডেলের এট্রিবিউট রিড ওভাররাইড করে স্বয়ংক্রিয়ভাবে ডেটাবেজ আইডির উপর ভিত্তি করে অনুবাদ ফাইল (যেমন: `ru.json`) থেকে ডাইনামিক টেক্সট লোড করে।</p>
                    </div>
                    <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); padding: 15px; border-radius: 6px;">
                        <h5 style="color: var(--primary); font-size: 13px; font-weight: 600;"><i class="fa-solid fa-shield-halved"></i> মিডলওয়্যার সিকিউরিটি ও স্প্যাম ফিল্টার</h5>
                        <p style="font-size: 12px; color: var(--text-muted); margin-top: 5px;">অটোম্যাটিক পারমিশন কনভার্সন ম্যাপিং, কন্টাক্ট ফর্ম হানিপট (HoneyPot) ক্যাপচা ফিজিবিলিটি এবং সিএসপি হেডার রেস্ট্রিকশন পলিসি সফলভাবে চালু রয়েছে।</p>
                    </div>
                </div>
            </section>
        </div>

    </div>
</div>

<style>
/* Documentation Nav Link Styles */
.doc-nav-link {
    display: flex;
    align-items: center;
    padding: 10px 12px;
    border-radius: 6px;
    color: rgba(255,255,255,0.7);
    font-size: 13px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s ease;
}
.doc-nav-link:hover {
    background: rgba(255,255,255,0.04);
    color: #fff;
}
.doc-nav-link.active {
    background: var(--primary);
    color: #fff;
    font-weight: 600;
}

/* Tab button colors */
.doc-lang-btn {
    background: transparent;
    color: rgba(255,255,255,0.6);
}
.doc-lang-btn:hover {
    color: #fff;
}
.doc-lang-btn.active {
    background: var(--primary);
    color: #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.3);
}

.doc-card-section {
    border: 1px solid rgba(255,255,255,0.08);
    background: #152036;
    margin-bottom: 25px;
}
.doc-card-section .card-header {
    background: rgba(255,255,255,0.02);
    border-bottom: 1px solid rgba(255,255,255,0.06);
    padding: 15px 20px;
}
.doc-card-section .card-title {
    font-size: 14px;
    font-weight: 600;
    color: #fff;
}

/* Individual menu guides styles */
.menu-item-doc {
    background: rgba(255,255,255,0.02);
    border: 1px solid rgba(255,255,255,0.05);
    border-radius: 6px;
    padding: 15px;
    margin-bottom: 15px;
}
.menu-item-doc h5 {
    color: var(--primary);
    font-size: 13.5px;
    font-weight: 600;
    margin-bottom: 6px;
}
.menu-item-doc p {
    font-size: 12.5px;
    color: rgba(255,255,255,0.75);
    line-height: 1.5;
    margin: 0;
}
</style>

@endsection

@section('scripts')
<script>
function switchDocLang(lang) {
    // Toggle active tab state
    document.querySelectorAll('.doc-lang-btn').forEach(btn => {
        if (btn.dataset.lang === lang) {
            btn.classList.add('active');
        } else {
            btn.classList.remove('active');
        }
    });

    // Toggle container views
    if (lang === 'en') {
        document.getElementById('doc-en-container').style.display = 'block';
        document.getElementById('doc-bn-container').style.display = 'none';
    } else {
        document.getElementById('doc-en-container').style.display = 'none';
        document.getElementById('doc-bn-container').style.display = 'block';
    }
    
    // Sync current active link highlighters
    const activeLink = document.querySelector('#doc-nav-wrapper .doc-nav-link.active');
    if (activeLink) {
        const targetSecId = activeLink.getAttribute('href').replace('#', '');
        scrollToSec(targetSecId);
    }
}

function scrollToSec(secId) {
    // Get language
    const currentLangBtn = document.querySelector('.doc-lang-btn.active');
    const lang = currentLangBtn ? currentLangBtn.dataset.lang : 'en';

    // Map section IDs to language specific section IDs
    const targetElementId = lang + '-' + secId;
    const targetSec = document.getElementById(targetElementId);
    if (targetSec) {
        window.scrollTo({
            top: targetSec.offsetTop - 20,
            behavior: 'smooth'
        });
    }

    // Highlighting navigation state
    document.querySelectorAll('#doc-nav-wrapper .doc-nav-link').forEach(link => {
        if (link.getAttribute('href') === '#' + secId) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });
}

// Side-navigation scroll spy highlighters
document.addEventListener('DOMContentLoaded', function() {
    window.addEventListener('scroll', function() {
        const currentLangBtn = document.querySelector('.doc-lang-btn.active');
        const lang = currentLangBtn ? currentLangBtn.dataset.lang : 'en';

        // Select section based on active language
        const sections = document.querySelectorAll('#doc-' + lang + '-container .doc-card-section');
        const navLinks = document.querySelectorAll('#doc-nav-wrapper .doc-nav-link');

        let currentId = '';
        sections.forEach(sec => {
            const top = sec.offsetTop - 80;
            if (window.scrollY >= top) {
                currentId = sec.getAttribute('id').replace(lang + '-', '');
            }
        });

        if (currentId) {
            navLinks.forEach(link => {
                if (link.getAttribute('href') === '#' + currentId) {
                    link.classList.add('active');
                } else {
                    link.classList.remove('active');
                }
            });
        }
    });
});
</script>
@endsection
