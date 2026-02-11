<?php

namespace App\Http\Controllers\Api\Datatable;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;

class GetWelcomes extends Controller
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
        $welcomes =
        DB::table('welcomes')
        ->select([
            'welcomes.id',
            'welcomes.title as title_ar',
            'welcomes.content as content_ar',
            DB::raw("concat('$server/storage/', welcomes.image) as image"),
            'welTranslation.title as title_en',
            'welTranslation.content as content_en',
        ])
        ->leftJoin('welcomes as welTranslation', 'welcomes.id', '=', 'welTranslation.translation_id')
        ->whereNull('welcomes.translation_id')
        ->where(function ($q) use ($search) {
            $q->where('welcomes.id', 'like', '%'.$search.'%');
            $q->orWhere('welcomes.title', 'like', '%'.$search.'%');
            $q->orWhere('welcomes.content', 'like', '%'.$search.'%');
        })
        ->orderBy('welcomes.id', 'desc')
        ->groupBy('welcomes.id')
        ->paginate();

        $data = array(
            'draw' => $draw,
            'recordsTotal' => $welcomes->total(),
            'recordsFiltered' => $welcomes->total(),
            'data' => $welcomes,
        );

        return $data;
    }
}
