<?php

namespace App\DataTables;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class AdminsDataTable extends DataTable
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
            ->with('permissions')
            ->addColumn('action', function ($data) {
                return view('admin.admins.partials.actions', compact('data'));
            })
            ->editColumn('last_seen', function ($request) {
                return optional($request->last_seen)->diffForHumans(); // human readable format
            })
            ->addColumn('availability', function ($data) {
                if(Cache::has('user-is-online-' . $data->id)) {
                    return '<span class="text-success">Online</span>';
                }

                return '<span class="text-secondary">Offline</span>';

            })
            ->addColumn('image', function ($data) {
                return '<img src="'.$data->image.'" border="0" width="50" class="img-thumbnail" align="center"/>';
            })
            ->editColumn('created_at', function ($request) {
                return $request->created_at->format('Y-m-d'); // human readable format
            })
            ->rawColumns(['image', 'availability']);
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\User $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(User $model)
    {
        return
        $model->newQuery()
        ->where('id', '!=', 1)
        ->where('account_type', 'admin')
        ->with('permissions');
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
            Column::computed('image')
                ->title(__('Image'))
                ->className('text-center align-middle'),

            Column::make('name')
                ->title(__('Name'))
                ->className('text-center align-middle'),

            Column::make('email')
                ->title(__('Email'))
                ->className('text-center align-middle'),

            Column::make('phone')
                ->title(__('Phone'))
                ->className('text-center align-middle'),

            Column::make('last_seen')
                ->title(__('Last Seen'))
                ->className('text-center align-middle'),

            Column::make('availability')
                ->title(__('Availability'))
                ->className('text-center align-middle'),

            Column::make('created_at')
                ->title(__('Created at'))
                ->className('text-center align-middle'),

            Column::computed('action')
                ->title(__('Action'))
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
        return 'Admins_' . date('YmdHis');
    }
}
