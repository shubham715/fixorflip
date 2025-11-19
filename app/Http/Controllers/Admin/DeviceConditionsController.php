<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeviceCondition;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DeviceConditionsController extends Controller
{
    /**
     * Display a listing of device conditions
     */
    public function index(Request $request, $categoryId = null)
    {
        $categories = Category::where('status', true)->get();
        $selectedCategory = $categoryId ? Category::find($categoryId) : null;
        
        return view('admin.device-conditions.index', compact('categories', 'selectedCategory'));
    }

    /**
     * Get device conditions data for DataTable
     */
    public function getDeviceConditions(Request $request): JsonResponse
    {
        $draw = $request->get('draw');
        $start = $request->get("start");
        $rowperpage = $request->get("length");
        $columnIndex = $request->get("order")[0]["column"];
        $columnName = $request->get("columns")[$columnIndex]["data"];
        $columnSortOrder = $request->get("order")[0]["dir"];
        $searchValue = $request->get("search")["value"];
        $categoryId = $request->get("category_id");

        $query = DeviceCondition::with('category');

        // Apply category filter if provided
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $totalRecords = $query->count();

        // Apply search filter
        if ($searchValue) {
            $query->where(function($q) use ($searchValue) {
                $q->where('name', 'like', '%' . $searchValue . '%')
                  ->orWhereHas('category', function($query) use ($searchValue) {
                      $query->where('name', 'like', '%' . $searchValue . '%');
                  });
            });
        }

        $totalRecordswithFilter = $query->count();

        $deviceConditions = $query->orderBy($columnName, $columnSortOrder)
            ->skip($start)
            ->take($rowperpage)
            ->get();

        $data = [];
        foreach ($deviceConditions as $condition) {
            $data[] = [
                'id' => $condition->id,
                'category' => $condition->category->name ?? 'N/A',
                'name' => $condition->name,
                'short_description' => $condition->short_description
                    ? '<span class="text-muted">' . \Illuminate\Support\Str::limit(strip_tags($condition->short_description), 50) . '</span>'
                    : '<span class="text-muted">-</span>',
                'action' => '<div class="d-flex gap-2">
                    <button class="btn btn-sm btn-primary" onclick="editCondition(' . $condition->id . ')"><i class="bx bx-edit"></i> Edit</button>
                    <button class="btn btn-sm btn-danger" onclick="deleteCondition(' . $condition->id . ')"><i class="bx bx-trash"></i> Delete</button>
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
     * Show the form for creating a new device condition
     */
    public function create()
    {
        $categories = Category::where('status', true)->get();
        return response()->json(['categories' => $categories]);
    }

    /**
     * Store a newly created device condition
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string'
        ]);

        DeviceCondition::create([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'short_description' => $request->short_description,
            'description' => $request->description
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Device condition created successfully'
        ]);
    }

    /**
     * Show the form for editing the specified device condition
     */
    public function edit(DeviceCondition $deviceCondition)
    {
        $categories = Category::where('status', true)->get();
        return response()->json([
            'condition' => $deviceCondition,
            'categories' => $categories
        ]);
    }

    /**
     * Update the specified device condition
     */
    public function update(Request $request, DeviceCondition $deviceCondition): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string'
        ]);

        $deviceCondition->update([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'short_description' => $request->short_description,
            'description' => $request->description
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Device condition updated successfully'
        ]);
    }

    /**
     * Remove the specified device condition
     */
    public function destroy(DeviceCondition $deviceCondition): JsonResponse
    {
        $deviceCondition->delete();

        return response()->json([
            'success' => true,
            'message' => 'Device condition deleted successfully'
        ]);
    }
}