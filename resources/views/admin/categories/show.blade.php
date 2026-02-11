@extends('layouts.admin', ['title' => __('Sub categories')])
@section('css')
    <!-- datatable style -->
    @include('admin.includes.datatable.style')

    <!-- dropify -->
    <link href="/admin_main/libs/dropify/dropify.min.css" rel="stylesheet" type="text/css" />
@endsection
@section('breadcrumb')
    <h3>{{__('Sub categories')}}</h3>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{route('admin.dashboard.index')}}"><i data-feather="home"></i></a></li>
        <li class="breadcrumb-item">
            <a href="{{route('admin.categories.index')}}">
                {{__('Categories')}}
            </a>
        </li>
        <li class="breadcrumb-item active">{{__('Sub categories')}}</li>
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
        @slot('modalFormId')
            form_id
        @endslot
        @slot('modalTitle')
            {{__('Add')}}
        @endslot
        @slot('modalRoute')
            {{route('admin.categories.store')}}
        @endslot
        @slot('modalContent')
            <div class="row">
                <div class="col-sm-12">
                    <label class="text-muted font-14">{{__('Name')}} (Ar) <span style="color:red">*</span></label>
                    <input type="text" name="name_ar" class="form-control" value="{{old('name_ar')}}" required>
                    @include('admin.includes.alerts.error', ['input' => 'name_ar'])
                </div>

                <div class="col-sm-12">
                    <label class="text-muted font-14">{{__('Name')}} (En) <span style="color:red">*</span></label>
                    <input type="text" name="name_en" class="form-control" value="{{old('name_en')}}" required>
                    @include('admin.includes.alerts.error', ['input' => 'name_en'])
                </div>

                @if($category->is_event == 1 )
                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Link')}}</label>
                    <input type="text" name="link" class="form-control" value="{{old('link')}}" placeholder="{{__('Link')}}">
                    @include('admin.includes.alerts.error', ['input' => 'link'])
                </div>
                @endif

                <div class="col-sm-12 mt-2">
                    <div class="form-check">
                        <input class="form-check-input" name="all_ads" type="checkbox" id="all_ads">
                        <label class="form-check-label" for="all_ads">
                            {{__('All ads')}}
                        </label>
                    </div>
                    @include('admin.includes.alerts.error', ['input' => 'all_ads'])
                </div>

                <input type="hidden" name="parent_id" value="{{isset($category->id) ? $category->id : NULL}}">
                @if($category->is_event != 1 )

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14" for="image">{{__('Image')}} <span style="color:red">*</span></label>
                    <input type="file" id="image" name="image" class="dropify" data-max-file-size="40M"/>
                    @include('admin.includes.alerts.error', ['input' => 'image'])
                </div>
                    @endif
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
                    <label class="text-muted font-14">{{__('Name')}}(Ar)</label>
                    <input type="text" id="e_name_ar" name="edit_name_ar" class="form-control" required>
                    @include('admin.includes.alerts.error', ['input' => 'edit_name_ar'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Name')}} (En)</label>
                    <input type="text" id="e_name_en" name="edit_name_en" class="form-control" required>
                    @include('admin.includes.alerts.error', ['input' => 'edit_name_en'])
                </div>

                @if($category->is_event == 1 )
                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Link')}}</label>
                    <input type="text" id="e_link" name="edit_link" class="form-control" placeholder="{{__('Link')}}">
                    @include('admin.includes.alerts.error', ['input' => 'edit_link'])
                </div>
                @endif

                <div class="col-sm-12 mt-2">
                    <div class="form-check">
                        <input class="form-check-input" name="edit_all_ads" type="checkbox" id="e_all_ads">
                        <label class="form-check-label" for="e_all_ads">
                            {{__('All ads')}}
                        </label>
                    </div>
                    @include('admin.includes.alerts.error', ['input' => 'edit_all_ads'])
                </div>
                @if($category->is_event != 1 )

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14" for="image">{{__('Image')}}</label>
                    <input type="file" id="e_image" name="edit_image" data-max-file-size="40M"/>
                    @include('admin.includes.alerts.error', ['input' => 'edit_image'])
                </div>
                    @endif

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

    <script src="/admin_main/libs/dropify/dropify.min.js"></script>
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
                        {
                                @if($category->is_event==0) return '<img src="' + row.image + '" style="width: 70px">'

                               @else
                                return '<a href="'+row.link+'">'+row.link+'</a>'

                            @endif


                        }
                    },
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

        function openModalEdit(category)
        {
            $('#e_name_ar').val(category.name_ar);
            $('#e_name_en').val(category.name_en);
            $('#e_link').val(category.link);
            $('#e_all_ads').prop('checked', category.all_ads)

            let imagenUrl = category.image;
            @if($category->is_event==0)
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
            @endif

            $('.action_form').attr('action', '{{route('admin.categories.update', '')}}' + '/' + category.id);
            $('#editModal').modal('show');
        }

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

    </script>
@endsection
