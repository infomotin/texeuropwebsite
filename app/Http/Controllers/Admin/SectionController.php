<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageSection;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    public function index()
    {
        $sections = HomepageSection::orderBy('sort_order')->get();
        return view('admin.sections.index', compact('sections'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'key' => 'required|string|unique:homepage_sections,key',
        ]);

        HomepageSection::create([
            'key' => $request->key,
            'title' => $request->title,
            'sort_order' => HomepageSection::max('sort_order') + 1,
            'is_active' => true,
            'bg_type' => $request->bg_type ?? 'default',
            'padding_top' => $request->padding_top ?? '80',
            'padding_bottom' => $request->padding_bottom ?? '80',
        ]);

        return redirect()->route('admin.sections.index')->with('success', 'Section added successfully.');
    }

    public function toggle($id)
    {
        $section = HomepageSection::findOrFail($id);
        $section->update(['is_active' => !$section->is_active]);
        return back()->with('success', "Section {$section->title} " . ($section->is_active ? 'enabled' : 'disabled') . '.');
    }

    public function update(Request $request, $id)
    {
        $section = HomepageSection::findOrFail($id);
        $section->update($request->only(['title', 'bg_type', 'padding_top', 'padding_bottom', 'is_active']));
        return back()->with('success', 'Section updated.');
    }

    public function destroy($id)
    {
        $section = HomepageSection::findOrFail($id);
        $section->delete();
        return back()->with('success', 'Section deleted.');
    }

    public function reorder(Request $request)
    {
        $order = $request->input('order', []);
        foreach ($order as $index => $id) {
            HomepageSection::where('id', $id)->update(['sort_order' => $index]);
        }
        return response()->json(['success' => true]);
    }
}
