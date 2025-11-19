<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\Brand;
use App\Models\BrandModel;
use App\Models\Category;
use App\Models\Variation;
use App\Models\DeviceCondition;

class AdminDashboardController extends Controller
{

    /**
     * Display the user's profile form.
     */
    public function index(Request $request)
    {
        $totalBrands = Brand::count();
        $activeBrands = Brand::where('status', true)->count();
        $totalCategories = Category::count();
        $totalBrandModels = BrandModel::count();
        $totalVariations = Variation::count();
        $totalDeviceConditions = DeviceCondition::count();
        
        // Recent brand models
        $recentModels = BrandModel::with(['brand.category'])
            ->latest()
            ->take(5)
            ->get();
        
        // Models by category
        $modelsByCategory = BrandModel::select('brands.category_id', \DB::raw('count(*) as total'))
            ->join('brands', 'brand_models.brand_id', '=', 'brands.id')
            ->groupBy('brands.category_id')
            ->with('brand.category')
            ->get();

        return view('admin.dashboard.index', [
            'user' => $request->user(),
            'totalBrands' => $totalBrands,
            'activeBrands' => $activeBrands,
            'totalCategories' => $totalCategories,
            'totalBrandModels' => $totalBrandModels,
            'totalVariations' => $totalVariations,
            'totalDeviceConditions' => $totalDeviceConditions,
            'recentModels' => $recentModels
        ]);
    }

    
}
