<?php

use Illuminate\Support\Facades\Route;
use Unusualdope\BannerManager\Livewire\BannerGroupIndex;
use Unusualdope\BannerManager\Livewire\BannerGroupForm;
use Unusualdope\BannerManager\Livewire\BannerForm;

$prefix = config('banner-manager.admin_route_prefix', 'admin');
$middleware = config('banner-manager.admin_middleware', ['web', 'auth']);

Route::prefix($prefix)
    ->middleware($middleware)
    ->group(function () {
        // Main Index - Shows Banner Groups
        Route::get('/banner-manager', BannerGroupIndex::class)
            ->name('banner-manager.index');

        // Create Banner Group
        Route::get('/banner-manager/create', BannerGroupForm::class)
            ->name('banner-manager.groups.create');

        // Edit Banner Group (shows group details + banners list)
        Route::get('/banner-manager/{bannerGroup}/edit', BannerGroupForm::class)
            ->name('banner-manager.groups.edit');

        // Banner routes (nested under group)
        Route::get('/banner-manager/{bannerGroup}/banners/create', BannerForm::class)
            ->name('banner-manager.banners.create');

        Route::get('/banner-manager/{bannerGroup}/banners/{banner}/edit', BannerForm::class)
            ->name('banner-manager.banners.edit');

        // Alias for backward compatibility
        Route::get('/banner-groups', BannerGroupIndex::class)
            ->name('banner-manager.groups.index');
    });
