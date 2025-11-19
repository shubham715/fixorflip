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

// Route::get('/', function () {
//     return view('welcome');
// });

// Public Routes
Route::get('/', function() {
    return redirect()->route('login');
});

Route::get('/about', function() {
    return view('welcome');
})->name('about');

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
});

// // Admin Only Routes (Auth + Custom Middleware)
// Route::middleware(['auth', 'is_admin'])->prefix('admin')->as('admin.')->group(function () {
//     Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
//     Route::get('/users', [AdminController::class, 'users'])->name('users');
// });

Auth::routes();

//Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
