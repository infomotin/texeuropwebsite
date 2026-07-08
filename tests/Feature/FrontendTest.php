<?php

namespace Tests\Feature;

use App\Models\ContactConfig;
use App\Models\ContactSubmission;
use App\Models\JobCircular;
use App\Models\Page;
use App\Models\Resume;
use App\Models\Subscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FrontendTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Disable rate limiting for testing
        $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class);

        // Run default database seeders
        $this->seed();

        // Seed contact configs if not already done (prevent duplicate if seeded)
        if (!ContactConfig::exists()) {
            ContactConfig::create([
                'title' => 'TexEurop Headquarters',
                'address' => 'Uttara, Dhaka, Bangladesh',
                'phone' => '+880 2 8932456',
                'email' => 'info@texeurop.com'
            ]);
        }
    }

    /**
     * Test homepage loading.
     */
    public function test_homepage_loads_successfully(): void
    {
        $response = $this->get(route('site.home'));
        $response->assertStatus(200);
        $response->assertSee('Why Source from Bangladesh');
    }

    /**
     * Test contact page loading and submissions.
     */
    public function test_contact_page_loads(): void
    {
        $response = $this->get(route('site.contact'));
        $response->assertStatus(200);
        $response->assertSee('Send Us a Message');
    }

    public function test_contact_submission_saves_in_database(): void
    {
        \Illuminate\Support\Facades\Mail::fake();

        $response = $this->post(route('site.contact.submit'), [
            'name' => 'Jane Client',
            'email' => 'jane@buyer.com',
            'subject' => 'Quote Request',
            'message' => 'Interested in knitwear batch order of 10,000 units.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('contact_submissions', [
            'name' => 'Jane Client',
            'email' => 'jane@buyer.com',
            'status' => 'unread',
        ]);

        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\ContactAcknowledgmentMail::class);
    }

    /**
     * Test newsletter subscriptions.
     */
    public function test_newsletter_subscription_saves_email(): void
    {
        \Illuminate\Support\Facades\Mail::fake();

        $response = $this->post(route('site.subscribe'), [
            'email' => 'subscriber@test.com',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('subscribers', [
            'email' => 'subscriber@test.com',
            'status' => 'subscribed',
        ]);

        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\WelcomeSubscriberMail::class);
    }

    /**
     * Test careers listings and resumes application upload.
     */
    public function test_careers_page_loads_circulars(): void
    {
        JobCircular::create([
            'title' => 'Garment Line Supervisor',
            'description' => 'Oversee sewing production line.',
            'status' => 'active',
            'deadline' => now()->addDays(5),
        ]);

        $response = $this->get(route('site.careers'));
        $response->assertStatus(200);
        $response->assertSee('Garment Line Supervisor');
    }

    public function test_career_apply_with_cv_upload_saves_record(): void
    {
        Storage::fake('public');

        $job = JobCircular::create([
            'title' => 'QA Inspector',
            'description' => 'Inspect apparel batches.',
            'status' => 'active',
        ]);

        $file = UploadedFile::fake()->create('my_cv.pdf', 500, 'application/pdf');

        $response = $this->post(route('site.careers.apply', $job->id), [
            'applicant_name' => 'Alex Candidate',
            'applicant_email' => 'alex@talent.com',
            'resume_file' => $file,
            'cover_letter' => 'Here is my cover letter.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $resume = Resume::first();
        $this->assertNotNull($resume);
        $this->assertEquals('Alex Candidate', $resume->applicant_name);
        $this->assertEquals($job->id, $resume->job_circular_id);
        
        // Assert file exists on storage
        Storage::disk('public')->assertExists($resume->resume_file);
    }

    /**
     * Test dynamic page builder parser loader.
     */
    public function test_dynamic_page_builder_parser_renders_page_layout(): void
    {
        $page = Page::create([
            'title' => 'Sustainability Initiatives',
            'slug' => 'sustainability-initiatives',
            'status' => 'published',
            'content_layout' => [
                [
                    'type' => 'content_block',
                    'title' => 'Effluent Treatment Plant (ETP)',
                    'content' => 'Our ETP processes 100% of manufacturing dyes safely.'
                ],
                [
                    'type' => 'box',
                    'bg_color' => '#22c55e',
                    'text_color' => '#ffffff',
                    'padding' => '15',
                    'content' => 'High Highlight: Zero chemical leakage.'
                ]
            ]
        ]);

        $response = $this->get(route('site.page', $page->slug));
        $response->assertStatus(200);
        $response->assertSee('Sustainability Initiatives');
        $response->assertSee('Effluent Treatment Plant (ETP)');
        $response->assertSee('Zero chemical leakage.');
    }

    /**
     * Test supplier directory page loading and filters.
     */
    public function test_supplier_directory_loads_successfully(): void
    {
        // Seed a supplier
        \App\Models\Supplier::create([
            'name' => 'Test Denim Factory',
            'description' => 'A test denim factory in Narayanganj.',
            'location' => 'Narayanganj, Bangladesh',
            'capacity' => '1M pcs/month',
            'certifications' => ['WRAP', 'LEED'],
            'product_categories' => ['Denim'],
            'status' => 'active',
        ]);

        $response = $this->get(route('site.supplier-directory'));
        $response->assertStatus(200);
        $response->assertSee('Test Denim Factory');
        
        // Filter by Denim category
        $responseFiltered = $this->get(route('site.supplier-directory', ['category' => 'Denim']));
        $responseFiltered->assertStatus(200);
        $responseFiltered->assertSee('Test Denim Factory');

        // Filter by Knitwear category (should be empty state)
        $responseEmpty = $this->get(route('site.supplier-directory', ['category' => 'Knitwear']));
        $responseEmpty->assertStatus(200);
        $responseEmpty->assertSee('No factories match your filter');
    }

    /**
     * Test B2B RFQ submission saving.
     */
    public function test_rfq_submission_saves_in_database(): void
    {
        \Illuminate\Support\Facades\Mail::fake();
        Storage::fake('public');

        $techPack = UploadedFile::fake()->create('techpack.pdf', 500, 'application/pdf');

        $response = $this->post(route('site.rfq.submit'), [
            'name' => 'Sourcing Director',
            'email' => 'buyer@h-m.com',
            'company_name' => 'H&M Sourcing Office',
            'category' => 'Denim',
            'material_spec' => '98% Cotton 2% Elastane',
            'fabric_weight' => '12 Oz',
            'quantity' => 15000,
            'lead_time' => '60 Days',
            'incoterm' => 'FOB',
            'tech_pack' => $techPack,
            'message' => 'Detail tech specifications for the autumn line.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('contact_submissions', [
            'name' => 'Sourcing Director',
            'email' => 'buyer@h-m.com',
        ]);

        $submission = ContactSubmission::where('email', 'buyer@h-m.com')->first();
        $this->assertNotNull($submission);
        $this->assertStringContainsString('H&M Sourcing Office', $submission->message);
        $this->assertStringContainsString('15000 pcs', $submission->message);

        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\ContactAcknowledgmentMail::class);
    }
}

