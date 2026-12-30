<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Services\ImageService;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function __construct(protected ImageService $imageService)
    {
    }
    public function index()
    {
        $abouts = About::latest()->get();
        return view('admin.about.companyOverview.index', compact('abouts'));
    }

    public function create()
    {
        return view('admin.about.companyOverview.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'section_heading' => 'nullable|string|max:255',
            'who_heading' => 'nullable|string|max:255',
            'who_text_1' => 'nullable|string',
            'who_text_2' => 'nullable|string',
            'highlights' => 'nullable|array',
            'highlights.*' => 'nullable|string|max:255',
            'overview_images' => 'nullable|array',
            'overview_images.*' => 'nullable|image|max:5120',
            'stats' => 'nullable|array',
            'stats.*.value' => 'nullable|string|max:100',
            'stats.*.label' => 'nullable|string|max:255',
            'commitment_label' => 'nullable|string|max:255',
            'commitment_heading' => 'nullable|string|max:255',
            'commitment_subtitle' => 'nullable|string',
            'cards.commitment' => 'nullable|array',
            'cards.commitment.*.title' => 'nullable|string|max:255',
            'cards.commitment.*.text' => 'nullable|string',
            'cards.commitment.*.image' => 'nullable|image|max:5120',
            'mission_heading' => 'nullable|string|max:255',
            'mission_text' => 'nullable|string',
            'vision_heading' => 'nullable|string|max:255',
            'vision_text' => 'nullable|string',
            'why_label' => 'nullable|string|max:255',
            'why_heading' => 'nullable|string|max:255',
            'why_subtitle' => 'nullable|string',
            'cards.why' => 'nullable|array',
            'cards.why.*.title' => 'nullable|string|max:255',
            'cards.why.*.text' => 'nullable|string',
            'cards.why.*.icon_image' => 'nullable|image|max:5120',
            'closing_heading' => 'nullable|string|max:255',
            'closing_text' => 'nullable|string',
            'cta_button_text' => 'nullable|string|max:100',
            'cta_button_link' => 'nullable|string|max:255',
            'view_catalog_text' => 'nullable|string|max:100',
            'view_catalog_link' => 'nullable|string|max:255',
        ]);

        About::create($this->buildSectionData($request));

        return redirect()->route('admin.about.index')
            ->with('success', 'About page content saved successfully.');
    }

    public function edit($id)
    {
        $record = About::findOrFail($id);
        return view('admin.about.companyOverview.form', compact('record'));
    }

    public function update(Request $request, $id)
    {
        $record = About::findOrFail($id);
        $record->update($this->buildSectionData($request));

        return redirect()->route('admin.about.index')
            ->with('success', 'About page content updated successfully.');
    }

    public function toggleStatus($id)
    {
        $record = About::findOrFail($id);
        $record->status = $record->status === 'active' ? 'inactive' : 'active';
        $record->save();

        return redirect()->route('admin.about.index')
            ->with('success', 'Status updated to ' . ucfirst($record->status) . '.');
    }

    public function destroy($id)
    {
        $record = About::findOrFail($id);
        $record->delete();

        return redirect()->route('admin.about.index')
            ->with('success', 'About page content deleted successfully.');
    }

    /**
     * Structure request inputs into section/block-wise arrays.
     */
    private function buildSectionData(Request $request): array
    {
        // 1. Overview (Who We Are)
        $overviewImages = array_values(array_filter($request->input('existing_overview_images', [])));
        if ($request->hasFile('overview_images')) {
            foreach ($request->file('overview_images') as $file) {
                if ($file && $file->isValid()) {
                    $overviewImages[] = $this->imageService->storeImage($file, 'uploads/about/overview', 800, 75);
                }
            }
        }

        $highlights = array_values(array_filter(
            $request->input('highlights', []),
            fn($item) => !is_null($item) && trim($item) !== ''
        ));

        $overview = [
            'section_heading' => $request->input('section_heading'),
            'who_heading' => $request->input('who_heading'),
            'who_text_1' => $request->input('who_text_1'),
            'who_text_2' => $request->input('who_text_2'),
            'highlights' => $highlights,
            'overview_images' => $overviewImages,
        ];

        // 2. Factory Key Facts / Stats Strip
        $stats = [];
        foreach ($request->input('stats', []) as $stat) {
            $value = trim($stat['value'] ?? '');
            $label = trim($stat['label'] ?? '');
            if ($value !== '' || $label !== '') {
                $stats[] = [
                    'value' => $value,
                    'label' => $label,
                ];
            }
        }

        // 3. Core Commitments
        $commitmentCards = [];
        $rawCommitments = $request->input('cards.commitment', []);
        foreach ($rawCommitments as $i => $card) {
            $imagePath = $card['existing_image'] ?? null;
            if ($request->hasFile("cards.commitment.{$i}.image")) {
                $file = $request->file("cards.commitment.{$i}.image");
                if ($file && $file->isValid()) {
                    $imagePath = $this->imageService->updateImage($file, 'uploads/about/commitments', $imagePath, 800, 75);
                }
            }

            $title = trim($card['title'] ?? '');
            $text = trim($card['text'] ?? '');
            if ($title !== '' || $text !== '' || !empty($imagePath)) {
                $commitmentCards[] = [
                    'title' => $title,
                    'text' => $text,
                    'image' => $imagePath ?: null,
                ];
            }
        }

        $commitments = [
            'label' => $request->input('commitment_label'),
            'heading' => $request->input('commitment_heading'),
            'subtitle' => $request->input('commitment_subtitle'),
            'cards' => $commitmentCards,
        ];

        // 4. Mission & Vision
        $missionVision = [
            'mission_heading' => $request->input('mission_heading'),
            'mission_text' => $request->input('mission_text'),
            'vision_heading' => $request->input('vision_heading'),
            'vision_text' => $request->input('vision_text'),
        ];

        // 5. Why Choose Us
        $whyCards = [];
        $rawWhy = $request->input('cards.why', []);
        foreach ($rawWhy as $i => $card) {
            $iconImagePath = $card['existing_icon_image'] ?? null;
            if ($request->hasFile("cards.why.{$i}.icon_image")) {
                $file = $request->file("cards.why.{$i}.icon_image");
                if ($file && $file->isValid()) {
                    $iconImagePath = $this->imageService->updateImage($file, 'uploads/about/why', $iconImagePath, 200, 80);
                }
            }

            $title = trim($card['title'] ?? '');
            $text = trim($card['text'] ?? '');
            if ($title !== '' || $text !== '' || !empty($iconImagePath)) {
                $whyCards[] = [
                    'title' => $title,
                    'text' => $text,
                    'icon_image' => $iconImagePath ?: null,
                ];
            }
        }

        $whyChooseUs = [
            'label' => $request->input('why_label'),
            'heading' => $request->input('why_heading'),
            'subtitle' => $request->input('why_subtitle'),
            'cards' => $whyCards,
        ];

        // 6. Closing CTA Banner
        $closingCta = [
            'heading' => $request->input('closing_heading'),
            'text' => $request->input('closing_text'),
            'cta_button_text' => $request->input('cta_button_text'),
            'cta_button_link' => $request->input('cta_button_link'),
            'view_catalog_text' => $request->input('view_catalog_text'),
            'view_catalog_link' => $request->input('view_catalog_link'),
        ];

        return [
            'overview' => $overview,
            'stats' => $stats,
            'commitments' => $commitments,
            'mission_vision' => $missionVision,
            'why_choose_us' => $whyChooseUs,
            'closing_cta' => $closingCta,
            'status' => 'active',
        ];
    }
}
