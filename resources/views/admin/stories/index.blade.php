@extends('layouts.admin', ['title' => __('Stories')])
@section('css')
    <!-- datatable style -->
    @include('admin.includes.datatable.style')
    <!-- dropify -->
    <link href="/admin_main/libs/dropify/dropify.min.css" rel="stylesheet" type="text/css" />
    <!-- Plugins css start-->
    <link rel="stylesheet" type="text/css" href="/admin_main/css/animate.css">
@endsection
@section('breadcrumb')
    <h3>{{__('Stories')}}</h3>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{route('admin.dashboard.index')}}"><i data-feather="home"></i></a></li>
        <li class="breadcrumb-item active">{{__('Stories')}}</li>
    </ol>
@endsection
@section('content')

    <div class="col-sm-12">
        <div class="card">
            <div class="card-header pb-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h5>{{__('Stories')}}</h5>
                    @can('create', \App\Models\Story::class)
                        <a href="{{route('admin.stories.create')}}" class="btn btn-primary btn-sm">
                            <i class="fa fa-plus"></i> {{__('Create New Story')}}
                        </a>
                    @endcan
                </div>
            </div>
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
                        <div class="animate-widget" id="viewFile"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div>
                <button class="close theme-close" type="button" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                <div class="modal-body">
                    <div class="card">
                        <iframe class="embed-responsive-item" src="" id="video" height="500" width="500" allowscriptaccess="always" allow="autoplay"></iframe>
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

    <!-- dropify js -->
    <script src="/admin_main/libs/dropify/dropify.min.js"></script>

    <!-- form-upload init -->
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

        function openImageModal(file)
        {
            event.preventDefault();

            $('#viewFile').empty();

            $('#viewFile').append(
                '<img class="img-fluid" src="'+file+'" alt="">'
            );

            $('#openImageModal').modal('show');
        }

        function openVideo(id, src)
        {
            $('#myModal').on('shown.bs.modal', function (e) {
                $("#video").attr('src',src + "?autoplay=1&amp;modestbranding=1&amp;showinfo=0" );
            })
        }

        $('#myModal').on('hide.bs.modal', function (e) {
            // a poor man's stop video
            $("#video").attr('src', '');
        })

    </script>
@endsection
