<?php

namespace App\Http\Controllers\Api\V100\Advertisements\Filters;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V100\Advertisements\Filters\SetFilterRequest;
use App\Http\Resources\Advertisements\AdvertisementsResource;
use App\Http\Resources\Categories\ValuesAttributeCategoryResource;
use App\Http\Resources\Companies\CompaniesResource;
use App\Models\Advertisement;
use App\Models\AttributeCategory;
use App\Models\Category;
use App\Models\Property;
use App\Models\User;
use App\Services\RespondActive;
use Illuminate\Http\Request;

class SetFilter extends Controller
{

    public function __invoke(SetFilterRequest $request)
    {
        $data = null;
        if ($request->search_type == 'advertise') {
            $advertisements = Advertisement::query()
                ->when($request->title, function ($query) use ($request) {
                    $query->where('title', 'like', '%' . $request->title . '%');
                })
                ->when($request->category_id &&  $request->category_id!=0 && !$request->sub_category_id, function ($query) use ($request) {
                    $query->where('category_id', $request->category_id);
                })
                ->when($request->sub_category_id, function ($query) use ($request) {
                    $query->where('category_id', $request->sub_category_id);
                })
                ->when($request->properties, function ($query) use ($request) {
                    $query->whereHas('properties', function ($query) use ($request) {
                        foreach ($request->properties as $property) {
                            $query->where('advertisement_property.property_id', $property['id'])
                                ->when($property['text'], function ($query) use($property){
                                    $query->where('advertisement_property.text','like', '%'.$property['text']);

                                });
                        }
                    });
                })
                ->when($request->country_id, function ($query) use ($request) {
                    $query->whereIn('country_id', $request->country_id);
                })
                ->when($request->city_ids, function ($query) use ($request) {
                    $query->whereIn('city', $request->city_ids);
                })
                ->when($request->max_price && $request->min_price, function ($query) use ($request) {
                    $query->where('price', '>=', $request->min_price)->where('price', '<=', $request->max_price);
                })
                ->paginate();

            if ($request->category_id!=0) {
                $category = Category::whereId($request->category_id)->first();
                $property = $category->properties()->where('is_category_type', 1)->first();

                $data['tags'] = ValuesAttributeCategoryResource::collection($property->values()        ->whereNull('translation_id')
                    ->with('translation')
                ->get());
            }
            else{
                $category = Category::whereHas('properties')->first();
                $property = $category->properties()->where('is_category_type', 1)->first();
                $data['tags'] = ValuesAttributeCategoryResource::collection($property->values);


            }

            $data['advertisements'] = AdvertisementsResource::collection($advertisements)->response()->getData();

        } else {
            $data['companies'] = CompaniesResource::collection(User::where('account_type', 'company')
                ->when($request->category_id != 0, function ($query) use ($request) {
                    $query->where('category_id', $request->category_id);


                })
                ->when($request->title, function ($query) use ($request) {
                    $query->where('name', 'like', '%' . $request->title . '%');
                })
                ->when($request->country_id, function ($query) use ($request) {
                    $query->whereIn('country_id', $request->country_id);
                })
                ->paginate(30))->response()->getData();


        }
        return RespondActive::success('The action ran successfully!', $data);

    }
//    public function __invoke(SetFilterRequest $request)
//    {
//        $data=null;
//        if($request->search_type=='advertise') {
//            $advertisements =
//                Advertisement::where('category_id', $request->category_id)
//                    ->when($request->min_price && $request->max_price, function ($query) use ($request) {
//                        $query->whereBetween('price', [$request->min_price, $request->max_price]);
//                    })
//                    ->when($request->title, function ($query) use ($request) {
//                        $query->where('title', 'like', '%' . $request->title . '%');
//                    })
//                    ->when($request->country_id, function ($query) use ($request) {
//                        $query->where('country_id', $request->country_id);
//                    })
//                    ->when($request->search_key && count($request->search_key), function ($query) use ($request) {
//                        foreach ($request->search_key as $index => $key) {
//                            $attribute = AttributeCategory::where('key', $key)->first();
//                            if (is_array($request['attributes'][$index]) && count($request['attributes'][$index]) == 2) {
//                                $query->whereHas('attributes', function ($q) use ($attribute, $index, $request) {
//                                    $q->where('attribute_categories.parent_id', $attribute->id)->whereBetween('value', [$request['attributes'][$index][0], $request['attributes'][$index][1]]);
//                                });
//                            } elseif (is_array($request['attributes'][$index]) && count($request['attributes'][$index]) == 1) {
//                                $query->whereHas('attributes', function ($q) use ($attribute, $index, $request) {
//                                    $q->where('attribute_categories.parent_id', $attribute->id)->where('advertisement_attributes.text', $request['attributes'][$index][0]);
//                                });
//
//                            } else {
//                                $query->whereHas('attributes', function ($q) use ($attribute, $index, $request) {
//                                    $q->where('attribute_categories.parent_id', $attribute->id)->where('advertisement_attributes.attribute_category_id', $request['attributes'][$index]);
//                                });
//
//                            }
//                        }
//                    })
//                    ->paginate(30);
//
//            $attribute =
//                AttributeCategory::where('category_id', $request->category_id)
//                    ->where('used_tag', 1)
//                    ->with('values')
//                    ->first();
//            if ($attribute) {
//                $data['tags'] = ValuesAttributeCategoryResource::collection($attribute->values);
//            }
//
//            $data['advertisements'] = AdvertisementsResource::collection($advertisements)->response()->getData();
//
//        }
//        else{
//            $data['companies']=CompaniesResource::collection(User::where('account_type','company')
//                ->when($request->category_id!=0,function ($query)use($request){
//                        $query->where('category_id',$request->category_id);
//
//
//                })
//                ->when($request->title, function ($query) use ($request) {
//                    $query->where('name', 'like', '%' . $request->title . '%');
//                })
//                ->when($request->country_id, function ($query) use ($request) {
//                    $query->whereIn('country_id',$request->country_id);
//                })
//                ->paginate(30))->response()->getData();
//
//
//
//        }
//        return RespondActive::success('The action ran successfully!', $data);
//
//    }

}
