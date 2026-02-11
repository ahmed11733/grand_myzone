@extends('layouts.admin', ['title' => __('Notifications')])
@section('css')
    <!-- datatable style -->
    @include('admin.includes.datatable.style')
    <link rel="stylesheet" type="text/css" href="/admin_main/css/select2.css">
@endsection
@section('breadcrumb')
    <h3>{{__('Notifications')}}</h3>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{route('admin.dashboard.index')}}"><i data-feather="home"></i></a></li>
        <li class="breadcrumb-item active">{{__('Notifications')}}</li>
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
                            <th>{{(__('User id'))}}</th>
                            <th>{{(__('User name'))}}</th>
                            <th>{{(__('User email'))}}</th>
                            <th>{{(__('User phone'))}}</th>
                            <th>{{(__('Content'))}}</th>
                            <th>{{(__('Actions'))}}</th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Start create notification -->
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
            {{route('admin.notifications.store')}}
        @endslot
        @slot('modalContent')
            <div class="row">

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Content')}} <span style="color:red">*</span></label>
                    <textarea name="text" class="form-control" placeholder="{{__('Content')}}"></textarea>
                    @include('admin.includes.alerts.error', ['input' => 'text'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Choose Type')}}</label>
                    <select class="form-control" id="notify_type" name="notify_type">
                        <option value="all">{{__('All')}}</option>
                        <option value="per_user">{{__('Per user')}}</option>
                    </select>
                    @include('admin.includes.alerts.error', ['input' => 'type'])
                </div>

                <div class="col-sm-12 mt-2" id="notify_user" style="display: none">
                    <label class="text-muted font-14">{{__('Choose User')}}</label>
                        <select class="form-control js-example-basic-multiple" id="notify_users" name="notify_users[]"  multiple="multiple" style="width: 100% !important; ">
                            @foreach($users as $user)
                                <option value="{{$user->id}}">{{$user->name}}</option>
                            @endforeach
                        </select>
                    @include('admin.includes.alerts.error', ['input' => 'notify_user.*'])
                </div>

            </div><!-- row -->
        @endslot
    @endcomponent
    <!-- End create notification -->

    <!-- Start delete notification -->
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
    <!-- End delete notification -->

@endsection

<!-- Start send notification -->
@component('admin.includes.modal')
    @slot('modalID')
        notifyModal
    @endslot
    @slot('modalTitle')
        {{__('Send Notification')}}
    @endslot
    @slot('modalButton')
        {{__('Send')}}
    @endslot
    @slot('modalContent')
        <div class="row">

            <div class="col-sm-12 mt-2">
                <label class="text-muted font-14">{{__('Content')}} <span style="color:red">*</span></label>
                <textarea name="text" class="form-control" placeholder="{{__('Content')}}"></textarea>
                @include('admin.includes.alerts.error', ['input' => 'text'])
            </div>

        </div><!-- row -->
    @endslot
@endcomponent
<!-- End send notification -->

@section('script')
    @include('admin.includes.alerts.message')
    <!-- datatable scripts -->
    @include('admin.includes.datatable.scripts')
    <script src="/admin_main/js/select2/select2.full.min.js"></script>
    <script src="/admin_main/js/select2/select2-custom.js"></script>
    <script src="/admin_main/js/ajax-file.js"></script>
    <script>
        $(document).ready(function() {
            $("#datatable").DataTable({
                stateSave: true,
                "responsive": true, "lengthChange": false, "autoWidth": true,
                "processing": true,
                "serverSide": true,
                "ajax": {
                    url: "/api/datatable/notifications",
                    "dataSrc": "data.data",
                },
                "columns": [
                    { data: 'user_id' },
                    { data: 'name' },
                    { data: 'email' },
                    { data: 'phone' },
                    { data: 'text' },
                    { data: "operations", render: function (data, type, row) {
                            return  "<button class='btn btn-success btn-sm btn-condensed' onclick='openModalNotification("+JSON.stringify(row.user_id)+")' >" +
                                    '<i class="fa fa-paper-plane"></i> {{__('Send To User')}}' +
                                    '</button> '+
                                    '<button class="btn btn-danger btn-sm btn-condensed" onclick=openModalDelete('+row.id+') >' +
                                    '<i class="fa fa-trash"></i> {{__('Delete')}}' +
                                    '</button>'
                        }
                    },
                ],
            });
        });

        $('#notify_type').on('change', function () {
            if ($(this).val() === 'all') {
                $('#notify_user').hide('fade');
            }else {
                $('#notify_user').show('fade');
            }
        })

        function openModalNotification(user_id) {
            $('.action_form').attr('action', '{{route('admin.users.sendNotification', '')}}' + '/' + user_id);
            $('#notifyModal').modal('show');
        }

        function openModalDelete(user_id) {
            $('.action_form').attr('action', '{{route('admin.notifications.destroy', '')}}' + '/' + user_id);
            $('#deleteModal').modal('show');
        }

        $('#deleteModal').on('hide.bs.modal', function() {
            $('.action_form').attr('action', '{{route('admin.notifications.store')}}');
        })
    </script>
@endsection
