@extends('layouts.admin', ['title' => __('Report reasons')])
@section('css')
    <!-- datatable style -->
    @include('admin.includes.datatable.style')
@endsection
@section('breadcrumb')
    <h3>{{__('Report reasons')}}</h3>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{route('admin.dashboard.index')}}"><i data-feather="home"></i></a></li>
        <li class="breadcrumb-item active">{{__('Report reasons')}}</li>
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
                            <th>{{(__('Reason'))}} (Ar)</th>
                            <th>{{(__('Reason'))}} (En)</th>
                            <th>{{(__('Actions'))}}</th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Start create admin -->
    @component('admin.includes.modal')
        @slot('modalID')
            createModal
        @endslot
        @slot('modalFormId')
            form_id
        @endslot
        @slot('modalTitle')
            {{__('Add')}}
        @endslot
        @slot('modalRoute')
            {{route('admin.report_reasons.store')}}
        @endslot
        @slot('modalContent')
            <div class="row">

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Reason')}} (Ar)<span style="color:red">*</span></label>
                    <input type="text" name="reason_ar" class="form-control" value="{{old('reason_ar')}}" placeholder="{{__('Reason')}}" required>
                    @include('admin.includes.alerts.error', ['input' => 'reason_ar'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Reason')}} (En)<span style="color:red">*</span></label>
                    <input type="text" name="reason_en" class="form-control" value="{{old('reason_en')}}" placeholder="{{__('Reason')}}" required>
                    @include('admin.includes.alerts.error', ['input' => 'reason_en'])
                </div>

            </div><!-- row -->
        @endslot
    @endcomponent
    <!-- End create admin -->

    <!-- Start edit admin -->
    @component('admin.includes.modal')
        @slot('modalID')
            editModal
        @endslot
        @slot('modalFormId')
            edit_form_id
        @endslot
        @slot('modalTitle')
            {{__('Edit')}}
        @endslot
        @slot('modalMethodPutOrDelete')
            @method('put')
        @endslot
        @slot('modalContent')
            <div class="row">

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Reason')}} (Ar) </label>
                    <input type="text" id="e_reason_ar" name="edit_reason_ar" class="form-control" required>
                    @include('admin.includes.alerts.error', ['input' => 'edit_reason_ar'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Reason')}} (En) </label>
                    <input type="text" id="e_reason_en" name="edit_reason_en" class="form-control" required>
                    @include('admin.includes.alerts.error', ['input' => 'edit_reason_en'])
                </div>

            </div><!-- row -->
        @endslot
    @endcomponent
    <!-- End edit admin -->

    <!-- Start delete admin -->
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
    <!-- End delete admin -->

@endsection

@section('script')
    @include('admin.includes.alerts.message')
    <!-- datatable scripts -->
    @include('admin.includes.datatable.scripts')
    <script src="/admin_main/js/ajax-file.js"></script>
    <script>
        $(document).ready(function() {
            stateSave: true,
            $("#datatable").DataTable({
                "responsive": true, "lengthChange": false, "autoWidth": true,
                "processing": true,
                "serverSide": true,
                "ajax": {
                    url: "/api/datatable/report_reasons",
                    "dataSrc": "data.data",
                },
                "columns": [
                    { data: 'id' },
                    { data: 'reason_ar' },
                    { data: 'reason_en' },
                    { data: "operations", render: function (data, type, row) {
                            return "<button class='btn btn-info btn-sm btn-condensed' onclick='openModalEdit("+JSON.stringify(row)+")' >" +
                                '<i class="fa fa-edit"></i> {{__('Edit')}}' +
                                '</button> ' +
                                '<button class="btn btn-danger btn-sm btn-condensed" onclick=openModalDelete('+row.id+') >' +
                                '<i class="fa fa-trash"></i> {{__('Delete')}}' +
                                '</button>'
                        }
                    },
                ],
            });
        });

        function openModalEdit(data) {
            $('#e_reason_ar').val(data.reason_ar);
            $('#e_reason_en').val(data.reason_en);

            $('.action_form').attr('action', '{{route('admin.report_reasons.update', '')}}' + '/' + data.id);
            $('#editModal').modal('show');
        }

        $('#editModal').on('hide.bs.modal', function() {
            $('.action_form').attr('action', '{{route('admin.report_reasons.store')}}');
        })

        function openModalDelete(data_id) {
            $('.action_form').attr('action', '{{route('admin.report_reasons.destroy', '')}}' + '/' + data_id);
            $('#deleteModal').modal('show');
        }

        $('#deleteModal').on('hide.bs.modal', function() {
            $('.action_form').attr('action', '{{route('admin.report_reasons.store')}}');
        })
    </script>
@endsection
