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
            'posts' => 'Posts',
            'sliders' => 'Sliders',
            'pages' => 'Pages',
            'notices' => 'Notices & Announcements',
            'header_banners' => 'Header Banners',
            'footer_contents' => 'Footer Content',
            'contact_configs' => 'Contact Configurations',
            'job_circulars' => 'Job Circulars',
            'live_data_plans' => 'Live Data Planner',
            'image_galleries' => 'Image Gallery',
            'video_galleries' => 'Video Gallery',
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
            'posts' => 'Posts',
            'sliders' => 'Sliders',
            'pages' => 'Pages',
            'notices' => 'Notices & Announcements',
            'header_banners' => 'Header Banners',
            'footer_contents' => 'Footer Content',
            'contact_configs' => 'Contact Configurations',
            'job_circulars' => 'Job Circulars',
            'live_data_plans' => 'Live Data Planner',
            'image_galleries' => 'Image Gallery',
            'video_galleries' => 'Video Gallery',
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
