<?php

namespace App\Http\Controllers\Api\Datatable;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;

class GetCities extends Controller
{
    public function __invoke(Request $request)
    {
        $draw   = $request->get('draw');
        $start  = $request->start; //Start is the offset
        $length = $request->length; //How many records to show
        $search = $request->search['value'];
        $order  = $request->get('order');

        //Sets the current page
        Paginator::currentPageResolver(function () use ($start, $length) {
            return ($start / $length + 1);
        });

        $cities =
        DB::table('cities')
        ->select([
            'cities.id',
            'cities.name as name_ar',
            'governments.name as government_name',
            'governments.id as government_id',
            'citTranslation.name as name_en',
        ])
        ->leftJoin('governments', 'cities.government_id', '=', 'governments.id')
        ->leftJoin('cities as citTranslation', 'cities.id', '=', 'citTranslation.translation_id')
        ->whereNull(['cities.translation_id', 'cities.deleted_at'])
        ->where(function ($q) use ($search) {
            $q->where('cities.id', 'like', '%'.$search.'%');
            $q->orWhere('cities.name', 'like', '%'.$search.'%');
            $q->orWhere('governments.name', 'like', '%'.$search.'%');
        })
        ->orderBy('cities.id', $order[0]['dir'])
        ->groupBy('cities.id')
        ->paginate();

        $data = array(
            'draw' => $draw,
            'recordsTotal' => $cities->total(),
            'recordsFiltered' => $cities->total(),
            'data' => $cities,
        );

        return $data;
    }
}
