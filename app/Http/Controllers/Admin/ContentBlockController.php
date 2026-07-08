<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentBlock;
use Illuminate\Http\Request;

class ContentBlockController extends Controller
{
    protected array $groups = [
        'sustainability_pillar' => 'Sustainability Pillars',
        'certification' => 'Certifications',
        'office_location' => 'Office Locations',
        'report' => 'Sustainability Reports',
        'policy' => 'Environmental Policies',
        'home_hero' => 'Homepage - Hero',
        'home_stats' => 'Homepage - Hero Stats',
        'home_trust' => 'Homepage - Trust Bar',
        'home_about' => 'Homepage - About',
        'home_process' => 'Homepage - Manufacturing Process',
        'home_why_bd' => 'Homepage - Why Bangladesh',
        'home_sustainability' => 'Homepage - Sustainability',
        'home_cta' => 'Homepage - CTA',
        'footer_stat' => 'Footer - Stats',
        'cert_banner' => 'Certification Banner',
        'industry_hero' => 'Industry - Hero',
        'industry_timeline' => 'Industry - Timeline',
        'industry_advantage' => 'Industry - Advantages',
        'industry_segment' => 'Industry - Product Segments',
        'industry_cta' => 'Industry - CTA',
        'supply_hero' => 'Supply Chain - Hero',
        'supply_process' => 'Supply Chain - Process Steps',
        'supply_quality' => 'Supply Chain - Quality Cards',
        'supply_integration' => 'Supply Chain - Vertical Integration',
        'supply_cta' => 'Supply Chain - CTA',
        'cert_hero' => 'Certifications - Hero',
        'cert_compliance' => 'Certifications - Compliance Cards',
        'cert_cta' => 'Certifications - CTA',
        'contact_hero' => 'Contact - Hero',
        'contact_info' => 'Contact - Info Cards',
        'catalog_hero' => 'Catalog - Hero',
        'catalog_cta' => 'Catalog - CTA',
        'resource_hero' => 'Resources - Hero',
        'resource_cta' => 'Resources - CTA',
        'sustain_hero' => 'Sustainability - Hero',
        'sustain_policy' => 'Sustainability - Policies',
        'sustain_cta' => 'Sustainability - CTA',
        'supplier_hero' => 'Supplier Directory - Hero',
        'supplier_cta' => 'Supplier Directory - CTA',
    ];

    public function index(Request $request)
    {
        $group = $request->get('group', 'sustainability_pillar');
        $blocks = ContentBlock::group($group)->ordered()->get();
        return view('admin.content-blocks.index', compact('blocks', 'group'));
    }

    public function create(Request $request)
    {
        $group = $request->get('group', 'sustainability_pillar');
        return view('admin.content-blocks.form', compact('group'))->with('block', null);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'group' => 'required|string',
            'key' => 'required|string|unique:content_blocks,key',
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'subtitle' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:255',
            'url' => 'nullable|string|max:255',
            'sort_order' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ]);

        ContentBlock::create($data);

        return redirect()->route('admin.content-blocks.index', ['group' => $data['group']])
            ->with('success', 'Content block created successfully.');
    }

    public function edit(ContentBlock $content_block)
    {
        $group = $content_block->group;
        return view('admin.content-blocks.form', [
            'block' => $content_block,
            'group' => $group
        ]);
    }

    public function update(Request $request, ContentBlock $content_block)
    {
        $data = $request->validate([
            'group' => 'required|string',
            'key' => 'required|string|unique:content_blocks,key,' . $content_block->id,
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'subtitle' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:255',
            'url' => 'nullable|string|max:255',
            'sort_order' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $content_block->update($data);

        return redirect()->route('admin.content-blocks.index', ['group' => $data['group']])
            ->with('success', 'Content block updated successfully.');
    }

    public function destroy(ContentBlock $content_block)
    {
        $group = $content_block->group;
        $content_block->delete();

        return redirect()->route('admin.content-blocks.index', ['group' => $group])
            ->with('success', 'Content block deleted successfully.');
    }
}
