<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageSection;
use App\Models\HomepageTemplate;
use Illuminate\Http\Request;

class TemplateController extends Controller
{
    public function index()
    {
        $templates = HomepageTemplate::orderBy('created_at', 'desc')->get();
        $sections = HomepageSection::orderBy('sort_order')->get();
        return view('admin.templates.index', compact('templates', 'sections'));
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

    public function activate($id)
    {
        $template = HomepageTemplate::findOrFail($id);

        // Clear existing sections and recreate from template
        HomepageSection::truncate();
        foreach ($template->sections_config as $sectionData) {
            HomepageSection::create($sectionData);
        }

        $template->activate();

        return redirect()->route('admin.templates.index')->with('success', "Template '{$template->name}' activated and applied to homepage.");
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
