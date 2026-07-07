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
