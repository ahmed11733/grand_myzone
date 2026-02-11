@extends('layouts.admin', ['title' => __('Advertisement Reports')])
@section('css')
    <!-- datatable style -->
    @include('admin.includes.datatable.style')
@endsection
@section('breadcrumb')
    <h3>{{__('Advertisement Reports')}}</h3>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{route('admin.dashboard.index')}}"><i data-feather="home"></i></a></li>
        <li class="breadcrumb-item">{{__('Advertisements')}}</li>
        <li class="breadcrumb-item active">{{__('Advertisement Reports')}}</li>
    </ol>
@endsection
@section('content')

    <div class="col-sm-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="datatable">
                        <thead>
                        <tr>
                            <th>{{(__('Advertisement id'))}}</th>
                            <th>{{(__('Advertisement title'))}}</th>
                            <th>{{(__('Reported user'))}}</th>
                            <th>{{(__('Reason'))}}</th>
                            <th>{{(__('Reporter user'))}}</th>
                            <th>{{(__('Reporter phone'))}}</th>
                            <th>{{(__('Created at'))}}</th>
                            <th>{{(__('Action'))}}</th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Start notes report -->
    @component('admin.includes.modal')
        @slot('modalID')
            notesModal
        @endslot
        @slot('modalFormId')
            notes_form_id
        @endslot
        @slot('modalTitle')
            {{__('Add comment')}}
        @endslot
        @slot('modalButton')
            {{__('Save')}}
        @endslot
        @slot('modalContent')
            <div class="col-sm-12 mt-2">
                <div class="social-chat" id="adminsComments">

                </div>
            </div>

            <div class="col-sm-12 mt-2">
                <label class="text-muted font-14">{{__('Notes')}}</label>
                <textarea name="note" rows="5" class="form-control" maxlength="10" required></textarea>
                @include('admin.includes.alerts.error', ['input' => 'note'])
            </div>
        @endslot
    @endcomponent
    <!-- End notes report -->

    <!-- Start delete advertisement -->
    @component('admin.includes.modal')
        @slot('modalID')
            deleteModal
        @endslot
        @slot('modalFormId')
            delete_form_id
        @endslot
        @slot('modalTitle')
            {{__('Delete')}}
        @endslot
        @slot('modalMethodPutOrDelete')
            @method('delete')
        @endslot
        @slot('modalContent')
            <div class="text-center">
                <span class="text-danger font-16">
                    {{__('Are you sure you want to run this action?')}}
                </span>
            </div>
        @endslot
    @endcomponent
    <!-- End delete advertisement -->

@endsection

@section('script')
    @include('admin.includes.alerts.message')
    <!-- datatable scripts -->
    @include('admin.includes.datatable.scripts')
    <script src="/admin_main/js/ajax-file.js"></script>
    <script>

        $(document).ready(function() {
            $("#datatable").DataTable({
                "responsive": true, "lengthChange": false, "autoWidth": true,
                "processing": true, "serverSide": true, "order": [ [0, 'desc'] ],
                "ajax": {
                    url: "/api/datatable/advertisements/reports",
                    "dataSrc": "data.data",
                },
                "columns": [
                    { data: 'advertisement_id' },
                    { data: 'title' },
                    { data: 'reported_name' },
                    { data: 'reason' },
                    { data: 'reporter_name' },
                    { data: 'reporter_phone' },
                    { data: 'date' },
                    { data: "operations", render: function (data, type, row) {

                            return  '<button class="btn btn-sm btn-condensed" onclick=openModalNotes('+row.id+') style="background:#6c757d;border-color:#6c757d">' +
                                        '<i class="fa fa-sticky-note-o"></i> Add comment' +
                                    '</button>'+
                                    '<button class="btn btn-danger btn-sm btn-condensed" onclick=openModalDelete('+row.id+') >' +
                                        '<i class="fa fa-trash"></i> Delete' +
                                    '</button>'
                        }
                    },
                ],
            });
        });

        function openModalNotes(data_id) {
            $('.action_form').attr('action', '{{route('admin.advertisements.reports.addNotes', '')}}' + '/' + data_id);

            // $('#adminsComments').empty();
            $.get("/api/ajax/reports/general_notes/"+data_id, function(data){
                console.log(data)
                $.each(data, function(index, value) {
                    $('#adminsComments').append(
                        `<div class="your-msg">
                        <div class="media">
                            <img class="img-50 img-fluid m-r-20 rounded-circle" alt="" src="${value.admin_image}" data-original-title="" title="">
                            <div class="media-body"><span class="f-w-600">${value.admin_name} <span>${value.created_at} </span>
                            <p>${value.note}</p>
                            </div>
                        </div>
                    </div>`
                    )
                });
            });

            $('#notesModal').modal('show');
        }

        function openModalDelete(report_id)
        {
            $('.action_form').attr('action', '{{route('admin.advertisements.reports.destroy', '')}}' + '/' + report_id);
            $('#deleteModal').modal('show');
        }
    </script>
@endsection
