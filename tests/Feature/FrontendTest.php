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
        $response->assertSee('Core Business Divisions');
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
}
