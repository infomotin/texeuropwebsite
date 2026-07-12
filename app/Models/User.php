<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'last_login_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Roles relationship
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    /**
     * Polymorphic bans relationship
     */
    public function bans(): MorphMany
    {
        return $this->morphMany(BanLog::class, 'banable');
    }

    /**
     * Check if user is currently banned
     */
    public function isBanned(): bool
    {
        return $this->bans()->active()->exists();
    }

    /**
     * Check if user has a specific role
     */
    public function hasRole(string|array $role): bool
    {
        if (is_array($role)) {
            return $this->roles()->whereIn('name', $role)->exists();
        }
        return $this->roles()->where('name', $role)->exists();
    }

    /**
     * Check if user has a specific permission
     */
    public function hasPermission(string $permission): bool
    {
        // Super Admin gets all permissions bypass
        if ($this->hasRole('super-admin')) {
            return true;
        }

        $normalized = $this->normalizePermission($permission);

        return $this->roles()->whereHas('permissions', function ($query) use ($permission, $normalized) {
            $query->where('name', $permission)
                  ->orWhere('name', $normalized);
        })->exists();
    }

    /**
     * Normalize permission from view-sliders format to slider.read format
     */
    protected function normalizePermission(string $permission): string
    {
        if (str_contains($permission, '-')) {
            [$action, $module] = explode('-', $permission, 2);
            
            // Map actions
            $actionMap = [
                'view' => 'read',
                'create' => 'create',
                'edit' => 'update',
                'manage' => 'update',
                'delete' => 'delete',
            ];
            $mappedAction = $actionMap[$action] ?? $action;

            // Map modules
            $moduleMap = [
                'sliders' => 'slider',
                'posts' => 'post',
                'pages' => 'page',
                'notices' => 'notice',
                'roles' => 'role',
                'users' => 'user',
                'subscribers' => 'subscriber',
                'contact_submissions' => 'contact',
                'contact_configs' => 'setting',
                'basic-settings' => 'setting',
                'resumes' => 'job',
                'job_circulars' => 'job',
                'downloadable_documents' => 'document',
                'image_galleries' => 'gallery',
                'video_galleries' => 'gallery',
                'clients' => 'client',
                'award_certifications' => 'award',
                'product_categories' => 'product',
                'products' => 'product',
            ];
            $mappedModule = $moduleMap[$module] ?? \Illuminate\Support\Str::singular($module);

            return "{$mappedModule}.{$mappedAction}";
        }

        return $permission;
    }
}
