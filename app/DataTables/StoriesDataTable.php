<?php

namespace App\DataTables;

use App\Models\Story;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class StoriesDataTable extends DataTable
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
                return view('admin.stories.partials.actions', compact('data'));
            })
            ->addColumn('file', function ($data) {
                return view('admin.stories.partials.files', compact('data'));
            })
            ->addColumn('cover', function ($data) {
                if (!$data->cover) {
                    return '<span class="text-muted">'.__('None').'</span>';
                }

                return '<a href="'.$data->cover.'" target="_blank"><img class="img-fluid rounded" src="'.$data->cover.'" width="90" height="90" style="object-fit:cover;"></a>';
            })
            ->addColumn('admin_accepted', function ($data) {
                if($data->admin_accepted === 1) {
                    return '<label class="switch">
                                <input type="checkbox" id="switchValue'.$data->id.'" checked="" onchange=changeStatus('.$data->id.')>
                                <span class="switch-state"></span>
                            </label>';
                }

                    return  '<label class="switch">
                                <input type="checkbox" id="switchValue'.$data->id.'" onchange=changeStatus('.$data->id.')>
                                <span class="switch-state"></span>
                            </label>';

            })
            ->editColumn('created_at', function ($request) {
                return $request->created_at->format('Y-m-d'); // human readable format
            })
            ->rawColumns(['admin_accepted', 'cover']);
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\Story $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(Story $model)
    {
        return $model->newQuery()->orderBy('created_at','desc')->with('user');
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

            Column::computed('file')
                ->title('File')
                ->className('text-center align-middle'),

            Column::make('title')
                ->title('Title')
                ->className('text-center align-middle'),

            Column::computed('cover')
                ->title('Cover')
                ->className('text-center align-middle'),

            Column::make('user.name')
                ->title('User name')
                ->className('text-center align-middle'),

            Column::make('admin_accepted')
                ->title('Accepted')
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
        return 'Stories_' . date('YmdHis');
    }
}
