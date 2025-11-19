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
        $variationOptions = [];
        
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

}
