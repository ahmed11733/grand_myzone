<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\AdvertisementsDataTable;
use App\DataTables\AdvertisementsSpecialDataTable;
use App\Models\GeneralNote;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Advertisements\UpdateAdvertisementRequest;
use App\Models\Advertisement;
use App\Models\AdvertisementImage;
use App\Models\Area;
use App\Models\Category;
use App\Models\City;
use App\Models\Government;
use App\Models\PersonalDeviceToken;
use App\Models\User;
use App\Services\External\FCM;
use App\Services\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
class AdvertisementController extends Controller
{
    public function index(AdvertisementsDataTable $dataTable)
    {
        $this->authorize('viewAny', Advertisement::class);

        $categories =
        Category::whereNull('translation_id')
        ->whereNotNull('parent_id')
        ->where('parent_id', '!=', 1)
        ->where('all_ads', '!=', 1)
        ->get();

        $governments = Government::whereNull('translation_id')->get();

        $cities = City::whereNull('translation_id')->get();

        $areas = Area::whereNull('translation_id')->get();

        return $dataTable->render('admin.advertisements.index', compact('categories', 'governments',
        'cities', 'areas'));
    }

    public function show($id)
    {
        $advertisement = Advertisement::with('images', 'category', 'value', 'used_tag_value',
            'government', 'city', 'area', 'user', 'comments')
            ->findOrFail($id);

        $user = $advertisement->user()->withTrashed()->withCount('followers', 'advertisements', 'stories')->first();

        $comments = $advertisement->comments()->with('user')->paginate();

        $advertisements =
        Advertisement::where('category_id', $advertisement->category_id)
        ->where('id', '!=', $id)
        ->withCount('comments')
        ->inRandomOrder()
        ->take(4)
        ->get();

        return view('admin.advertisements.show',
            compact('advertisement', 'user', 'comments', 'advertisements'));
    }

    public function update(UpdateAdvertisementRequest $request, Advertisement $advertisement)
    {
        $this->authorize('update', Advertisement::class);
        $advertisement->update([
            'title'             => $request->edit_title,
            'category_id'       => $request->edit_category_id,
            'price'             => $request->edit_price,
            'government_id'     => $request->edit_government_id,
            'city_id'           => $request->edit_city_id,
            'area'           => $request->edit_area_id??null,
            'negotiable'        => $request->edit_negotiable ? 1 : 0,
            'special'           => $request->edit_special ? 1 : 0,
            'purchased'         => $request->edit_purchased ? 1 : 0,
            'description'       => $request->edit_description,
            'ended_at'          => $request->edit_ended_at,
        ]);

        if ($request->hasFile('edit_images')) {

            $advertisement->images()->delete();

            foreach ($request->edit_images as $image) {
                $advertisement->images()->create([
                    'image' => $image
                ]);

                Storage::delete($advertisement->image);
            }
        }

        return back()->with('success', __('The action ran successfully!'));
    }

    public function destroy(Advertisement $advertisement)
    {
        $this->authorize('delete', Advertisement::class);


        $advertisement->banner?$advertisement->banner->delete():'';
        $advertisement->delete();



        return back()->with('success', __('The action ran successfully!'));
    }

    public function reportedAdvertisements()
    {
        return view('admin.advertisements.reports');
    }

    public function reportAddNotes($reportId, Request $request)
    {
        if($request->note) {
            GeneralNote::create([
                'admin_id'  => auth()->id(),
                'type'      => 'report',
                'type_id'   => $reportId,
                'note'      => $request->note
            ]);
        }

        return back()->with('success', __('The action ran successfully!'));
    }

    public function destroyReportedAdvertisements($id)
    {
        $this->authorize('delete', Advertisement::class);

        DB::table('reports')->where('id', $id)->delete();

        return back()->with('success', __('The action ran successfully!'));
    }

    public function addNotes($advertisementId, Request $request)
    {
        if($request->note) {
            GeneralNote::create([
                'admin_id'  => auth()->id(),
                'type'      => 'advertisement',
                'type_id'   => $advertisementId,
                'note'      => $request->note
            ]);
        }

        return back()->with('success', __('The action ran successfully!'));
    }

    public function changeStatus($advertisementId)
    {
        $advertisement = Advertisement::find($advertisementId);

        if (request()->reason) {
            $advertisement->update([ 'reject_reason' => request()->reason ]);

            $status = 2;

            Notification::notify('advertisement', $advertisement->user_id, $advertisement->user_id, $advertisementId,
                __('Myzzone'), request()->reason);
        }else {
            $status = $advertisement->visible == 1 ? 0 : 1;
//
//            if ($status == 1) {
//
//                $user = User::find($advertisement->user_id);
//
//                Notification::notify('advertisement', $user->id, $user->id, $advertisement->id,
//                    __('Myzzone'), __('Your ad has been accepted'));
//
//                $user->followers()->where('follower_id','!=',$user->id)->chunk(100, function ($users) use ($advertisement) {
//                    foreach ($users as $user) {
//
//                        \App\Models\Notification::create([
//                            'type'              => 'advertisement',
//                            'text'              => __('The user who follows him posted a new ad'),
//                            'advertisement_id'  => $advertisement->id,
//                            'user_id'  => $user->id,
//                            'is_all'            => 1,
//                            'action_by_id'            => $advertisement->user_id
//                        ]);
//
//                        $device_token = PersonalDeviceToken::where('user_id', $user->id)->pluck('device_token')->toArray();
//
//                        $data = [
//                            'type'              => 'advertisement',
//                            'advertisement_id'  => $advertisement->id,
//                            'title'             => __('Myzzone'),
//                            'body'              => __('The user who follows him posted a new ad'),
//                            'sound'             => 'default',
//                        ];
//
//                        FCM::send($device_token, $data);
//                    }
//                });
//            }
        }

        $advertisement->update([ 'visible' => $status ]);

        return response()->json($status);
    }

    public function specialRequests(AdvertisementsSpecialDataTable $dataTable)
    {

        $categories =
            Category::whereNull('translation_id')
                ->whereNotNull('parent_id')
                ->where('parent_id', '!=', 1)
                ->where('all_ads', '!=', 1)
                ->get();

        $governments = Government::whereNull('translation_id')->get();

        $cities = City::whereNull('translation_id')->get();

        $areas = Area::whereNull('translation_id')->get();

        return $dataTable->render('admin.advertisements.index', compact('categories', 'governments',
            'cities', 'areas'));
    }

    public function changeSpecial($advertisementId)
    {
        $advertisement = Advertisement::find($advertisementId);

        $status = $advertisement->special == 1 ? 0 : 1;

        if ($status == 1) {
            Notification::notify('advertisement', $advertisement->user_id, $advertisement->user_id, $advertisement->id,
                __('Myzzone'), __('Your ad has been upgraded to premium successfully'));
        }


        $advertisement->update([ 'special' => $status ,'ended_at'=>Carbon::now()->addMonth()]);

        return response()->json($status);
    }

    public function deleteImage($imageId)
    {
        AdvertisementImage::findOrFail($imageId)->delete();

        return back()->with('success', __('The action ran successfully!'));
    }

// In your ProductController
    public function share($id)
    {
        try {
            // Get product details if needed for the page
            $product = Advertisement::findOrFail($id);

            return view('share', [
                'product' => $product,
                'androidAppUrl' => 'https://play.google.com/store/apps/details?id=grand.myzone_',
                'iosAppUrl' => 'https://apps.apple.com/eg/app/myzzone/id1591212620',
                'deepLinkUrl' => "myzzone://product/{$id}"  // This variable is needed in the template
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error in share link: ' . $e->getMessage());
            // Return a fallback page if product not found or other error
            return view('share', [
                'androidAppUrl' => 'https://play.google.com/store/apps/details?id=grand.myzone_',
                'iosAppUrl' => 'https://apps.apple.com/eg/app/myzzone/id1591212620',
                'deepLinkUrl' => "myzzone://product/{$id}"  // This variable is needed in the template
            ]);
        }
    }

}
