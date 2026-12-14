<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Website\WebsiteDestinationController;
use App\Http\Controllers\Website\WebsiteBannerController;
use App\Http\Controllers\Website\WebsitePhotoController;
use App\Http\Controllers\Website\WebsiteTestimonialController;
use App\Http\Controllers\Website\WebsiteBlogController;
use App\Http\Controllers\Website\CmsPageController;
use App\Http\Controllers\Website\WebsiteSettingController;

Route::prefix('admin/website')->name('admin.website.')->group(function () {

    Route::resource('destinations', WebsiteDestinationController::class);
    Route::resource('banners', WebsiteBannerController::class);
    Route::resource('photos', WebsitePhotoController::class);
    Route::resource('testimonials', WebsiteTestimonialController::class);
    Route::resource('blogs', WebsiteBlogController::class);
    Route::resource('pages', CmsPageController::class);
    Route::resource('settings', WebsiteSettingController::class);

});
