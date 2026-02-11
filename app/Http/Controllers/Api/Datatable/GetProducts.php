<?php

namespace App\Http\Controllers\Api\Datatable;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;

class GetProducts extends Controller
{
    public function __invoke(Request $request)
    {
        $draw   = $request->get('draw');
        $start  = $request->start; //Start is the offset
        $length = $request->length; //How many records to show
        $search = $request->search['value'];

        //Sets the current page
        Paginator::currentPageResolver(function () use ($start, $length) {
            return ($start / $length + 1);
        });

        $server = url('');
        $products =
        DB::table('products')
        ->select([
            'products.id',
            'products.name as name_ar',
            'proTranslation.name as name_en',
            'products.sku',
            'products.min_price',
            'products.max_price',
            'products.stock_quantity',
            'products.onsale',
            'products.stock_status',
            'products.brand',
            'products.weight',
            'products.type',
            'products.validity_period',
            'products.is_new',
            'products.rating_count',
            'products.average_rating',
            'proTranslation.description as description_ar',
            'proTranslation.description as description_en',
            'categories.name as category_name',
            'categories.id as category_id',
            DB::raw("concat('$server/storage/', image_products.image) as image"),
        ])
        ->leftJoin('products as proTranslation', 'products.id', '=', 'proTranslation.translation_id')
        ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
        ->leftJoin('image_products', 'products.id', '=', 'image_products.product_id')
        ->whereNull('products.translation_id')
        ->where(function ($q) use ($search) {
            $q->where('products.id', 'like', '%'.$search.'%');
            $q->orWhere('products.name', 'like', '%'.$search.'%');
        })
        ->groupBy('products.id')
        ->orderBy('products.id', 'desc')
        ->paginate();


        $data = array(
            'draw' => $draw,
            'recordsTotal' => $products->total(),
            'recordsFiltered' => $products->total(),
            'data' => $products,
        );

        return $data;
    }
}
