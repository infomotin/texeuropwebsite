<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomFieldDefinition;
use Illuminate\Http\Request;

class CustomFieldController extends Controller
{
    /**
     * Display a listing of custom fields grouped by module.
     */
    public function index()
    {
        $fieldsGrouped = CustomFieldDefinition::orderBy('module')
            ->orderBy('order')
            ->get()
            ->groupBy('module');

        $modules = [
            'posts' => ['label' => 'Posts', 'frontend' => 'Blog listing & single post pages'],
            'sliders' => ['label' => 'Sliders', 'frontend' => 'Homepage hero / banner sliders'],
            'pages' => ['label' => 'Pages', 'frontend' => 'About, Contact, Services & custom pages'],
            'notices' => ['label' => 'Notices & Announcements', 'frontend' => 'Notice board on homepage & notice archive'],
            'header_banners' => ['label' => 'Header Banners', 'frontend' => 'Top banner on each page'],
            'footer_contents' => ['label' => 'Footer Content', 'frontend' => 'Footer widgets & bottom bar'],
            'contact_configs' => ['label' => 'Contact Configurations', 'frontend' => 'Contact page info & embedded map'],
            'job_circulars' => ['label' => 'Job Circulars', 'frontend' => 'Careers listing & job detail pages'],
            'live_data_plans' => ['label' => 'Live Data Planner', 'frontend' => 'Interactive plan/data sections'],
            'image_galleries' => ['label' => 'Image Gallery', 'frontend' => 'Gallery album & lightbox pages'],
            'video_galleries' => ['label' => 'Video Gallery', 'frontend' => 'Video gallery & single video pages'],
        ];

        return view('admin.custom_fields.index', compact('fieldsGrouped', 'modules'));
    }

    /**
     * Store a newly created custom field definition.
     */
    public function store(Request $request)
    {
        $request->validate([
            'module' => 'required|string',
            'field_name' => 'required|string|regex:/^[a-z0-9_]+$/|max:50',
            'field_label' => 'required|string|max:100',
            'field_type' => 'required|string|in:text,textarea,select,file,date,number,boolean',
            'options' => 'nullable|string',
            'validation_rules' => 'nullable|string|max:255',
            'order' => 'required|integer',
        ], [
            'field_name.regex' => 'The field name must contain only lowercase letters, numbers, and underscores.'
        ]);

        // Check if field already exists for this module
        $exists = CustomFieldDefinition::where('module', $request->module)
            ->where('field_name', $request->field_name)
            ->exists();

        if ($exists) {
            return back()->with('error', 'A field with this name already exists for this module.')->withInput();
        }

        CustomFieldDefinition::create($request->all());

        return redirect()->route('admin.custom_fields.index')
            ->with('success', 'Custom field definition created successfully.');
    }

    /**
     * Show form to edit the custom field.
     */
    public function edit(CustomFieldDefinition $customField)
    {
        $modules = [
            'posts' => ['label' => 'Posts', 'frontend' => 'Blog listing & single post pages'],
            'sliders' => ['label' => 'Sliders', 'frontend' => 'Homepage hero / banner sliders'],
            'pages' => ['label' => 'Pages', 'frontend' => 'About, Contact, Services & custom pages'],
            'notices' => ['label' => 'Notices & Announcements', 'frontend' => 'Notice board on homepage & notice archive'],
            'header_banners' => ['label' => 'Header Banners', 'frontend' => 'Top banner on each page'],
            'footer_contents' => ['label' => 'Footer Content', 'frontend' => 'Footer widgets & bottom bar'],
            'contact_configs' => ['label' => 'Contact Configurations', 'frontend' => 'Contact page info & embedded map'],
            'job_circulars' => ['label' => 'Job Circulars', 'frontend' => 'Careers listing & job detail pages'],
            'live_data_plans' => ['label' => 'Live Data Planner', 'frontend' => 'Interactive plan/data sections'],
            'image_galleries' => ['label' => 'Image Gallery', 'frontend' => 'Gallery album & lightbox pages'],
            'video_galleries' => ['label' => 'Video Gallery', 'frontend' => 'Video gallery & single video pages'],
        ];

        return view('admin.custom_fields.edit', compact('customField', 'modules'));
    }

    /**
     * Update the custom field.
     */
    public function update(Request $request, CustomFieldDefinition $customField)
    {
        $request->validate([
            'field_label' => 'required|string|max:100',
            'field_type' => 'required|string|in:text,textarea,select,file,date,number,boolean',
            'options' => 'nullable|string',
            'validation_rules' => 'nullable|string|max:255',
            'order' => 'required|integer',
        ]);

        $customField->update($request->only(['field_label', 'field_type', 'options', 'validation_rules', 'order']));

        return redirect()->route('admin.custom_fields.index')
            ->with('success', 'Custom field definition updated successfully.');
    }

    /**
     * Remove the specified custom field from storage.
     */
    public function destroy(CustomFieldDefinition $customField)
    {
        $customField->delete();

        return redirect()->route('admin.custom_fields.index')
            ->with('success', 'Custom field definition deleted successfully.');
    }
}
