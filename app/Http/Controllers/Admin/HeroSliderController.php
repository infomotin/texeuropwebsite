<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use App\Models\ContentBlock;
use Illuminate\Http\Request;

class HeroSliderController extends Controller
{
    public function index()
    {
        $slides = Slider::orderBy('order')->get();
        $stats = ContentBlock::where('group', 'home_stats')->orderBy('sort_order')->get();

        return view('admin.hero-slider.index', compact('slides', 'stats'));
    }

    public function storeSlide(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'image' => 'required|image|max:5120',
            'link' => 'nullable|string',
            'order' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        $validated['image'] = optimizeUploadedImage($request->file('image'), 'uploads/sliders');

        Slider::create($validated);

        return redirect()->route('admin.hero-slider.index')
            ->with('success', 'Slide created successfully.');
    }

    public function updateSlide(Request $request, Slider $slide)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'image' => 'nullable|image|max:5120',
            'link' => 'nullable|string',
            'order' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        if ($request->hasFile('image')) {
            if (!empty($slide->image)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($slide->image);
            }
            $validated['image'] = optimizeUploadedImage($request->file('image'), 'uploads/sliders');
        } else {
            unset($validated['image']);
        }

        $slide->update($validated);

        return redirect()->route('admin.hero-slider.index')
            ->with('success', 'Slide updated successfully.');
    }

    public function destroySlide(Slider $slide)
    {
        if (!empty($slide->image)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($slide->image);
        }
        $slide->delete();

        return redirect()->route('admin.hero-slider.index')
            ->with('success', 'Slide deleted successfully.');
    }

    public function toggleSlide(Slider $slide)
    {
        $slide->status = $slide->status === 'active' ? 'inactive' : 'active';
        $slide->save();

        return redirect()->route('admin.hero-slider.index')
            ->with('success', 'Slide status toggled.');
    }

    public function reorderSlides(Request $request)
    {
        $order = $request->input('order', []);
        foreach ($order as $position => $id) {
            Slider::where('id', $id)->update(['order' => $position]);
        }

        return response()->json(['success' => true]);
    }

    public function storeStat(Request $request)
    {
        $validated = $request->validate([
            'key' => 'required|string|unique:content_blocks,key',
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'sort_order' => 'required|integer|min:0',
        ]);

        $validated['group'] = 'home_stats';
        $validated['is_active'] = true;

        ContentBlock::create($validated);

        return redirect()->route('admin.hero-slider.index')
            ->with('success', 'Stat added successfully.');
    }

    public function updateStat(Request $request, ContentBlock $stat)
    {
        $validated = $request->validate([
            'key' => 'required|string|unique:content_blocks,key,' . $stat->id,
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'sort_order' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $stat->update($validated);

        return redirect()->route('admin.hero-slider.index')
            ->with('success', 'Stat updated successfully.');
    }

    public function destroyStat(ContentBlock $stat)
    {
        $stat->delete();

        return redirect()->route('admin.hero-slider.index')
            ->with('success', 'Stat deleted successfully.');
    }

    public function reorderStats(Request $request)
    {
        $order = $request->input('order', []);
        foreach ($order as $position => $id) {
            ContentBlock::where('id', $id)->update(['sort_order' => $position]);
        }

        return response()->json(['success' => true]);
    }
}
