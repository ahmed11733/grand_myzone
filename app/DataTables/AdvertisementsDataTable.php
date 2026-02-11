<?php

namespace App\DataTables;

use App\Models\Advertisement;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class AdvertisementsDataTable extends DataTable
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
            ->with('user.advertisements')
            ->addColumn('action', function ($data) {
                return view('admin.advertisements.partials.actions', compact('data'));
            })
            ->addColumn('image', function ($data) {
                return '<img src="'.optional($data->images->first())->image.'" border="0" width="150" class="img-thumbnail" align="center"/>';
            })
            ->addColumn('advertisements_count', function ($data) {
                return $data->user->advertisements->count();
            })
            ->addColumn('category_name', function ($data) {
                return $data->category?$data->category->category?->name:'';
            })
            ->editColumn('created_at', function ($request) {
                return optional($request->created_at)->format('Y-m-d'); // human readable format
            })
            ->editColumn('ended_at', function ($request) {
                if ($request->special == 1) {
                    return optional($request->ended_at)->format('Y-m-d');
                }

                return '-';
            })
            ->editColumn('visible', function ($request) {
                if ($request->visible == 0) {
                    return 'Under review';
                }

                if ($request->visible == 1) {
                    return 'published';
                }

                return 'Rejected';
            })
            ->editColumn('special', function ($request) {
                if ($request->special == 0) {
                    return 'Not vip';
                }

                if ($request->special == 1) {
                    return 'Vip';
                }

                return 'Rejected';
            })
            ->rawColumns(['image', 'category_name']);
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\Advertisement $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(Advertisement $model)
    {

        return $model->newQuery()
        ->when(\Str::contains($this->request->path(), 'special'), function ($query) {
//            $query->has('specialAdvertisement');
            $query->where('special',1);
        })
        ->when(!\Str::contains($this->request->path(), 'special'), function ($query) {
//            $query->has('specialAdvertisement');
            $query->where('special',0);
        })
            ->orderBy('created_at','desc')
        ->with('user.advertisements', 'category.category', 'images', 'government', 'city',
         'allValues.parent','notes.admin');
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

            Column::make('user.name')
                ->title('User name')
                ->className('text-center align-middle'),

            Column::make('category_name')
                ->title('Category')
                ->className('text-center align-middle'),

            Column::make('title')
                ->className('text-center align-middle'),

            Column::make('price')
                ->className('text-center align-middle'),

            Column::make('view_count')
                ->title('Views')
                ->className('text-center align-middle'),

            Column::make('advertisements_count')
                ->title('Ads count')
                ->className('text-center align-middle'),

            Column::make('visible')
                ->title('Status')
                ->className('text-center align-middle'),

            Column::make('special')
                ->title('Special')
                ->className('text-center align-middle'),

            Column::make('created_at')
                ->className('text-center align-middle'),

            Column::make('ended_at')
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
        return 'Advertisements_' . date('YmdHis');
    }
}
