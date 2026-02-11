<?php

namespace App\Http\Controllers\Api\Datatable;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;

class GetStories extends Controller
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

        $server = url('');
        $stories =
        DB::table('stories')
        ->select([
            'stories.id',
            'users.name as user_name',
            'users.phone as user_phone',
            'stories.admin_accepted',
            'stories.file_type',
            DB::raw("concat('$server/storage/', stories.file) as file"),
            DB::raw('DATE_FORMAT(stories.created_at, "%Y-%m-%d") as created_at'),
        ])
        ->leftJoin('users', 'stories.user_id', '=', 'users.id')
        ->where(function ($q) use ($search) {
            $q->where('stories.id', 'like', '%'.$search.'%');
            $q->orWhere('users.name', 'like', '%'.$search.'%');
        })
        ->orderBy('stories.id', $order[0]['dir'])
        ->paginate();

        $data = array(
            'draw' => $draw,
            'recordsTotal' => $stories->total(),
            'recordsFiltered' => $stories->total(),
            'data' => $stories,
        );

        return $data;
    }
}
