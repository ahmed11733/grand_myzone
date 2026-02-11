@extends('layouts.admin', ['title' => __('Field details')])
@section('css')
    <!-- datatable style -->
    @include('admin.includes.datatable.style')
@endsection
@section('breadcrumb')
    <h3>{{__('Field details')}}</h3>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{route('admin.dashboard.index')}}"><i data-feather="home"></i></a></li>
        <li class="breadcrumb-item"><a href="{{route('admin.categories.index')}}">{{__('Categories')}}</a></li>
{{--        <li class="breadcrumb-item">--}}
{{--            <a href="{{route('admin.category_fields.index')}}?category_id={{$category_id}}">--}}
{{--                {{__('Fields')}}--}}
{{--            </a>--}}
{{--        </li>--}}
        <li class="breadcrumb-item active">{{__('Field details')}}</li>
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
                    <table class="table">
                        <thead class="thead-dark">
                        <tr>
                            <th scope="col">Id</th>
                            <th scope="col">{{ __('Name') }} (Ar)</th>
                            <th scope="col">{{ __('Name') }} (En)</th>
{{--                            <th scope="col">{{ __('Text') }} (Ar)</th>--}}
{{--                            <th scope="col">{{ __('Text') }} (En)</th>--}}
                            <th scope="col">{{ __('Action') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($attributes as $key => $attribute)
                        <tr>
                            <th scope="row">{{ $key + 1 }}</th>
                            <td>{{ $attribute->name }}</td>
                            <td>{{ optional($attribute->translation)->name }}</td>
{{--                            <td>{{ $attribute->name }}</td>--}}
{{--                            <td>{{ optional($attribute->translation)->name }}</td>--}}
                            <td>
                                <button class='btn btn-warning btn-sm btn-condensed' onclick='openModalEdit({{$attribute}})' >
                                    <i class="fa fa-edit"></i> Edit
                                </button>
                                <button class='btn btn-danger btn-sm btn-condensed' onclick='openModalDelete({{$attribute->id}})' >
                                    <i class="fa fa-trash"></i> Delete
                                </button>
                            </td>
                        </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Start create attributes -->
    @component('admin.includes.modal')
        @slot('modalID')
            createModal
        @endslot
        @slot('modalTitle')
            {{__('Add')}}
        @endslot
        @slot('modalRoute')
            {{route('admin.property_fields.store')}}
        @endslot
        @slot('modalContent')
            <div class="row">
                <input type="hidden" name="parent_id" value="{{$id}}">

                <div class="col-sm-12">
                    <label class="text-muted font-14">{{__('Name')}} (Ar) <span style="color:red">*</span></label>
                    <input type="text" name="value_ar" class="form-control" value="{{old('value_ar')}}" required>
                    @include('admin.includes.alerts.error', ['input' => 'value_ar'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Name')}} (En) <span style="color:red">*</span></label>
                    <input type="text" name="value_en" class="form-control" value="{{old('value_en')}}" required>
                    @include('admin.includes.alerts.error', ['input' => 'value_en'])
                </div>

{{--                <div class="col-sm-12">--}}
{{--                    <label class="text-muted font-14">{{__('Text')}} (Ar) <span style="color:red">*</span></label>--}}
{{--                    <input type="text" name="value_text_ar" class="form-control" value="{{old('value_text_ar')}}" required>--}}
{{--                    @include('admin.includes.alerts.error', ['input' => 'value_text_ar'])--}}
{{--                </div>--}}

{{--                <div class="col-sm-12">--}}
{{--                    <label class="text-muted font-14">{{__('Text')}} (En) <span style="color:red">*</span></label>--}}
{{--                    <input type="text" name="value_text_en" class="form-control" value="{{old('value_text_en')}}" required>--}}
{{--                    @include('admin.includes.alerts.error', ['input' => 'value_text_en'])--}}
{{--                </div>--}}
            </div>

        @endslot
    @endcomponent
    <!-- End create attributes -->

    <!-- Start edit attributes -->
    @component('admin.includes.modal')
        @slot('modalID')
            editModal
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
                    <label class="text-muted font-14">{{__('Name')}} (Ar)</label>
                    <input type="text" id="e_value_ar" name="edit_value_ar" class="form-control" placeholder="{{__('Name')}}" required>
                    @include('admin.includes.alerts.error', ['input' => 'edit_value_ar'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Name')}} (En)</label>
                    <input type="text" id="e_value_en" name="edit_value_en" class="form-control" placeholder="{{__('Name')}}" required>
                    @include('admin.includes.alerts.error', ['input' => 'edit_value_en'])
                </div>

{{--                <div class="col-sm-12 mt-2">--}}
{{--                    <label class="text-muted font-14">{{__('Text')}} (Ar)</label>--}}
{{--                    <input type="text" id="e_value_text_ar" name="edit_value_text_ar" class="form-control" placeholder="{{__('Text')}}" required>--}}
{{--                    @include('admin.includes.alerts.error', ['input' => 'edit_value_text_ar'])--}}
{{--                </div>--}}

{{--                <div class="col-sm-12 mt-2">--}}
{{--                    <label class="text-muted font-14">{{__('Text')}} (En)</label>--}}
{{--                    <input type="text" id="e_value_text_en" name="edit_value_text_en" class="form-control" placeholder="{{__('Text')}}" required>--}}
{{--                    @include('admin.includes.alerts.error', ['input' => 'edit_value_text_en'])--}}
{{--                </div>--}}

            </div><!-- row -->
        @endslot
    @endcomponent
    <!-- End edit attributes -->

    <!-- Start delete attributes -->
    @component('admin.includes.modal')
        @slot('modalID')
            deleteModal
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
    <!-- End delete attributes -->

@endsection

@section('script')
    @include('admin.includes.alerts.message')
    <!-- datatable scripts -->
    @include('admin.includes.datatable.scripts')
    <script>
        function openModalEdit(attribute)
        {
            console.log(attribute);
            $('#e_value_ar').val(attribute.name);
            $('#e_value_en').val(attribute.translation ? attribute.translation.name : "");
            //
            // $('#e_value_text_ar').val(attribute.value_text);
            // $('#e_value_text_en').val(attribute.translation ? attribute.translation.value_text : "");

            $('.action_form').attr('action', '{{route('admin.property_fields.update', '')}}' + '/' + attribute.id);
            $('#editModal').modal('show');
        }

        $('#editModal').on('hide.bs.modal', function() {
            $('.action_form').attr('action', '{{route('admin.property_fields.store')}}');
        })

        function openModalDelete(attribute_id)
        {
            $('.action_form').attr('action', '{{route('admin.property_fields.destroy', '')}}' + '/' + attribute_id);
            $('#deleteModal').modal('show');
        }

        $('#deleteModal').on('hide.bs.modal', function() {
            $('.action_form').attr('action', '{{route('admin.property_fields.store')}}');
        })
    </script>
@endsection
