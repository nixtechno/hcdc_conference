<?php

namespace App\Providers;

use App\Models\Profile;
use App\Observers\ProfileObserver;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Session;
use DB;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);
        Profile::observe(ProfileObserver::class);
        // config(['projects' => DB::table('projects')
        //     // ->where('id', '=', session('project_id'))
        //     ->get()]);

            // dd(config('projects'));

            
            // dd(session());
    }
}
