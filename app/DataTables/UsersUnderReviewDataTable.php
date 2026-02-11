<?php

namespace App\DataTables;

use App\Models\User;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class UsersUnderReviewDataTable extends DataTable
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
            ->editColumn('created_at', function ($request) {
                return $request->created_at->format('Y-m-d'); // human readable format
            })
            ->rawColumns(['image']);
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
        ->where('account_type', 'client')
        ->where('follow_up', 1);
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
        return 'UsersUnderReview_' . date('YmdHis');
    }
}
