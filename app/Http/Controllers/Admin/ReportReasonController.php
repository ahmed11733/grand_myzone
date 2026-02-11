<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReportReasons\StoreReportReasonRequest;
use App\Http\Requests\Admin\ReportReasons\UpdateReportReasonRequest;
use App\Models\ReportReason;
use App\Models\Setting;

class ReportReasonController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Setting::class);

        return view('admin.settings.report_reasons.index');
    }

    public function store(StoreReportReasonRequest $request)
    {
        $this->authorize('create', Setting::class);

        $report = ReportReason::create([
            'reason' => $request->reason_ar
        ]);

        $report->translation()->create([
            'reason'    => $request->reason_en,
            'language'  => 'en'
        ]);

        return back()->with('success', __('The action ran successfully!'));
    }

    public function update(UpdateReportReasonRequest $request, $id)
    {
        $this->authorize('update', Setting::class);

        $report = ReportReason::find($id);

        $report->update([
            'reason' => $request->edit_reason_ar
        ]);

        $report->translation()->update([
            'reason'    => $request->edit_reason_en,
            'language'  => 'en'
        ]);

        return back()->with('success', __('The action ran successfully!'));
    }

    public function destroy($id)
    {
        $this->authorize('delete', Setting::class);

        $report = ReportReason::find($id);

        $report->translation()->delete();

        $report->delete();

        return back()->with('success', __('The action ran successfully!'));
    }
}
