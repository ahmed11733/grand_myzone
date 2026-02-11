<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Banners\StoreBannerRequest;
use App\Http\Requests\Admin\Banners\UpdateBannerRequest;
use App\Models\Advertisement;
use App\Models\Banner;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Banner::class);

        $categories =
        Category::whereNull('translation_id')
        ->whereNotNull('parent_id')
        ->where('parent_id', '!=', 1)
        ->where('all_ads', '!=', 1)
        ->get();

        $advertisements = Advertisement::select('id', 'title')->where('visible', 1)->get();

        return view('admin.banners.index', compact('categories', 'advertisements'));
    }

    public function store(StoreBannerRequest $request)
    {
        $this->authorize('create', Banner::class);
//dd($request->validated());
        $banner = Banner::create([
            'link_type' => $request->link_type,
            'link_id'   => $request->link_type == 'sub_category' ? $request->sub_category_id : $request->advertisement_id,
            'is_slider' => $request->is_slider ? 1 : 0,
            'image'     => $request->image_ar
        ]);

        $banner->translation()->create([
            'image'     => $request->image_en,
            'language'  => 'en'
        ]);

        return back()->with('success', __('The action ran successfully!'));
    }

    public function update(UpdateBannerRequest $request, Banner $banner)
    {
        $this->authorize('update', Banner::class);

        $banner->update([
            'link_type' => $request->edit_link_type,
            'link_id'   => $request->edit_link_type == 'sub_category' ?
            $request->edit_sub_category_id : $request->edit_advertisement_id,
            'is_slider' => $request->edit_is_slider ? 1 : 0
        ]);

        if ($request->hasFile('edit_image_ar')) {
            $banner->update([ 'image' => $request->edit_image_ar ]);
        }

        if ($request->hasFile('edit_image_en')) {
            $banner->translation()->updateOrCreate([
                'image'     => $request->edit_image_en ,
                'language'  => 'en'
            ]);
        }

        return back()->with('success', __('The action ran successfully!'));
    }

    public function destroy(Banner $banner)
    {
        $this->authorize('update', Banner::class);

        Storage::delete($banner->image);

        $banner->delete();

        return back()->with('success', __('The action ran successfully!'));
    }
}
