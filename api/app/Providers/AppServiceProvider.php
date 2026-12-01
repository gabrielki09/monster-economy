<?php

namespace App\Providers;

use App\Repositories\Eloquent\Drink\DrinkEloquent;
use App\Repositories\Eloquent\Drink\DrinkLocationEloquent;
use App\Repositories\Eloquent\Drink\DrinkMarkEloquent;
use App\Repositories\Eloquent\Drink\DrinkPriceLocationEloquent;
use App\Repositories\Eloquent\Location\LocationEloquent;
use App\Repositories\Eloquent\Location\LocationOpeningHourEloquent;
use App\Repositories\Eloquent\UserEloquent;
use App\Repositories\Interface\Drink\DrinkInterface;
use App\Repositories\Interface\Drink\DrinkLocationInterface;
use App\Repositories\Interface\Drink\DrinkMarkInterface;
use App\Repositories\Interface\Drink\DrinkPriceLocationInterface;
use App\Repositories\Interface\Location\LocationInterface;
use App\Repositories\Interface\Location\LocationOpeningHourInterface;
use App\Repositories\Interface\UserInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            UserInterface::class,
            UserEloquent::class
        );

        $this->app->bind(
            DrinkInterface::class,
            DrinkEloquent::class
        );

        $this->app->bind(
            DrinkLocationInterface::class,
            DrinkLocationEloquent::class
        );

        $this->app->bind(
            DrinkMarkInterface::class,
            DrinkMarkEloquent::class
        );

        $this->app->bind(
            DrinkPriceLocationInterface::class,
            DrinkPriceLocationEloquent::class
        );

        $this->app->bind(
            LocationInterface::class,
            LocationEloquent::class
        );

        $this->app->bind(
            LocationOpeningHourInterface::class,
            LocationOpeningHourEloquent::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
