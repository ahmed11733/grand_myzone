@extends('layouts.admin', ['title' => __('Create Story')])
@section('css')
    <!-- dropify -->
    <link href="/admin_main/libs/dropify/dropify.min.css" rel="stylesheet" type="text/css" />
@endsection
@section('breadcrumb')
    <h3>{{__('Create Story')}}</h3>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{route('admin.dashboard.index')}}"><i data-feather="home"></i></a></li>
        <li class="breadcrumb-item"><a href="{{route('admin.stories.index')}}">{{__('Stories')}}</a></li>
        <li class="breadcrumb-item active">{{__('Create')}}</li>
    </ol>
@endsection
@section('content')

    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <h5>{{__('Create New Story')}}</h5>
            </div>
            <div class="card-body">
                <form action="{{route('admin.stories.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <div class="col-sm-12">
                            <label class="text-muted font-14" for="title">{{__('Title')}} {{__('(Optional)')}}</label>
                            <input type="text" id="title" name="title" class="form-control" maxlength="255" placeholder="{{__('Story title')}}">
                            @include('admin.includes.alerts.error', ['input' => 'title'])
                        </div>

                        <div class="col-sm-12">
                            <label class="text-muted font-14" for="file">{{__('Story File')}} <span class="text-danger">*</span></label>
                            <small class="form-text text-muted">{{__('Supported formats: Images (jpeg, png, jpg, gif) or Videos (mp4, mov, wmv, flv, avi, ogg, qt). Max size: 40MB')}}</small>
                            <input type="file" id="file" name="file" class="dropify" data-max-file-size="40M" required/>
                            @include('admin.includes.alerts.error', ['input' => 'file'])
                        </div>

                        <div class="col-sm-12 mt-3">
                            <label class="text-muted font-14" for="cover">{{__('Cover Image')}} {{__('(Optional)')}}</label>
                            <small class="form-text text-muted">{{__('Used as a preview image for video stories')}}</small>
                            <input type="file" id="cover" name="cover" class="dropify" data-max-file-size="40M"/>
                            @include('admin.includes.alerts.error', ['input' => 'cover'])
                        </div>

{{--                        <div class="col-sm-12 mt-3">--}}
{{--                            <label class="text-muted font-14" for="filter_image">{{__('Filter Image')}} {{__('(Optional)')}}</label>--}}
{{--                            <small class="form-text text-muted">{{__('Upload a filter image if needed')}}</small>--}}
{{--                            <input type="file" id="filter_image" name="filter_image" class="dropify" data-max-file-size="40M"/>--}}
{{--                            @include('admin.includes.alerts.error', ['input' => 'filter_image'])--}}
{{--                        </div>--}}

                        <div class="col-sm-12 mt-4">
                            <button type="submit" class="btn btn-primary">{{__('Create Story')}}</button>
                            <a href="{{route('admin.stories.index')}}" class="btn btn-secondary">{{__('Cancel')}}</a>
                        </div>
                    </div><!-- row -->
                </form>
            </div>
        </div>
    </div>

@endsection

@section('script')
    @include('admin.includes.alerts.message')
    
    <!-- dropify js -->
    <script src="/admin_main/libs/dropify/dropify.min.js"></script>

    <!-- form-upload init -->
    <script src="/admin_main/js/form-fileupload.init.js"></script>
@endsection
