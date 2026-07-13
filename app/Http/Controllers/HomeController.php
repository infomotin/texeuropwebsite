<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Notice;
use App\Models\Slider;
use App\Models\Menu;
use App\Models\Page;
use App\Models\HeaderBanner;
use App\Models\FooterContent;
use App\Models\ContactConfig;
use App\Models\Subscriber;
use App\Models\ContactSubmission;
use App\Models\JobCircular;
use App\Models\Resume;
use App\Models\ImageGallery;
use App\Models\VideoGallery;
use App\Models\ProductCategory;
use App\Models\Product;
use App\Models\DownloadableDocument;
use App\Models\HomepageSection;
use App\Models\SiteSetting;
use App\Models\ContentBlock;
use App\Models\AwardCertification;
use App\Models\DppPassport;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the site homepage.
     */
    public function index()
    {
        $sliders = Slider::where('status', 'active')->orderBy('order')->get();
        $notices = Notice::where('status', 'active')->latest()->limit(4)->get();
        $posts = Post::where('status', 'published')->latest()->limit(3)->get();
        
        // Exclude banned posts
        $posts = $posts->reject(function ($post) {
            return $post->isBanned();
        });

        $images = ImageGallery::where('status', 'active')->latest()->limit(4)->get();
        $videos = VideoGallery::where('status', 'active')->latest()->limit(4)->get();
        $albums = \App\Models\ImageAlbum::with(['images' => function($q) {
            $q->inRandomOrder()->limit(9);
        }])->where('status', 'active')->orderBy('sort_order')->get();

        // All images random 9 for default view
        $allImages = \App\Models\AlbumImage::whereHas('album', function($q) {
            $q->where('status', 'active');
        })->inRandomOrder()->limit(9)->get();

        $clients = \App\Models\Client::where('status', 'active')->orderBy('sort_order')->get();
        $awards = \App\Models\AwardCertification::where('status', 'active')->orderBy('sort_order')->get();

        // Homepage sections (ordered, only active ones)
        $sections = HomepageSection::orderBy('sort_order')->where('is_active', true)->get();

        // Theme colors
        $themeColors = SiteSetting::getColors();
        $heroHeight = SiteSetting::get('hero_height', '600');

        return view('site.home', compact('sliders', 'notices', 'posts', 'images', 'videos', 'albums', 'allImages', 'clients', 'awards', 'sections', 'themeColors', 'heroHeight'));
    }

    /**
     * Render dynamic pages created with the Page Builder.
     */
    public function showPage($slug)
    {
        $page = Page::where('slug', $slug)->firstOrFail();

        // Check if page is banned or in draft
        if ($page->isBanned()) {
            abort(403, 'This page content has been suspended by administrators.');
        }

        if ($page->status !== 'published') {
            abort(404, 'Page not found.');
        }

        return view('site.page', compact('page'));
    }

    /**
     * Display the sustainability page.
     */
    public function sustainability()
    {
        $pillars = ContentBlock::active()->group('sustainability_pillar')->ordered()->get();
        $certifications = ContentBlock::active()->group('certification')->ordered()->get();
        return view('site.sustainability', compact('pillars', 'certifications'));
    }

    /**
     * Display the product catalog page.
     */
    public function catalog()
    {
        $categories = ProductCategory::where('status', 'active')
            ->orderBy('order')
            ->withCount('products')
            ->get();

        $documents = DownloadableDocument::where('status', 'active')
            ->orderBy('order')
            ->get();

        return view('site.catalog.index', compact('categories', 'documents'));
    }

    /**
     * Display products within a category.
     */
    public function catalogCategory($slug)
    {
        $category = ProductCategory::where('slug', $slug)->where('status', 'active')->firstOrFail();

        $products = Product::where('product_category_id', $category->id)
            ->where('status', 'active')
            ->orderBy('order')
            ->get();

        return view('site.catalog.show', compact('category', 'products'));
    }

    /**
     * Display the industry overview page.
     */
    public function industry()
    {
        $certifications = AwardCertification::where('status', 'active')->orderBy('sort_order')->get();
        $stats = [
            ['value' => '$38.7B', 'label' => __t('industry_page.stat_annual_value', 'Annual Export Value'), 'icon' => 'fa-chart-line'],
            ['value' => '4,500+', 'label' => __t('industry_page.stat_active_factories', 'Active Factories'), 'icon' => 'fa-industry'],
            ['value' => '4M+', 'label' => __t('industry_page.stat_skilled_workers', 'Skilled Workers'), 'icon' => 'fa-users'],
            ['value' => '230+', 'label' => __t('industry_page.stat_leed_factories', 'LEED Green Factories'), 'icon' => 'fa-leaf'],
            ['value' => '2nd', 'label' => __t('industry_page.stat_largest_exporter', 'Largest Apparel Exporter'), 'icon' => 'fa-trophy'],
            ['value' => '160+', 'label' => __t('industry_page.stat_destinations', 'Export Destinations'), 'icon' => 'fa-globe'],
        ];
        return view('site.industry', compact('certifications', 'stats'));
    }

    /**
     * Display the supplier directory page with filtering.
     */
    public function supplierDirectory(Request $request)
    {
        $query = \App\Models\Supplier::where('status', 'active')->orderBy('sort_order');

        // Apply filters
        if ($request->filled('category')) {
            $query->whereJsonContains('product_categories', $request->category);
        }
        if ($request->filled('certification')) {
            $query->whereJsonContains('certifications', $request->certification);
        }
        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        $suppliers = $query->paginate(12)->appends($request->query());

        $distinctCategories = ['Denim', 'Knitwear', 'Woven', 'Activewear', 'Outerwear', 'Accessories', 'Trims', 'Formal Wear'];
        $distinctCertifications = ['WRAP Gold', 'WRAP Platinum', 'BSCI', 'GOTS', 'LEED Platinum', 'LEED Gold', 'OEKO-TEX', 'OEKO-TEX Standard 100', 'RSC Accord', 'ISO 9001', 'GRS (Global Recycled Standard)'];
        $distinctLocations = ['Chittagong', 'Gazipur', 'Savar', 'Narayanganj', 'Dhaka'];

        return view('site.supplier-directory', compact('suppliers', 'distinctCategories', 'distinctCertifications', 'distinctLocations'));
    }

    /**
     * Handle B2B RFQ submission.
     */
    public function submitRfq(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'company_name' => 'required|string|max:255',
            'category' => 'required|string',
            'material_spec' => 'nullable|string|max:255',
            'fabric_weight' => 'nullable|string|max:255',
            'quantity' => 'required|integer|min:1',
            'lead_time' => 'nullable|string|max:255',
            'incoterm' => 'required|string|in:FOB,CIF,EXW',
            'message' => 'required|string|max:5000',
            'tech_pack' => 'nullable|file|mimes:pdf,zip,rar,jpg,jpeg,png|max:10240',
        ]);

        $filePath = null;
        if ($request->hasFile('tech_pack')) {
            $filePath = $request->file('tech_pack')->store('tech_packs', 'public');
        }

        // Store as ContactSubmission to reuse existing admin CRM features
        $subject = "B2B RFQ Request - " . $request->category . " (" . $request->quantity . " pcs)";
        $messageContent = "Company: " . $request->company_name . "\n" .
                          "Category: " . $request->category . "\n" .
                          "Material Spec: " . ($request->material_spec ?? 'N/A') . "\n" .
                          "Fabric Weight: " . ($request->fabric_weight ?? 'N/A') . "\n" .
                          "Quantity: " . $request->quantity . " pcs\n" .
                          "Lead Time: " . ($request->lead_time ?? 'N/A') . "\n" .
                          "Incoterm: " . $request->incoterm . "\n" .
                          "Tech Pack: " . ($filePath ? asset('storage/' . $filePath) : 'None') . "\n\n" .
                          "Buyer Message:\n" . $request->message;

        $submission = \App\Models\ContactSubmission::create([
            'name' => $request->name,
            'email' => $request->email,
            'subject' => $subject,
            'message' => $messageContent,
            'status' => 'unread',
        ]);

        // Send automated confirmation email
        try {
            \Illuminate\Support\Facades\Mail::to($request->email)->send(
                new \App\Mail\ContactAcknowledgmentMail($submission)
            );
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Mail delivery failed for B2B RFQ: ' . $e->getMessage());
        }

        return back()->with('success', 'Your B2B Sourcing RFQ has been successfully submitted to our merchandising team.');
    }

    /**
     * Display the supply chain & process page.
     */
    public function supplyChain()
    {
        $certifications = AwardCertification::where('status', 'active')->orderBy('sort_order')->get();
        return view('site.supply-chain', compact('certifications'));
    }

    /**
     * Display the certifications & compliance page.
     */
    public function certifications()
    {
        $certifications = AwardCertification::where('status', 'active')->orderBy('sort_order')->get();
        $complianceBlocks = ContentBlock::active()->group('certification')->ordered()->get();
        return view('site.certifications', compact('certifications', 'complianceBlocks'));
    }

    /**
     * Display a single award/certification detail page.
     */
    public function certificationDetail($id, $slug = null)
    {
        $certification = \App\Models\AwardCertification::findOrFail($id);

        if ($certification->status !== 'active') {
            abort(404);
        }

        // Redirect to correct slug for SEO
        $expectedSlug = \Illuminate\Support\Str::slug($certification->name);
        if ($slug && $slug !== $expectedSlug) {
            return redirect()->route('site.certifications.detail', [$id, $expectedSlug]);
        }

        $related = \App\Models\AwardCertification::where('status', 'active')
            ->where('id', '!=', $id)
            ->inRandomOrder()
            ->limit(3)
            ->get();

        return view('site.certification-detail', compact('certification', 'related'));
    }

    /**
     * Display a single client/partner detail page.
     */
    public function clientDetail($slug)
    {
        $client = \App\Models\Client::where('slug', $slug)->where('status', 'active')->firstOrFail();

        $otherClients = \App\Models\Client::where('status', 'active')
            ->where('id', '!=', $client->id)
            ->inRandomOrder()
            ->limit(4)
            ->get();

        return view('site.client-detail', compact('client', 'otherClients'));
    }

    /**
     * Display the resources page (news, blog, downloads).
     */
    public function resources()
    {
        $posts = Post::where('status', 'published')
            ->latest()
            ->paginate(9);

        $posts = $posts->reject(function ($post) {
            return $post->isBanned();
        });

        $documents = DownloadableDocument::where('status', 'active')
            ->orderBy('order')
            ->get();

        $notices = Notice::where('status', 'active')
            ->latest()
            ->limit(5)
            ->get();

        return view('site.resources', compact('posts', 'documents', 'notices'));
    }

    /**
     * Display the contact page.
     */
    public function contact()
    {
        $contact = ContactConfig::first();
        $offices = ContentBlock::active()->group('office_location')->ordered()->get();
        return view('site.contact', compact('contact', 'offices'));
    }

    /**
     * Submit contact form inquiries.
     */
    public function submitContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        $submission = ContactSubmission::create([
            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject ?: 'General Inquiry',
            'message' => $request->message,
            'status' => 'unread',
        ]);

        try {
            \Illuminate\Support\Facades\Mail::to($submission->email)->send(new \App\Mail\ContactAcknowledgmentMail($submission));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning("Failed to send contact acknowledgment email to {$submission->email}: " . $e->getMessage());
        }

        return back()->with('success', 'Thank you! Your message has been sent to our representatives.');
    }

    /**
     * Display a public DPP (Digital Product Passport) by UID.
     * This is the page users see when scanning a QR code on a product.
     */
    public function showDpp($uid)
    {
        $passport = DppPassport::with(['buyer', 'product.category', 'product.subcategory', 'materials.supplier', 'certifications'])
            ->where('passport_uid', $uid)
            ->where('status', 'active')
            ->firstOrFail();

        return view('site.dpp.show', compact('passport'));
    }

    /**
     * Show printable QR tag for a DPP.
     */
    public function showDppQrTag($uid)
    {
        $passport = DppPassport::with(['buyer', 'product.category', 'product.subcategory', 'materials.supplier', 'certifications'])
            ->where('passport_uid', $uid)
            ->where('status', 'active')
            ->firstOrFail();

        return view('site.dpp.qr-tag', compact('passport'));
    }

    /**
     * Subscribe to newsletter.
     */
    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:subscribers,email',
        ], [
            'email.unique' => 'This email address is already subscribed to our newsletter.'
        ]);

        $subscriber = Subscriber::create([
            'email' => $request->email,
            'status' => 'subscribed',
        ]);

        try {
            \Illuminate\Support\Facades\Mail::to($subscriber->email)->send(new \App\Mail\WelcomeSubscriberMail($subscriber->email));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning("Failed to send welcome subscriber email to {$subscriber->email}: " . $e->getMessage());
        }

        return back()->with('success', 'Subscription successful! Thank you for subscribing.');
    }

    /**
     * Display active job openings.
     */
    public function careers()
    {
        $jobs = JobCircular::where('status', 'active')
            ->where(function ($q) {
                $q->whereNull('deadline')
                  ->orWhere('deadline', '>=', now()->startOfDay());
            })
            ->latest()
            ->get();

        return view('site.careers.index', compact('jobs'));
    }

    /**
     * Display job circular details.
     */
    public function careerDetail($id)
    {
        $job = JobCircular::findOrFail($id);

        if ($job->status !== 'active' || ($job->deadline && $job->deadline->isPast())) {
            return redirect()->route('site.careers')->with('error', 'This job circular is no longer active.');
        }

        return view('site.careers.show', compact('job'));
    }

    /**
     * Submit resume application.
     */
    public function submitResume(Request $request, $id)
    {
        $job = JobCircular::findOrFail($id);

        $request->validate([
            'applicant_name' => 'required|string|max:100',
            'applicant_email' => 'required|email|max:100',
            'resume_file' => 'required|file|mimes:pdf,doc,docx|max:10240', // Max 10MB
            'cover_letter' => 'nullable|string|max:3000',
        ], [
            'resume_file.mimes' => 'The CV file must be a PDF, DOC, or DOCX document.'
        ]);

        if ($request->hasFile('resume_file')) {
            $path = $request->file('resume_file')->store('uploads/resumes', 'public');
            
            Resume::create([
                'job_circular_id' => $job->id,
                'applicant_name' => $request->applicant_name,
                'applicant_email' => $request->applicant_email,
                'resume_file' => $path,
                'cover_letter' => $request->cover_letter,
                'status' => 'pending',
            ]);

            return back()->with('success', 'Application submitted successfully! Our HR team will contact you if selected.');
        }

        return back()->with('error', 'Resume upload failed. Please try again.');
    }
}
