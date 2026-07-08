<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageSection;
use App\Models\HomepageTemplate;
use Illuminate\Http\Request;

class TemplateController extends Controller
{
    const AVAILABLE_SECTIONS = [
        'hero_slider' => 'Hero Slider',
        'statistics' => 'Statistics Bar',
        'about' => 'About / Corporate At Glance',
        'divisions' => 'Business Divisions',
        'why_choose_us' => 'Why Choose Us',
        'sustainability' => 'Sustainability Preview',
        'news_notices' => 'News & Notices',
        'clients' => 'Clients & Partners',
        'awards' => 'Awards & Certifications',
        'gallery' => 'Media Gallery',
        'cta' => 'Call To Action',
    ];

    public function index()
    {
        $templates = HomepageTemplate::orderBy('created_at', 'desc')->get();
        $sections = HomepageSection::orderBy('sort_order')->get();
        $availableSections = self::AVAILABLE_SECTIONS;
        return view('admin.templates.index', compact('templates', 'sections', 'availableSections'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $sectionsConfig = HomepageSection::orderBy('sort_order')->get()->map(function ($s) {
            return [
                'key' => $s->key,
                'title' => $s->title,
                'is_active' => $s->is_active,
                'sort_order' => $s->sort_order,
                'bg_type' => $s->bg_type,
                'padding_top' => $s->padding_top,
                'padding_bottom' => $s->padding_bottom,
            ];
        })->toArray();

        HomepageTemplate::create([
            'name' => $request->name,
            'description' => $request->description,
            'sections_config' => $sectionsConfig,
        ]);

        return redirect()->route('admin.templates.index')->with('success', 'Template saved.');
    }

    public function storeCustom(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'section_key' => 'required|array',
            'section_key.*' => 'required|string',
        ]);

        $sectionsConfig = [];
        $sortOrder = 0;

        foreach ($request->section_key as $index => $key) {
            $isActive = in_array($key, $request->input('section_active', []));
            $sectionsConfig[] = [
                'key' => $key,
                'title' => $request->input("section_title.{$key}", $key),
                'is_active' => $isActive,
                'sort_order' => $sortOrder++,
                'bg_type' => $request->input("section_bg.{$key}", 'default'),
                'padding_top' => $request->input("section_pt.{$key}", '100'),
                'padding_bottom' => $request->input("section_pb.{$key}", '100'),
            ];
        }

        HomepageTemplate::create([
            'name' => $request->name,
            'description' => $request->description,
            'sections_config' => $sectionsConfig,
        ]);

        return redirect()->route('admin.templates.index')->with('success', "Template '{$request->name}' created successfully.");
    }

    public function activate($id)
    {
        $template = HomepageTemplate::findOrFail($id);

        \Illuminate\Support\Facades\DB::transaction(function () use ($template) {
            // Deactivate all templates first
            HomepageTemplate::query()->update(['is_active' => false]);

            // Clear existing sections
            HomepageSection::query()->delete();

            // Recreate sections from template config
            foreach ($template->sections_config as $index => $sectionData) {
                HomepageSection::create([
                    'key' => $sectionData['key'],
                    'title' => $sectionData['title'],
                    'sort_order' => $sectionData['sort_order'] ?? $index,
                    'is_active' => (bool) ($sectionData['is_active'] ?? true),
                    'bg_type' => $sectionData['bg_type'] ?? 'default',
                    'padding_top' => $sectionData['padding_top'] ?? '100',
                    'padding_bottom' => $sectionData['padding_bottom'] ?? '100',
                    'config' => $sectionData['config'] ?? null,
                ]);
            }

            // Mark this template as active
            $template->update(['is_active' => true]);
        });

        return redirect()->route('admin.templates.index')->with('success', "Template '{$template->name}' activated and applied to homepage.");
    }

    public function deactivate($id)
    {
        $template = HomepageTemplate::findOrFail($id);

        if (!$template->is_active) {
            return back()->with('error', 'Template is already inactive.');
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($template) {
            $template->update(['is_active' => false]);

            HomepageSection::query()->update(['is_active' => false]);
        });

        return redirect()->route('admin.templates.index')->with('success', "Template '{$template->name}' deactivated. All sections disabled on homepage.");
    }

    public function destroy($id)
    {
        $template = HomepageTemplate::findOrFail($id);
        if ($template->is_active) {
            return back()->with('error', 'Cannot delete an active template.');
        }
        $template->delete();
        return back()->with('success', 'Template deleted.');
    }
}
