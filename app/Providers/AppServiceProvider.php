<?php

namespace App\Providers;


use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Uri;
use Livewire\Livewire;
use App\Models\Epic;
use App\Models\Sprint;
use App\Policies\EpicPolicy;
use App\Policies\SprintPolicy;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $base_url = Uri::of(url('/'))->path();
        Livewire::setScriptRoute(fn ($handle) => Route::post($base_url.'/livewire/livewire.js', $handle));
        Livewire::setUpdateRoute(fn ($handle) => Route::post(Uri::of(url('/'))->path().'/livewire/update', $handle)->middleware(['web'])->name('custom.'));

        // Register policies
        Gate::policy(Epic::class, EpicPolicy::class);
        Gate::policy(Sprint::class, SprintPolicy::class);
    }
}
