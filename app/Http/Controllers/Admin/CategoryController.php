<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Categories\StoreCategoryRequest;
use App\Http\Requests\Admin\Categories\UpdateCategoryRequest;
use App\Models\AdvertisementType;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Category::class);

        return view('admin.categories.index');
    }

    public function show(Category $category)
    {
        $this->authorize('view', Category::class);

        return view('admin.categories.show', compact('category'));
    }

    public function store(StoreCategoryRequest $request)
    {
        $this->authorize('create', Category::class);

        $category = Category::create([
            'name'      => $request->name_ar,
            'parent_id' => $request->parent_id,
            'all_ads'   => $request->all_ads ? 1 : 0,
            'link'      => $request->link,
            'image'     => $request->image,
            'order'     => $request->order,
            'language'  => 'ar',
        ]);

        $category->translation()->create([
            'name'      => $request->name_en,
            'language'  => 'en'
        ]);

        return back()->with('success', __('The action ran successfully!'));
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $this->authorize('update', Category::class);

        $category->update([
            'name'      => $request->edit_name_ar,
            'all_ads'   => $request->edit_all_ads ? 1 : 0,
            'link'      => $request->edit_link,
            'order'      => $request->edit_order,
        ]);

        $category->translation()->updateOrCreate(
            [
                'translation_id'    => $category->id,
                'language'          => 'en'
            ],
            [
                'name'      => $request->edit_name_en,
                'language'  => 'en'
            ]
        );

        if ($request->hasFile('edit_image')) {
            $category->update([ 'image' => $request->edit_image ]);

            if(!empty($category->image)) {
                Storage::delete($category->image);
            }
        }

        return back()->with('success', __('The action ran successfully!'));
    }

    public function destroy(Category $category)
    {
        $this->authorize('delete', Category::class);

        if ($category->subcategory()->count() || $category->attributes()->count() ) {
            $category->delete();
            $category->translations()->delete();
        }else {
            $category->forceDelete();
            $category->translations()->forceDelete();
        }

        return back()->with('success', __('The action ran successfully!'));
    }

    public function changeStatus($categoryId)
    {
        $status = request()->status == "true" ? 1 : 0;

        Category::find($categoryId)->update([ 'active' => $status ]);
    }
    public function getAdvertisementsTypes(Request $request){
        $category=Category::whereId($request->category_id)->first();
        $tags= $category->tags()->where('translation_id',null)->get();
        return view('admin.categories.properties.types', compact('tags'));

    }
    public function addAdvertisementsTypes(Request $request){


        $type=AdvertisementType::create([
             'name'=>$request->name_ar,
             'category_id'=>$request->category_id,
             'language' => 'ar'

        ]);
        $type->translation()->updateOrCreate([
            'name' => $request->name_en,
            'category_id'=>$request->category_id,

            'language' => 'en'
        ]);

        return back()->with('success', __('The action ran successfully!'));

    }
    public function updateAdvertisementsTypes(Request $request,$id){
        $tag=AdvertisementType::whereId($id)->first();
        $tag->update([
            'name'=>$request->name_ar,

        ]);


        $tag->translation()->updateOrCreate(
            [
                'translation_id' => $tag->id,
                'category_id'=>$request->category_id,

                'language' => 'en'
            ],
            [
                'name' => $request->name_en,
                'category_id'=>$request->category_id,

                'language' => 'en'
            ]
        );


        return back()->with('success', __('The action ran successfully!'));

    }
    public function deleteAdvertisementsTypes($id){
        $this->authorize('delete', Category::class);

        $tag=AdvertisementType::whereId($id)->first();
        $tag->delete();

        return back()->with('success', __('The action ran successfully!'));

    }
}
