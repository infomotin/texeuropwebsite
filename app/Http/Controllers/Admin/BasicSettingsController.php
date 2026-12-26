<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BasicSettingsController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::all()->keyBy('key');
        return view('admin.basic-settings.index', compact('settings'));
    }

    public function update(Request $request)
    {

        $request->validate([
            'website_name' => 'required|string|max:200',
            'website_tagline' => 'nullable|string|max:300',
            'industry_name' => 'nullable|string|max:200',
            'motto' => 'nullable|string|max:300',
            'company_description' => 'nullable|string|max:1000',
            'contact_phone' => 'nullable|string|max:50',
            'contact_email' => 'nullable|email|max:200',
            'contact_address' => 'nullable|string|max:500',
            'google_map_address' => 'nullable|string|max:500',
            'google_map_embed' => 'nullable|string|max:2000',
            'copyright_text' => 'nullable|string|max:300',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
            'footer_logo' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
            'favicon' => 'nullable|file|mimetypes:image/x-icon,image/vnd.microsoft.icon,image/png,image/jpeg,image/svg+xml|max:1024',
        ]);
                // dd($request->all());

        // Text settings
        $textSettings = [
            'website_name' => $request->input('website_name', 'TexEurop'),
            'website_tagline' => $request->input('website_tagline', ''),
            'industry_name' => $request->input('industry_name', ''),
            'motto' => $request->input('motto', ''),
            'company_description' => $request->input('company_description', ''),
            'contact_phone' => $request->input('contact_phone', ''),
            'contact_email' => $request->input('contact_email', ''),
            'contact_address' => $request->input('contact_address', ''),
            'google_map_address' => $request->input('google_map_address', ''),
            'google_map_embed' => $request->input('google_map_embed', ''),
            'copyright_text' => $request->input('copyright_text', ''),
        ];

        foreach ($textSettings as $key => $value) {
            SiteSetting::set($key, $value, 'basic_settings', 'text');
        }

        // Logo upload
        if ($request->hasFile('logo')) {
            $oldLogo = SiteSetting::get('logo');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }
            $logo = optimizeUploadedImage($request->file('logo'), 'uploads/branding');
            SiteSetting::set('logo', $logo, 'basic_settings', 'image');
        }

        // Footer logo upload
        if ($request->hasFile('footer_logo')) {
            $oldFooterLogo = SiteSetting::get('footer_logo');
            if ($oldFooterLogo && Storage::disk('public')->exists($oldFooterLogo)) {
                Storage::disk('public')->delete($oldFooterLogo);
            }
            $footerLogo = optimizeUploadedImage($request->file('footer_logo'), 'uploads/branding');
            SiteSetting::set('footer_logo', $footerLogo, 'basic_settings', 'image');
        }

        // Favicon upload
        if ($request->hasFile('favicon')) {
            $oldFavicon = SiteSetting::get('favicon');
            if ($oldFavicon && Storage::disk('public')->exists($oldFavicon)) {
                Storage::disk('public')->delete($oldFavicon);
            }
            $favicon = optimizeUploadedImage($request->file('favicon'), 'uploads/branding');
            SiteSetting::set('favicon', $favicon, 'basic_settings', 'image');
        }

        return back()->with('success', 'Website basic settings updated successfully.');
    }

    public function resetLogo($type)
    {
        $key = $type === 'footer' ? 'footer_logo' : ($type === 'favicon' ? 'favicon' : 'logo');
        $oldValue = SiteSetting::get($key);

        if ($oldValue && Storage::disk('public')->exists($oldValue)) {
            Storage::disk('public')->delete($oldValue);
        }

        SiteSetting::set($key, '', 'basic_settings', 'image');

        return back()->with('success', ucfirst($type === 'footer' ? 'footer logo' : ($type === 'favicon' ? 'favicon' : 'logo')) . ' removed successfully.');
    }
}
