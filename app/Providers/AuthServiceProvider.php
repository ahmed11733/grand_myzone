<?php

namespace App\Providers;

use App\Models\Advertisement;
use App\Models\Area;
use App\Models\Banner;
use App\Models\Category;
use App\Models\City;
use App\Models\Government;
use App\Models\Message;
use App\Models\Notification;
use App\Models\Setting;
use App\Models\Story;
use App\Models\User;
use App\Models\Welcome;
use App\Policies\AdvertisementPolicy;
use App\Policies\AreaPolicy;
use App\Policies\BannerPolicy;
use App\Policies\CategoryPolicy;
use App\Policies\CityPolicy;
use App\Policies\GovernmentPolicy;
use App\Policies\MessagePolicy;
use App\Policies\NotificationPolicy;
use App\Policies\SettingPolicy;
use App\Policies\StoryPolicy;
use App\Policies\UserPolicy;
use App\Policies\WelcomePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        'Admin'                     => 'App\Policies\AdminPolicy',
        'Dashboard'                 => 'App\Policies\DashboardPolicy',
        'Report'                    => 'App\Policies\ReportPolicy',
        User::class                 => UserPolicy::class,
        Category::class             => CategoryPolicy::class,
        Advertisement::class        => AdvertisementPolicy::class,
        Banner::class               => BannerPolicy::class,
        Government::class           => GovernmentPolicy::class,
        City::class                 => CityPolicy::class,
        Area::class                 => AreaPolicy::class,
        Notification::class         => NotificationPolicy::class,
        Welcome::class              => WelcomePolicy::class,
        Setting::class              => SettingPolicy::class,
        Story::class                => StoryPolicy::class,
        Message::class              =>MessagePolicy::class
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        //
    }
}
