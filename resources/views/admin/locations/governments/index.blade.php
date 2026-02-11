@extends('layouts.admin', ['title' => __('Governments')])
@section('css')
    <!-- datatable style -->
    @include('admin.includes.datatable.style')
@endsection
@section('breadcrumb')
    <h3>{{__('Governments')}}</h3>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{route('admin.dashboard.index')}}"><i data-feather="home"></i></a></li>
        <li class="breadcrumb-item active">{{__('Governments')}}</li>
    </ol>
@endsection
@section('button')
    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#createModal">
        <i class="fa fa-plus"></i>
        {{__('Add')}}
    </button>
@endsection
@section('content')

    <div class="col-sm-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="datatable">
                        <thead>
                        <tr>
                            <th>Id</th>
                            <th>{{(__('Name'))}} (Ar)</th>
                            <th>{{(__('Name'))}} (En)</th>
                            <th>{{(__('Actions'))}}</th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Start create governments -->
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
            {{route('admin.governments.store')}}
        @endslot
        @slot('modalContent')
            <div class="row">
                <div class="col-sm-12">
                    <label class="text-muted font-14">{{__('Name')}} (Ar)<span style="color:red">*</span></label>
                    <input type="text" name="name_ar" class="form-control" value="{{old('name_ar')}}" required>
                    @include('admin.includes.alerts.error', ['input' => 'name_ar'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Name')}} (En)<span style="color:red">*</span></label>
                    <input type="text" name="name_en" class="form-control" value="{{old('name_en')}}" required>
                    @include('admin.includes.alerts.error', ['input' => 'name_en'])
                </div>
            </div>

        @endslot
    @endcomponent
    <!-- End create governments -->

    <!-- Start edit governments -->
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
                <div class="col-sm-12">
                    <label class="text-muted font-14">{{__('Name')}} (Ar)</label>
                    <input type="text" id="e_name_ar" name="edit_name_ar" class="form-control" required>
                    @include('admin.includes.alerts.error', ['input' => 'edit_name_ar'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Name')}} (En)</label>
                    <input type="text" id="e_name_en" name="edit_name_en" class="form-control" required>
                    @include('admin.includes.alerts.error', ['input' => 'edit_name_en'])
                </div>

            </div><!-- row -->
        @endslot
    @endcomponent
    <!-- End edit governments -->

    <!-- Start delete governments -->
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
    <!-- End delete governments -->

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
                    url: "/api/datatable/governments",
                    "dataSrc": "data.data",
                },
                "columns": [
                    { data: 'id' },
                    { data: 'name_ar' },
                    { data: 'name_en' },
                    { data: "operations", render: function (data, type, row) {

                        return  "<button class='btn btn-info btn-sm btn-condensed' onclick='openModalEdit("+JSON.stringify(row)+")' >" +
                                '<i class="fa fa-edit"></i> Edit' +
                                '</button> ' +
                                '<button class="btn btn-danger btn-sm btn-condensed" onclick=openModalDelete('+row.id+') >' +
                                '<i class="fa fa-trash"></i> Delete' +
                                '</button>'
                        }
                    },
                ],
            });
        });

        function openModalEdit(governments)
        {
            $('#e_name_ar').val(governments.name_ar);
            $('#e_name_en').val(governments.name_en);

            $('.action_form').attr('action', '{{route('admin.governments.update', '')}}' + '/' + governments.id);
            $('#editModal').modal('show');
        }

        $('#editModal').on('hide.bs.modal', function() {
            $('.action_form').attr('action', '{{route('admin.governments.store')}}');
        })

        function openModalDelete(governments_id)
        {
            $('.action_form').attr('action', '{{route('admin.governments.destroy', '')}}' + '/' + governments_id);
            $('#deleteModal').modal('show');
        }

        $('#deleteModal').on('hide.bs.modal', function() {
            $('.action_form').attr('action', '{{route('admin.governments.store')}}');
        })
    </script>
@endsection
