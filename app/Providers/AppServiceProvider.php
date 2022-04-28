<?php

namespace App\Providers;

use App\Rules\CpfValid;
use App\Rules\FullName;
use App\Rules\MinMoney;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;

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

        Validator::extend('min_money', function ($attribute, $value) {
            return (new MinMoney)->passes($attribute, $value);
        });
        
        Validator::extend('cpf_valid', function ($attribute, $value) {
            return (new CpfValid)->passes($attribute, $value);
        });
        Validator::extend('full_name', function ($attribute, $value) {
            return (new FullName)->passes($attribute, $value);
        });
    }
}
