<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FactoryTour;
use App\Services\ImageService;
use Illuminate\Http\Request;

class FactoryTourController extends Controller
{
    public function __construct(protected ImageService $imageService)
    {
    }

    public function index()
    {
        $factoryTours = FactoryTour::latest()->get();
        return view('admin.about.factoryTour.index', compact('factoryTours'));
    }

    public function create()
    {
        return view('admin.about.factoryTour.form');
    }

    public function store(Request $request)
    {
        $this->validateFactoryTourRequest($request);

        FactoryTour::create($this->buildSectionData($request));

        return redirect()->route('admin.factory-tour.index')
            ->with('success', 'Factory Tour page content saved successfully.');
    }

    public function edit($id)
    {
        $record = FactoryTour::findOrFail($id);
        return view('admin.about.factoryTour.form', compact('record'));
    }

    public function update(Request $request, $id)
    {
        $this->validateFactoryTourRequest($request);

        $record = FactoryTour::findOrFail($id);
        $record->update($this->buildSectionData($request));

        return redirect()->route('admin.factory-tour.index')
            ->with('success', 'Factory Tour page content updated successfully.');
    }

    public function toggleStatus($id)
    {
        $record = FactoryTour::findOrFail($id);
        $record->status = $record->status === 'active' ? 'inactive' : 'active';
        $record->save();

        return redirect()->route('admin.factory-tour.index')
            ->with('success', 'Status updated to ' . ucfirst($record->status) . '.');
    }

    public function destroy($id)
    {
        $record = FactoryTour::findOrFail($id);
        $record->delete();

        return redirect()->route('admin.factory-tour.index')
            ->with('success', 'Factory Tour page content deleted successfully.');
    }

    private function validateFactoryTourRequest(Request $request): void
    {
        $request->validate([
            'intro_label' => 'required|string|max:255',
            'intro_heading' => 'required|string|max:255',
            'intro_text_1' => 'nullable|string',
            'intro_text_2' => 'nullable|string',
            'highlights' => 'nullable|array',
            'highlights.*' => 'nullable|string|max:255',
            'video_title' => 'nullable|string|max:255',
            'video_sub' => 'nullable|string|max:255',
            'video_duration' => 'nullable|string|max:50',
            'video_url' => 'nullable|string|max:500',
            'video_thumbnail' => 'nullable|image|max:5120',

            'stats_label' => 'nullable|string|max:255',
            'stats_heading' => 'nullable|string|max:255',
            'stats' => 'nullable|array',
            'stats.*.icon' => 'nullable|string|max:100',
            'stats.*.value' => 'nullable|string|max:100',
            'stats.*.label' => 'nullable|string|max:255',

            'journey_label' => 'nullable|string|max:255',
            'journey_heading' => 'nullable|string|max:255',
            'journey_subtitle' => 'nullable|string',
            'stages' => 'nullable|array',
            'stages.*.tag' => 'nullable|string|max:255',
            'stages.*.title' => 'nullable|string|max:255',
            'stages.*.subtitle' => 'nullable|string|max:255',
            'stages.*.desc' => 'nullable|string',
            'stages.*.specs_text' => 'nullable|string',
            'stages.*.image' => 'nullable|image|max:5120',

            'gallery_label' => 'nullable|string|max:255',
            'gallery_heading' => 'nullable|string|max:255',
            'gallery_subtitle' => 'nullable|string',
            'gallery' => 'nullable|array',
            'gallery.*.category' => 'nullable|string|max:100',
            'gallery.*.title' => 'nullable|string|max:255',
            'gallery.*.image' => 'nullable|image|max:5120',

            'equipment_label' => 'nullable|string|max:255',
            'equipment_heading' => 'nullable|string|max:255',
            'equipment' => 'nullable|array',
            'equipment.*.icon' => 'nullable|string|max:100',
            'equipment.*.title' => 'nullable|string|max:255',
            'equipment.*.subtitle' => 'nullable|string|max:255',
            'equipment.*.desc' => 'nullable|string',
            'equipment.*.badges_text' => 'nullable|string|max:500',

            'safety_label' => 'nullable|string|max:255',
            'safety_heading' => 'nullable|string|max:255',
            'safety' => 'nullable|array',
            'safety.*.icon' => 'nullable|string|max:100',
            'safety.*.title' => 'nullable|string|max:255',
            'safety.*.text' => 'nullable|string',

            'cta_heading' => 'nullable|string|max:255',
            'cta_text' => 'nullable|string',
            'cta_primary_text' => 'nullable|string|max:100',
            'cta_primary_link' => 'nullable|string|max:255',
            'cta_secondary_text' => 'nullable|string|max:100',
            'cta_secondary_link' => 'nullable|string|max:255',
        ], [], [
            'intro_label' => 'Eyebrow Label',
            'intro_heading' => 'Main Heading',
        ]);
    }

    private function buildSectionData(Request $request): array
    {
        // 1. Overview & Virtual Tour Video
        $videoThumbnail = $request->input('existing_video_thumbnail');
        if ($request->hasFile('video_thumbnail')) {
            $file = $request->file('video_thumbnail');
            if ($file && $file->isValid()) {
                $videoThumbnail = $this->imageService->updateImage(
                    $file,
                    'uploads/factory-tour/overview',
                    $videoThumbnail,
                    1200,
                    75
                );
            }
        }

        $highlights = array_values(array_filter(
            $request->input('highlights', []),
            fn($item) => !is_null($item) && trim($item) !== ''
        ));

        $overview = [
            'intro_label' => $request->input('intro_label'),
            'intro_heading' => $request->input('intro_heading'),
            'intro_text_1' => $request->input('intro_text_1'),
            'intro_text_2' => $request->input('intro_text_2'),
            'highlights' => $highlights,
            'video_title' => $request->input('video_title'),
            'video_sub' => $request->input('video_sub'),
            'video_duration' => $request->input('video_duration'),
            'video_url' => $request->input('video_url'),
            'video_thumbnail' => $videoThumbnail ?: null,
        ];

        // 2. Facility Metrics
        $statItems = [];
        foreach ($request->input('stats', []) as $stat) {
            $value = trim($stat['value'] ?? '');
            $label = trim($stat['label'] ?? '');
            $icon = trim($stat['icon'] ?? '');
            if ($value !== '' || $label !== '') {
                $statItems[] = [
                    'icon' => $icon ?: 'fa-solid fa-chart-simple',
                    'value' => $value,
                    'label' => $label,
                ];
            }
        }
        $stats = [
            'label' => $request->input('stats_label'),
            'heading' => $request->input('stats_heading'),
            'items' => $statItems,
        ];

        // 3. Interactive Production Journey
        $stages = [];
        foreach ($request->input('stages', []) as $i => $stage) {
            $imagePath = $stage['existing_image'] ?? null;
            if ($request->hasFile("stages.{$i}.image")) {
                $file = $request->file("stages.{$i}.image");
                if ($file && $file->isValid()) {
                    $imagePath = $this->imageService->updateImage(
                        $file,
                        'uploads/factory-tour/stages',
                        $imagePath,
                        1000,
                        75
                    );
                }
            }

            $title = trim($stage['title'] ?? '');
            $desc = trim($stage['desc'] ?? '');
            $specs = array_values(array_filter(
                array_map('trim', preg_split('/\r\n|\r|\n/', $stage['specs_text'] ?? '')),
                fn($s) => $s !== ''
            ));

            if ($title !== '' || $desc !== '' || !empty($imagePath)) {
                $stages[] = [
                    'tag' => trim($stage['tag'] ?? ''),
                    'title' => $title,
                    'subtitle' => trim($stage['subtitle'] ?? ''),
                    'desc' => $desc,
                    'image' => $imagePath ?: null,
                    'specs' => $specs,
                ];
            }
        }
        $journey = [
            'label' => $request->input('journey_label'),
            'heading' => $request->input('journey_heading'),
            'subtitle' => $request->input('journey_subtitle'),
            'stages' => $stages,
        ];

        // 4. Photo Gallery
        $galleryItems = [];
        foreach ($request->input('gallery', []) as $i => $item) {
            $imagePath = $item['existing_image'] ?? null;
            if ($request->hasFile("gallery.{$i}.image")) {
                $file = $request->file("gallery.{$i}.image");
                if ($file && $file->isValid()) {
                    $imagePath = $this->imageService->updateImage(
                        $file,
                        'uploads/factory-tour/gallery',
                        $imagePath,
                        1200,
                        75
                    );
                }
            }

            $title = trim($item['title'] ?? '');
            $category = trim($item['category'] ?? '');
            if ($title !== '' || $category !== '' || !empty($imagePath)) {
                $galleryItems[] = [
                    'category' => $category ?: 'Production',
                    'title' => $title,
                    'image' => $imagePath ?: null,
                ];
            }
        }
        $gallery = [
            'label' => $request->input('gallery_label'),
            'heading' => $request->input('gallery_heading'),
            'subtitle' => $request->input('gallery_subtitle'),
            'items' => $galleryItems,
        ];

        // 5. Equipment / Machinery & Production Capacity
        $equipmentCards = [];
        foreach ($request->input('equipment', []) as $card) {
            $title = trim($card['title'] ?? '');
            $desc = trim($card['desc'] ?? '');
            $badges = array_values(array_filter(
                array_map('trim', explode(',', $card['badges_text'] ?? '')),
                fn($b) => $b !== ''
            ));

            if ($title !== '' || $desc !== '') {
                $equipmentCards[] = [
                    'icon' => trim($card['icon'] ?? '') ?: 'fa-solid fa-gears',
                    'title' => $title,
                    'subtitle' => trim($card['subtitle'] ?? ''),
                    'desc' => $desc,
                    'badges' => $badges,
                ];
            }
        }
        $equipment = [
            'label' => $request->input('equipment_label'),
            'heading' => $request->input('equipment_heading'),
            'cards' => $equipmentCards,
        ];

        // 6. Safety, Welfare & Environmental Care
        $safetyCards = [];
        foreach ($request->input('safety', []) as $card) {
            $title = trim($card['title'] ?? '');
            $text = trim($card['text'] ?? '');
            if ($title !== '' || $text !== '') {
                $safetyCards[] = [
                    'icon' => trim($card['icon'] ?? '') ?: 'fa-solid fa-shield-halved',
                    'title' => $title,
                    'text' => $text,
                ];
            }
        }
        $safety = [
            'label' => $request->input('safety_label'),
            'heading' => $request->input('safety_heading'),
            'cards' => $safetyCards,
        ];

        // 7. Closing CTA
        $closingCta = [
            'heading' => $request->input('cta_heading'),
            'text' => $request->input('cta_text'),
            'primary_text' => $request->input('cta_primary_text'),
            'primary_link' => $request->input('cta_primary_link'),
            'secondary_text' => $request->input('cta_secondary_text'),
            'secondary_link' => $request->input('cta_secondary_link'),
        ];

        return [
            'overview' => $overview,
            'stats' => $stats,
            'journey' => $journey,
            'gallery' => $gallery,
            'equipment' => $equipment,
            'safety' => $safety,
            'closing_cta' => $closingCta,
            'status' => 'active',
        ];
    }
}
