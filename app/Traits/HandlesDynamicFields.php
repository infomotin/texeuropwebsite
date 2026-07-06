<?php

namespace App\Traits;

use App\Models\CustomFieldDefinition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

trait HandlesDynamicFields
{
    /**
     * Dynamically validate custom fields based on definitions.
     */
    protected function validateDynamicFields(Request $request, string $module): array
    {
        $definitions = CustomFieldDefinition::where('module', $module)->get();
        $rules = [];

        foreach ($definitions as $def) {
            if ($def->validation_rules) {
                // Map the validation rule to the array structure: custom_fields.field_name
                $rules["custom_fields.{$def->field_name}"] = $def->validation_rules;
            } else {
                $rules["custom_fields.{$def->field_name}"] = 'nullable';
            }
        }

        if (empty($rules)) {
            return [];
        }

        // Custom validation messages to show readable labels
        $customAttributes = [];
        foreach ($definitions as $def) {
            $customAttributes["custom_fields.{$def->field_name}"] = $def->field_label;
        }

        return $request->validate($rules, [], $customAttributes);
    }

    /**
     * Process custom fields inputs, handling uploads, and returning the clean array.
     */
    protected function processDynamicFields(Request $request, string $module, ?array $existingValues = []): array
    {
        $definitions = CustomFieldDefinition::where('module', $module)->get();
        $inputs = $request->input('custom_fields', []);
        $files = $request->file('custom_fields', []);
        $existingValues = $existingValues ?: [];

        $finalValues = [];

        foreach ($definitions as $def) {
            $fieldName = $def->field_name;

            // 1. File Type
            if ($def->field_type === 'file') {
                if (isset($files[$fieldName]) && $request->hasFile("custom_fields.{$fieldName}")) {
                    // Delete old file if exists
                    if (!empty($existingValues[$fieldName])) {
                        Storage::disk('public')->delete($existingValues[$fieldName]);
                    }
                    // Save new file
                    $path = optimizeUploadedImage($request->file("custom_fields.{$fieldName}"), 'uploads/dynamic');
                    $finalValues[$fieldName] = $path;
                } else {
                    // Keep existing file path
                    $finalValues[$fieldName] = $existingValues[$fieldName] ?? null;
                }
            }
            // 2. Boolean Type
            elseif ($def->field_type === 'boolean') {
                $finalValues[$fieldName] = (bool)($inputs[$fieldName] ?? false);
            }
            // 3. Other Input Types
            else {
                $finalValues[$fieldName] = $inputs[$fieldName] ?? null;
            }
        }

        return $finalValues;
    }
}
