@extends('layouts.admin', ['title' => __('Suggestions')])
@section('css')
    <!-- datatable style -->
    @include('admin.includes.datatable.style')
@endsection
@section('breadcrumb')
    <h3>{{__('Suggestions')}}</h3>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{route('admin.dashboard.index')}}"><i data-feather="home"></i></a></li>
        <li class="breadcrumb-item active">{{__('Suggestions')}}</li>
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
                            <th>#</th>
                            <th>{{(__('User name'))}}</th>
                            <th>{{(__('User phone'))}}</th>
                            <th>{{(__('Message'))}}</th>
                            <th>{{(__('Created at'))}}</th>
                            <th>{{(__('Actions'))}}</th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Start delete cities -->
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
    <!-- End delete cities -->

@endsection

@section('script')
    @include('admin.includes.alerts.message')
    <!-- datatable scripts -->
    @include('admin.includes.datatable.scripts')
    <script src="/admin_main/js/ajax-file.js"></script>
    <script>

        $(document).ready(function() {
            $("#datatable").DataTable({
                stateSave: true,
                "responsive": true, "lengthChange": false, "autoWidth": true,
                "processing": true, "serverSide": true, "order": [ [0, 'desc'] ],
                "ajax": {
                    url: "/api/datatable/complain_suggestions",
                    "dataSrc": "data.data",
                },
                "columns": [
                    { data: 'id' },
                    { data: 'user_name' },
                    { data: 'user_phone' },
                    { data: 'message' },
                    { data: 'created_at' },
                    { data: "operations", render: function (data, type, row) {

                            return  '<button class="btn btn-danger btn-sm btn-condensed" onclick=openModalDelete('+row.id+') >' +
                                '<i class="fa fa-trash"></i> {{__('Delete')}}' +
                                '</button>'
                        }
                    },
                ],
            });
        });

        function openModalDelete(contact_us_id)
        {
            $('.action_form').attr('action', '{{route('admin.complain_suggestions.destroy', '')}}' + '/' + contact_us_id);
            $('#deleteModal').modal('show');
        }
    </script>
@endsection
