<?php

namespace App\Http\Controllers\Api\Datatable;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;

class GetComplainSuggestion extends Controller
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
            return ($start / $length);
        });

        $complain_suggestions =
        DB::table('complain_suggestions')
        ->select([
            'complain_suggestions.id',
            'users.name as user_name',
            'users.phone as user_phone',
            'complain_suggestions.message',
            DB::raw('DATE_FORMAT(complain_suggestions.created_at, "%Y-%m-%d") as created_at'),
        ])
        ->leftJoin('users', 'complain_suggestions.user_id', '=', 'users.id')
        ->where(function ($q) use ($search) {
            $q->where('message', 'like', '%'.$search.'%');
            $q->orWhere('users.name', 'like', '%'.$search.'%');
            $q->orWhere('users.phone', 'like', '%'.$search.'%');
        })
        ->orderBy('complain_suggestions.id', $order[0]['dir'])
        ->groupBy('complain_suggestions.id')
        ->paginate();

        $data = array(
            'draw' => $draw,
            'recordsTotal' => $complain_suggestions->total(),
            'recordsFiltered' => $complain_suggestions->total(),
            'data' => $complain_suggestions,
        );

        return $data;
    }
}
