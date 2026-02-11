<?php

namespace App\Http\Controllers\Api\Ajax;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;

class GetGeneralNotesReportedAds extends Controller
{
    public function __invoke($reportId)
    {
        $server = url('');
        return
        DB::table('general_notes')
        ->select([
            'general_notes.id',
            'general_notes.note',
            DB::raw('DATE_FORMAT(general_notes.created_at, "%Y-%m-%d %H:%i") as created_at'),
            'admins.name as admin_name',
            DB::raw("concat('$server/storage/', admins.image) as admin_image"),
        ])
        ->leftJoin('users as admins', 'general_notes.admin_id', '=', 'admins.id')
        ->where(['general_notes.type' => 'report', 'type_id' => $reportId])
        ->groupBy('general_notes.id')
        ->get();
    }
}
