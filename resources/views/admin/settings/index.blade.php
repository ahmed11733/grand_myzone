@php
    $new_type = $type == 'terms_condition' ? 'terms' : $type
@endphp
@extends('layouts.admin', ['title' => $new_type])
@section('css')
    <!-- datatable style -->
    @include('admin.includes.datatable.style')
@endsection
@section('breadcrumb')
    <h3>{{$new_type}}</h3>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{route('admin.dashboard.index')}}"><i data-feather="home"></i></a></li>
        <li class="breadcrumb-item active">{{$new_type}}</li>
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
                            @if($type == 'premium_cost')
                                <th>{{__('Content')}}</th>
                            @else
                                <th>{{__('Content')}} (Ar)</th>
                                <th>{{__('Content')}} (En)</th>
                            @endif
                            <th>{{__('Actions')}}</th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Start edit settings -->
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
                    @if($type == 'premium_cost')
                        <label class="text-muted font-14">{{__('Content')}}</label>
                        <input name="edit_value_ar" id="e_value_ar" class="form-control" placeholder="{{__('Content')}}">
                    @else
                        <label class="text-muted font-14">{{__('Content')}} (Ar)</label>
                        <textarea name="edit_value_ar" id="e_value_ar" class="form-control" rows="10" placeholder="{{__('Content')}}"></textarea>
                    @endif
                    @include('admin.includes.alerts.error', ['input' => 'edit_value_ar'])
                </div>

                <input type="hidden" id="foreign_id">

                @if($type != 'premium_cost')
                <div class="col-sm-12 mt-4">
                    <label class="text-muted font-14">{{__('Content')}} (En)</label>
                        <textarea name="edit_value_en" id="e_value_en" class="form-control" rows="10" placeholder="{{__('Content')}}"></textarea>
                    @include('admin.includes.alerts.error', ['input' => 'edit_value_en'])
                </div>
                @endif

            </div><!-- row -->
        @endslot
    @endcomponent
    <!-- End edit settings -->

@endsection

@section('script')
    @include('admin.includes.alerts.message')
    <!-- datatable scripts -->
    @include('admin.includes.datatable.scripts')
    <script>
        $(document).ready(function() {
            $("#datatable").DataTable({
                "responsive": true, "lengthChange": false, "autoWidth": true,
                "processing": true,
                "serverSide": true,
                "ajax": {
                    url: "/api/datatable/settings?type={{$type}}",
                    "dataSrc": "data.data",
                },
                "columns": [
                    @if($type == 'premium_cost')
                        { data: 'value_ar' },
                    @else
                        { data: 'value_ar' },
                        { data: 'value_en' },
                    @endif
                    { data: "operations", render: function (data, type, row) {
                            return "<button class='btn btn-primary btn-sm btn-condensed' onclick='openModalEdit("+JSON.stringify(row)+")' >" +
                                '<i class="fa fa-edit"></i> {{__('Edit')}}' +
                                '</button> '
                        }
                    },
                ],
            });

            $('#edit_form_id').on('submit', function(event){
                event.preventDefault();
                let foreign_id = $('#foreign_id').val();
                console.log(document.getElementById('e_value_ar'));

                fetch('{{route('admin.settings.update', '')}}' + '/' + foreign_id, {
                    method: "POST",
                    body: new FormData(document.getElementById('edit_form_id'))
                }).then(res => {
                    $('#editModal').modal('hide');
                    $('#datatable').DataTable().ajax.reload();
                    $('#edit_form_id')[0].reset();
                    $.notify({
                            message:'The action ran successfully!'
                        },
                        {
                            type:'success',
                            allow_dismiss:true,
                            timer:1000,
                            delay:1000 ,
                        });
                })
            });
        });

        function openModalEdit(setting) {
            $('#e_value_ar').val(setting.value_ar);
            $('#e_value_en').val(setting.value_en);
            $('#foreign_id').val(setting.key);

            $('#editModal').modal('show');
        }

    </script>
@endsection
