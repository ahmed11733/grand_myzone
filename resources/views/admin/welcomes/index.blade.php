@extends('layouts.admin', ['title' => __('Welcome page')])
@section('css')
    <!-- datatable style -->
    @include('admin.includes.datatable.style')

    <!-- dropify -->
    <link href="/admin_main/libs/dropify/dropify.min.css" rel="stylesheet" type="text/css" />
@endsection
@section('breadcrumb')
    <h3>{{__('Welcome page')}}</h3>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{route('admin.dashboard.index')}}"><i data-feather="home"></i></a></li>
        <li class="breadcrumb-item active">{{__('Welcome page')}}</li>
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
                            <th>Id</th>
                            <th>{{__('Image')}}</th>
                            <th>{{__('Title')}} (Ar)</th>
                            <th>{{__('Title')}} (En)</th>
                            <th>{{__('Content')}} (Ar)</th>
                            <th>{{__('Content')}} (En)</th>
                            <th>{{__('Actions')}}</th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Start edit welcomes -->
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
                    <label class="text-muted font-14">{{__('Title')}} (Ar)</label>
                    <input type="text" id="e_title_ar" name="edit_title_ar" class="form-control" required>
                    @include('admin.includes.alerts.error', ['input' => 'edit_title_ar'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Title')}} (En)</label>
                    <input type="text" id="e_title_en" name="edit_title_en" class="form-control" required>
                    @include('admin.includes.alerts.error', ['input' => 'edit_title_en'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Content')}} (Ar)</label>
                    <textarea type="text" id="e_content_ar" name="edit_content_ar" class="form-control" required></textarea>
                    @include('admin.includes.alerts.error', ['input' => 'edit_content_ar'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Content')}} (En)</label>
                    <textarea type="text" id="e_content_en" name="edit_content_en" class="form-control" required></textarea>
                    @include('admin.includes.alerts.error', ['input' => 'edit_content_en'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14" for="image">{{__('Image')}}</label>
                    <input type="file" id="e_image" name="edit_image" data-max-file-size="40M"/>
                    @include('admin.includes.alerts.error', ['input' => 'edit_image'])
                </div>
            </div><!-- row -->
        @endslot
    @endcomponent
    <!-- End edit welcomes -->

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
                "responsive": true, "lengthChange": false, "autoWidth": true,
                "processing": true, "serverSide": true, "order": [ [0, 'desc'] ],
                "ajax": {
                    url: "/api/datatable/welcomes",
                    "dataSrc": "data.data",
                },
                "columns": [
                    { data: 'id' },
                    { data: "image", render: function (data, type, row)
                        { return '<img src="'+row.image+'" style="width: 70px">' }
                    },
                    { data: 'title_ar' },
                    { data: 'title_en' },
                    { data: 'content_ar' },
                    { data: 'content_en' },
                    { data: "operations", render: function (data, type, row) {

                            return  "<button class='btn btn-info btn-sm btn-condensed' onclick='openModalEdit("+JSON.stringify(row)+")' >" +
                                    '<i class="fa fa-edit"></i> Edit' +
                                    '</button> '
                        }
                    },
                ],
            });
        });

        function openModalEdit(welcomes)
        {
            console.log(welcomes);
            $('#e_title_ar').val(welcomes.title_ar);
            $('#e_title_en').val(welcomes.title_en);
            $('#e_content_ar').val(welcomes.content_ar);
            $('#e_content_en').val(welcomes.content_en);

            let imagenUrl = welcomes.image;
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

            $('.action_form').attr('action', '{{route('admin.welcomes.update', '')}}' + '/' + welcomes.id);
            $('#editModal').modal('show');
        }

        $('#editModal').on('hide.bs.modal', function() {
            $('.action_form').attr('action', '{{route('admin.welcomes.store')}}');
        })

    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            let inputs = document.querySelectorAll("#e_title_ar, #e_title_en, #e_content_ar, #e_content_en");

            inputs.forEach(input => {
                input.addEventListener("input", function () {
                    this.value = this.value.replace(/[^a-zA-Z0-9\s\u0600-\u06FF]/g, ''); // Allows letters, numbers, spaces, and Arabic characters
                });
            });
        });
    </script>

@endsection
