<?php

namespace App\DataTables;

use App\Models\User;
use Illuminate\Support\Str;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class UserDataTable extends DataTable
{
    /**
     * Build DataTable class.
     *
     * @param mixed $query Results from query() method.
     * @return \Yajra\DataTables\DataTableAbstract
     */
    public function dataTable($query)
    {
        return datatables()
            ->eloquent($query)
            ->addColumn('action', function ($data) {
                return view('admin.users.partials.actions', compact('data'));
            })
            ->addColumn('image', function ($data) {
                return '<img src="'.$data->image.'" border="0" width="50" class="img-thumbnail" align="center"/>';
            })
            ->addColumn('advertisements_count', function ($data) {
                return $data->advertisements->count();
            })
            ->addColumn('verification_request', function ($data) {
                if (!$data->verification_request_status) {
                    return '<span class="badge badge-secondary">'.__('None').'</span>';
                }

                $statusClasses = [
                    'pending' => 'badge badge-warning',
                    'approved' => 'badge badge-success',
                    'rejected' => 'badge badge-danger',
                ];

                $status = $data->verification_request_status;
                $badgeClass = $statusClasses[$status] ?? 'badge badge-secondary';

                $attributes = [
                    'type="button"',
                    'class="btn btn-light btn-sm verification-request-popover"',
                    'data-toggle="popover"',
                    'data-status="'.e(__(ucfirst($status))).'"',
                    'data-status-class="'.$badgeClass.'"',
                    'data-from="'.($data->requested_verified_from ? $data->requested_verified_from->format('Y-m-d') : '').'"',
                    'data-to="'.($data->requested_verified_to ? $data->requested_verified_to->format('Y-m-d') : '').'"',
                    'data-notes="'.e($data->verification_request_notes ?? '').'"',
                ];

                return '<button '.implode(' ', $attributes).'><span class="'.$badgeClass.'">'.__(ucfirst($status)).'</span></button>';
            })
            ->editColumn('name', function ($data) {
                $name = e($data->name);
                if ($data->isCurrentlyVerified()) {
                    $verifiedFrom = $data->verified_from->format('Y-m-d');
                    $verifiedTo = $data->verified_to->format('Y-m-d');
                    $viewsInfo = $data->verified_views_remaining . '/' . $data->verified_views_limit . ' ' . __('views');
                    $name .= ' <i class="fa fa-check-circle text-primary" data-toggle="tooltip" data-placement="top" title="' . __('Verified from') . ' ' . $verifiedFrom . ' ' . __('to') . ' ' . $verifiedTo . ' | ' . $viewsInfo . '"></i>';
                    $name .= '<div class="text-muted" style="font-size: 0.75rem;">' . __('Verified') . ': ' . $verifiedFrom . ' => ' . $verifiedTo . '</div>';
                }
                return $name;
            })
            ->editColumn('created_at', function ($request) {
                return $request->created_at->format('Y-m-d'); // human readable format
            })
            ->editColumn('verified_to', function ($data) {
                if ($data->verified_from && $data->verified_to) {
                    return $data->verified_from->format('Y-m-d') . ' - ' . $data->verified_to->format('Y-m-d');
                }
                return null;
            })
            ->rawColumns(['image', 'name', 'verification_request']);
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\User $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(User $model)
    {
        $query = $model->newQuery()
            ->where('account_type', 'client')
            ->orderBy('created_at','desc')
            ->with('advertisements', 'notes.admin');

        // Filter by verified users or users with verification requests
        if ($this->show_verifications ?? false) {
            $query->where(function($q) {
                $q->where('is_verified', true)
                  ->orWhereNotNull('requested_verified_from');
            });
        }

        return $query;
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html()
    {
        return $this->builder()
                    ->setTableId('datatable')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    ->orderBy(1)
                    ->parameters([
                        'scrollX'   => true,
                        'stateSave' => true,
                    ]);
    }

    /**
     * Get columns.
     *
     * @return array
     */
    protected function getColumns()
    {
        return [
            Column::make('id')
                ->className('text-center align-middle'),

            Column::computed('image')
                ->title('Image')
                ->className('text-center align-middle'),

            Column::make('name')
                ->className('text-center align-middle'),

            Column::make('email')
                ->className('text-center align-middle'),

            Column::make('phone')
                ->className('text-center align-middle'),

            Column::computed('verification_request')
                ->title('Verification request')
                ->className('text-center align-middle'),

            Column::make('advertisements_count')
                ->title('Ads count')
                ->className('text-center align-middle'),

            Column::make('created_at')
                ->className('text-center align-middle'),

            Column::computed('action')
                ->className('text-center align-middle'),
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'User_' . date('YmdHis');
    }
}
