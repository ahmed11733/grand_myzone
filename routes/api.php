<?php

use App\Http\Controllers\Api\V100\Advertisements\GetAdvertisementsLocations;
use App\Http\Controllers\Api\V100\Auth\GenerateBeamsToken;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V100\GetWelcomePage;
use App\Http\Controllers\Api\V100\Auth\RegisterUser;
use App\Http\Controllers\Api\V100\Auth\SendUserConfirmationCode;
use App\Http\Controllers\Api\V100\Auth\VerifyUserConfirmationCode;
use App\Http\Controllers\Api\V100\Auth\UserLogin;
use App\Http\Controllers\Api\V100\Auth\UserLogout;
use App\Http\Controllers\Api\V100\Auth\DeleteUser;
use App\Http\Controllers\Api\V100\Home\GetHomeDetails;
use App\Http\Controllers\Api\V100\Categories\GetCategories;
use App\Http\Controllers\Api\V100\Categories\GetSubCategory;
use App\Http\Controllers\Api\V100\Categories\GetAttributesCategory;
use App\Http\Controllers\Api\V100\Categories\GetSubAttributesCategory;
use App\Http\Controllers\Api\V100\Governments\GetGovernments;
use App\Http\Controllers\Api\V100\Governments\GetCities;
use App\Http\Controllers\Api\V100\Governments\GetAreas;
use App\Http\Controllers\Api\V100\Advertisements\SetAdvertisement;
use App\Http\Controllers\Api\V100\Advertisements\GetAdvertisements;
use App\Http\Controllers\Api\V100\Advertisements\GetAdvertisementDetails;
use App\Http\Controllers\Api\V100\Advertisements\UpdateAdvertisement;
use App\Http\Controllers\Api\V100\Advertisements\DeleteAdvertisement;
use App\Http\Controllers\Api\V100\Advertisements\SetPurchasedAdvertisement;
use App\Http\Controllers\Api\V100\Advertisements\SetAdvertisementSpecial;
use App\Http\Controllers\Api\V100\Advertisements\DeleteAdvertisementImage;
use App\Http\Controllers\Api\V100\Advertisements\GetAdvertisementPremiumCost;
use App\Http\Controllers\Api\V100\Advertisements\Comments\GetAdvertisementComments;
use App\Http\Controllers\Api\V100\Advertisements\Comments\SetAdvertisementComment;
use App\Http\Controllers\Api\V100\Advertisements\GetAdvertisementSpecifications;
use App\Http\Controllers\Api\V100\Advertisements\Reports\SetAdvertisementReport;
use App\Http\Controllers\Api\V100\Advertisements\Reports\GetReportReasons;
use App\Http\Controllers\Api\V100\Favorites\SetFavorite;
use App\Http\Controllers\Api\V100\Favorites\GetFavorite;
use App\Http\Controllers\Api\V100\Follows\StoreFollower;
use App\Http\Controllers\Api\V100\Stories\SetStory;
use App\Http\Controllers\Api\V100\Stories\GetStoryDetails;
use App\Http\Controllers\Api\V100\Stories\SetSeenStory;
use App\Http\Controllers\Api\V100\Stories\GetAdminStories;
use App\Http\Controllers\Api\V100\Advertisements\Filters\GetFilterDetails;
use App\Http\Controllers\Api\V100\Advertisements\Filters\GetFilterResult;
use App\Http\Controllers\Api\V100\Advertisements\Filters\GetOrderBy;
use App\Http\Controllers\Api\V100\Advertisements\Filters\GetSearch;
use App\Http\Controllers\Api\V100\Messages\GetChats;
use App\Http\Controllers\Api\V100\Messages\SetMessage;
use App\Http\Controllers\Api\V100\Messages\GetChatMessages;
use App\Http\Controllers\Api\V100\Profile\UpdateProfile;
use App\Http\Controllers\Api\V100\Profile\GetProfile;
use App\Http\Controllers\Api\V100\Profile\GetOwnProfile;
use App\Http\Controllers\Api\V100\Profile\GetProfileFavorite;
use App\Http\Controllers\Api\V100\Profile\GetProfileFollower;
use App\Http\Controllers\Api\V100\Profile\GetProfileFollowing;
use App\Http\Controllers\Api\V100\Profile\GetProfileAdvertisement;
use App\Http\Controllers\Api\V100\Profile\RequestVerification;
use App\Http\Controllers\Api\V100\Notifications\GetNotifications;
use App\Http\Controllers\Api\V100\Settings\SetContactUs;
use App\Http\Controllers\Api\V100\Settings\GetAboutUs;
use App\Http\Controllers\Api\V100\Settings\GetPrivacyPolicy;
use App\Http\Controllers\Api\V100\Settings\GetTermsAndCondition;
use App\Http\Controllers\Api\V100\Settings\GetHelp;
use App\Http\Controllers\Api\V100\Settings\SetComplaintsSuggestions;
use App\Http\Controllers\Api\V100\Settings\GetStoryControlSetting;
use App\Http\Controllers\Api\V100\Categories\GetAdvertisementTypes;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::prefix('/v1')->group(function (){
    Route::get('welcome', GetWelcomePage::class);

    Route::post('register', RegisterUser::class);
    Route::post('code_send', SendUserConfirmationCode::class);
    Route::post('code_check', VerifyUserConfirmationCode::class);
    Route::post('login', UserLogin::class);
    Route::post('logout', UserLogout::class);

    Route::get('home', GetHomeDetails::class);

    Route::get('categories', GetCategories::class);
    Route::get('subcategory', GetSubCategory::class);
    Route::get('category/attributes', GetAttributesCategory::class);
    Route::get('get-advertisement-types', GetAdvertisementTypes::class);

    Route::get('category/attributes/sub/{id}', GetSubAttributesCategory::class);

    Route::get('governments', GetGovernments::class);
    Route::get('cities', GetCities::class);
    Route::get('areas', GetAreas::class);

    Route::get('advertisements', GetAdvertisements::class);
    Route::get('advertisements/specifications', GetAdvertisementSpecifications::class);
    Route::get('advertisement/{id}', GetAdvertisementDetails::class);
    Route::get('advertisements/locations', GetAdvertisementsLocations::class);
    Route::get('advertisement/{advertisement}/comments', GetAdvertisementComments::class);
    Route::get('profile', GetProfile::class);

    Route::get('filter/details', GetFilterDetails::class);
    Route::get('filter/result', GetFilterResult::class);
    Route::get('order_by', GetOrderBy::class);
    Route::get('search', GetSearch::class);

    Route::get('/story/admin', GetAdminStories::class);
    Route::get('/story', GetStoryDetails::class);

    Route::middleware('auth:sanctum')->group(function(){

        Route::get('/generate-beams-token', GenerateBeamsToken::class);

        Route::get('delete_user', DeleteUser::class);

        Route::post('advertisement', SetAdvertisement::class);
        Route::post('advertisement/comment', SetAdvertisementComment::class);
        Route::post('advertisement/report', SetAdvertisementReport::class);
        Route::get('advertisements/premium_cost', GetAdvertisementPremiumCost::class);
        Route::post('advertisement/{advertisement}', UpdateAdvertisement::class);
        Route::delete('advertisement/{advertisement}', DeleteAdvertisement::class);
        Route::post('advertisement/{advertisement}/purchased', SetPurchasedAdvertisement::class);
        Route::get('report_reasons', GetReportReasons::class);
        Route::post('advertisements/special', SetAdvertisementSpecial::class);
        Route::delete('advertisement/image/{advertisement_images}', DeleteAdvertisementImage::class);

        Route::post('favorite', SetFavorite::class);
        Route::get('favorite', GetFavorite::class);

        Route::post('/follow', StoreFollower::class);

        Route::post('/story', SetStory::class);
        Route::post('/story/seen', SetSeenStory::class);

        Route::get('chats', GetChats::class);
        Route::post('message', SetMessage::class);
        Route::get('chat/messages', GetChatMessages::class);

        Route::get('notifications', GetNotifications::class);

        Route::post('profile', UpdateProfile::class);
        Route::get('getProfile', GetOwnProfile::class);
        Route::post('profile/request-verification', RequestVerification::class);
        Route::get('profile/favorite', GetProfileFavorite::class);
        Route::get('profile/followers', GetProfileFollower::class);
        Route::get('profile/followings', GetProfileFollowing::class);
        Route::get('profile/advertisements', GetProfileAdvertisement::class);

        Route::post('complaints_suggestions', SetComplaintsSuggestions::class);
    });

        Route::post('contact_us', SetContactUs::class);
        Route::get('about_us', GetAboutUs::class);
        Route::get('privacy_policy', GetPrivacyPolicy::class);
        Route::get('terms_condition', GetTermsAndCondition::class);
        Route::get('help', GetHelp::class);
        Route::get('story_control', GetStoryControlSetting::class);
});

include 'api_datatable.php';
