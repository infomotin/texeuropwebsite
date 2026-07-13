<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class ThemeController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::all()->keyBy('key');
        return view('admin.theme.index', compact('settings'));
    }

    public function updateColors(Request $request)
    {
        $colors = [
            'color_primary' => ['value' => $request->input('color_primary', '#003849'), 'group' => 'colors', 'type' => 'color'],
            'color_accent' => ['value' => $request->input('color_accent', '#107eb6'), 'group' => 'colors', 'type' => 'color'],
            'color_accent_hover' => ['value' => $request->input('color_accent_hover', '#0d6a9a'), 'group' => 'colors', 'type' => 'color'],
            'color_accent_light' => ['value' => $request->input('color_accent_light', '#e8f4f8'), 'group' => 'colors', 'type' => 'color'],
            'color_dark' => ['value' => $request->input('color_dark', '#1a1a2e'), 'group' => 'colors', 'type' => 'color'],
            'color_dark_alt' => ['value' => $request->input('color_dark_alt', '#16213e'), 'group' => 'colors', 'type' => 'color'],
            'color_text_main' => ['value' => $request->input('color_text_main', '#2d3748'), 'group' => 'colors', 'type' => 'color'],
            'color_text_muted' => ['value' => $request->input('color_text_muted', '#6b7a8d'), 'group' => 'colors', 'type' => 'color'],
            'color_gold' => ['value' => $request->input('color_gold', '#c8a951'), 'group' => 'colors', 'type' => 'color'],
        ];

        foreach ($colors as $key => $data) {
            SiteSetting::set($key, $data['value'], $data['group'], $data['type']);
        }

        // Header/Footer settings
        SiteSetting::set('header_style', $request->input('header_style', 'default'), 'layout', 'select');
        SiteSetting::set('header_layout', $request->input('header_layout', 'standard'), 'layout', 'select');
        SiteSetting::set('footer_style', $request->input('footer_style', 'default'), 'layout', 'select');
        SiteSetting::set('show_top_bar', $request->input('show_top_bar', '1'), 'layout', 'toggle');
        SiteSetting::set('show_cert_banner', $request->input('show_cert_banner', '1'), 'layout', 'toggle');
        SiteSetting::set('hero_height', $request->input('hero_height', '600'), 'layout', 'number');
        SiteSetting::set('section_spacing', $request->input('section_spacing', '100'), 'layout', 'number');

        return back()->with('success', 'Theme settings updated successfully.');
    }

    public function resetTheme()
    {
        $defaults = [
            'color_primary' => '#003849',
            'color_accent' => '#107eb6',
            'color_accent_hover' => '#0d6a9a',
            'color_accent_light' => '#e8f4f8',
            'color_dark' => '#1a1a2e',
            'color_dark_alt' => '#16213e',
            'color_text_main' => '#2d3748',
            'color_text_muted' => '#6b7a8d',
            'color_gold' => '#c8a951',
        ];

        foreach ($defaults as $key => $value) {
            SiteSetting::set($key, $value, 'colors', 'color');
        }

        SiteSetting::set('header_style', 'default', 'layout', 'select');
        SiteSetting::set('header_layout', 'standard', 'layout', 'select');
        SiteSetting::set('footer_style', 'default', 'layout', 'select');
        SiteSetting::set('show_top_bar', '1', 'layout', 'toggle');
        SiteSetting::set('show_cert_banner', '1', 'layout', 'toggle');
        SiteSetting::set('hero_height', '600', 'layout', 'number');
        SiteSetting::set('section_spacing', '100', 'layout', 'number');

        return back()->with('success', 'Theme reset to defaults.');
    }
}
