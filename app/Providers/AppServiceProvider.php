<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\ServiceProvider;
use App\Models\Category;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('includes.nav', function ($view) {
            $categories = Cache::remember('active_categories', 60 * 60 * 12, function () {
                return Category::where('status', 1)->orderBy('title')->get();
            });

            $view->with('categories', $categories);
        });
    }
}
