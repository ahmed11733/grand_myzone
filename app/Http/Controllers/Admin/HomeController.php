<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use App\Models\Category;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function reportStatistics()
    {
        $this->authorize('viewAny', 'Dashboard');

        $startDate = Carbon::parse(request()->start_date)->toDateTimeString();

        $endDate = Carbon::parse(request()->end_date)->toDateTimeString();

        $categoryId = request()->category_id;

        $subCategories = Category::where('parent_id', $categoryId)->pluck('id');

        $categories = Category::mainCategory()->get(['id', 'name']);

        $advertisements =
        Advertisement::query()
        ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
            $query->whereBetween('created_at', [$startDate,$endDate]);
        })
        ->when($categoryId, function ($query) use ($subCategories) {
            $query->whereIn('category_id', $subCategories);
        });

        $advertisementCountByWeek =
        (clone $advertisements)
        ->whereBetween('created_at', [now()->startOfWeek(Carbon::SUNDAY), now()->endOfWeek()])
        ->select([
            DB::raw("DATE_FORMAT(created_at, '%W') as week"),
            DB::raw("COUNT(id) as count_ads")
        ])
        ->groupBy('week')
        ->orderBy('week');

        $advertisementCountByMonth =
        (clone $advertisements)
        ->whereMonth('created_at', now()->month)
        ->select([
            DB::raw("DATE_FORMAT(created_at, '%b %d') as month"),
            DB::raw("COUNT(id) as count_ads")
        ])
        ->groupBy('month')
        ->orderBy('month');

        $advertisementCountByYear =
        (clone $advertisements)
        ->whereYear('created_at', now()->year)
        ->select([
            DB::raw("DATE_FORMAT(created_at, '%b %Y') as year"),
            DB::raw("COUNT(id) as count_ads")
        ])
        ->groupBy('year')
        ->orderBy('year');

        $titleAdvertisementCountByWeek = $advertisementCountByWeek->pluck('week');

        $countAdvertisementCountByWeek = $advertisementCountByWeek->pluck('count_ads');

        $titleAdvertisementCountByMonth = $advertisementCountByMonth->pluck('month');

        $countAdvertisementCountByMonth = $advertisementCountByMonth->pluck('count_ads');

        $titleAdvertisementCountByYear = $advertisementCountByYear->pluck('year');

        $countAdvertisementCountByYear = $advertisementCountByYear->pluck('count_ads');

        $advertisements_count = (clone $advertisements)->count();

        $advertisements_avg = number_format((clone $advertisements)->avg('price'), 2);

        $advertisements_profit =
        DB::table('advertisement_special')
        ->leftJoin('advertisements', 'advertisement_special.advertisement_id', '=', 'advertisements.id')
        ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
            $query->whereBetween('advertisements.created_at', [$startDate.' 00:00:00',$endDate.' 23:59:59']);
        })
        ->when($categoryId, function ($query) use ($subCategories) {
            $query->whereIn('advertisements.category_id', $subCategories);
        })
        ->sum('cost');

        $users =
        User::query()
        ->where('account_type', 'client')
        ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
            $query->whereBetween('created_at', [$startDate.' 00:00:00',$endDate.' 23:59:59']);
        });

        $userCountByWeek =
        (clone $users)
        ->whereBetween('created_at', [now()->startOfWeek(Carbon::SUNDAY), now()->endOfWeek()])
        ->select([
            DB::raw("DATE_FORMAT(created_at, '%W') as week"),
            DB::raw("COUNT(id) as count_users")
        ])
        ->groupBy('week')
        ->orderBy('week');

        $userCountByMonth =
        (clone $users)
        ->whereMonth('created_at', now()->month)
        ->select([
            DB::raw("DATE_FORMAT(created_at, '%b %d') as month"),
            DB::raw("COUNT(id) as count_ads")
        ])
        ->groupBy('month')
        ->orderBy('month');

        $userCountByYear =
        (clone $users)
        ->whereYear('created_at', now()->year)
        ->select([
            DB::raw("DATE_FORMAT(created_at, '%b %Y') as year"),
            DB::raw("COUNT(id) as count_ads")
        ])
        ->groupBy('year')
        ->orderBy('year');

        $titleUserCountByWeek = $userCountByWeek->pluck('week');

        $countUserCountByWeek = $userCountByWeek->pluck('count_users');

        $titleUserCountByMonth = $userCountByMonth->pluck('month');

        $countUserCountByMonth = $userCountByMonth->pluck('count_ads');

        $titleUserCountByYear = $userCountByYear->pluck('year');

        $countUserCountByYear = $userCountByYear->pluck('count_ads');

        $clients_count = (clone $users)->count();

        return view('admin.dashboard.index',
            compact(
                'categories',
                'titleAdvertisementCountByWeek', 'countAdvertisementCountByWeek',
                'titleAdvertisementCountByMonth', 'countAdvertisementCountByMonth',
                'titleAdvertisementCountByYear', 'countAdvertisementCountByYear',
                'titleUserCountByWeek', 'countUserCountByWeek',
                'titleUserCountByMonth', 'countUserCountByMonth',
                'titleUserCountByYear', 'countUserCountByYear',
                'clients_count', 'advertisements_count', 'advertisements_avg',
                'advertisements_profit')
        );
    }
}
