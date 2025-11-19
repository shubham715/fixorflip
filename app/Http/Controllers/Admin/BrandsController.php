<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\BrandModel;
use App\Models\BrandModelsConfig;
use App\Models\BrandModelsConfigOption;
use App\Models\Category;
use App\Models\Variation;
use App\Models\VariationOption;
use App\Models\DeviceCondition;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BrandsController extends Controller
{
    /**
     * Display a listing of brands
     */
    public function index(Request $request, $categoryId = null)
    {
        $categories = Category::where('status', true)->get();
        $selectedCategory = $categoryId ? Category::find($categoryId) : null;
        
        return view('admin.brands.index', compact('categories', 'selectedCategory'));
    }

    /**
     * Get brands data for DataTable
     */
    public function getBrands(Request $request): JsonResponse
    {
        $draw = $request->get('draw');
        $start = $request->get("start");
        $rowperpage = $request->get("length");
        $columnIndex = $request->get("order")[0]["column"];
        $columnName = $request->get("columns")[$columnIndex]["data"];
        $columnSortOrder = $request->get("order")[0]["dir"];
        $searchValue = $request->get("search")["value"];
        $categoryId = $request->get("category_id");

        $query = Brand::with('category');

        // Apply category filter if provided
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $totalRecords = $query->count();

        $query = Brand::with('category');

        // Apply category filter if provided
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        // Apply search filter
        $query->where(function($q) use ($searchValue) {
            $q->whereHas('category', function($query) use ($searchValue) {
                if($searchValue) {
                    $query->where('name', 'like', '%' . $searchValue . '%');
                }
            })
            ->orWhere('name', 'like', '%' . $searchValue . '%');
        });

        $totalRecordswithFilter = $query->count();

        // Apply category filter if provided
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        // Apply search filter
        $query->where(function($q) use ($searchValue) {
            $q->whereHas('category', function($query) use ($searchValue) {
                if($searchValue) {
                    $query->where('name', 'like', '%' . $searchValue . '%');
                }
            })
            ->orWhere('name', 'like', '%' . $searchValue . '%');
        });

        $brands = $query->orderBy($columnName, $columnSortOrder)
            ->skip($start)
            ->take($rowperpage)
            ->get();

        $data = [];
        foreach ($brands as $brand) {
            $data[] = [
                'id' => $brand->id,
                'image' => $brand->image ? '<img src="' . asset('storage/' . $brand->image) . '" alt="' . $brand->name . '" class="img-thumbnail" style=" max-height: 80px; object-fit: cover;">' : '<span class="badge bg-secondary">No Image</span>',
                'name' => $brand->name,
                'category' => $brand->category->name ?? 'N/A',
                'status' => $brand->status ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>',
                'action' => '<div class="d-flex gap-2">
                    <button class="btn btn-sm btn-primary" onclick="editBrand(' . $brand->id . ')"><i class="bx bx-edit"></i></button>
                    <button class="btn btn-sm btn-info" onclick="viewBrand(' . $brand->id . ')"><i class="bx bx-eye"></i></button>
                    <button class="btn btn-sm btn-danger" onclick="deleteBrand(' . $brand->id . ')"><i class="bx bx-trash"></i></button>
                </div>'
            ];
        }

        return response()->json([
            "draw" => intval($draw),
            "recordsTotal" => $totalRecords,
            "recordsFiltered" => $totalRecordswithFilter,
            "data" => $data
        ]);
    }

    /**
     * Show the form for creating a new brand
     */
    public function create()
    {
        $categories = Category::where('status', true)->get();
        return response()->json(['categories' => $categories]);
    }

    /**
     * Store a newly created brand
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:brands,name',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $imagePath = $image->storeAs('brands', $imageName, 'public');
        }

        $brand = Brand::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'category_id' => $request->category_id,
            'image' => $imagePath,
            'status' => $request->has('status') ? 1 : 0
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Brand created successfully'
        ]);
    }

    /**
     * Display the specified brand
     */
    public function show(Brand $brand)
    {
        $brand->load('category', 'brandModels');
        return view('admin.brands.show', compact('brand'));
    }

    /**
     * Show the form for editing the specified brand
     */
    public function edit(Brand $brand)
    {
        $categories = Category::where('status', true)->get();
        return response()->json([
            'brand' => $brand,
            'categories' => $categories
        ]);
    }

    /**
     * Update the specified brand
     */
    public function update(Request $request, Brand $brand): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:brands,name,' . $brand->id,
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        $imagePath = $brand->image;
        if ($request->hasFile('image')) {
            // Delete old image
            if ($brand->image && Storage::disk('public')->exists($brand->image)) {
                Storage::disk('public')->delete($brand->image);
            }
            
            // Upload new image
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $imagePath = $image->storeAs('brands', $imageName, 'public');
        }

        $brand->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'category_id' => $request->category_id,
            'image' => $imagePath,
            'status' => $request->has('status') ? 1 : 0
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Brand updated successfully'
        ]);
    }

    /**
     * Remove the specified brand
     */
    public function destroy(Brand $brand): JsonResponse
    {
        // Delete image if exists
        if ($brand->image && Storage::disk('public')->exists($brand->image)) {
            Storage::disk('public')->delete($brand->image);
        }

        $brand->delete();

        return response()->json([
            'success' => true,
            'message' => 'Brand deleted successfully'
        ]);
    }

    /**
     * Show the form for creating a new brand model
     */
    public function createModel(Brand $brand)
    {
        $brand->load('category');
        
        // Get variations for this category
        $variations = Variation::where('category_id', $brand->category_id)
            ->where('status', true)
            ->with(['variationOptions' => function($query) {
                $query->where('status', true);
            }])
            ->get();
        
        // Get device conditions for this category
        $deviceConditions = DeviceCondition::where('category_id', $brand->category_id)->get();
        
        return view('admin.brands.models.form', compact('brand', 'variations', 'deviceConditions'));
    }

    /**
     * Show the form for editing a brand model
     */
    public function editModel(Brand $brand, BrandModel $model)
    {
        $brand->load('category');
        $model->load('brandModelPrices');
        
        // Get variations for this category
        $variations = Variation::where('category_id', $brand->category_id)
            ->where('status', true)
            ->with(['variationOptions' => function($query) {
                $query->where('status', true);
            }])
            ->get();
        
        // Get device conditions for this category
        $deviceConditions = DeviceCondition::where('category_id', $brand->category_id)->get();
        
        // Collect all variation IDs and option IDs used in prices
        $selectedVariations = [];
        $selectedOptions = [];
        $selectedConditions = [];
        
        foreach($model->brandModelPrices as $price) {
            for($i = 1; $i <= 7; $i++) {
                $varId = $price->{"variation_id_$i"};
                $optId = $price->{"variation_option_id_$i"};
                if($varId) {
                    $selectedVariations[] = $varId;
                    if($optId) {
                        if(!isset($selectedOptions[$varId])) {
                            $selectedOptions[$varId] = [];
                        }
                        $selectedOptions[$varId][] = $optId;
                    }
                }
            }
            if($price->device_condition_id) {
                $selectedConditions[] = $price->device_condition_id;
            }
        }
        
        $selectedVariations = array_unique($selectedVariations);
        foreach($selectedOptions as $key => $opts) {
            $selectedOptions[$key] = array_unique($opts);
        }
        $selectedConditions = array_unique($selectedConditions);
        
        // Prepare edit data (similar to duplicate)
        $editData = [
            'prices' => $model->brandModelPrices->toArray(),
            'selected_variations' => $selectedVariations,
            'selected_options' => $selectedOptions,
            'selected_conditions' => $selectedConditions
        ];
        
        return view('admin.brands.models.form', compact('brand', 'model', 'variations', 'deviceConditions', 'editData'));
    }

    /**
     * Store a newly created brand model
     */
    public function storeModel(Request $request, Brand $brand): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'variations' => 'nullable|array',
            'variation_options' => 'nullable|array',
            'device_conditions' => 'nullable|array',
            'prices' => 'nullable|array',
        ]);

        DB::beginTransaction();
        
        try {
            // Upload image if provided
            $imagePath = null;
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $imagePath = $image->storeAs('brand_models', $imageName, 'public');
            }

            // Generate unique slug
            $slug = Str::slug($request->name);
            $originalSlug = $slug;
            $counter = 1;
            while (BrandModel::where('slug', $slug)->where('brand_id', $brand->id)->exists()) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }

            // Create brand model
            $brandModel = BrandModel::create([
                'brand_id' => $brand->id,
                'name' => $request->name,
                'slug' => $slug,
                'subtitle' => $request->subtitle,
                'image' => $imagePath,
                'status' => true,
            ]);

            // Store configurations and prices
            $this->saveModelConfigurations($brandModel, $request);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Brand model created successfully',
                'model' => $brandModel
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            
            // Delete uploaded image if transaction fails
            if (isset($imagePath) && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Error creating brand model: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified brand model
     */
    public function updateModel(Request $request, Brand $brand, BrandModel $model): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'variations' => 'nullable|array',
            'variation_options' => 'nullable|array',
            'device_conditions' => 'nullable|array',
            'prices' => 'nullable|array',
        ]);

        DB::beginTransaction();
        
        try {
            $oldImage = $model->image;
            
            // Upload image if provided
            $imagePath = $model->image;
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $imagePath = $image->storeAs('brand_models', $imageName, 'public');
            }

            // Generate unique slug if name changed
            $slug = $model->slug;
            if ($model->name !== $request->name) {
                $slug = Str::slug($request->name);
                $originalSlug = $slug;
                $counter = 1;
                while (BrandModel::where('slug', $slug)->where('brand_id', $brand->id)->where('id', '!=', $model->id)->exists()) {
                    $slug = $originalSlug . '-' . $counter;
                    $counter++;
                }
            }

            // Update brand model
            $model->update([
                'name' => $request->name,
                'slug' => $slug,
                'subtitle' => $request->subtitle,
                'image' => $imagePath,
            ]);

            // Delete old prices only
            $model->brandModelPrices()->delete();

            // Store new configurations and prices
            $this->saveModelConfigurations($model, $request);

            DB::commit();
            
            // Delete old image only after successful commit
            if ($request->hasFile('image') && $oldImage && Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }

            return response()->json([
                'success' => true,
                'message' => 'Brand model updated successfully',
                'model' => $model
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            
            // Delete newly uploaded image if transaction fails
            if ($request->hasFile('image') && isset($imagePath) && $imagePath != $oldImage && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Error updating brand model: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a brand model
     */
    public function deleteModel(Brand $brand, BrandModel $model): JsonResponse
    {
        DB::beginTransaction();
        
        try {
            // Delete image if exists
            if ($model->image && Storage::disk('public')->exists($model->image)) {
                Storage::disk('public')->delete($model->image);
            }

            // Delete related prices
            $model->brandModelPrices()->delete();
            
            // Delete the model
            $model->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Brand model deleted successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Error deleting brand model: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Duplicate a brand model
     */
    public function duplicateModel(Brand $brand, BrandModel $model)
    {
        $brand->load('category');
        $model->load('brandModelPrices');
        
        // Get variations for this category
        $variations = Variation::where('category_id', $brand->category_id)
            ->where('status', true)
            ->with(['variationOptions' => function($query) {
                $query->where('status', true);
            }])
            ->get();
        
        // Get device conditions for this category
        $deviceConditions = DeviceCondition::where('category_id', $brand->category_id)->get();
        
        // Collect all variation IDs and option IDs used in prices
        $selectedVariations = [];
        $selectedOptions = [];
        $selectedConditions = [];
        
        foreach($model->brandModelPrices as $price) {
            for($i = 1; $i <= 7; $i++) {
                $varId = $price->{"variation_id_$i"};
                $optId = $price->{"variation_option_id_$i"};
                if($varId) {
                    $selectedVariations[] = $varId;
                    if($optId) {
                        if(!isset($selectedOptions[$varId])) {
                            $selectedOptions[$varId] = [];
                        }
                        $selectedOptions[$varId][] = $optId;
                    }
                }
            }
            if($price->device_condition_id) {
                $selectedConditions[] = $price->device_condition_id;
            }
        }
        
        $selectedVariations = array_unique($selectedVariations);
        foreach($selectedOptions as $key => $opts) {
            $selectedOptions[$key] = array_unique($opts);
        }
        $selectedConditions = array_unique($selectedConditions);
        
        // Prepare duplicate data
        $duplicateData = [
            'name' => $model->name . ' (Copy)',
            'subtitle' => $model->subtitle,
            'image' => $model->image,
            'prices' => $model->brandModelPrices->toArray(),
            'selected_variations' => $selectedVariations,
            'selected_options' => $selectedOptions,
            'selected_conditions' => $selectedConditions
        ];
        
        return view('admin.brands.models.form', compact('brand', 'model', 'variations', 'deviceConditions', 'duplicateData'));
    }

    /**
     * Save model configurations and prices
     */
    private function saveModelConfigurations(BrandModel $brandModel, Request $request)
    {
        // Save prices directly with variation IDs and option IDs
        if ($request->has('prices') && is_array($request->prices)) {
            foreach ($request->prices as $priceData) {
                if (isset($priceData['price']) && $priceData['price'] !== null && $priceData['price'] !== '') {
                    $brandModel->brandModelPrices()->create([
                        'category_id' => $brandModel->brand->category_id,
                        'brand_id' => $brandModel->brand_id,
                        'brand_model_id' => $brandModel->id,
                        'variation_id_1' => $priceData['variation_id_1'] ?? null,
                        'variation_option_id_1' => $priceData['variation_option_id_1'] ?? null,
                        'variation_id_2' => $priceData['variation_id_2'] ?? null,
                        'variation_option_id_2' => $priceData['variation_option_id_2'] ?? null,
                        'variation_id_3' => $priceData['variation_id_3'] ?? null,
                        'variation_option_id_3' => $priceData['variation_option_id_3'] ?? null,
                        'variation_id_4' => $priceData['variation_id_4'] ?? null,
                        'variation_option_id_4' => $priceData['variation_option_id_4'] ?? null,
                        'variation_id_5' => $priceData['variation_id_5'] ?? null,
                        'variation_option_id_5' => $priceData['variation_option_id_5'] ?? null,
                        'variation_id_6' => $priceData['variation_id_6'] ?? null,
                        'variation_option_id_6' => $priceData['variation_option_id_6'] ?? null,
                        'variation_id_7' => $priceData['variation_id_7'] ?? null,
                        'variation_option_id_7' => $priceData['variation_option_id_7'] ?? null,
                        'device_condition_id' => $priceData['device_condition_id'] ?? null,
                        'price' => $priceData['price'],
                        'note' => $priceData['note'] ?? null,
                        'status' => true,
                    ]);
                }
            }
        }
    }
}