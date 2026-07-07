<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Post;
use App\Models\CustomFieldDefinition;
use App\Models\BanLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $editorUser;
    protected Role $superAdminRole;
    protected Role $editorRole;

    protected function setUp(): void
    {
        parent::setUp();

        // Disable rate limiting for testing
        $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class);

        // 1. Create permissions
        $viewRoles = Permission::create(['name' => 'view-roles', 'display_name' => 'View Roles']);
        $createRoles = Permission::create(['name' => 'create-roles', 'display_name' => 'Create Roles']);
        $viewPosts = Permission::create(['name' => 'view-posts', 'display_name' => 'View Posts']);
        $createPosts = Permission::create(['name' => 'create-posts', 'display_name' => 'Create Posts']);

        // 2. Create roles
        $this->superAdminRole = Role::create(['name' => 'super-admin', 'display_name' => 'Super Admin']);
        $this->editorRole = Role::create(['name' => 'editor', 'display_name' => 'Editor']);

        // 3. Sync permissions
        $this->superAdminRole->permissions()->attach(Permission::all());
        $this->editorRole->permissions()->attach([$viewPosts->id, $createPosts->id]);

        // 4. Create users
        $this->superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('secret123'),
        ]);
        $this->superAdmin->roles()->attach($this->superAdminRole);

        $this->editorUser = User::create([
            'name' => 'John Editor',
            'email' => 'editor@test.com',
            'password' => Hash::make('secret123'),
        ]);
        $this->editorUser->roles()->attach($this->editorRole);
    }

    /**
     * Test admin login and redirection.
     */
    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get(route('admin.dashboard'));
        $response->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_login_with_correct_credentials(): void
    {
        $response = $this->post(route('admin.login.submit'), [
            'email' => 'admin@test.com',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->superAdmin);
    }

    public function test_admin_cannot_login_with_incorrect_credentials(): void
    {
        $response = $this->post(route('admin.login.submit'), [
            'email' => 'admin@test.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_can_access_dashboard(): void
    {
        $response = $this->actingAs($this->superAdmin)->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Control Panel Overview');
    }

    /**
     * Test Role-Based Access Control Gates.
     */
    public function test_editor_is_blocked_from_roles_management(): void
    {
        $response = $this->actingAs($this->editorUser)->get(route('admin.roles.index'));
        
        // 403 Forbidden
        $response->assertStatus(403);
    }

    public function test_editor_can_access_posts_management(): void
    {
        $response = $this->actingAs($this->editorUser)->get(route('admin.posts.index'));
        
        $response->assertStatus(200);
        $response->assertSee('Blog Posts');
    }

    /**
     * Test User Suspension (Bans).
     */
    public function test_banned_user_cannot_access_panel(): void
    {
        // Apply ban
        BanLog::create([
            'banable_type' => User::class,
            'banable_id' => $this->editorUser->id,
            'reason' => 'Spam content',
            'status' => 'active'
        ]);

        // Attempt access
        $response = $this->actingAs($this->editorUser)->get(route('admin.posts.index'));
        
        // Should log out and redirect with error
        $response->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    /**
     * Test Dynamic Form Field validation and storage.
     */
    public function test_dynamic_form_fields_validation_and_saving(): void
    {
        // Create custom field configuration for posts
        CustomFieldDefinition::create([
            'module' => 'posts',
            'field_name' => 'word_count',
            'field_label' => 'Word Count',
            'field_type' => 'number',
            'validation_rules' => 'required|integer|min:10',
            'order' => 1
        ]);

        // Submit form without the dynamic field (should fail validation)
        $response1 = $this->actingAs($this->superAdmin)->post(route('admin.posts.store'), [
            'title' => 'New Test Post',
            'slug' => 'new-test-post',
            'status' => 'published',
            'custom_fields' => [] // empty
        ]);
        
        $response1->assertSessionHasErrors('custom_fields.word_count');

        // Submit form with correct dynamic field
        $response2 = $this->actingAs($this->superAdmin)->post(route('admin.posts.store'), [
            'title' => 'New Test Post',
            'slug' => 'new-test-post',
            'status' => 'published',
            'custom_fields' => [
                'word_count' => 150
            ]
        ]);

        $response2->assertRedirect(route('admin.posts.index'));
        
        // Check DB record
        $post = Post::first();
        $this->assertNotNull($post);
        $this->assertEquals('New Test Post', $post->title);
        $this->assertEquals(150, $post->custom_fields['word_count']);
    }

    public function test_2fa_login_sends_email_and_requires_otp(): void
    {
        \Illuminate\Support\Facades\Mail::fake();
        \App\Models\SiteSetting::set('security_2fa_enabled', '1');

        $response = $this->post(route('admin.login.submit'), [
            'email' => 'admin@test.com',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('admin.login.2fa'));
        $this->assertGuest(); // User should not be authenticated yet

        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\LoginOtpMail::class);

        $userId = $this->superAdmin->id;
        $otp = session('2fa_code_' . $userId);
        $this->assertNotNull($otp);

        // Submit wrong OTP (we MUST supply 2fa_user_id in session because request is stateless in HTTP tests)
        $responseWrong = $this->withSession(['2fa_user_id' => $userId])
            ->post(route('admin.login.2fa.verify'), [
                'code' => '000000',
            ]);
        $responseWrong->assertSessionHasErrors('code');
        $this->assertGuest();

        // Submit correct OTP
        $responseCorrect = $this->withSession(['2fa_user_id' => $userId])
            ->post(route('admin.login.2fa.verify'), [
                'code' => $otp,
            ]);
        $responseCorrect->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->superAdmin);
    }

    /**
     * Test 2FA password reset verification.
     */
    public function test_2fa_password_reset_requires_otp(): void
    {
        \Illuminate\Support\Facades\Mail::fake();
        \App\Models\SiteSetting::set('security_2fa_enabled', '1');

        $response = $this->actingAs($this->superAdmin)
            ->put(route('admin.users.reset-password.submit', $this->editorUser->id), [
                'password' => 'newsecret123',
                'password_confirmation' => 'newsecret123',
            ]);

        $response->assertRedirect(route('admin.users.reset-password.verify', $this->editorUser->id));

        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\PasswordResetOtpMail::class);

        $otp = session('2fa_code_' . $this->superAdmin->id);
        $this->assertNotNull($otp);

        // Submit wrong OTP (authenticate AND set session buffers)
        $responseWrong = $this->actingAs($this->superAdmin)
            ->withSession([
                'password_reset_user_id' => $this->editorUser->id,
                'password_reset_new_password' => 'newsecret123'
            ])
            ->post(route('admin.users.reset-password.verify.submit', $this->editorUser->id), [
                'code' => '000000',
            ]);
        $responseWrong->assertSessionHasErrors('code');

        // Verify password hasn't changed yet
        $this->editorUser->refresh();
        $this->assertTrue(Hash::check('secret123', $this->editorUser->password));

        // Submit correct OTP
        $responseCorrect = $this->actingAs($this->superAdmin)
            ->withSession([
                'password_reset_user_id' => $this->editorUser->id,
                'password_reset_new_password' => 'newsecret123'
            ])
            ->post(route('admin.users.reset-password.verify.submit', $this->editorUser->id), [
                'code' => $otp,
            ]);

        $responseCorrect->assertRedirect(route('admin.users.index'));
        $responseCorrect->assertSessionHas('success');

        // Verify password updated successfully
        $this->editorUser->refresh();
        $this->assertTrue(Hash::check('newsecret123', $this->editorUser->password));
    }
}
