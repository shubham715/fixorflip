<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;

class SellController extends Controller
{
    /**
     * Show the sell categories selection page
     */
    public function index()
    {
        $categories = Category::where('status', 1)->get();
        return view('sell.index', compact('categories'));
    }

    /**
     * Show brands for a specific category (redirect to brand selection)
     * OR if not a category, check if it's a brand and show models
     */
    public function category($categorySlug)
    {
        // First, try to find as category
        $category = Category::where('slug', $categorySlug)->where('status', 1)->first();
        
        if ($category) {
            $brands = $category->brands()->where('status', 1)->get();
            
            if ($brands->count() === 1) {
                // If only one brand, redirect to that brand directly
                return redirect()->route('sell.brand.step', $brands->first()->slug);
            }
            
            // If multiple brands, show brand selection
            return view('sell.category', compact('category', 'brands'));
        }
        
        // If not a category, check if it's a brand slug
        $brand = Brand::where('slug', $categorySlug)->where('status', 1)->first();
        
        if ($brand) {
            // It's a brand, forward to brandStep
            $models = $brand->brandModels()->where('status', 1)->get();
            return view('sell.brand-step', compact('brand', 'models'));
        }
        
        // Neither category nor brand found
        return redirect()->route('sell.index');
    }

    /**
     * Step 1 & 2: Brand Model Selection and Variations
     * Handles both /sell/{brandSlug} and /sell/{brandSlug}/{modelSlug}
     */
    public function brandStep($brandSlug, $modelSlug = null)
    {
        $brand = Brand::where('slug', $brandSlug)->where('status', 1)->first();
        
        if (!$brand) {
            return redirect()->route('sell.index');
        }

        $models = $brand->brandModels()->where('status', 1)->get();
        
        // Same view handles both step 1 (model selection) and step 2 (variations)
        // JavaScript in the view will detect model slug in URL and load step 2 automatically
        return view('sell.brand-step', compact('brand', 'models'));
    }

    /**
     * Get variations for a model (AJAX for Step 2)
     * Extracts variations from brand_model_prices table
     */
    public function getModelVariations($modelId)
    {
        $model = \App\Models\BrandModel::with(['brand.category', 'brandModelPrices'])->find($modelId);
        
        if (!$model) {
            return response()->json([
                'success' => false,
                'message' => 'Model not found'
            ], 404);
        }
        
        // Extract unique variation IDs and option IDs from brand_model_prices
        $variationData = [];
        
        foreach ($model->brandModelPrices as $price) {
            // Check all 7 possible variation slots
            for ($i = 1; $i <= 7; $i++) {
                $varId = $price->{"variation_id_$i"};
                $optId = $price->{"variation_option_id_$i"};
                
                if ($varId) {
                    // Track this variation
                    if (!isset($variationData[$varId])) {
                        $variationData[$varId] = [];
                    }
                    
                    // Track this option for this variation
                    if ($optId && !in_array($optId, $variationData[$varId])) {
                        $variationData[$varId][] = $optId;
                    }
                }
            }
        }
        
        if (empty($variationData)) {
            return response()->json([
                'success' => false,
                'message' => 'No variations configured for this model'
            ]);
        }
        
        // Load the actual Variation and VariationOption models
        $formattedVariations = [];
        
        foreach ($variationData as $variationId => $optionIds) {
            $variation = \App\Models\Variation::with('variationOptions')->find($variationId);
            
            if ($variation) {
                $options = [];
                
                foreach ($optionIds as $optionId) {
                    $option = $variation->variationOptions->where('id', $optionId)->first();
                    
                    if ($option) {
                        $options[] = [
                            'id' => $option->id,
                            'name' => $option->name,
                            'details' => $option->details
                        ];
                    }
                }
                
                if (!empty($options)) {
                    $formattedVariations[] = [
                        'id' => $variation->id,
                        'title' => $variation->title,
                        'subtitle' => $variation->subtitle,
                        'help_title' => $variation->help_title,
                        'help_detail_small' => $variation->help_detail_small,
                        'help_detail_large' => $variation->help_detail_large,
                        'options' => $options
                    ];
                }
            }
        }
        
        return response()->json([
            'success' => true,
            'variations' => $formattedVariations,
            'model' => [
                'id' => $model->id,
                'name' => $model->name,
                'slug' => $model->slug
            ]
        ]);
    }

    /**
     * Get device conditions with prices for a model based on variation selections (AJAX for Step 3)
     */
    public function getDeviceConditions(Request $request, $modelId)
    {
        $model = \App\Models\BrandModel::with(['brand.category'])->find($modelId);
        
        if (!$model) {
            return response()->json([
                'success' => false,
                'message' => 'Model not found'
            ], 404);
        }
        
        // Get variation option IDs from request
        $selectedOptions = $request->input('options', []); // Array of option IDs
        
        if (empty($selectedOptions)) {
            return response()->json([
                'success' => false,
                'message' => 'No variation options selected'
            ]);
        }
        
        // Find matching prices in brand_model_prices table
        // We need to match ALL selected options
        $prices = $model->brandModelPrices()
            ->with('deviceCondition')
            ->get()
            ->filter(function($price) use ($selectedOptions) {
                // Collect all variation option IDs from this price
                $priceOptions = [];
                for ($i = 1; $i <= 7; $i++) {
                    if ($price->{"variation_option_id_$i"}) {
                        $priceOptions[] = $price->{"variation_option_id_$i"};
                    }
                }
                
                // Check if all selected options are in this price
                $matchCount = 0;
                foreach ($selectedOptions as $optionId) {
                    if (in_array($optionId, $priceOptions)) {
                        $matchCount++;
                    }
                }
                
                // Return true if all selected options match
                return $matchCount === count($selectedOptions);
            });
        
        // Group by device condition and get unique conditions with their prices
        $conditionData = [];
        
        foreach ($prices as $price) {
            if ($price->deviceCondition && $price->device_condition_id) {
                $condId = $price->device_condition_id;
                
                if (!isset($conditionData[$condId])) {
                    $conditionData[$condId] = [
                        'id' => $price->deviceCondition->id,
                        'name' => $price->deviceCondition->name,
                        'short_description' => $price->deviceCondition->short_description,
                        'description' => $price->deviceCondition->description,
                        'price' => $price->price,
                        'note' => $price->note
                    ];
                }
            }
        }
        
        // Sort by ID and reset array keys
        ksort($conditionData);
        $conditions = array_values($conditionData);
        
        if (empty($conditions)) {
            return response()->json([
                'success' => false,
                'message' => 'No device conditions found for the selected options'
            ]);
        }
        
        return response()->json([
            'success' => true,
            'conditions' => $conditions
        ]);
    }

    /**
     * Save user sell request
     */
    public function saveRequest(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'model_id' => 'required|exists:brand_models,id',
            'options' => 'required|array',
            'condition_id' => 'required|exists:device_conditions,id'
        ]);

        // Find the exact brand_model_price_id that matches all selections
        $model = \App\Models\BrandModel::find($request->model_id);
        $selectedOptions = $request->options;
        $conditionId = $request->condition_id;

        $matchingPrice = $model->brandModelPrices()
            ->where('device_condition_id', $conditionId)
            ->get()
            ->filter(function($price) use ($selectedOptions) {
                // Collect all variation option IDs from this price
                $priceOptions = [];
                for ($i = 1; $i <= 7; $i++) {
                    if ($price->{"variation_option_id_$i"}) {
                        $priceOptions[] = $price->{"variation_option_id_$i"};
                    }
                }
                
                // Check if all selected options match
                $matchCount = 0;
                foreach ($selectedOptions as $optionId) {
                    if (in_array($optionId, $priceOptions)) {
                        $matchCount++;
                    }
                }
                
                return $matchCount === count($selectedOptions) && count($priceOptions) === count($selectedOptions);
            })
            ->first();

        if (!$matchingPrice) {
            return response()->json([
                'success' => false,
                'message' => 'Could not find matching price for your selections'
            ], 404);
        }

        // Generate unique ID
        $uniqueId = 'REQ-' . strtoupper(bin2hex(random_bytes(8)));
        
        // Create the sell request
        $sellRequest = \App\Models\UserSellRequest::create([
            'unique_id' => $uniqueId,
            'email' => $request->email,
            'brand_model_price_id' => $matchingPrice->id,
            'status' => 'pending'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Request saved successfully',
            'unique_id' => $sellRequest->unique_id,
            'price' => $matchingPrice->price
        ]);
    }

    /**
     * Show order details using unique_id
     */
    public function orderDetails($uniqueId)
    {
        $sellRequest = \App\Models\UserSellRequest::where('unique_id', $uniqueId)
            ->with([
                'brandModelPrice.brandModel.brand',
                'brandModelPrice.deviceCondition'
            ])
            ->firstOrFail();

        return view('sell.order-details', compact('sellRequest'));
    }

    /**
     * Update user details for sell request
     */
    public function updateUserDetails(Request $request, $uniqueId)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:1000'
        ]);

        $sellRequest = \App\Models\UserSellRequest::where('unique_id', $uniqueId)->firstOrFail();
        
        $sellRequest->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'phone' => $request->phone,
            'address' => $request->address,
            'status' => 'in process'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Details saved successfully'
        ]);
    }

}
