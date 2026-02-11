@extends('layouts.admin', ['title' => __('Messages')])
@section('css')
    <!-- datatable style -->
    @include('admin.includes.datatable.style')
    <!-- dropify -->
    <link href="/admin_main/libs/dropify/dropify.min.css" rel="stylesheet" type="text/css" />
    <!-- Plugins css start-->
    <link rel="stylesheet" type="text/css" href="/admin_main/css/animate.css">
@endsection
@section('breadcrumb')
    <h3>{{__('Messages')}}</h3>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{route('admin.dashboard.index')}}"><i data-feather="home"></i></a></li>
        <li class="breadcrumb-item active">{{__('Messages')}}</li>
    </ol>
@endsection
@section('content')

    <div class="col-sm-12">
        <div class="card">
            <div class="card-body">
                {!! $dataTable->table(['class' => 'table-bordered cell-border']) !!}
            </div>
        </div>
    </div>

    <div class="modal fade" id="openImageModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div>
                <button class="close theme-close" type="button" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                <div class="modal-body">
                    <div class="card">
                        <div class="animate-widget" id="viewFile">
                            <video id="VisaChipCardVideo" width="600" controls>
                                <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
                                <!--Browser does not support <video> tag -->
                            </video>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    @include('admin.includes.alerts.message')
    <!-- datatable scripts -->
    @include('admin.includes.datatable.scripts')

    <script src="/admin_main/libs/dropify/dropify.min.js"></script>
    <script src="/admin_main/js/form-fileupload.init.js"></script>
    <script src="/admin_main/js/modal-animated.js"></script>
    <script src="/admin_main/js/ajax-file.js"></script>

    {!! $dataTable->scripts() !!}

    <script>
        function changeStatus(storyId)
        {
            var isChecked = document.getElementById("switchValue"+storyId).checked;

            $.get( '{{route('admin.stories.changeStatus', '')}}' + '/' + storyId,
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

        function openImageModal(image)
        {
            event.preventDefault();

            $('#viewFile').empty();

            $('#viewFile').append(
                '<img class="img-fluid" src="'+image+'" alt="">'
            );

            $('#openImageModal').modal('show');
        }

    </script>
@endsection
