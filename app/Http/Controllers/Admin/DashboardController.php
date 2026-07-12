<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Notice;
use App\Models\JobCircular;
use App\Models\Resume;
use App\Models\Subscriber;
use App\Models\ContactSubmission;
use App\Models\BanLog;
use App\Models\LiveDataPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    /**
     * Search across dashboard content (Posts, Pages, Products, ContentBlocks, Settings).
     */
    public function search(Request $request)
    {
        $q = $request->input('q', '');
        $results = [];

        if ($q !== '') {
            // Search Posts
            if (\Illuminate\Support\Facades\Schema::hasTable('posts')) {
                $posts = Post::where('title', 'like', "%{$q}%")
                    ->orWhere('content', 'like', "%{$q}%")
                    ->limit(5)
                    ->get()
                    ->map(fn($item) => [
                        'type' => 'Post',
                        'title' => $item->title,
                        'desc' => strip_tags(Str::limit($item->content, 80)),
                        'url' => route('admin.posts.edit', $item->id),
                        'icon' => 'fa-solid fa-file-pen'
                    ]);
                $results = array_merge($results, $posts->toArray());
            }

            // Search Pages
            if (\Illuminate\Support\Facades\Schema::hasTable('pages')) {
                $pages = \App\Models\Page::where('title', 'like', "%{$q}%")
                    ->orWhere('slug', 'like', "%{$q}%")
                    ->limit(5)
                    ->get()
                    ->map(fn($item) => [
                        'type' => 'Page',
                        'title' => $item->title,
                        'desc' => '/' . $item->slug,
                        'url' => route('admin.pages.edit', $item->id),
                        'icon' => 'fa-solid fa-compass-drafting'
                    ]);
                $results = array_merge($results, $pages->toArray());
            }

            // Search Content Blocks
            if (\Illuminate\Support\Facades\Schema::hasTable('content_blocks')) {
                $blocks = \App\Models\ContentBlock::where('title', 'like', "%{$q}%")
                    ->orWhere('key', 'like', "%{$q}%")
                    ->orWhere('content', 'like', "%{$q}%")
                    ->limit(5)
                    ->get()
                    ->map(fn($item) => [
                        'type' => 'Content Block',
                        'title' => $item->title ?: $item->key,
                        'desc' => strip_tags(Str::limit($item->content, 80)),
                        'url' => route('admin.content-blocks.edit', $item->id),
                        'icon' => 'fa-solid fa-cubes'
                    ]);
                $results = array_merge($results, $blocks->toArray());
            }

            // Search Products
            if (\Illuminate\Support\Facades\Schema::hasTable('products')) {
                $products = \App\Models\Product::where('name', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%")
                    ->limit(5)
                    ->get()
                    ->map(fn($item) => [
                        'type' => 'Product',
                        'title' => $item->name,
                        'desc' => strip_tags(Str::limit($item->description, 80)),
                        'url' => route('admin.crud.edit', ['module' => 'products', 'id' => $item->id]),
                        'icon' => 'fa-solid fa-box-open'
                    ]);
                $results = array_merge($results, $products->toArray());
            }

            // Search Product Categories
            if (\Illuminate\Support\Facades\Schema::hasTable('product_categories')) {
                $categories = \App\Models\ProductCategory::where('name', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%")
                    ->limit(5)
                    ->get()
                    ->map(fn($item) => [
                        'type' => 'Category',
                        'title' => $item->name,
                        'desc' => strip_tags(Str::limit($item->description, 80)),
                        'url' => route('admin.crud.edit', ['module' => 'product_categories', 'id' => $item->id]),
                        'icon' => 'fa-solid fa-tags'
                    ]);
                $results = array_merge($results, $categories->toArray());
            }

            // Search Notices
            if (\Illuminate\Support\Facades\Schema::hasTable('notices')) {
                $notices = Notice::where('title', 'like', "%{$q}%")
                    ->orWhere('content', 'like', "%{$q}%")
                    ->limit(5)
                    ->get()
                    ->map(fn($item) => [
                        'type' => 'Notice',
                        'title' => $item->title,
                        'desc' => strip_tags(Str::limit($item->content, 80)),
                        'url' => route('admin.crud.edit', ['module' => 'notices', 'id' => $item->id]),
                        'icon' => 'fa-solid fa-bullhorn'
                    ]);
                $results = array_merge($results, $notices->toArray());
            }

            // Search Options/Settings
            if (\Illuminate\Support\Facades\Schema::hasTable('site_settings')) {
                $settings = \App\Models\SiteSetting::where('key', 'like', "%{$q}%")
                    ->orWhere('value', 'like', "%{$q}%")
                    ->limit(5)
                    ->get()
                    ->map(fn($item) => [
                        'type' => 'Setting',
                        'title' => ucwords(str_replace('_', ' ', $item->key)),
                        'desc' => Str::limit($item->value, 80),
                        'url' => route('admin.basic-settings.index'),
                        'icon' => 'fa-solid fa-globe'
                    ]);
                $results = array_merge($results, $settings->toArray());
            }

            // Search Digital Product Passports
            if (\Illuminate\Support\Facades\Schema::hasTable('digital_product_passports')) {
                $passports = \App\Models\DigitalProductPassport::where('passport_uid', 'like', "%{$q}%")
                    ->orWhere('eu_representative', 'like', "%{$q}%")
                    ->orWhere('recycling_instructions', 'like', "%{$q}%")
                    ->limit(5)
                    ->get()
                    ->map(fn($item) => [
                        'type' => 'DPP',
                        'title' => $item->passport_uid,
                        'desc' => $item->product ? 'Product: ' . $item->product->name : 'No product linked',
                        'url' => route('admin.dpp.edit', $item->id),
                        'icon' => 'fa-solid fa-passport'
                    ]);
                $results = array_merge($results, $passports->toArray());
            }
        }

        if ($request->ajax()) {
            return response()->json($results);
        }

        return view('admin.search', compact('results', 'q'));
    }
    /**
     * Show the main admin dashboard.
     */
    public function index()
    {
        $stats = [
            'posts' => Post::count(),
            'notices' => Notice::count(),
            'jobs' => JobCircular::where('status', 'active')->count(),
            'resumes' => Resume::count(),
            'subscribers' => Subscriber::where('status', 'subscribed')->count(),
            'submissions' => ContactSubmission::where('status', 'unread')->count(),
            'bans' => BanLog::active()->count(),
            'social_plans' => LiveDataPlan::where('status', 'planned')->count(),
        ];

        $recentSubmissions = ContactSubmission::latest()->limit(5)->get();
        $recentResumes = Resume::with('jobCircular')->latest()->limit(5)->get();
        $upcomingSocialPlans = LiveDataPlan::where('status', 'planned')->orderBy('scheduled_at', 'asc')->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recentSubmissions', 'recentResumes', 'upcomingSocialPlans'));
    }

    /**
     * Show the website user & developer manual.
     */
    public function userManual()
    {
        return view('admin.user-manual');
    }
}
