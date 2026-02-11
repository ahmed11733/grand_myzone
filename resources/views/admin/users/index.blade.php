@extends('layouts.admin', ['title' => __('Users')])
@section('css')
    <!-- datatable style -->
    @include('admin.includes.datatable.style')

    <!-- dropify -->
    <link href="/admin_main/libs/dropify/dropify.min.css" rel="stylesheet" type="text/css" />
@endsection
@section('breadcrumb')
    <h3>{{__('Users')}}</h3>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{route('admin.dashboard.index')}}"><i data-feather="home"></i></a></li>
        <li class="breadcrumb-item active">{{__('Users')}}</li>
    </ol>
@endsection
@section('content')

    <div class="col-sm-12">
        <div class="card">
            <div class="card-body">
                {!! $dataTable->table(['class' => 'table-bordered cell-border', 'id' => 'user-table']) !!}
            </div>
        </div>
    </div>

@endsection


<!-- Start create user -->
@component('admin.includes.modal')
    @slot('modalID')
        createModal
    @endslot
    @slot('modalTitle')
        {{__('Add')}}
    @endslot
    @slot('modalRoute')
        {{route('admin.users.store')}}
    @endslot
    @slot('modalContent')
        <div class="row">

            <div class="col-sm-12 mt-2">
                <label class="text-muted font-14">{{__('Name')}} <span style="color:red">*</span></label>
                <input type="text" name="name" class="form-control" value="{{old('name')}}" placeholder="{{__('Name')}}" required>
                @include('admin.includes.alerts.error', ['input' => 'name'])
            </div>

            <div class="col-sm-12 mt-2">
                <label class="text-muted font-14">{{__('Email')}} </label>
                <input type="email" name="email" class="form-control" value="{{old('email')}}" placeholder="{{__('Email')}}">
                @include('admin.includes.alerts.error', ['input' => 'email'])
            </div>

            <div class="col-sm-12 mt-2">
                <label class="text-muted font-14">{{__('Phone')}} <span style="color:red">*</span></label>
                <input type="text" name="phone" class="form-control" value="{{old('phone')}}" placeholder="{{__('Phone')}}" required>
                @include('admin.includes.alerts.error', ['input' => 'phone'])
            </div>

            <div class="col-sm-12 mt-2">
                <label class="text-muted font-14">{{__('Password')}} <span style="color:red">*</span></label>
                <input type="password" name="password" class="form-control" placeholder="{{__('Password')}}">
                @include('admin.includes.alerts.error', ['input' => 'password'])
            </div>

            <div class="col-sm-12 mt-2">
                <label class="text-muted font-14" for="image">{{__('Image')}}</label>
                <input type="file" name="image" class="dropify" data-max-file-size="40M"/>
                @include('admin.includes.alerts.error', ['input' => 'image'])
            </div>

        </div><!-- row -->
    @endslot
@endcomponent
<!-- End create user -->

<!-- Start edit user -->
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
                <label class="text-muted font-14">{{__('Name')}}</label>
                <input type="text" id="e_name" name="edit_name" class="form-control" placeholder="{{__('Name')}}" required>
                @include('admin.includes.alerts.error', ['input' => 'edit_name'])
            </div>

            <div class="col-sm-12 mt-2">
                <label class="text-muted font-14">{{__('Email')}}</label>
                <input type="email" id="e_email" name="edit_email" class="form-control" placeholder="{{__('Email')}}">
                @include('admin.includes.alerts.error', ['input' => 'edit_email'])
            </div>

            <div class="col-sm-12 mt-2">
                <label class="text-muted font-14">{{__('Phone')}}</label>
                <input type="text" id="e_phone" name="edit_phone" class="form-control" placeholder="{{__('Phone')}}" required>
                @include('admin.includes.alerts.error', ['input' => 'edit_phone'])
            </div>

            <div class="col-sm-12 mt-2">
                <label class="text-muted font-14">{{__('Password')}}</label>
                <input type="password" name="edit_password" class="form-control" placeholder="{{__('Password')}}">
                @include('admin.includes.alerts.error', ['input' => 'edit_password'])
            </div>

            <div class="col-sm-12 mt-2">
                <label class="text-muted font-14" for="image">{{__('Image')}}</label>
                <input type="file" id="e_image" name="edit_image" data-max-file-size="40M"/>
                @include('admin.includes.alerts.error', ['input' => 'edit_image'])
            </div>

        </div><!-- row -->
    @endslot
@endcomponent
<!-- End edit user -->

<!-- Start send notification -->
@component('admin.includes.modal')
    @slot('modalID')
        notifyModal
    @endslot
    @slot('modalFormId')
        notify_form_id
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

<!-- Start delete user -->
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
<!-- End delete user -->

<!-- Start notes user -->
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
            <textarea id="note" name="note" rows="5" class="form-control" maxlength="10" required></textarea>
            @include('admin.includes.alerts.error', ['input' => 'note'])
        </div>
    @endslot
@endcomponent
<!-- End notes user -->

<!-- Start verify user -->
@component('admin.includes.modal')
    @slot('modalID')
        verifyModal
    @endslot
    @slot('modalFormId')
        verify_form_id
    @endslot
    @slot('modalTitle')
        {{__('Verify User')}}
    @endslot
    @slot('modalButton')
        {{__('Verify')}}
    @endslot
    @slot('modalContent')
        <!-- Current Status Card (shown only for already verified users) -->
        <div id="currentVerificationStatus" class="card bg-light mb-3" style="display: none;">
            <div class="card-header bg-primary text-white">
                <i class="fa fa-check-circle"></i> {{__('Current Verification Status')}}
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center border-right">
                        <h6 class="text-muted mb-1">{{__('Verified Period')}}</h6>
                        <h5 id="currentVerifiedPeriod" class="text-primary font-weight-bold">-</h5>
                    </div>
                    <div class="col-md-4 text-center border-right">
                        <h6 class="text-muted mb-1">{{__('Views Limit')}}</h6>
                        <h5 id="currentViewsLimit" class="text-info font-weight-bold">-</h5>
                    </div>
                    <div class="col-md-4 text-center">
                        <h6 class="text-muted mb-1">{{__('Remaining Views')}}</h6>
                        <h5 id="currentViewsRemaining" class="text-success font-weight-bold">-</h5>
                    </div>
                </div>
            </div>
        </div>

        <!-- New Verification Form -->
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <i class="fa fa-edit"></i> {{__('Set New Verification')}}
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-6 mt-2">
                        <label class="text-muted font-14">{{__('Verified From')}} <span style="color:red">*</span></label>
                        <input type="date" id="v_verified_from" name="verified_from" class="form-control" required min="{{ date('Y-m-d') }}">
                        @include('admin.includes.alerts.error', ['input' => 'verified_from'])
                    </div>
                    <div class="col-sm-6 mt-2">
                        <label class="text-muted font-14">{{__('Verified To')}} <span style="color:red">*</span></label>
                        <input type="date" id="v_verified_to" name="verified_to" class="form-control" required min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                        @include('admin.includes.alerts.error', ['input' => 'verified_to'])
                    </div>
                    <div class="col-sm-6 mt-2">
                        <label class="text-muted font-14">{{__('Views Limit')}} <span style="color:red">*</span></label>
                        <input type="number" id="v_views_limit" name="verified_views_limit" class="form-control" required min="1" placeholder="{{__('1000')}}">
                        @include('admin.includes.alerts.error', ['input' => 'verified_views_limit'])
                    </div>
                </div>
            </div>
        </div>
    @endslot
@endcomponent
<!-- End verify user -->

@section('script')
    @include('admin.includes.alerts.message')
    <!-- datatable scripts -->
    @include('admin.includes.datatable.scripts')

    <script src="/admin_main/libs/dropify/dropify.min.js"></script>
    <script src="/admin_main/js/pages/form-fileupload.init.js"></script>
    <script src="/admin_main/js/ajax-file.js"></script>

    {!! $dataTable->scripts() !!}

    <script>
        function initVerificationRequestPopovers(scope) {
            scope.find('.verification-request-popover').popover('dispose');
            scope.find('.verification-request-popover').popover({
                html: true,
                trigger: 'focus',
                placement: 'top',
                content: function () {
                    const status = $(this).data('status');
                    const statusClass = $(this).data('status-class');
                    const from = $(this).data('from');
                    const to = $(this).data('to');
                    const notes = $(this).data('notes');

                    let html = `<div class="text-center mb-2"><span class="${statusClass}">${status}</span></div>`;

                    if (from && to) {
                        html += `<div class="text-muted">${"{{__('Requested')}}" }: ${from} => ${to}</div>`;
                    }

                    if (notes) {
                        html += `<div class="mt-2">${notes}</div>`;
                    }

                    return html;
                }
            });
        }

        $(document).ready(function() {
            const scope = $(document);
            $('[data-toggle="tooltip"]').tooltip();
            initVerificationRequestPopovers(scope);

            $('#user-table').on('draw.dt', function() {
                const tableScope = $('#user-table');
                $('[data-toggle="tooltip"]').tooltip();
                initVerificationRequestPopovers(tableScope);
            });
        });

        function openModalEdit(user) {
            $('#e_name').val(user.name);
            $('#e_email').val(user.email);
            $('#e_phone').val(user.phone);
            $('#e_active').val(user.active);

            let imagenUrl = user.image;
            let drEvent = $('#e_image').dropify(
                {
                    defaultFile: imagenUrl
                });
            drEvent = drEvent.data('dropify');
            drEvent.resetPreview();
            drEvent.clearElement();
            drEvent.settings.defaultFile = imagenUrl;
            drEvent.destroy();
            drEvent.init();

            $('.action_form').attr('action', '{{route('admin.users.update', '')}}' + '/' + user.id);
            $('#editModal').modal('show');
        }

        $('#editModal').on('hide.bs.modal', function() {
            $('.action_form').attr('action', '{{route('admin.users.store')}}');
        })

        function openModalDelete(user_id) {
            console.log(user_id);
            $('.action_form').attr('action', '{{route('admin.users.destroy', '')}}' + '/' + user_id);
            $('#deleteModal').modal('show');
        }

        $('#deleteModal').on('hide.bs.modal', function() {
            $('.action_form').attr('action', '{{route('admin.users.store')}}');
        })

        function openModalNotification(user_id) {
            $('.action_form').attr('action', '{{route('admin.users.sendNotification', '')}}' + '/' + user_id);
            $('#notifyModal').modal('show');
        }

        $('#notifyModal').on('hide.bs.modal', function() {
            $('.action_form').attr('action', '{{route('admin.users.store')}}');
        })

        function openModalNotes(data) {
            $('.action_form').attr('action', '{{route('admin.users.addNotes', '')}}' + '/' + data.id);

            $('#adminsComments').empty();
            $.each(data.notes, function(index, value) {
                $('#adminsComments').append(
                    `<div class="your-msg">
                        <div class="media">
                            <img class="img-50 img-fluid m-r-20 rounded-circle" alt="" src="${value.admin.image}" data-original-title="" title="">
                            <div class="media-body"><span class="f-w-600">${value.admin.name} <span>${value.created_at} </span>
                            <p>${value.note}</p>
                            </div>
                        </div>
                    </div>`
                )
            });

            $('#notesModal').modal('show');
        }

        $('#notesModal').on('hide.bs.modal', function() {
            $('.action_form').attr('action', '{{route('admin.users.store')}}');
        })

        function formatDate(dateString) {
            if (!dateString) {
                return '';
            }
            const date = new Date(dateString);
            if (Number.isNaN(date.getTime())) {
                return '';
            }
            const iso = new Date(date.getTime() - (date.getTimezoneOffset() * 60000))
                .toISOString()
                .split('T')[0];
            return iso;
        }

        function openModalVerify(user) {
            $('.action_form').attr('action', '{{route('admin.users.verify', '')}}' + '/' + user.id);

            // Reset form fields
            $('#v_verified_from').val('');
            $('#v_verified_to').val('');
            $('#v_views_limit').val('');

            // Check if user is already verified
            if (user.is_verified && user.verified_from && user.verified_to) {
                $('#currentVerificationStatus').show();

                // Format dates to readable format (YYYY-MM-DD)
                let verifiedFrom = formatDate(user.verified_from);
                let verifiedTo = formatDate(user.verified_to);

                $('#currentVerifiedPeriod').text(verifiedFrom + ' {{__('to')}} ' + verifiedTo);
                $('#currentViewsLimit').text(user.verified_views_limit ? user.verified_views_limit.toLocaleString() : '0');
                $('#currentViewsRemaining').text(user.verified_views_remaining ? user.verified_views_remaining.toLocaleString() : '0');

                // Pre-fill form with current values
                $('#v_verified_from').val(verifiedFrom);
                $('#v_verified_to').val(verifiedTo);
                $('#v_views_limit').val(user.verified_views_limit);
            } else {
                $('#currentVerificationStatus').hide();
            }

            $('#verifyModal').modal('show');
        }

        $('#verifyModal').on('hide.bs.modal', function() {
            $('.action_form').attr('action', '{{route('admin.users.store')}}');
            $('#currentVerificationStatus').hide();
        })

        function changeStatus($id)
        {
            $.get( '{{route('admin.users.changeStatus', '')}}' + '/' + $id,
                function( data ) {
                    $('#changeStatus' + $id).empty();
                    if (data === 1) {
                        $('#changeStatus' + $id).append(
                            `<a class="dropdown-item" href="javascript:void(0)" onclick="changeStatus(${$id})">
                                <i class="fa fa-window-close text-danger"></i> {{__('Deactivate')}}
                            </a>`
                        )
                    }else {
                        $('#changeStatus' + $id).append(
                            `<a class="dropdown-item" href="javascript:void(0)" onclick="changeStatus(${$id})">
                                <i class="fa fa-check text-success"></i> {{__('Activate')}}
                            </a>`
                        )
                    }
                    $.notify({
                            message:'The action ran successfully!'
                        },
                        {
                            type:'success',
                            allow_dismiss:true,
                            timer:1000,
                            delay:1000 ,
                        });
                });
        }

        function changeFollowUp($id)
        {
            $.get( '{{route('admin.users.changeFollowUp', '')}}' + '/' + $id,
                function( data ) {
                    $('#changeFollowUp' + $id).empty();
                    if (data === 1) {
                        $('#changeFollowUp' + $id).append(
                            `<a class="dropdown-item" href="javascript:void(0)" onclick="changeFollowUp(${$id})">
                                <i class="fa fa-user text-danger"></i> {{__('Remove from review')}}
                            </a>`
                        )
                    }else {
                        $('#changeFollowUp' + $id).append(
                            `<a class="dropdown-item" href="javascript:void(0)" onclick="changeFollowUp(${$id})">
                                <i class="fa fa-user text-success"></i> {{__('Add to review')}}
                            </a>`
                        )
                    }
                    $.notify({
                            message:'The action ran successfully!'
                        },
                        {
                            type:'success',
                            allow_dismiss:true,
                            timer:1000,
                            delay:1000 ,
                        });
                });
        }
    </script>
@endsection
