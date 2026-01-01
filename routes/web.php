<?php

use App\Models\CoveredAreas;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Main/Index');
});
Route::get('/mobile-tyre-fitting', function () {
    return Inertia::render('Main/MobileTyreFitting');
});
Route::get('/tyres', function () {
    return Inertia::render('Main/Tyres');
});
Route::get('/mobile-tyre-repair', function () {
    return Inertia::render('Main/MobileTyreRepair');
});
Route::get('/commercial-tyres', function () {
    return Inertia::render('Main/CommercialTyres');
});
Route::get('/privacy-policy', function () {
    return Inertia::render('Main/PrivacyPolicy');
});
Route::get('/sitemap', function () {
    $areas = CoveredAreas::orderBy('slug', 'asc')->get()->groupBy(function($area) {
        return strtoupper(substr($area['slug'], 0, 1));
    })->toArray();

    ksort($areas); // Sort the groups alphabetically by key (A-Z)

    return Inertia::render('Main/Sitemap', [
        'areas' => $areas
    ]);
});

Route::get('/mobile-tyre-fitting/{area:slug}', function (CoveredAreas $area) {
    return Inertia::render('Main/Location', [
        'location' => ucwords($area->area),
        'slug' => $area->slug
    ]);
});
