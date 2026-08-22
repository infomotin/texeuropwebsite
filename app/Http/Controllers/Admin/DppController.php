<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DppBuyer;
use App\Models\DppProductCategory;
use App\Models\DppProductSubcategory;
use App\Models\DppProduct;
use App\Models\DppSupplier;
use App\Models\DppPassport;
use App\Models\DppMaterial;
use App\Models\DppCertification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class DppController extends Controller
{
    /**
     * Display a listing of passports.
     */
    public function index()
    {
        $passports = DppPassport::with(['buyer', 'product.category', 'product.subcategory', 'materials.supplier', 'certifications'])
            ->latest()
            ->paginate(15);
        return view('admin.dpp.index', compact('passports'));
    }

    /**
     * Show the form for creating a new passport.
     */
    public function create()
    {
        $buyers = DppBuyer::orderBy('name')->get();
        $categories = DppProductCategory::with('subcategories')->orderBy('name')->get();
        $suppliers = DppSupplier::orderBy('name')->get();
        $suggestedUid = 'DPP-TX-' . strtoupper(Str::random(8));
        return view('admin.dpp.form', compact('buyers', 'categories', 'suppliers', 'suggestedUid'));
    }

    /**
     * Store a newly created passport.
     */
    public function store(Request $request)
    {
        $request->validate([
            'passport_uid' => 'required|string|unique:dpp_passports,passport_uid',
            'buyer_id' => 'nullable|exists:dpp_buyers,id',
            'category_id' => 'nullable|exists:dpp_product_categories,id',
            'subcategory_id' => 'nullable|exists:dpp_product_subcategories,id',
            'product_name' => 'required|string|max:255',
            'product_sku' => 'nullable|string|max:255',
            'order_no' => 'nullable|string|max:255',
            'style' => 'nullable|string|max:255',
            'product_description' => 'nullable|string',
            'product_image' => 'nullable|image|max:2048',
            'carbon_footprint' => 'nullable|numeric|min:0',
            'water_footprint' => 'nullable|numeric|min:0',
            'recycling_instructions' => 'nullable|string',
            'eu_representative' => 'nullable|string|max:255',
            'status' => 'required|in:active,draft',
        ]);

        // Handle product image upload
        $productImagePath = null;
        if ($request->hasFile('product_image')) {
            $productImagePath = $request->file('product_image')->store('dpp/products', 'public');
        }

        // Create product
        $product = DppProduct::create([
            'category_id' => $request->category_id,
            'subcategory_id' => $request->subcategory_id,
            'name' => $request->product_name,
            'sku' => $request->product_sku,
            'order_no' => $request->order_no,
            'style' => $request->style,
            'description' => $request->product_description,
            'product_image' => $productImagePath,
        ]);

        // Create passport
        $passport = DppPassport::create([
            'passport_uid' => $request->passport_uid,
            'buyer_id' => $request->buyer_id,
            'product_id' => $product->id,
            'carbon_footprint' => $request->carbon_footprint ?? 0,
            'water_footprint' => $request->water_footprint ?? 0,
            'recycling_instructions' => $request->recycling_instructions,
            'eu_representative' => $request->eu_representative,
            'status' => $request->status,
        ]);

        // Process materials
        if ($request->has('material_types')) {
            foreach ($request->material_types as $i => $type) {
                if (empty($type) || empty($request->material_names[$i] ?? '')) continue;

                $certFile = null;
                $certName = null;
                if (!empty($request->material_cert_files[$i])) {
                    $certFile = $request->material_cert_files[$i]->store('dpp/certificates', 'public');
                    $certName = $request->material_cert_names[$i] ?? $request->material_cert_files[$i]->getClientOriginalName();
                }

                DppMaterial::create([
                    'passport_id' => $passport->id,
                    'supplier_id' => $request->material_suppliers[$i] ?? null,
                    'material_type' => $type,
                    'material_name' => $request->material_names[$i],
                    'origin_country' => $request->material_origins[$i] ?? null,
                    'chemical_name' => $request->material_chemicals[$i] ?? null,
                    'chemical_origin_country' => $request->material_chemical_origins[$i] ?? null,
                    'certificate_file' => $certFile,
                    'certificate_name' => $certName,
                    'percentage' => $request->material_percentages[$i] ?? null,
                    'notes' => $request->material_notes[$i] ?? null,
                ]);
            }
        }

        // Process certifications
        if ($request->has('cert_names')) {
            foreach ($request->cert_names as $i => $name) {
                if (empty($name)) continue;

                $certFile = null;
                if (!empty($request->cert_files[$i])) {
                    $certFile = $request->cert_files[$i]->store('dpp/certificates', 'public');
                }

                DppCertification::create([
                    'passport_id' => $passport->id,
                    'certificate_name' => $name,
                    'issuing_body' => $request->cert_bodies[$i] ?? null,
                    'certificate_file' => $certFile,
                    'valid_until' => $request->cert_valid_until[$i] ?? null,
                ]);
            }
        }

        return redirect()->route('admin.dpp.index')
            ->with('success', 'Digital Product Passport created successfully!');
    }

    /**
     * Show the form for editing a passport.
     */
    public function edit($id)
    {
        $passport = DppPassport::with(['buyer', 'product.category', 'product.subcategory', 'materials.supplier', 'certifications'])
            ->findOrFail($id);
        $buyers = DppBuyer::orderBy('name')->get();
        $categories = DppProductCategory::with('subcategories')->orderBy('name')->get();
        $suppliers = DppSupplier::orderBy('name')->get();
        $suggestedUid = null;
        return view('admin.dpp.form', compact('passport', 'buyers', 'categories', 'suppliers', 'suggestedUid'));
    }

    /**
     * Update the specified passport.
     */
    public function update(Request $request, $id)
    {
        $passport = DppPassport::findOrFail($id);

        $request->validate([
            'passport_uid' => 'required|string|unique:dpp_passports,passport_uid,' . $passport->id,
            'buyer_id' => 'nullable|exists:dpp_buyers,id',
            'category_id' => 'nullable|exists:dpp_product_categories,id',
            'subcategory_id' => 'nullable|exists:dpp_product_subcategories,id',
            'product_name' => 'required|string|max:255',
            'product_sku' => 'nullable|string|max:255',
            'order_no' => 'nullable|string|max:255',
            'style' => 'nullable|string|max:255',
            'product_description' => 'nullable|string',
            'product_image' => 'nullable|image|max:2048',
            'carbon_footprint' => 'nullable|numeric|min:0',
            'water_footprint' => 'nullable|numeric|min:0',
            'recycling_instructions' => 'nullable|string',
            'eu_representative' => 'nullable|string|max:255',
            'status' => 'required|in:active,draft',
        ]);

        // Handle product image upload
        $productImagePath = null;
        if ($request->hasFile('product_image')) {
            // Delete old product image if exists
            if ($passport->product && $passport->product->product_image) {
                Storage::disk('public')->delete($passport->product->product_image);
            }
            $productImagePath = $request->file('product_image')->store('dpp/products', 'public');
        }

        // Update or create product
        $product = $passport->product;
        if ($product) {
            $productData = [
                'category_id' => $request->category_id,
                'subcategory_id' => $request->subcategory_id,
                'name' => $request->product_name,
                'sku' => $request->product_sku,
                'order_no' => $request->order_no,
                'style' => $request->style,
                'description' => $request->product_description,
            ];
            if ($productImagePath) {
                $productData['product_image'] = $productImagePath;
            }
            $product->update($productData);
        } else {
            $product = DppProduct::create([
                'category_id' => $request->category_id,
                'subcategory_id' => $request->subcategory_id,
                'name' => $request->product_name,
                'sku' => $request->product_sku,
                'order_no' => $request->order_no,
                'style' => $request->style,
                'description' => $request->product_description,
                'product_image' => $productImagePath,
            ]);
            $passport->product_id = $product->id;
        }

        $passport->update([
            'passport_uid' => $request->passport_uid,
            'buyer_id' => $request->buyer_id,
            'carbon_footprint' => $request->carbon_footprint ?? 0,
            'water_footprint' => $request->water_footprint ?? 0,
            'recycling_instructions' => $request->recycling_instructions,
            'eu_representative' => $request->eu_representative,
            'status' => $request->status,
        ]);

        // Re-sync materials: delete existing, recreate
        $passport->materials()->delete();
        if ($request->has('material_types')) {
            foreach ($request->material_types as $i => $type) {
                if (empty($type) || empty($request->material_names[$i] ?? '')) continue;

                $certFile = null;
                $certName = null;
                if (!empty($request->material_cert_files[$i])) {
                    $certFile = $request->material_cert_files[$i]->store('dpp/certificates', 'public');
                    $certName = $request->material_cert_names[$i] ?? $request->material_cert_files[$i]->getClientOriginalName();
                }

                DppMaterial::create([
                    'passport_id' => $passport->id,
                    'supplier_id' => $request->material_suppliers[$i] ?? null,
                    'material_type' => $type,
                    'material_name' => $request->material_names[$i],
                    'origin_country' => $request->material_origins[$i] ?? null,
                    'chemical_name' => $request->material_chemicals[$i] ?? null,
                    'chemical_origin_country' => $request->material_chemical_origins[$i] ?? null,
                    'certificate_file' => $certFile,
                    'certificate_name' => $certName,
                    'percentage' => $request->material_percentages[$i] ?? null,
                    'notes' => $request->material_notes[$i] ?? null,
                ]);
            }
        }

        // Re-sync certifications
        $passport->certifications()->delete();
        if ($request->has('cert_names')) {
            foreach ($request->cert_names as $i => $name) {
                if (empty($name)) continue;

                $certFile = null;
                if (!empty($request->cert_files[$i])) {
                    $certFile = $request->cert_files[$i]->store('dpp/certificates', 'public');
                }

                DppCertification::create([
                    'passport_id' => $passport->id,
                    'certificate_name' => $name,
                    'issuing_body' => $request->cert_bodies[$i] ?? null,
                    'certificate_file' => $certFile,
                    'valid_until' => $request->cert_valid_until[$i] ?? null,
                ]);
            }
        }

        return redirect()->route('admin.dpp.index')
            ->with('success', 'Digital Product Passport updated successfully!');
    }

    /**
     * Remove the specified passport.
     */
    public function destroy($id)
    {
        $passport = DppPassport::findOrFail($id);

        // Clean up product image file
        if ($passport->product && $passport->product->product_image) {
            Storage::disk('public')->delete($passport->product->product_image);
        }

        // Clean up certificate files from materials and certifications
        $passport->materials->each(function ($material) {
            if ($material->certificate_file) {
                Storage::disk('public')->delete($material->certificate_file);
            }
        });
        $passport->certifications->each(function ($cert) {
            if ($cert->certificate_file) {
                Storage::disk('public')->delete($cert->certificate_file);
            }
        });

        $passport->materials()->delete();
        $passport->certifications()->delete();
        $passport->product()->delete();
        $passport->delete();

        return redirect()->route('admin.dpp.index')
            ->with('success', 'Digital Product Passport deleted successfully!');
    }

    // ---- Subcategory AJAX ----
    public function getSubcategories($categoryId)
    {
        $subcategories = DppProductSubcategory::where('category_id', $categoryId)->orderBy('name')->get();
        return response()->json($subcategories);
    }

    // ---- Excel Import ----

    /**
     * Show the import form.
     */
    public function importForm()
    {
        $categories = DppProductCategory::orderBy('name')->get();
        $subcategories = DppProductSubcategory::with('category')->orderBy('name')->get();
        $buyers = DppBuyer::orderBy('name')->get();
        $suppliers = DppSupplier::orderBy('name')->get();
        return view('admin.dpp.import', compact('categories', 'subcategories', 'buyers', 'suppliers'));
    }

    /**
     * Download Excel template with example data.
     */
    public function downloadTemplate()
    {
        $now = now();
        $fileName = 'dpp_import_template_' . $now->format('Ymd_His') . '.xlsx';

        $response = response()->streamDownload(function () {
            $writer = new \OpenSpout\Writer\XLSX\Writer();
            $writer->openToFile('php://output');

            // Header row
            $headerCells = [
                self::cell('Passport UID *'),
                self::cell('Buyer Name'),
                self::cell('Product Name *'),
                self::cell('SKU'),
                self::cell('Order No.'),
                self::cell('Style'),
                self::cell('Category'),
                self::cell('Subcategory'),
                self::cell('Description'),
                self::cell('Product Image Filename'),
                self::cell('Carbon Footprint (kg CO2e)'),
                self::cell('Water Footprint (Liters)'),
                self::cell('Recycling Instructions'),
                self::cell('EU Representative'),
                self::cell('Status (active/draft)'),
                self::cell('Material 1 Type'),
                self::cell('Material 1 Name'),
                self::cell('Material 1 Origin'),
                self::cell('Material 1 %'),
                self::cell('Material 1 Supplier Name'),
                self::cell('Material 1 Cert Name'),
                self::cell('Material 2 Type'),
                self::cell('Material 2 Name'),
                self::cell('Material 2 Origin'),
                self::cell('Material 2 %'),
                self::cell('Material 2 Supplier Name'),
                self::cell('Material 2 Cert Name'),
                self::cell('Certification 1 Name'),
                self::cell('Certification 1 Issuing Body'),
                self::cell('Certification 1 Valid Until'),
                self::cell('Certification 2 Name'),
                self::cell('Certification 2 Issuing Body'),
                self::cell('Certification 2 Valid Until'),
            ];
            $writer->addRow(new \OpenSpout\Common\Entity\Row($headerCells));

            // Example row 1
            $row1 = [
                self::cell('DPP-TX-DEMO-001'),
                self::cell('H&M'),
                self::cell('GOTS Organic Cotton Polo Shirt'),
                self::cell('TE-KW-POLO-001'),
                self::cell('ORD-2026-1001'),
                self::cell('Polo Classic V2'),
                self::cell('Knitwear'),
                self::cell('Polo Shirts'),
                self::cell('Premium organic cotton polo shirt with GOTS certification'),
                self::cell('polo-shirt.jpg'),
                self::cell('3.20'),
                self::cell('120.50'),
                self::cell('100% recyclable. Remove buttons before recycling.'),
                self::cell('TexEurop GmbH, Berlin, Germany'),
                self::cell('active'),
                self::cell('yarn'),
                self::cell('GOTS Certified Organic Cotton Yarn'),
                self::cell('Bangladesh'),
                self::cell('100'),
                self::cell('Bangladesh Yarn Mills Ltd.'),
                self::cell('GOTS Certificate'),
                self::cell('button'),
                self::cell('Mother of Pearl Buttons'),
                self::cell('Japan'),
                self::cell(''),
                self::cell('Button & Zipper Co.'),
                self::cell('ISO 9001'),
                self::cell('GOTS (Global Organic Textile Standard)'),
                self::cell('Control Union Certifications'),
                self::cell('2026-12-31'),
                self::cell('OEKO-TEX Standard 100'),
                self::cell('OEKO-TEX Institute'),
                self::cell('2025-06-30'),
            ];
            $writer->addRow(new \OpenSpout\Common\Entity\Row($row1));

            // Example row 2
            $row2 = [
                self::cell('DPP-TX-DEMO-002'),
                self::cell('Inditex'),
                self::cell('Stretch Denim Jeans'),
                self::cell('TE-DN-JEAN-001'),
                self::cell('ORD-2026-1002'),
                self::cell('Denim Slim Fit'),
                self::cell('Denim'),
                self::cell('Jeans'),
                self::cell('Classic fit stretch denim jeans with recycled cotton'),
                self::cell('denim-jeans.jpg'),
                self::cell('5.80'),
                self::cell('210.30'),
                self::cell('Donate for reuse or recycle as cotton insulation.'),
                self::cell('TexEurop GmbH, Berlin, Germany'),
                self::cell('active'),
                self::cell('yarn'),
                self::cell('Recycled Cotton Yarn (30%) + Organic Cotton (70%)'),
                self::cell('Bangladesh'),
                self::cell('100'),
                self::cell('Bangladesh Yarn Mills Ltd.'),
                self::cell('GRS Certificate'),
                self::cell('chemical'),
                self::cell('Eco-Friendly Indigo Dye'),
                self::cell('Germany'),
                self::cell(''),
                self::cell('DyeTech Chemicals'),
                self::cell('ZDHC MRSL Compliant'),
                self::cell('GRS (Global Recycled Standard)'),
                self::cell('Ecocert'),
                self::cell('2026-08-15'),
                self::cell('OEKO-TEX Standard 100'),
                self::cell('OEKO-TEX Institute'),
                self::cell('2025-09-20'),
            ];
            $writer->addRow(new \OpenSpout\Common\Entity\Row($row2));

            $writer->close();
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ]);

        return $response;
    }

    /**
     * Helper: create a Cell from a string value.
     */
    private static function cell(string $value): \OpenSpout\Common\Entity\Cell
    {
        return \OpenSpout\Common\Entity\Cell::fromValue($value);
    }

    /**
     * Process Excel import.
     */
    public function import(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
            'photos.*' => 'nullable|image|max:2048',
        ]);

        $file = $request->file('excel_file');
        $reader = new \OpenSpout\Reader\XLSX\Reader();
        $reader->open($file->getRealPath());

        $imported = 0;
        $errors = [];
        $rowNum = 0;

        foreach ($reader->getSheetIterator() as $sheet) {
            foreach ($sheet->getRowIterator() as $row) {
                $rowNum++;
                if ($rowNum === 1) continue; // skip header

                $data = $row->toArray();
                $data = array_map(fn($v) => trim((string) ($v ?? '')), $data);

                // Required: Passport UID and Product Name
                $passportUid = $data[0] ?? '';
                $productName = $data[2] ?? '';
                if (empty($passportUid) || empty($productName)) {
                    $errors[] = "Row {$rowNum}: Skipped — Passport UID and Product Name are required.";
                    continue;
                }

                // Skip if passport already exists
                if (DppPassport::where('passport_uid', $passportUid)->exists()) {
                    $errors[] = "Row {$rowNum}: Skipped — UID '{$passportUid}' already exists.";
                    continue;
                }

                DB::beginTransaction();
                try {
                    // Resolve buyer
                    $buyerId = null;
                    $buyerName = $data[1] ?? '';
                    if (!empty($buyerName)) {
                        $buyer = DppBuyer::where('name', $buyerName)->first();
                        if ($buyer) $buyerId = $buyer->id;
                    }

                    // Resolve category
                    $categoryId = null;
                    $categoryName = $data[6] ?? '';
                    if (!empty($categoryName)) {
                        $cat = DppProductCategory::where('name', $categoryName)->first();
                        if ($cat) $categoryId = $cat->id;
                    }

                    // Resolve subcategory
                    $subcategoryId = null;
                    $subcategoryName = $data[7] ?? '';
                    if (!empty($subcategoryName)) {
                        $sub = DppProductSubcategory::where('name', $subcategoryName)->first();
                        if ($sub) $subcategoryId = $sub->id;
                    }

                    // Handle product photo
                    $productImage = null;
                    $imageFilename = $data[9] ?? '';
                    if (!empty($imageFilename) && $request->hasFile('photos')) {
                        foreach ($request->file('photos') as $photo) {
                            if ($photo->getClientOriginalName() === $imageFilename) {
                                $productImage = $photo->store('dpp/products', 'public');
                                break;
                            }
                        }
                    }

                    // Create product
                    $product = DppProduct::create([
                        'category_id' => $categoryId,
                        'subcategory_id' => $subcategoryId,
                        'name' => $productName,
                        'sku' => $data[3] ?? null,
                        'order_no' => $data[4] ?? null,
                        'style' => $data[5] ?? null,
                        'description' => $data[8] ?? null,
                        'product_image' => $productImage,
                    ]);

                    // Create passport
                    $passport = DppPassport::create([
                        'passport_uid' => $passportUid,
                        'buyer_id' => $buyerId,
                        'product_id' => $product->id,
                        'carbon_footprint' => (float) ($data[10] ?? 0),
                        'water_footprint' => (float) ($data[11] ?? 0),
                        'recycling_instructions' => $data[12] ?? null,
                        'eu_representative' => $data[13] ?? null,
                        'status' => $data[14] ?: 'active',
                    ]);

                    // Materials (up to 2 sets of columns)
                    $materialSets = [
                        [15, 16, 17, 18, 19, 20],
                        [21, 22, 23, 24, 25, 26],
                    ];
                    foreach ($materialSets as $ms) {
                        $matType = $data[$ms[0]] ?? '';
                        $matName = $data[$ms[1]] ?? '';
                        if (empty($matType) || empty($matName)) continue;

                        $supplierId = null;
                        $supplierName = $data[$ms[4]] ?? '';
                        if (!empty($supplierName)) {
                            $sup = DppSupplier::where('name', $supplierName)->first();
                            if ($sup) $supplierId = $sup->id;
                        }

                        $pct = $data[$ms[3]] ?? '';
                        DppMaterial::create([
                            'passport_id' => $passport->id,
                            'supplier_id' => $supplierId,
                            'material_type' => $matType,
                            'material_name' => $matName,
                            'origin_country' => $data[$ms[2]] ?: null,
                            'percentage' => is_numeric($pct) ? $pct : null,
                            'certificate_name' => $data[$ms[5]] ?: null,
                        ]);
                    }

                    // Certifications (up to 2)
                    $certSets = [
                        [27, 28, 29],
                        [30, 31, 32],
                    ];
                    foreach ($certSets as $cs) {
                        $certName = $data[$cs[0]] ?? '';
                        if (empty($certName)) continue;

                        $validUntil = $data[$cs[2]] ?: null;
                        if ($validUntil && preg_match('/^\d{4}-\d{2}-\d{2}$/', $validUntil)) {
                            $validUntil = $validUntil;
                        } else {
                            $validUntil = null;
                        }

                        DppCertification::create([
                            'passport_id' => $passport->id,
                            'certificate_name' => $certName,
                            'issuing_body' => $data[$cs[1]] ?: null,
                            'valid_until' => $validUntil,
                        ]);
                    }

                    $imported++;
                    DB::commit();
                } catch (\Exception $e) {
                    DB::rollBack();
                    $errors[] = "Row {$rowNum}: Error — " . $e->getMessage();
                }
            }
        }

        $reader->close();

        return redirect()->route('admin.dpp.index')
            ->with('success', "Import complete! {$imported} passport(s) imported.")
            ->with('import_errors', $errors);
    }
}