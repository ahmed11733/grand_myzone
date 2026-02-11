@extends('layouts.admin', ['title' => __('Sliders')])
@section('css')
    <!-- datatable style -->
    @include('admin.includes.datatable.style')
    <!-- dropify -->
    <link href="/admin_main/libs/dropify/dropify.min.css" rel="stylesheet" type="text/css" />
@endsection
@section('breadcrumb')
    <h3>{{__('Sliders')}}</h3>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{route('admin.dashboard.index')}}"><i data-feather="home"></i></a></li>
        <li class="breadcrumb-item active">{{__('Sliders')}}</li>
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
                            <th>{{__('Image')}} (Ar)</th>
                            <th>{{__('Image')}} (En)</th>
                            <th>{{__('Type')}}</th>
                            <th>{{__('Title')}}</th>
                            <th>{{__('Actions')}}</th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Start create banner -->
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
            {{route('admin.banners.store')}}
        @endslot
        @slot('modalContent')
            <div class="row">

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Type')}}</label>
                    <select class="form-control" name="link_type" id="link_type">
                        <option value="sub_category">{{'Sub category'}}</option>
                        <option value="advertisement">{{'Advertisement'}}</option>
                    </select>
                    @include('admin.includes.alerts.error', ['input' => 'link_type'])
                </div>

                <div class="col-sm-12 mt-2" id="div_sub_categories">
                    <label class="text-muted font-14" for="sub_category_id">{{__('Sub categories')}} <span style="color:red">*</span></label>
                    <select class="form-control" name="sub_category_id" id="sub_category_id">
                        <option disabled selected>{{__('Select Action')}}</option>
                        @foreach($categories as $category)
                            <option value="{{$category->id}}">{{$category->name}}</option>
                        @endforeach
                    </select>
                    @include('admin.includes.alerts.error', ['input' => 'sub_category_id'])
                </div>

                <div class="col-sm-12 mt-2" id="div_advertisements" style="display: none">
                    <label class="text-muted font-14" for="advertisement_id">{{__('Advertisements')}} <span style="color:red">*</span></label>
                    <select class="form-control" name="advertisement_id" id="advertisement_id">
                        <option disabled selected>{{__('Select Action')}}</option>
                        @foreach($advertisements as $advertisement)
                            <option value="{{$advertisement->id}}">{{$advertisement->title}}</option>
                        @endforeach
                    </select>
                    @include('admin.includes.alerts.error', ['input' => 'advertisement_id'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14" for="is_slider">{{__('Is slider')}}</label>
                    <input type="checkbox" id="is_slider" name="is_slider" class="check">
                    @include('admin.includes.alerts.error', ['input' => 'is_slider'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14" for="image">{{__('Image')}} (Ar)</label>
                    <input type="file" name="image_ar" class="dropify" data-max-file-size="40M"/>
                    @include('admin.includes.alerts.error', ['input' => 'image_ar'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14" for="image">{{__('Image')}} (En)</label>
                    <input type="file" name="image_en" class="dropify" data-max-file-size="40M"/>
                    @include('admin.includes.alerts.error', ['input' => 'image_en'])
                </div>

            </div><!-- row -->
        @endslot
    @endcomponent
    <!-- End create banner -->

    <!-- Start edit banner -->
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
                    <label class="text-muted font-14">{{__('Type')}}</label>
                    <select class="form-control" name="edit_link_type" id="e_link_type">
                        <option value="sub_category">{{'Sub category'}}</option>
                        <option value="advertisement">{{'Advertisement'}}</option>
                    </select>
                    @include('admin.includes.alerts.error', ['input' => 'edit_link_type'])
                </div>

                <div class="col-sm-12 mt-2" id="e_div_sub_categories">
                    <label class="text-muted font-14" for="sub_category_id">{{__('Sub categories')}} <span style="color:red">*</span></label>
                    <select class="form-control" name="edit_sub_category_id" id="e_sub_category_id">
                        <option disabled selected>{{__('Select Action')}}</option>
                        @foreach($categories as $category)
                            <option value="{{$category->id}}">{{$category->name}}</option>
                        @endforeach
                    </select>
                    @include('admin.includes.alerts.error', ['input' => 'edit_sub_category_id'])
                </div>

                <div class="col-sm-12 mt-2" id="e_div_advertisements">
                    <label class="text-muted font-14" for="advertisement_id">{{__('Advertisements')}} <span style="color:red">*</span></label>
                    <select class="form-control" name="edit_advertisement_id" id="e_advertisement_id">
                        <option disabled selected>{{__('Select Action')}}</option>
                        @foreach($advertisements as $advertisement)
                            <option value="{{$advertisement->id}}">{{$advertisement->title}}</option>
                        @endforeach
                    </select>
                    @include('admin.includes.alerts.error', ['input' => 'edit_advertisement_id'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14" for="is_slider">{{__('Is slider')}}</label>
                    <input type="checkbox" id="e_is_slider" name="edit_is_slider" class="check">
                    @include('admin.includes.alerts.error', ['input' => 'edit_is_slider'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14" for="image">{{__('Image')}} (Ar)</label>
                    <input type="file" id="e_image_ar" name="edit_image_ar" data-max-file-size="40M"/>
                    @include('admin.includes.alerts.error', ['input' => 'edit_image_ar'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14" for="image">{{__('Image')}} (En)</label>
                    <input type="file" id="e_image_en" name="edit_image_en" data-max-file-size="40M"/>
                    @include('admin.includes.alerts.error', ['input' => 'edit_image_en'])
                </div>

            </div><!-- row -->
        @endslot
    @endcomponent
    <!-- End edit banner -->

    <!-- Start delete banner -->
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
    <!-- End delete banner -->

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
            $('#link_type').on('change', function () {
                if ($(this).val() === 'sub_category') {
                    $('#div_advertisements').hide('fade in');
                    $('#div_sub_categories').show('fade in');
                }else {
                    $('#div_sub_categories').hide('fade in');
                    $('#div_advertisements').show('fade in');
                }
            })

            $("#datatable").DataTable({
                stateSave: true,
                "responsive": true, "lengthChange": false, "autoWidth": true,
                "processing": true, "serverSide": true, "order": [ [0, 'desc'] ],
                "ajax": {
                    url: "/api/datatable/banners",
                    "dataSrc": "data.data",
                },
                "columns": [
                    { data: 'id' },
                    { data: "image_ar", render: function (data, type, row)
                        { return '<img src="'+row.image_ar+'" style="width: 70px">' }
                    },
                    { data: "image_en", render: function (data, type, row)
                        { return '<img src="'+row.image_en+'" style="width: 70px">' }
                    },
                    { data: 'link_type' },
                    { data: 'title' },
                    { data: "operations", render: function (data, type, row) {
                        return "<button class='btn btn-info btn-sm btn-condensed' onclick='openModalEdit("+JSON.stringify(row)+")' >" +
                            '<i class="fa fa-edit"></i> Edit' +
                            '</button> '+
                            '<button class="btn btn-danger btn-sm btn-condensed" onclick=openModalDelete('+row.id+') >' +
                            '<i class="fa fa-trash"></i> Delete' +
                            '</button>'
                        }
                    },
                ],
            });
        });

        $('#e_link_type').on('change', function () {
            if ($(this).val() === 'sub_category') {
                $('#e_div_advertisements').hide('fade in');
                $('#e_div_sub_categories').show('fade in');
            }else {
                $('#e_div_sub_categories').hide('fade in');
                $('#e_div_advertisements').show('fade in');
            }
        })

        function openModalEdit(banner) {
            if (banner.link_type === 'sub_category') {
                $('#e_div_advertisements').hide();
                $('#e_div_sub_categories').show();
                $('#e_sub_category_id').val(banner.link_id);
            }else {
                $('#e_div_advertisements').show();
                $('#e_div_sub_categories').hide();
                $('#e_advertisement_id').val(banner.link_id);
            }

            $('#e_link_type').val(banner.link_type);
            $('#e_is_slider').prop('checked', banner.is_slider)

            let imagenUrl = banner.image_ar;
            let drEvent = $('#e_image_ar').dropify(
                {
                    defaultFile: imagenUrl
                });
            drEvent = drEvent.data('dropify');
            drEvent.resetPreview();
            drEvent.clearElement();
            drEvent.settings.defaultFile = imagenUrl;
            drEvent.destroy();
            drEvent.init();

            let imagenUrlEn = banner.image_en;
            let drEventEn = $('#e_image_en').dropify(
                {
                    defaultFile: imagenUrlEn
                });
            drEvent = drEventEn.data('dropify');
            drEvent.resetPreview();
            drEvent.clearElement();
            drEvent.settings.defaultFile = imagenUrlEn;
            drEvent.destroy();
            drEvent.init();

            $('.action_form').attr('action', '{{route('admin.banners.update', '')}}' + '/' + banner.id);
            $('#editModal').modal('show');
        }

        $('#editModal').on('hide.bs.modal', function() {
            $('.action_form').attr('action', '{{route('admin.banners.store')}}');
        })

        function openModalDelete(admin_id) {
            $('.action_form').attr('action', '{{route('admin.banners.destroy', '')}}' + '/' + admin_id);
            $('#deleteModal').modal('show');
        }

        $('#deleteModal').on('hide.bs.modal', function() {
            $('.action_form').attr('action', '{{route('admin.banners.store')}}');
        })

    </script>
@endsection
