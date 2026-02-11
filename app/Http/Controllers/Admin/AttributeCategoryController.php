<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttributeCategory;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AttributeCategoryController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Category::class);

        $sub_categories = Category::find($request->category_id)->subcategory()->pluck('id');

        $attributes =
        AttributeCategory::where('category_id', $request->category_id)
        ->orWhereIn('sub_category_id', $sub_categories)
        ->with('translation')
        ->get();

        return view('admin.categories.fields.index', compact('attributes'));
    }

    public function show($id)
    {
        $this->authorize('viewAny', Category::class);

        $attributes =
        AttributeCategory::where('parent_id', $id)
        ->with('parent', 'translation')
        ->get();

        $category_id = AttributeCategory::findOrFail($id)->category_id;

        return view('admin.categories.fields.show', compact('attributes', 'id', 'category_id'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Category::class);

        if ($request->key_ar) {
            $attribute = AttributeCategory::create([
                'category_id'   => $request->category_id,
                'key'           => $request->key_ar,
                'value_type'    => $request->value_type,
                'language'      => 'ar'
            ]);

            $attribute->translation()->updateOrCreate([
                'key'       => $request->key_en,
                'language'  => 'en'
            ]);
        }

        if ($request->value_ar) {
            $value = AttributeCategory::create([
                'parent_id'     => $request->parent_id,
                'value'         => $request->value_ar,
                'value_text'    => $request->value_text_ar,
                'language'      => 'ar'
            ]);

            $value->translation()->updateOrCreate([
                'value'         => $request->value_en,
                'value_text'    => $request->value_text_en,
                'language'      => 'en'
            ]);
        }

        return back()->with('success', __('The action ran successfully!'));
    }

    public function update(Request $request, $id)
    {
        $this->authorize('update', Category::class);

        $attributeCategory = AttributeCategory::findOrFail($id);

        if ($request->edit_key_ar) {
            $attributeCategory->update([
                'key'           => $request->edit_key_ar,
                'value_type'    => $request->edit_value_type,
            ]);

            if ($request->edit_value_type == 'text') {
                $attributeCategory->values()->delete();
            }

            $attributeCategory->translation()->updateOrCreate(
                [
                    'translation_id'    => $attributeCategory->id,
                    'language'          => 'en'
                ],
                [
                    'key'       => $request->edit_key_en,
                    'language'  => 'en'
                ]
            );
        }

        if ($request->edit_value_ar) {
            $attributeCategory->update([
                'value'         => $request->edit_value_ar,
                'value_text'    => $request->edit_value_text_ar,
            ]);

            $attributeCategory->translation()->updateOrCreate(
                [
                    'translation_id'    => $attributeCategory->id,
                    'language'          => 'en'
                ],
                [
                    'value'         => $request->edit_value_en,
                    'value_text'    => $request->edit_value_text_en,
                    'language'  => 'en'
                ]
            );
        }

        return back()->with('success', __('The action ran successfully!'));
    }

    public function destroy($id)
    {
        $this->authorize('delete', Category::class);

        $attributeCategory = AttributeCategory::findOrFail($id);

        if ($attributeCategory->advertisements()->count()) {
            return back()->with('error', 'Attributes cannot be deleted because of related ads');
        }

        $attributeCategory->delete();

        $attributeCategory->translation()->delete();

        if( $attributeCategory->values()->count() )
        {
            $attributeCategory->values()->delete();
        }

        return back()->with('success', __('The action ran successfully!'));
    }
}
