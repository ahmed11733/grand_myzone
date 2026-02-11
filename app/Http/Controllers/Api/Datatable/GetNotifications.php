<?php

namespace App\Http\Controllers\Api\Datatable;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;

class GetNotifications extends Controller
{
    public function __invoke(Request $request)
    {
        $draw   = $request->get('draw');
        $start  = $request->start; //Start is the offset
        $length = $request->length; //How many records to show
        $search = $request->search['value'];

        //Sets the current page
        Paginator::currentPageResolver(function () use ($start, $length) {
            return ($start / $length);
        });

        $notifications =
        DB::table('notifications')
        ->select([
            'notifications.id',
            'notifications.text',
            'users.id as user_id',
            'users.name',
            'users.email',
            'users.phone',
        ])
        ->leftJoin('users', 'notifications.user_id', '=', 'users.id')
        ->where('notifications.type', 'admin')
        ->where(function ($q) use ($search) {
            $q->where('notifications.text', 'like', '%'.$search.'%');
            $q->orWhere('users.name', 'like', '%'.$search.'%');
            $q->orWhere('users.email', 'like', '%'.$search.'%');
            $q->orWhere('users.phone', 'like', '%'.$search.'%');
        })
            ->orderBy('notifications.created_at','desc')
        ->paginate();

        $data = array(
            'draw' => $draw,
            'recordsTotal' => $notifications->total(),
            'recordsFiltered' => $notifications->total(),
            'data' => $notifications,
        );

        return $data;
    }
}
