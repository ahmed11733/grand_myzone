<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Datatable\GetAdmins;
use App\Http\Controllers\Api\Datatable\GetCategories;
use App\Http\Controllers\Api\Datatable\GetCategoryAttributes;
use App\Http\Controllers\Api\Datatable\GetAdvertisements;
use App\Http\Controllers\Api\Datatable\GetStories;
use App\Http\Controllers\Api\Datatable\GetReportedAdvertisements;
use App\Http\Controllers\Api\Datatable\GetAdvertisementsComments;
use App\Http\Controllers\Api\Datatable\GetGovernments;
use App\Http\Controllers\Api\Datatable\GetCities;
use App\Http\Controllers\Api\Datatable\GetAreas;
use App\Http\Controllers\Api\Datatable\GetBanners;
use App\Http\Controllers\Api\Datatable\GetWelcomes;
use App\Http\Controllers\Api\Datatable\GetReportReasons;
use App\Http\Controllers\Api\Datatable\GetUsers;
use App\Http\Controllers\Api\Datatable\GetNotifications;
use App\Http\Controllers\Api\Datatable\GetSettings;
use App\Http\Controllers\Api\Datatable\GetContactUs;
use App\Http\Controllers\Api\Datatable\GetComplainSuggestion;
use App\Http\Controllers\Api\Ajax\GetGeneralNotesReportedAds;

Route::prefix('/datatable')->group(function (){
    Route::get('admins', GetAdmins::class);
    Route::get('categories', GetCategories::class);
    Route::get('category/attributes', GetCategoryAttributes::class);
    Route::get('advertisements', GetAdvertisements::class);
    Route::get('advertisements/reports', GetReportedAdvertisements::class);
    Route::get('advertisements/comments', GetAdvertisementsComments::class);
    Route::get('stories', GetStories::class);
//    Route::get('advertisements/report', GetAdvertisementReports::class);
    Route::get('governments', GetGovernments::class);
    Route::get('cities', GetCities::class);
    Route::get('areas', GetAreas::class);
    Route::get('banners', GetBanners::class);
    Route::get('welcomes', GetWelcomes::class);
    Route::get('report_reasons', GetReportReasons::class);
    Route::get('users', GetUsers::class);
    Route::get('notifications', GetNotifications::class);
    Route::get('settings', GetSettings::class);
    Route::get('contact_us', GetContactUs::class);
    Route::get('complain_suggestions', GetComplainSuggestion::class);

//    Route::get('orders_dashboard', 'GetDashboardOrders');

//    Route::prefix('reports')->namespace('Reports')->group(function (){
//        Route::get('orders', 'GetOrders');
//        Route::get('products', 'GetProducts');
//        Route::get('products/receipt', 'GetProductsReceipt');
//        Route::get('delegates', 'GetDelegates');
//        Route::get('customers', 'GetCustomers');
//    });
});

Route::prefix('/ajax')->group(function(){
    Route::get('/reports/general_notes/{id}', GetGeneralNotesReportedAds::class);
});
