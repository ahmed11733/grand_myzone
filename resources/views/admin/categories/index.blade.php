@extends('layouts.admin', ['title' => __('Categories')])
@section('css')
    <!-- datatable style -->
    @include('admin.includes.datatable.style')

    <!-- dropify -->
    <link href="/admin_main/libs/dropify/dropify.min.css" rel="stylesheet" type="text/css" />
@endsection
@section('breadcrumb')
    <h3>{{__('Categories')}}</h3>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{route('admin.dashboard.index')}}"><i data-feather="home"></i></a></li>
        <li class="breadcrumb-item active">{{__('Categories')}}</li>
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
                            <th>{{(__('Image'))}}</th>
                            <th>{{(__('Name'))}} (Ar)</th>
                            <th>{{(__('Name'))}} (En)</th>
                            <th>{{(__('Status'))}}</th>
                            <th>{{(__('Order'))}}</th>
                            <th>{{(__('Actions'))}}</th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Start create category -->
    @component('admin.includes.modal')
        @slot('modalID')
            createModal
        @endslot
        @slot('modalRoute')
            {{route('admin.categories.store')}}
        @endslot
        @slot('modalFormId')
            form_id
        @endslot
        @slot('modalButton')
            Add
        @endslot
        @slot('modalTitle')
            {{__('Add')}}
        @endslot
        @slot('modalContent')
            <div class="row">
                <div class="col-sm-12">
                    <label class="text-muted font-14">{{ __('Name') }} (Ar) <span style="color:red">*</span></label>
                    <input type="text" id="name_ar" name="name_ar" class="form-control" value="{{ old('name_ar') }}" required>
                    @include('admin.includes.alerts.error', ['input' => 'name_ar'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{ __('Name') }} (En) <span style="color:red">*</span></label>
                    <input type="text" id="name_en" name="name_en" class="form-control" value="{{ old('name_en') }}" required>
                    @include('admin.includes.alerts.error', ['input' => 'name_en'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14" for="image">{{ __('Image') }} <span style="color:red">*</span></label>
                    <input type="file" id="image" name="image" class="dropify" data-max-file-size="40M"/>
                    @include('admin.includes.alerts.error', ['input' => 'image'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{ __('Order') }}</label>
                    <input type="number" id="order" name="order" class="form-control" value="{{ old('order') }}" placeholder="Enter order number">
                    @include('admin.includes.alerts.error', ['input' => 'order'])
                </div>
            </div>
        @endslot
    @endcomponent
    <!-- End create category -->

    <!-- Start edit category -->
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
                    <label class="text-muted font-14">{{ __('Name') }} (Ar)</label>
                    <input type="text" id="e_name_ar" name="edit_name_ar" class="form-control" required>
                    @include('admin.includes.alerts.error', ['input' => 'edit_name_ar'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{ __('Name') }} (En)</label>
                    <input type="text" id="e_name_en" name="edit_name_en" class="form-control" required>
                    @include('admin.includes.alerts.error', ['input' => 'edit_name_en'])
                </div>

                <input type="hidden" id="foreign_id">

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14" for="image">{{ __('Image') }}</label>
                    <input type="file" id="e_image" name="edit_image" data-max-file-size="40M" />
                    @include('admin.includes.alerts.error', ['input' => 'edit_image'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{ __('Order') }}</label>
                    <input
                            type="number"
                            id="e_order"
                            name="edit_order"
                            class="form-control"
                            min="0"
                            step="1"
                            placeholder="{{ __('Optional') }}"
                    >
                    @include('admin.includes.alerts.error', ['input' => 'edit_order'])
                </div>
            </div><!-- row -->
        @endslot
    @endcomponent
    <!-- End edit category -->

    <!-- Start delete category -->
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
    <!-- End delete category -->

@endsection

@section('script')
    @include('admin.includes.alerts.message')
    <!-- datatable scripts -->
    @include('admin.includes.datatable.scripts')

    <!-- dropify js -->
    <script src="/admin_main/libs/dropify/dropify.min.js"></script>

    <!-- form-upload init -->
    <script src="/admin_main/js/form-fileupload.init.js"></script>

    <script src="/admin_main/js/ajax-file.js"></script>
    <script>
        $(document).ready(function() {
            $("#datatable").DataTable({
                stateSave: true,
                "responsive": true, "lengthChange": false, "autoWidth": true,
                "processing": true, "serverSide": true, "order": [ [0, 'asc'] ],
                "ajax": {
                    url: "/api/datatable/categories",
                    "dataSrc": "data.data",
                    "data" : {'parent_id': '{{isset($category->id) ? $category->id : NULL}}' },
                },
                "columns": [
                    { data: 'id' },
                    { data: "image", render: function (data, type, row)
                        { return '<img src="'+row.image+'" style="width: 70px">' }
                    },
                    { data: 'name_ar' },
                    { data: 'name_en' },
                    { data: "status", render: function (data, type, row)
                        {
                            if(row.active === 1) {
                                return  '<label class="switch">'+
                                        '<input type="checkbox" id="switchValue'+row.id+'" checked="" onchange=changeStatus('+row.id+')>' +
                                        '<span class="switch-state"></span>'+
                                        '</label>'
                            } else {
                                return  '<label class="switch">'+
                                        '<input type="checkbox" id="switchValue'+row.id+'" onchange=changeStatus('+row.id+')>' +
                                        '<span class="switch-state"></span>'+
                                        '</label>'
                            }
                        }
                    },
                    {
                        data: 'order',
                        render: function(data, type, row) {
                            return data ? data : '-';
                        }
                    },
                    { data: "operations", render: function (data, type, row) {
                            console.log(row);
                            if (row.is_event == 0) {

                                return " <a href='{{route('admin.categories.show', '')}}" + '/' + row.id + " ' class='btn btn-primary btn-sm btn-condensed a_button' >" +
                                    '<i class="fa fa-eye"></i> View' +
                                    '</a> ' +
                                    "<a href='{{route('admin.property_fields.index')}}?category_id=" + row.id + "' class='btn btn-dark btn-sm btn-condensed a_button' >" +
                                    '<i class="fa fa-pencil"></i> Fields' +
                                    '</a> ' +
                                    "<a href='{{route('admin.categories.get-advertisement-types')}}?category_id=" + row.id + "' class='btn btn-dark btn-sm btn-condensed a_button' >" +
                                    '<i class="fa fa-pencil"></i> Advertisement Types' +
                                    '</a> ' +
                                    "<button class='btn btn-info btn-sm btn-condensed' onclick='openModalEdit(" + JSON.stringify(row) + ")' >" +
                                    '<i class="fa fa-edit"></i> Edit' +
                                    '</button> ' +
                                    '<button class="btn btn-danger btn-sm btn-condensed" onclick=openModalDelete(' + row.id + ') >' +
                                    '<i class="fa fa-trash"></i> Delete' +
                                    '</button>'
                            }
                            else{
                                return " <a href='{{route('admin.categories.show', '')}}" + '/' + row.id + " ' class='btn btn-primary btn-sm btn-condensed a_button' >" +
                                    '<i class="fa fa-eye"></i> View' +
                                    '</a> ' +

                                    "<button class='btn btn-info btn-sm btn-condensed' onclick='openModalEdit(" + JSON.stringify(row) + ")' >" +
                                    '<i class="fa fa-edit"></i> Edit' +
                                    '</button> ' 
                            }
                        }
                    },
                ],
            });
            $('#edit_form_id').on('submit', function(e) {
                e.preventDefault(); // Prevent normal form submission

                // Clear previous errors
                $('.text-danger').text('');
                $('.form-control').removeClass('is-invalid');

                let formData = new FormData(this);
                let actionUrl = $(this).attr('action');

                $.ajax({
                    url: actionUrl,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        // Success - close modal and reload page
                        $('#editModal').modal('hide');

                        // $.notify({
                        //     message: 'Updated successfully!'
                        // }, {
                        //     type: 'success',
                        //     allow_dismiss: true,
                        //     timer: 1000,
                        //     delay: 500
                        // });

                        // setTimeout(function() {
                        //     location.reload();
                        // }, 1500);
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            // Validation errors
                            let errors = xhr.responseJSON.errors;

                            // Display each error next to its input field
                            $.each(errors, function(fieldName, errorMessages) {
                                // Find the input field
                                let inputField = $('[name="' + fieldName + '"]');

                                // Add error class
                                inputField.addClass('is-invalid');

                                // Display error message after the input
                                let errorHtml = '<span class="text-danger d-block mt-1">' + errorMessages[0] + '</span>';
                                inputField.after(errorHtml);
                            });

                            // Scroll to first error
                            $('.is-invalid').first().focus();
                        } else {
                            // Other errors
                            $.notify({
                                message: 'An error occurred!'
                            }, {
                                type: 'danger',
                                allow_dismiss: true,
                                timer: 3000
                            });
                        }
                    }
                });
            });
            $('#form_id').on('submit', function(e) {
                e.preventDefault(); // Prevent normal form submission

                // Clear previous errors
                $('#createModal .text-danger').text('');
                $('#createModal .form-control').removeClass('is-invalid');

                let formData = new FormData(this);
                let actionUrl = $(this).attr('action');

                $.ajax({
                    url: actionUrl,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        // Success - close modal and reload page
                        $('#createModal').modal('hide');

                        // $.notify({
                        //     message: 'Created successfully!'
                        // }, {
                        //     type: 'success',
                        //     allow_dismiss: true,
                        //     timer: 1000,
                        //     delay: 500
                        // });
                        //
                        // setTimeout(function() {
                        //     location.reload();
                        // }, 1500);
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            // Validation errors
                            let errors = xhr.responseJSON.errors;

                            // Display each error next to its input field
                            $.each(errors, function(fieldName, errorMessages) {
                                // Find the input field in create modal
                                let inputField = $('#createModal [name="' + fieldName + '"]');

                                // Add error class
                                inputField.addClass('is-invalid');

                                // Display error message after the input
                                let errorHtml = '<span class="text-danger d-block mt-1">' + errorMessages[0] + '</span>';
                                inputField.after(errorHtml);
                            });

                            // Scroll to first error
                            $('#createModal .is-invalid').first().focus();
                        } else {
                            // Other errors
                            $.notify({
                                message: 'An error occurred!'
                            }, {
                                type: 'danger',
                                allow_dismiss: true,
                                timer: 3000
                            });
                        }
                    }
                });
            });
        });

        function openModalEdit(category)
        {
            $('#e_name_ar').val(category.name_ar);
            $('#e_name_en').val(category.name_en);
            $('#e_order').val(category.order);
            $('#e_link').val(category.link);
            $('#e_all_ads').prop('checked', category.all_ads)

            let imagenUrl = category.image;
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

            $('.action_form').attr('action', '{{route('admin.categories.update', '')}}' + '/' + category.id);
            $('#editModal').modal('show');
        }

        // Clear errors when CREATE modal closes
        $('#createModal').on('hide.bs.modal', function() {
            $('#createModal .text-danger').remove();
            $('#createModal .form-control').removeClass('is-invalid');
            $('#form_id')[0].reset(); // Reset form

            // Reset dropify if exists
            if ($('#image').data('dropify')) {
                $('#image').dropify().data('dropify').resetPreview();
            }
        });

        $('#editModal').on('hide.bs.modal', function() {
            $('.action_form').attr('action', '{{route('admin.categories.store')}}');
        })

        function openModalDelete(category_id)
        {
            $('.action_form').attr('action', '{{route('admin.categories.destroy', '')}}' + '/' + category_id);
            $('#deleteModal').modal('show');
        }

        $('#deleteModal').on('hide.bs.modal', function() {
            $('.action_form').attr('action', '{{route('admin.categories.store')}}');
        })

        function changeStatus(categoryId)
        {
            var isChecked = document.getElementById("switchValue"+categoryId).checked;

            $.get( '{{route('admin.categories.changeStatus', '')}}' + '/' + categoryId,
                { 'status': isChecked },
                function( data ) {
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
