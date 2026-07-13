<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\HandlesDynamicFields;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CrudController extends Controller
{
    use HandlesDynamicFields;

    /**
     * Configuration map for the 10 simpler modules.
     */
    protected array $modelsMap = [
        'sliders' => [
            'model' => \App\Models\Slider::class,
            'title' => 'Sliders Carousel',
            'singular' => 'Slider',
            'columns' => ['title', 'subtitle', 'image', 'order', 'status'],
            'fields' => [
                'title' => ['type' => 'text', 'label' => 'Slider Title (EN)', 'rules' => 'nullable|string|max:255'],
                'subtitle' => ['type' => 'text', 'label' => 'Subtitle / Badge Text (EN)', 'rules' => 'nullable|string|max:255'],
                'description' => ['type' => 'textarea', 'label' => 'Slide Description (EN)', 'rules' => 'nullable|string'],
                'button_text' => ['type' => 'text', 'label' => 'Button Text (EN)', 'rules' => 'nullable|string|max:100'],
                'image' => ['type' => 'file', 'label' => 'Slide Image', 'rules' => 'required|image|max:5120'],
                'link' => ['type' => 'text', 'label' => 'Target Link', 'rules' => 'nullable|string'],
                'order' => ['type' => 'number', 'label' => 'Display Order', 'rules' => 'required|integer|min:0'],
                'status' => ['type' => 'select', 'label' => 'Status', 'options' => ['active', 'inactive'], 'rules' => 'required'],
            ]
        ],
        'notices' => [
            'model' => \App\Models\Notice::class,
            'title' => 'Notices & Announcements',
            'singular' => 'Notice',
            'columns' => ['title', 'status', 'created_at'],
            'fields' => [
                'title' => ['type' => 'text', 'label' => 'Notice Title', 'rules' => 'required|string|max:255'],
                'content' => ['type' => 'textarea', 'label' => 'Notice Details', 'rules' => 'required|string'],
                'status' => ['type' => 'select', 'label' => 'Status', 'options' => ['active', 'archived'], 'rules' => 'required'],
            ]
        ],
        'header_banners' => [
            'model' => \App\Models\HeaderBanner::class,
            'title' => 'Header Banner Configs',
            'singular' => 'Header Banner',
            'columns' => ['title', 'status'],
            'fields' => [
                'title' => ['type' => 'text', 'label' => 'Banner Title', 'rules' => 'nullable|string|max:255'],
                'content' => ['type' => 'textarea', 'label' => 'Announcing Text', 'rules' => 'nullable|string'],
                'link' => ['type' => 'text', 'label' => 'Banner Button Link', 'rules' => 'nullable|string'],
                'image' => ['type' => 'file', 'label' => 'Banner Background Image', 'rules' => 'nullable|image|max:5120'],
                'status' => ['type' => 'select', 'label' => 'Status', 'options' => ['active', 'inactive'], 'rules' => 'required'],
            ]
        ],
        'footer_contents' => [
            'model' => \App\Models\FooterContent::class,
            'title' => 'Footer Content Blocks',
            'singular' => 'Footer Block',
            'columns' => ['title', 'status'],
            'fields' => [
                'title' => ['type' => 'text', 'label' => 'Section Title', 'rules' => 'required|string|max:255'],
                'content_json[copyright]' => ['type' => 'text', 'label' => 'Copyright Footer Text', 'rules' => 'required|string'],
                'content_json[facebook_link]' => ['type' => 'text', 'label' => 'Facebook Social URL', 'rules' => 'nullable|url'],
                'content_json[twitter_link]' => ['type' => 'text', 'label' => 'Twitter/X Social URL', 'rules' => 'nullable|url'],
                'content_json[linkedin_link]' => ['type' => 'text', 'label' => 'LinkedIn Social URL', 'rules' => 'nullable|url'],
                'status' => ['type' => 'select', 'label' => 'Status', 'options' => ['active', 'inactive'], 'rules' => 'required'],
            ]
        ],
        'contact_configs' => [
            'model' => \App\Models\ContactConfig::class,
            'title' => 'Contact Page configuration',
            'singular' => 'Contact Config',
            'columns' => ['title', 'email', 'phone'],
            'fields' => [
                'title' => ['type' => 'text', 'label' => 'Office Title', 'rules' => 'required|string|max:255'],
                'address' => ['type' => 'textarea', 'label' => 'Street Address', 'rules' => 'nullable|string'],
                'phone' => ['type' => 'text', 'label' => 'Telephone Phone', 'rules' => 'nullable|string'],
                'email' => ['type' => 'text', 'label' => 'Contact Email Address', 'rules' => 'nullable|email'],
                'map_iframe' => ['type' => 'textarea', 'label' => 'Google Map embed iframe code', 'rules' => 'nullable|string'],
                'social_links[facebook]' => ['type' => 'text', 'label' => 'Facebook Link', 'rules' => 'nullable|url'],
                'social_links[linkedin]' => ['type' => 'text', 'label' => 'LinkedIn Link', 'rules' => 'nullable|url'],
            ]
        ],
        'subscribers' => [
            'model' => \App\Models\Subscriber::class,
            'title' => 'Newsletter Subscribers',
            'singular' => 'Subscriber',
            'columns' => ['email', 'status', 'created_at'],
            'fields' => [
                'email' => ['type' => 'text', 'label' => 'Email Address', 'rules' => 'required|email|unique:subscribers,email'],
                'status' => ['type' => 'select', 'label' => 'Status', 'options' => ['subscribed', 'unsubscribed'], 'rules' => 'required'],
            ]
        ],
        'contact_submissions' => [
            'model' => \App\Models\ContactSubmission::class,
            'title' => 'Inquiry Submissions',
            'singular' => 'Submission',
            'columns' => ['name', 'email', 'subject', 'status', 'created_at'],
            'fields' => [
                'name' => ['type' => 'text', 'label' => 'Sender Name', 'rules' => 'required', 'disabled' => true],
                'email' => ['type' => 'text', 'label' => 'Sender Email', 'rules' => 'required', 'disabled' => true],
                'subject' => ['type' => 'text', 'label' => 'Subject', 'rules' => 'nullable', 'disabled' => true],
                'message' => ['type' => 'textarea', 'label' => 'Message Content', 'rules' => 'required', 'disabled' => true],
                'status' => ['type' => 'select', 'label' => 'Inquiry Status', 'options' => ['unread', 'read', 'replied'], 'rules' => 'required'],
                'notes' => ['type' => 'textarea', 'label' => 'Admin Response Notes', 'rules' => 'nullable|string'],
            ]
        ],
        'job_circulars' => [
            'model' => \App\Models\JobCircular::class,
            'title' => 'Job Careers Circulars',
            'singular' => 'Job Circular',
            'columns' => ['title', 'salary_range', 'deadline', 'status'],
            'fields' => [
                'title' => ['type' => 'text', 'label' => 'Job Position Title', 'rules' => 'required|string|max:255'],
                'description' => ['type' => 'textarea', 'label' => 'Job Description', 'rules' => 'required|string'],
                'requirements' => ['type' => 'textarea', 'label' => 'Job Requirements', 'rules' => 'nullable|string'],
                'salary_range' => ['type' => 'text', 'label' => 'Salary Package Range', 'rules' => 'nullable|string'],
                'deadline' => ['type' => 'date', 'label' => 'Application Deadline', 'rules' => 'nullable|date'],
                'status' => ['type' => 'select', 'label' => 'Status', 'options' => ['active', 'inactive'], 'rules' => 'required'],
            ]
        ],
        'image_galleries' => [
            'model' => \App\Models\ImageGallery::class,
            'title' => 'Image Gallery',
            'singular' => 'Image',
            'columns' => ['title', 'image_path', 'category', 'status'],
            'fields' => [
                'title' => ['type' => 'text', 'label' => 'Image Caption/Title', 'rules' => 'nullable|string|max:255'],
                'image_path' => ['type' => 'file', 'label' => 'Upload Image File', 'rules' => 'required|image|max:5120'],
                'category' => ['type' => 'text', 'label' => 'Category Tag', 'rules' => 'nullable|string'],
                'status' => ['type' => 'select', 'label' => 'Status', 'options' => ['active', 'inactive'], 'rules' => 'required'],
            ]
        ],
        'video_galleries' => [
            'model' => \App\Models\VideoGallery::class,
            'title' => 'Video Gallery',
            'singular' => 'Video Link',
            'columns' => ['title', 'video_url', 'category', 'status'],
            'fields' => [
                'title' => ['type' => 'text', 'label' => 'Video Title', 'rules' => 'nullable|string|max:255'],
                'video_url' => ['type' => 'text', 'label' => 'YouTube/Vimeo Embed URL', 'rules' => 'required|url'],
                'thumbnail_path' => ['type' => 'file', 'label' => 'Upload Thumbnail Cover', 'rules' => 'nullable|image|max:5120'],
                'category' => ['type' => 'text', 'label' => 'Category Tag', 'rules' => 'nullable|string'],
                'status' => ['type' => 'select', 'label' => 'Status', 'options' => ['active', 'inactive'], 'rules' => 'required'],
            ]
        ],
        'product_categories' => [
            'model' => \App\Models\ProductCategory::class,
            'title' => 'Product Categories',
            'singular' => 'Category',
            'columns' => ['name', 'image', 'order', 'status'],
            'fields' => [
                'name' => ['type' => 'text', 'label' => 'Category Name', 'rules' => 'required|string|max:255'],
                'slug' => ['type' => 'text', 'label' => 'URL Slug', 'rules' => 'nullable|string|max:255'],
                'description' => ['type' => 'textarea', 'label' => 'Category Description', 'rules' => 'nullable|string'],
                'image' => ['type' => 'file', 'label' => 'Category Image', 'rules' => 'nullable|image|max:5120'],
                'order' => ['type' => 'number', 'label' => 'Display Order', 'rules' => 'required|integer|min:0'],
                'status' => ['type' => 'select', 'label' => 'Status', 'options' => ['active', 'inactive'], 'rules' => 'required'],
            ]
        ],
        'products' => [
            'model' => \App\Models\Product::class,
            'title' => 'Products',
            'singular' => 'Product',
            'columns' => ['name', 'image', 'fabric_type', 'status'],
            'fields' => [
                'product_category_id' => ['type' => 'select_model', 'label' => 'Product Category', 'model' => \App\Models\ProductCategory::class, 'display' => 'name', 'rules' => 'required|exists:product_categories,id'],
                'name' => ['type' => 'text', 'label' => 'Product Name', 'rules' => 'required|string|max:255'],
                'slug' => ['type' => 'text', 'label' => 'URL Slug', 'rules' => 'nullable|string|max:255'],
                'description' => ['type' => 'textarea', 'label' => 'Product Description', 'rules' => 'nullable|string'],
                'image' => ['type' => 'file', 'label' => 'Product Image', 'rules' => 'nullable|image|max:5120'],
                'sku' => ['type' => 'text', 'label' => 'SKU Code', 'rules' => 'nullable|string'],
                'fabric_type' => ['type' => 'text', 'label' => 'Fabric Type', 'rules' => 'nullable|string'],
                'moq' => ['type' => 'text', 'label' => 'Minimum Order Qty', 'rules' => 'nullable|string'],
                'lead_time' => ['type' => 'text', 'label' => 'Production Lead Time', 'rules' => 'nullable|string'],
                'order' => ['type' => 'number', 'label' => 'Display Order', 'rules' => 'required|integer|min:0'],
                'status' => ['type' => 'select', 'label' => 'Status', 'options' => ['active', 'inactive'], 'rules' => 'required'],
            ]
        ],
        'downloadable_documents' => [
            'model' => \App\Models\DownloadableDocument::class,
            'title' => 'Downloadable Documents',
            'singular' => 'Document',
            'columns' => ['title', 'category', 'file_type', 'status'],
            'fields' => [
                'title' => ['type' => 'text', 'label' => 'Document Title', 'rules' => 'required|string|max:255'],
                'slug' => ['type' => 'text', 'label' => 'URL Slug', 'rules' => 'nullable|string|max:255'],
                'description' => ['type' => 'textarea', 'label' => 'Short Description', 'rules' => 'nullable|string'],
                'file_path' => ['type' => 'file', 'label' => 'Upload Document (PDF/DOC)', 'rules' => 'required|max:20480'],
                'file_type' => ['type' => 'select', 'label' => 'File Type', 'options' => ['pdf', 'doc', 'docx'], 'rules' => 'required'],
                'category' => ['type' => 'select', 'label' => 'Document Category', 'options' => ['company_profile', 'sustainability', 'environmental_policy', 'general'], 'rules' => 'required'],
                'icon' => ['type' => 'text', 'label' => 'Icon (FontAwesome class)', 'rules' => 'nullable|string'],
                'cover_image' => ['type' => 'file', 'label' => 'Cover Image (optional)', 'rules' => 'nullable|image|max:5120'],
                'order' => ['type' => 'number', 'label' => 'Display Order', 'rules' => 'required|integer|min:0'],
                'status' => ['type' => 'select', 'label' => 'Status', 'options' => ['active', 'inactive'], 'rules' => 'required'],
            ]
        ],
        'clients' => [
            'model' => \App\Models\Client::class,
            'title' => 'Clients & Partners',
            'singular' => 'Client',
            'columns' => ['name', 'slug', 'logo', 'description', 'industry', 'location', 'sort_order', 'status'],
            'fields' => [
                'name' => ['type' => 'text', 'label' => 'Client Name', 'rules' => 'required|string|max:255'],
                'slug' => ['type' => 'text', 'label' => 'Slug (URL)', 'rules' => 'nullable|string|max:255|unique:clients,slug'],
                'description' => ['type' => 'textarea', 'label' => 'Short Description', 'rules' => 'nullable|string|max:1000'],
                'long_description' => ['type' => 'textarea', 'label' => 'Long Description', 'rules' => 'nullable|string'],
                'logo' => ['type' => 'file', 'label' => 'Client Logo', 'rules' => 'nullable|image|max:2048'],
                'website_url' => ['type' => 'text', 'label' => 'Website URL', 'rules' => 'nullable|url|max:500'],
                'url_link' => ['type' => 'text', 'label' => 'External Link', 'rules' => 'nullable|url|max:500'],
                'industry' => ['type' => 'text', 'label' => 'Industry', 'rules' => 'nullable|string|max:255'],
                'location' => ['type' => 'text', 'label' => 'Location', 'rules' => 'nullable|string|max:255'],
                'partnership_since' => ['type' => 'number', 'label' => 'Partnership Since (Year)', 'rules' => 'nullable|integer|min:1900|max:2099'],
                'sort_order' => ['type' => 'number', 'label' => 'Display Order', 'rules' => 'required|integer|min:0'],
                'status' => ['type' => 'select', 'label' => 'Status', 'options' => ['active', 'inactive'], 'rules' => 'required'],
            ]
        ],
        'award_certifications' => [
            'model' => \App\Models\AwardCertification::class,
            'title' => 'Awards & Certifications',
            'singular' => 'Award/Certification',
            'columns' => ['name', 'logo', 'description', 'issuing_body', 'expiry_date', 'sort_order', 'status'],
            'fields' => [
                'name' => ['type' => 'text', 'label' => 'Award/Certification Name', 'rules' => 'required|string|max:255'],
                'description' => ['type' => 'textarea', 'label' => 'Short Description', 'rules' => 'nullable|string|max:500'],
                'long_description' => ['type' => 'textarea', 'label' => 'Long Description', 'rules' => 'nullable|string|max:5000'],
                'logo' => ['type' => 'file', 'label' => 'Logo Image', 'rules' => 'nullable|image|max:2048'],
                'key_highlights' => ['type' => 'textarea', 'label' => 'Key Highlights (one per line)', 'rules' => 'nullable|string', 'placeholder' => 'Enter each highlight on a new line'],
                'requirements' => ['type' => 'textarea', 'label' => 'Requirements (one per line)', 'rules' => 'nullable|string', 'placeholder' => 'Enter each requirement on a new line'],
                'benefits' => ['type' => 'textarea', 'label' => 'Benefits (one per line)', 'rules' => 'nullable|string', 'placeholder' => 'Enter each benefit on a new line'],
                'issuing_body' => ['type' => 'text', 'label' => 'Issuing Body', 'rules' => 'nullable|string|max:255'],
                'validity_period' => ['type' => 'text', 'label' => 'Validity Period', 'rules' => 'nullable|string|max:255', 'placeholder' => 'e.g. 3 years'],
                'expiry_date' => ['type' => 'date', 'label' => 'Expiry Date', 'rules' => 'nullable|date'],
                'extranet_link' => ['type' => 'text', 'label' => 'Extranet / Verification Link', 'rules' => 'nullable|url|max:500'],
                'sort_order' => ['type' => 'number', 'label' => 'Display Order', 'rules' => 'required|integer|min:0'],
                'status' => ['type' => 'select', 'label' => 'Status', 'options' => ['active', 'inactive'], 'rules' => 'required'],
            ]
        ],
    ];

    /**
     * Check if module exists.
     */
    protected function getModuleConfig(string $module): array
    {
        if (!isset($this->modelsMap[$module])) {
            abort(404, 'CRUD module not configured.');
        }
        return $this->modelsMap[$module];
    }

    /**
     * Index page listing records.
     */
    public function index(Request $request, string $module)
    {
        $config = $this->getModuleConfig($module);
        $modelClass = $config['model'];
        
        $records = $modelClass::latest()->paginate(10);
        return view('admin.crud.index', compact('records', 'module', 'config'));
    }

    /**
     * Show create form.
     */
    public function create(string $module)
    {
        $config = $this->getModuleConfig($module);
        return view('admin.crud.form', compact('module', 'config'))->with('record', null);
    }

    /**
     * Store new record.
     */
    public function store(Request $request, string $module)
    {
        $config = $this->getModuleConfig($module);
        $modelClass = $config['model'];

        // Build validation rules for standard fields
        $rules = [];
        foreach ($config['fields'] as $key => $fieldConf) {
            // Ignore disabled inputs
            if (!empty($fieldConf['disabled'])) continue;
            
            // Format array inputs correctly: e.g. content_json[copyright] -> content_json.copyright
            $ruleKey = str_replace(['[', ']'], ['.', ''], $key);
            $fieldRules = $fieldConf['rules'];
            
            // Skip file validation on store (will be handled separately)
            if ($fieldConf['type'] === 'file') {
                // Remove 'image' validation for non-image file fields
                if (str_contains($key, 'file_path')) {
                    $fieldRules = str_replace(['required|image|max:5120', 'nullable|image|max:5120'], 'required|max:20480', $fieldRules);
                }
            }

            $rules[$ruleKey] = $fieldRules;
        }

        // Run validation
        $validatedData = $request->validate($rules);
        
        // Dynamic fields validation
        $this->validateDynamicFields($request, $module);

        // Map inputs
        $dbData = [];
        foreach ($config['fields'] as $key => $fieldConf) {
            if (!empty($fieldConf['disabled'])) continue;

            if (str_contains($key, '[')) {
                // Nested field, e.g. content_json[copyright]
                preg_match('/^([a-zA-Z0-9_]+)\[([a-zA-Z0-9_]+)\]$/', $key, $matches);
                if (count($matches) === 3) {
                    $parent = $matches[1];
                    $child = $matches[2];
                    $dbData[$parent][$child] = $request->input("{$parent}.{$child}");
                }
            } elseif ($fieldConf['type'] === 'file') {
                if ($request->hasFile($key)) {
                    $dbData[$key] = optimizeUploadedImage($request->file($key), 'uploads/' . $module);
                } else {
                    $dbData[$key] = null;
                }
            } elseif ($fieldConf['type'] === 'select_model') {
                $dbData[$key] = $request->input($key);
            } else {
                $dbData[$key] = $request->input($key);
            }
        }

        // Auto-generate slug from name if slug field exists and is empty
        if (isset($dbData['slug']) && empty($dbData['slug']) && !empty($dbData['name'])) {
            $dbData['slug'] = Str::slug($dbData['name']);
        }

        // Process dynamic metadata fields
        $dbData['custom_fields'] = $this->processDynamicFields($request, $module);

        $modelClass::create($dbData);

        return redirect()->route('admin.crud.index', $module)
            ->with('success', "{$config['singular']} record created successfully.");
    }

    /**
     * Show edit form.
     */
    public function edit(string $module, $id)
    {
        $config = $this->getModuleConfig($module);
        $modelClass = $config['model'];
        $record = $modelClass::findOrFail($id);

        return view('admin.crud.form', compact('module', 'config', 'record'));
    }

    /**
     * Update record.
     */
    public function update(Request $request, string $module, $id)
    {
        $config = $this->getModuleConfig($module);
        $modelClass = $config['model'];
        $record = $modelClass::findOrFail($id);

        // Build validation rules (make file fields optional on update)
        $rules = [];
        foreach ($config['fields'] as $key => $fieldConf) {
            if (!empty($fieldConf['disabled'])) continue;

            $ruleKey = str_replace(['[', ']'], ['.', ''], $key);
            $fieldRules = $fieldConf['rules'];

            if ($fieldConf['type'] === 'file') {
                $fieldRules = str_replace('required', 'nullable', $fieldRules);
            }
            
            // Adjust unique constraints for subscribers
            if ($module === 'subscribers' && $key === 'email') {
                $fieldRules = "required|email|unique:subscribers,email,{$record->id}";
            }

            $rules[$ruleKey] = $fieldRules;
        }

        // Run validation
        $validatedData = $request->validate($rules);
        
        // Dynamic fields validation
        $this->validateDynamicFields($request, $module);

        // Map inputs
        $dbData = [];
        foreach ($config['fields'] as $key => $fieldConf) {
            if (!empty($fieldConf['disabled'])) continue;

            if (str_contains($key, '[')) {
                preg_match('/^([a-zA-Z0-9_]+)\[([a-zA-Z0-9_]+)\]$/', $key, $matches);
                if (count($matches) === 3) {
                    $parent = $matches[1];
                    $child = $matches[2];
                    $dbData[$parent][$child] = $request->input("{$parent}.{$child}");
                }
            } elseif ($fieldConf['type'] === 'file') {
                if ($request->hasFile($key)) {
                    // Delete old file
                    if (!empty($record->$key)) {
                        Storage::disk('public')->delete($record->$key);
                    }
                    $dbData[$key] = optimizeUploadedImage($request->file($key), 'uploads/' . $module);
                } else {
                    $dbData[$key] = $record->$key; // retain old value
                }
            } elseif ($fieldConf['type'] === 'select_model') {
                $dbData[$key] = $request->input($key);
            } else {
                $dbData[$key] = $request->input($key);
            }
        }

        // Auto-generate slug from name if slug field exists and is empty
        if (isset($dbData['slug']) && empty($dbData['slug']) && !empty($dbData['name'])) {
            $dbData['slug'] = Str::slug($dbData['name']);
        }

        // Process dynamic metadata fields
        $dbData['custom_fields'] = $this->processDynamicFields($request, $module, $record->custom_fields);

        $record->update($dbData);

        return redirect()->route('admin.crud.index', $module)
            ->with('success', "{$config['singular']} record updated successfully.");
    }

    /**
     * Send email to selected or all subscribers/contact senders.
     */
    public function sendEmail(Request $request, string $module)
    {
        $request->validate([
            'recipients_type' => 'required|in:selected,all',
            'emails' => 'nullable|array',
            'emails.*' => 'email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $subject = $request->input('subject');
        $body = $request->input('message');
        $recipients = [];

        if ($request->input('recipients_type') === 'all') {
            $config = $this->getModuleConfig($module);
            $modelClass = $config['model'];
            
            if ($module === 'subscribers') {
                $recipients = $modelClass::where('status', 'subscribed')->pluck('email')->toArray();
            } else {
                $recipients = $modelClass::pluck('email')->unique()->toArray();
            }
        } else {
            $recipients = $request->input('emails', []);
        }

        if (empty($recipients)) {
            return back()->with('error', 'No recipients selected or found.');
        }

        $sentCount = 0;
        set_time_limit(180); // Prevent PHP script timeout for larger recipient lists
        foreach ($recipients as $recipient) {
            try {
                \Illuminate\Support\Facades\Mail::to($recipient)->send(new \App\Mail\ManualBulkMail($subject, $body));
                $sentCount++;
                usleep(300000); // 300ms delay (3.3 emails/sec) to respect Mailtrap's free-tier rate limits
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning("Failed to send manual bulk mail to {$recipient}: " . $e->getMessage());
            }
        }

        return back()->with('success', "Email successfully sent to {$sentCount} recipient(s).");
    }

    /**
     * Delete record.
     */
    public function destroy(string $module, $id)
    {
        $config = $this->getModuleConfig($module);
        $modelClass = $config['model'];
        $record = $modelClass::findOrFail($id);

        // Delete associated files
        foreach ($config['fields'] as $key => $fieldConf) {
            if ($fieldConf['type'] === 'file' && !empty($record->$key)) {
                Storage::disk('public')->delete($record->$key);
            }
        }

        $record->delete();

        return redirect()->route('admin.crud.index', $module)
            ->with('success', "{$config['singular']} record deleted successfully.");
    }
}
