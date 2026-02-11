<?php

namespace App\Http\Controllers\Api\V100\Advertisements\Reports;

use App\Http\Controllers\Controller;
use App\Http\Resources\Settings\ReportReasonResource;
use App\Models\ReportReason;
use App\Services\RespondActive;

class GetReportReasons extends Controller
{
    public function __invoke()
    {
        $reasons = ReportReason::select('id', 'reason')->whereNull('translation_id')->get();

        $reasons = ReportReasonResource::collection($reasons);

        return RespondActive::success('The action ran successfully!', $reasons);
    }
}
