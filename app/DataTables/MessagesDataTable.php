<?php

namespace App\DataTables;

use App\Models\Message;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class MessagesDataTable extends DataTable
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
                return view('admin.messages.partials.actions', compact('data'));
            })
            ->addColumn('image', function ($data) {
                return '<img src="'.$data->image.'" width="70px">';
            })
            ->editColumn('created_at', function ($request) {
                return $request->created_at->format('Y-m-d'); // human readable format
            })
            ->rawColumns(['image']);
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\Message $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(Message $model)
    {
        $message =
        Message::
        select([
            'messages.id',
            'sender.name as sender_name',
            'sender.phone as sender_phone',
            'receiver.name as receiver_name',
            'receiver.phone as receiver_phone',
            'messages.message',
            'messages.created_at',
            'messages.image',
        ])
        ->leftJoin('users as sender', 'messages.sender_id', '=', 'sender.id')
        ->leftJoin('users as receiver', 'messages.receiver_id', '=', 'receiver.id')
        ->orderBy('messages.id', 'desc')
        ->groupBy('messages.id');
//        $message = Message::with('sender', 'receiver')
//            ->groupBy('messages.id');

        return $message;
//        return $model->newQuery()->with('sender', 'receiver')
//            ->orderBy('messages.id')->groupBy('messages.id');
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

            Column::make('sender_name')
                ->title('Sender name')
                ->className('text-center align-middle'),

            Column::make('sender_phone')
                ->title('Sender phone')
                ->className('text-center align-middle'),

            Column::make('receiver_name')
                ->title('Receiver name')
                ->className('text-center align-middle'),

            Column::make('receiver_phone')
                ->title('Receiver phone')
                ->className('text-center align-middle'),

            Column::make('message')
                ->title('Message')
                ->className('text-center align-middle'),

            Column::make('image')
                ->title('Image')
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
