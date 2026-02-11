<?php

namespace App\Http\Controllers\Api\Datatable;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;

class GetReportReasons extends Controller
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

        $reasons =
        DB::table('report_reasons')
        ->select([
            'report_reasons.id',
            'report_reasons.reason as reason_ar',
            'repTranslation.reason as reason_en',
        ])
        ->leftJoin('report_reasons as repTranslation', 'report_reasons.id', '=', 'repTranslation.translation_id')
        ->whereNull('report_reasons.translation_id')
        ->where(function ($q) use ($search) {
            $q->where('report_reasons.id', 'like', '%'.$search.'%');
            $q->orWhere('report_reasons.reason', 'like', '%'.$search.'%');
        })
        ->orderBy('report_reasons.id', 'desc')
        ->groupBy('report_reasons.id')
        ->paginate();

        $data = array(
            'draw' => $draw,
            'recordsTotal' => $reasons->total(),
            'recordsFiltered' => $reasons->total(),
            'data' => $reasons,
        );

        return $data;
    }
}
