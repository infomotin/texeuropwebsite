<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DppCrudController extends Controller
{
    protected array $models = [
        'dpp-buyers' => [
            'model' => \App\Models\DppBuyer::class,
            'title' => 'DPP Buyers',
            'singular' => 'Buyer',
            'columns' => ['name', 'company', 'email', 'country'],
            'rules' => [
                'name' => 'required|string|max:255',
                'company' => 'nullable|string|max:255',
                'email' => 'nullable|email|max:255',
                'country' => 'nullable|string|max:255',
            ],
        ],
        'dpp-categories' => [
            'model' => \App\Models\DppProductCategory::class,
            'title' => 'DPP Product Categories',
            'singular' => 'Category',
            'columns' => ['name', 'slug'],
            'rules' => [
                'name' => 'required|string|max:255',
                'slug' => 'nullable|string|max:255|unique:dpp_product_categories,slug',
            ],
        ],
        'dpp-subcategories' => [
            'model' => \App\Models\DppProductSubcategory::class,
            'title' => 'DPP Product Subcategories',
            'singular' => 'Subcategory',
            'columns' => ['category_id', 'name', 'slug'],
            'rules' => [
                'category_id' => 'required|exists:dpp_product_categories,id',
                'name' => 'required|string|max:255',
                'slug' => 'nullable|string|max:255|unique:dpp_product_subcategories,slug',
            ],
            'extra_fields' => [
                'category_id' => [
                    'type' => 'select_model',
                    'model' => \App\Models\DppProductCategory::class,
                    'display' => 'name',
                    'label' => 'Parent Category',
                ],
            ],
        ],
        'dpp-suppliers' => [
            'model' => \App\Models\DppSupplier::class,
            'title' => 'DPP Suppliers',
            'singular' => 'Supplier',
            'columns' => ['name', 'type', 'origin_country', 'factory_location', 'contact_email', 'website'],
            'rules' => [
                'type' => 'required|string|in:yarn,accessories,chemical,finishing,trimming',
                'name' => 'required|string|max:255',
                'factory_location' => 'nullable|string|max:255',
                'origin_country' => 'nullable|string|max:255',
                'contact_person' => 'nullable|string|max:255',
                'contact_email' => 'nullable|email|max:255',
                'website' => 'nullable|url|max:255',
                'certificate_name' => 'nullable|string|max:255',
            ],
            'extra_fields' => [
                'type' => [
                    'type' => 'select',
                    'options' => ['yarn', 'accessories', 'chemical', 'finishing', 'trimming'],
                    'label' => 'Supplier Category',
                ],
            ],
        ],
    ];

    public function index($entity)
    {
        if (!isset($this->models[$entity])) abort(404);
        $config = $this->models[$entity];
        $records = $config['model']::orderBy('id', 'desc')->paginate(15);
        
        if (in_array('category_id', $config['columns'] ?? [])) {
            $records->load('category');
        }
        
        return view('admin.dpp-crud.index', compact('config', 'records', 'entity'));
    }

    public function create($entity)
    {
        if (!isset($this->models[$entity])) abort(404);
        $config = $this->models[$entity];
        return view('admin.dpp-crud.form', compact('config', 'entity'));
    }

    public function store($entity, Request $request)
    {
        if (!isset($this->models[$entity])) abort(404);
        $config = $this->models[$entity];
        
        $rules = $config['rules'];
        // Handle unique slug rules
        foreach ($rules as $field => $rule) {
            if (str_contains($rule, 'unique:dpp_product_subcategories,slug')) {
                $rules[$field] = 'nullable|string|max:255|unique:dpp_product_subcategories,slug';
            }
            if (str_contains($rule, 'unique:dpp_product_categories,slug')) {
                $rules[$field] = 'nullable|string|max:255|unique:dpp_product_categories,slug';
            }
        }
        
        $data = $request->validate($rules);
        
        // Auto-generate slug if empty
        if (isset($data['slug']) && empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        
        $config['model']::create($data);
        
        return redirect()->route('admin.dpp-crud.index', $entity)
            ->with('success', $config['singular'] . ' created successfully!');
    }

    public function edit($entity, $id)
    {
        if (!isset($this->models[$entity])) abort(404);
        $config = $this->models[$entity];
        $record = $config['model']::findOrFail($id);
        return view('admin.dpp-crud.form', compact('config', 'record', 'entity'));
    }

    public function update($entity, $id, Request $request)
    {
        if (!isset($this->models[$entity])) abort(404);
        $config = $this->models[$entity];
        $record = $config['model']::findOrFail($id);
        
        $rules = $config['rules'];
        // Handle unique slug rules for updates
        foreach ($rules as $field => $rule) {
            if (str_contains($rule, 'unique:dpp_product_subcategories,slug')) {
                $rules[$field] = 'nullable|string|max:255|unique:dpp_product_subcategories,slug,' . $id;
            }
            if (str_contains($rule, 'unique:dpp_product_categories,slug')) {
                $rules[$field] = 'nullable|string|max:255|unique:dpp_product_categories,slug,' . $id;
            }
        }
        
        $data = $request->validate($rules);
        
        if (isset($data['slug']) && empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        
        $record->update($data);
        
        return redirect()->route('admin.dpp-crud.index', $entity)
            ->with('success', $config['singular'] . ' updated successfully!');
    }

    public function destroy($entity, $id)
    {
        if (!isset($this->models[$entity])) abort(404);
        $config = $this->models[$entity];
        $config['model']::findOrFail($id)->delete();
        
        return redirect()->route('admin.dpp-crud.index', $entity)
            ->with('success', $config['singular'] . ' deleted successfully!');
    }
}