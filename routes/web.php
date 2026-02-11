<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\AttributeCategoryController;
use App\Http\Controllers\Admin\AdvertisementController;
use App\Http\Controllers\Admin\StoryController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\GovernmentController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\AreaController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\WelcomeController;
use App\Http\Controllers\Admin\ReportReasonController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ContactUsController;
use App\Http\Controllers\Admin\ComplainSuggestionController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\CommentController;
use App\Http\Controllers\Admin\PropertiesController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('/', function (){ return view('index'); });

Route::get('products/{id}', [AdvertisementController::class, 'share']);

Route::post('/contact-us', [SettingController::class, 'setContactUs']);

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'viewLoginPage'])->name('login');
    Route::post('login', [AuthController::class, 'authenticate'])->name('authenticate');

    Route::middleware('auth')->group(function () {
        Route::get('dashboard', [HomeController::class, 'reportStatistics'])->name('dashboard.index');

        Route::get('categories/status/{id}', [CategoryController::class, 'changeStatus'])->name('categories.changeStatus');
        Route::get('get-advertisement-types', [CategoryController::class, 'getAdvertisementsTypes'])->name('categories.get-advertisement-types');
        Route::post('get-advertisement-types', [CategoryController::class, 'addAdvertisementsTypes'])->name('categories.add-advertisement-types');
        Route::put('update-advertisement-types/{id}', [CategoryController::class, 'updateAdvertisementsTypes'])->name('categories.update-advertisement-types');
        Route::delete('delete-advertisement-types/{id}', [CategoryController::class, 'deleteAdvertisementsTypes'])->name('categories.delete-advertisement-types');
        Route::resource('categories', CategoryController::class, ['except' => 'create', 'edit']);
        Route::resource('category_fields', AttributeCategoryController::class, ['except' => 'create', 'edit']);
        Route::resource('property_fields', PropertiesController::class, ['except' => 'create', 'edit']);
        Route::get('advertisements/special/requests', [AdvertisementController::class, 'specialRequests'])->name('advertisements.special.requests');

        Route::post('advertisements/status/{id}', [AdvertisementController::class, 'changeStatus'])->name('advertisements.changeStatus');
        Route::get('advertisements/special/{id}', [AdvertisementController::class, 'changeSpecial'])->name('advertisements.changeSpecial');
        Route::get('advertisements/status/{id}', [AdvertisementController::class, 'changeStatus'])->name('advertisements.changeStatus');
        Route::post('advertisements/notes/{id}', [AdvertisementController::class, 'addNotes'])->name('advertisements.addNotes');
        Route::get('advertisements/delete_image/{id}', [AdvertisementController::class, 'deleteImage'])->name('advertisements.deleteImage');
        Route::get('advertisements/special', [AdvertisementController::class, 'index']);
        Route::resource('advertisements', AdvertisementController::class, ['except' => 'show', 'store', 'create', 'edit']);

        Route::post('advertisements/reports/notes/{id}', [AdvertisementController::class, 'reportAddNotes'])->name('advertisements.reports.addNotes');
        Route::get('advertisements/reports', [AdvertisementController::class, 'reportedAdvertisements'])->name('advertisements.reports');
        Route::delete('advertisements/reports/destroy/{id}', [AdvertisementController::class, 'destroyReportedAdvertisements'])->name('advertisements.reports.destroy');

        Route::resource('comments', CommentController::class, ['except' => 'show', 'store', 'create', 'edit']);

        Route::get('stories/status/{id}', [StoryController::class, 'changeStatus'])->name('stories.changeStatus');
        Route::resource('stories', StoryController::class, ['except' => ['show', 'edit']]);

        Route::resource('messages', MessageController::class, ['except' => 'show', 'create', 'edit']);

        Route::resource('governments', GovernmentController::class, ['except' => 'show', 'create', 'edit']);
        Route::resource('cities', CityController::class, ['except' => 'show', 'create', 'edit']);
        Route::resource('areas', AreaController::class, ['except' => 'show', 'create', 'edit']);

        Route::resource('banners', BannerController::class, ['except' => 'show', 'create', 'edit']);

        Route::get('settings/story-control', [SettingController::class, 'storyControl'])->name('settings.storyControl');
        Route::post('settings/story-control/toggle', [SettingController::class, 'toggleStoryStatus'])->name('settings.toggleStoryStatus');
        Route::resource('settings', SettingController::class, ['except' => 'index', 'create', 'edit']);
        Route::resource('contact_us', ContactUsController::class, ['except' => 'store', 'update', 'create', 'edit']);
        Route::resource('complain_suggestions', ComplainSuggestionController::class, ['except' => 'store', 'update', 'create', 'edit']);
        Route::resource('welcomes', WelcomeController::class, ['except' => 'show', 'create', 'edit']);
        Route::resource('report_reasons', ReportReasonController::class, ['except' => 'show', 'create', 'edit']);

        Route::get('admins/status/{id}', [AdminController::class, 'changeStatus'])->name('admins.changeStatus');
        Route::get('admins/history-log', [AdminController::class, 'historyLog'])->name('admins.historyLog');
        Route::delete('admins/history-log/{id}/delete', [AdminController::class, 'destroyHistoryLog'])->name('admins.destroyHistoryLog');
        Route::resource('admins', AdminController::class, ['except' => 'show', 'create', 'edit']);

        Route::post('users/notification/{id}', [UserController::class, 'sendNotification'])->name('users.sendNotification');
        Route::post('users/notes/{id}', [UserController::class, 'addNotes'])->name('users.addNotes');
        Route::get('users/status/{id}', [UserController::class, 'changeStatus'])->name('users.changeStatus');
        Route::get('users/follow_up/{id}', [UserController::class, 'changeFollowUp'])->name('users.changeFollowUp');
        Route::get('users/under_revision', [UserController::class, 'underRevision'])->name('users.underRevision');
        Route::get('users/verifications', [UserController::class, 'verifications'])->name('users.verifications');
        Route::post('users/verify/{id}', [UserController::class, 'verify'])->name('users.verify');
        Route::resource('users', UserController::class, ['except' => 'show', 'create', 'edit']);

        Route::resource('notifications', NotificationController::class, ['except' => 'show', 'create', 'update', 'edit']);

        Route::get('logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('set-locale/{locale}', function ($locale) {
            session()->put('locale', $locale);
            return redirect()->back();
        })->name('locale.setting');
    });
});
Route::get('/auth/code', function (){
    $code=\App\Models\VerificationCode::where('information',request()->phone)->first();
    if($code){
        return $code->code;
    }
    else{
        return 'Invalid Code';
    }
});
Route::get('delete-account', function () {
    return view('delete-account');
});
Route::get('privacy', function () {
    return view('privacy');
});

Route::post('delete-account', function () {
    if (\App\Models\User::where('phone', request('phone'))->first()) {
        \App\Models\User::where('phone', request('phone'))->delete();
        return redirect()->back()->with('success', 'Delete Successfully');
    }
})->name('deleteAccount');


