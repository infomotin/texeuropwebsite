<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DigitalProductPassport;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DigitalProductPassportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $passports = DigitalProductPassport::with('product')->latest()->paginate(15);
        return view('admin.dpp.index', compact('passports'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::orderBy('name', 'asc')->get();
        // Generate a random unique UID for ease of use
        $suggestedUid = 'DPP-TX-' . strtoupper(Str::random(8));
        return view('admin.dpp.form', compact('products', 'suggestedUid'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'passport_uid' => 'required|string|unique:digital_product_passports,passport_uid',
            'product_id' => 'nullable|exists:products,id',
            'carbon_footprint' => 'nullable|numeric|min:0',
            'water_footprint' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,draft',
        ]);

        // Process Fiber composition inputs
        $composition = [];
        if ($request->has('composition_fibers')) {
            foreach ($request->input('composition_fibers') as $index => $fiber) {
                $pct = $request->input('composition_percentages')[$index] ?? 0;
                if (!empty($fiber) && $pct > 0) {
                    $composition[] = [
                        'fiber' => $fiber,
                        'pct' => floatval($pct)
                    ];
                }
            }
        }

        // Process Production steps inputs
        $steps = [];
        if ($request->has('step_names')) {
            foreach ($request->input('step_names') as $index => $name) {
                if (!empty($name)) {
                    $steps[] = [
                        'step' => $name,
                        'facility' => $request->input('step_facilities')[$index] ?? '',
                        'location' => $request->input('step_locations')[$index] ?? ''
                    ];
                }
            }
        }

        // Process Certifications array inputs
        $certifications = $request->input('certifications') ?? [];

        $dpp = DigitalProductPassport::create([
            'product_id' => $request->input('product_id'),
            'passport_uid' => $request->input('passport_uid'),
            'material_composition' => $composition,
            'production_steps' => $steps,
            'carbon_footprint' => $request->input('carbon_footprint') ?? 0.00,
            'water_footprint' => $request->input('water_footprint') ?? 0.00,
            'recycling_instructions' => $request->input('recycling_instructions'),
            'eu_representative' => $request->input('eu_representative'),
            'certifications' => $certifications,
            'status' => $request->input('status'),
        ]);

        return redirect()->route('admin.dpp.index')->with('success', 'Digital Product Passport created successfully!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $passport = DigitalProductPassport::findOrFail($id);
        $products = Product::orderBy('name', 'asc')->get();
        return view('admin.dpp.form', compact('passport', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $passport = DigitalProductPassport::findOrFail($id);

        $request->validate([
            'passport_uid' => 'required|string|unique:digital_product_passports,passport_uid,' . $passport->id,
            'product_id' => 'nullable|exists:products,id',
            'carbon_footprint' => 'nullable|numeric|min:0',
            'water_footprint' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,draft',
        ]);

        // Process Fiber composition inputs
        $composition = [];
        if ($request->has('composition_fibers')) {
            foreach ($request->input('composition_fibers') as $index => $fiber) {
                $pct = $request->input('composition_percentages')[$index] ?? 0;
                if (!empty($fiber) && $pct > 0) {
                    $composition[] = [
                        'fiber' => $fiber,
                        'pct' => floatval($pct)
                    ];
                }
            }
        }

        // Process Production steps inputs
        $steps = [];
        if ($request->has('step_names')) {
            foreach ($request->input('step_names') as $index => $name) {
                if (!empty($name)) {
                    $steps[] = [
                        'step' => $name,
                        'facility' => $request->input('step_facilities')[$index] ?? '',
                        'location' => $request->input('step_locations')[$index] ?? ''
                    ];
                }
            }
        }

        // Process Certifications array inputs
        $certifications = $request->input('certifications') ?? [];

        $passport->update([
            'product_id' => $request->input('product_id'),
            'passport_uid' => $request->input('passport_uid'),
            'material_composition' => $composition,
            'production_steps' => $steps,
            'carbon_footprint' => $request->input('carbon_footprint') ?? 0.00,
            'water_footprint' => $request->input('water_footprint') ?? 0.00,
            'recycling_instructions' => $request->input('recycling_instructions'),
            'eu_representative' => $request->input('eu_representative'),
            'certifications' => $certifications,
            'status' => $request->input('status'),
        ]);

        return redirect()->route('admin.dpp.index')->with('success', 'Digital Product Passport updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $passport = DigitalProductPassport::findOrFail($id);
        $passport->delete();

        return redirect()->route('admin.dpp.index')->with('success', 'Digital Product Passport deleted successfully!');
    }
}
