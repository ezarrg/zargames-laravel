<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Session;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void { require_once base_path('app/Support/helpers.php'); }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $lang = Session::get('locale', config('app.locale', 'en'));
            app()->setLocale($lang);
            $view->with('currentLang', $lang);
        });
    }
}
