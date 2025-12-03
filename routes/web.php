<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\EmployeesController;
use App\Http\Controllers\Admin\SalarySlipsController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\BrandsController;
use App\Http\Controllers\Admin\VariationsController;
use App\Http\Controllers\Admin\DeviceConditionsController;
use App\Http\Controllers\SellController;

// Route::get('/', function () {
//     return view('welcome');
// });

// Public Routes
Route::get('/', function() {
    return view('home.index');
})->name('home');

Route::get('/about', function() {
    return view('welcome');
})->name('about');

// Sell Routes
Route::prefix('sell')->name('sell.')->group(function () {
    Route::get('/', [SellController::class, 'index'])->name('index');
    Route::get('/{category}', [SellController::class, 'category'])->name('category');
    
    // AJAX for variations (Step 2) - Must come before brand slug route
    Route::get('/api/models/{modelId}/variations', [SellController::class, 'getModelVariations'])->name('model.variations');
    
    // AJAX for device conditions (Step 3)
    Route::post('/api/models/{modelId}/conditions', [SellController::class, 'getDeviceConditions'])->name('model.conditions');
    
    // AJAX to save sell request
    Route::post('/api/save-request', [SellController::class, 'saveRequest'])->name('save.request');
    
    // Order details page (using unique_id)
    Route::get('/order/{uniqueId}', [SellController::class, 'orderDetails'])->name('order.details');
    
    // Update user details
    Route::post('/api/order/{uniqueId}/update-details', [SellController::class, 'updateUserDetails'])->name('update.details');
    
    // Brand Model Selection (Step 1)
    Route::get('/{brandSlug}', [SellController::class, 'brandStep'])->name('brand.step');
    
    // Model Variation Selection (Step 2) - URL changes without refresh
    Route::get('/{brandSlug}/{modelSlug}', [SellController::class, 'brandStep'])->name('model.step');
});

//ADMIN ROUTES
Route::get('/admin/login', [AdminController::class, 'home'])->name('admin/login');

Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin/dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::patch('/updatepassword', [ProfileController::class, 'update'])->name('profile.updatepassword');

    Route::get('/admin/profile', [AdminProfileController::class, 'edit'])->name('admin.profile.edit');
    Route::patch('/admin/profile', [AdminProfileController::class, 'update'])->name('admin.profile.update');
    Route::delete('/admin/profile', [AdminProfileController::class, 'destroy'])->name('admin.profile.destroy');
    Route::patch('/admin/updatepassword', [AdminProfileController::class, 'update'])->name('admin.profile.updatepassword');

    // Brands Routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('brands', BrandsController::class);
        Route::get('brands-data', [BrandsController::class, 'getBrands'])->name('brands.getBrands');
        Route::get('brands/category/{categoryId}', [BrandsController::class, 'index'])->name('brands.category');
        
        // Brand Models Routes
        Route::get('brands/{brand}/models/create', [BrandsController::class, 'createModel'])->name('brands.models.create');
        Route::get('brands/{brand}/models/{model}/edit', [BrandsController::class, 'editModel'])->name('brands.models.edit');
        Route::get('brands/{brand}/models/{model}/duplicate', [BrandsController::class, 'duplicateModel'])->name('brands.models.duplicate');
        Route::post('brands/{brand}/models', [BrandsController::class, 'storeModel'])->name('brands.models.store');
        Route::put('brands/{brand}/models/{model}', [BrandsController::class, 'updateModel'])->name('brands.models.update');
        Route::delete('brands/{brand}/models/{model}', [BrandsController::class, 'deleteModel'])->name('brands.models.delete');
    });

    // Variations Routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('variations', VariationsController::class);
        Route::get('variations-data', [VariationsController::class, 'getVariations'])->name('variations.getVariations');
        Route::get('variations/category/{categoryId}', [VariationsController::class, 'index'])->name('variations.category');
    });

    // Device Conditions Routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('device-conditions', DeviceConditionsController::class);
        Route::get('device-conditions-data', [DeviceConditionsController::class, 'getDeviceConditions'])->name('device-conditions.getDeviceConditions');
        Route::get('device-conditions/category/{categoryId}', [DeviceConditionsController::class, 'index'])->name('device-conditions.category');
    });

    // Sell Orders Routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('sell-orders', [\App\Http\Controllers\Admin\SellOrdersController::class, 'index'])->name('sell-orders.index');
        Route::get('sell-orders/pending', [\App\Http\Controllers\Admin\SellOrdersController::class, 'pending'])->name('sell-orders.pending');
        Route::get('sell-orders/in-process', [\App\Http\Controllers\Admin\SellOrdersController::class, 'inProcess'])->name('sell-orders.in-process');
        Route::get('sell-orders-data', [\App\Http\Controllers\Admin\SellOrdersController::class, 'getOrders'])->name('sell-orders.getOrders');
        Route::get('sell-orders/{uniqueId}', [\App\Http\Controllers\Admin\SellOrdersController::class, 'show'])->name('sell-orders.show');
    });
});

// // Admin Only Routes (Auth + Custom Middleware)
// Route::middleware(['auth', 'is_admin'])->prefix('admin')->as('admin.')->group(function () {
//     Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
//     Route::get('/users', [AdminController::class, 'users'])->name('users');
// });

Auth::routes();

//Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
