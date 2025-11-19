<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Variation;
use App\Models\VariationOption;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class VariationsController extends Controller
{
    /**
     * Display a listing of variations
     */
    public function index(Request $request, $categoryId = null)
    {
        $categories = Category::where('status', true)->get();
        $selectedCategory = $categoryId ? Category::find($categoryId) : null;
        
        return view('admin.variations.index', compact('categories', 'selectedCategory'));
    }

    /**
     * Get variations data for DataTable
     */
    public function getVariations(Request $request): JsonResponse
    {
        $draw = $request->get('draw');
        $start = $request->get("start");
        $rowperpage = $request->get("length");
        $columnIndex = $request->get("order")[0]["column"];
        $columnName = $request->get("columns")[$columnIndex]["data"];
        $columnSortOrder = $request->get("order")[0]["dir"];
        $searchValue = $request->get("search")["value"];
        $categoryId = $request->get("category_id");

        $query = Variation::with('category');

        // Apply category filter if provided
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $totalRecords = $query->count();

        $query = Variation::with('category');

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
            ->orWhere('title', 'like', '%' . $searchValue . '%')
            ->orWhere('subtitle', 'like', '%' . $searchValue . '%');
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
            ->orWhere('title', 'like', '%' . $searchValue . '%')
            ->orWhere('subtitle', 'like', '%' . $searchValue . '%');
        });

        $variations = $query->orderBy($columnName, $columnSortOrder)
            ->skip($start)
            ->take($rowperpage)
            ->get();

        $data = [];
        foreach ($variations as $variation) {
            $data[] = [
                'id' => $variation->id,
                'title' => $variation->title,
                'subtitle' => $variation->subtitle ?? 'N/A',
                'help_title' => $variation->help_title ?? 'N/A',
                'status' => $variation->status ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>',
                'action' => '<div class="d-flex gap-2">
                    <button class="btn btn-sm btn-primary" onclick="editVariation(' . $variation->id . ')"><i class="bx bx-edit"></i></button>
                    <button class="btn btn-sm btn-danger" onclick="deleteVariation(' . $variation->id . ')"><i class="bx bx-trash"></i></button>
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
     * Show the form for creating a new variation
     */
    public function create(Request $request)
    {
        $categories = Category::where('status', true)->get();
        $selectedCategoryId = $request->get('category');
        
        return view('admin.variations.create', compact('categories', 'selectedCategoryId'));
    }

    /**
     * Store a newly created variation
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'help_title' => 'nullable|string|max:255',
            'help_detail_small' => 'nullable|string',
            'help_detail_large' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'status' => 'boolean'
        ]);

        $variation = Variation::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'help_title' => $request->help_title,
            'help_detail_small' => $request->help_detail_small,
            'help_detail_large' => $request->help_detail_large,
            'category_id' => $request->category_id,
            'status' => 1
        ]);

        // Handle variation options
        if ($request->has('options')) {
            foreach ($request->options as $option) {
                if (!empty($option['name'])) {
                    VariationOption::create([
                        'variation_id' => $variation->id,
                        'category_id' => $request->category_id,
                        'name' => $option['name'],
                        'details' => $option['details'] ?? null,
                        'status' => 1
                    ]);
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Variation created successfully',
            'variation' => $variation
        ]);
    }

    /**
     * Show the form for editing the specified variation
     */
    public function edit(Variation $variation)
    {
        $categories = Category::where('status', true)->get();
        $variation->load('variationOptions');
        
        return view('admin.variations.edit', compact('variation', 'categories'));
    }

    /**
     * Update the specified variation
     */
    public function update(Request $request, Variation $variation)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'help_title' => 'nullable|string|max:255',
            'help_detail_small' => 'nullable|string',
            'help_detail_large' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'status' => 'boolean'
        ]);

        $variation->update([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'help_title' => $request->help_title,
            'help_detail_small' => $request->help_detail_small,
            'help_detail_large' => $request->help_detail_large,
            'category_id' => $request->category_id,
            'status' => 1
        ]);

        // Delete existing options and recreate
        $variation->variationOptions()->delete();

        // Handle variation options
        if ($request->has('options')) {
            foreach ($request->options as $option) {
                if (!empty($option['name'])) {
                    VariationOption::create([
                        'variation_id' => $variation->id,
                        'category_id' => $request->category_id,
                        'name' => $option['name'],
                        'details' => $option['details'] ?? null,
                        'status' => 1
                    ]);
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Variation updated successfully',
            'variation' => $variation
        ]);
    }

    /**
     * Remove the specified variation
     */
    public function destroy(Variation $variation): JsonResponse
    {
        // Delete associated variation options
        $variation->variationOptions()->delete();
        
        $variation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Variation deleted successfully'
        ]);
    }
}
