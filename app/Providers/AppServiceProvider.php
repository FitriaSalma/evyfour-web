<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Blade;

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
        Paginator::useBootstrap();

        Gate::define('super', function(User $user) {
            return $user->email == 'fitriasalmafourth@gmail.com';
        });
        Gate::define('admin', function(User $user) {
            return $user->is_admin;
        });
        Gate::define('special', function(User $user) {
            return $user->email === 'fitriasalmafourth@gmail.com';
        });

        //menampilkan mata uang rupiah
        Blade::directive('currency', function ( $expression ) { return "Rp. <?php echo number_format($expression,0,',','.'); ?>"; });
    }
}
