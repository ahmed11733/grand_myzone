@extends('layouts.admin', ['title' => __('Fields')])
@section('css')
    <!-- datatable style -->
    @include('admin.includes.datatable.style')
@endsection
@section('breadcrumb')
    <h3>{{__('Fields')}}</h3>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{route('admin.dashboard.index')}}"><i data-feather="home"></i></a></li>
        <li class="breadcrumb-item active">{{__('Fields')}}</li>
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
                    <table class="table" id="datatable">
                        <thead class="thead-dark">
                        <tr>
                            <th scope="col">Id</th>
                            <th scope="col">{{ __('Name') }} (Ar)</th>
                            <th scope="col">{{ __('Name') }} (En)</th>
                            <th scope="col">{{ __('Type') }}</th>
                            <th scope="col">{{ __('Action') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($attributes as $key => $attribute)
                        <tr>
                            <th scope="row">{{ $key + 1 }}</th>
                            <td>{{ $attribute->name }}</td>
                            <td>{{ optional($attribute->translation)->name }}</td>
                            <td>{{ $attribute->type }}</td>
                            <td>
                                @if($attribute->type!='text' && $attribute->type!='range')
                                <a href='{{route('admin.property_fields.show', $attribute->id)}}' title='{{__('View')}}' class='btn btn-primary btn-sm btn-condensed'>
                                    <i class="fa fa-eye"></i> View
                                </a>
                                @endif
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

    <!-- Start create category_fields -->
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
            {{route('admin.property_fields.store')}}
        @endslot
        @slot('modalContent')
            <div class="row">
                <input type="hidden" name="category_id" value="{{request()->category_id}}">

                <div class="col-sm-12">
                    <label class="text-muted font-14">{{__('Name')}} (Ar) <span style="color:red">*</span></label>
                    <input type="text" name="key_ar" class="form-control" value="{{old('key_ar')}}" required>
                    @include('admin.includes.alerts.error', ['input' => 'key_ar'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Name')}} (En) <span style="color:red">*</span></label>
                    <input type="text" name="key_en" class="form-control" value="{{old('key_en')}}" required>
                    @include('admin.includes.alerts.error', ['input' => 'key_en'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14" for="key_type">{{__('Type')}} <span style="color:red">*</span></label>
                    <select class="form-control" name="value_type">
                        <option disabled selected>{{__('Select Action')}}</option>
                        <option value="radio">radio</option>
                        <option value="text">text</option>
                        <option value="range">range</option>
                    </select>
                    @include('admin.includes.alerts.error', ['input' => 'value_type'])
                </div>
            </div>
        @endslot
    @endcomponent
    <!-- End create category_fields -->

    <!-- Start edit category_fields -->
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
                    <label class="text-muted font-14">{{__('Name')}} (Ar)</label>
                    <input type="text" id="e_key_ar" name="edit_key_ar" class="form-control" required>
                    @include('admin.includes.alerts.error', ['input' => 'edit_key_ar'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Name')}} (En)</label>
                    <input type="text" id="e_key_en" name="edit_key_en" class="form-control" required>
                    @include('admin.includes.alerts.error', ['input' => 'edit_key_en'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14" for="key_type">{{__('Type')}}</label>
                    <select class="form-control" name="edit_value_type" id="e_value_type">
                        <option disabled selected>{{__('Select Action')}}</option>
                        <option value="radio">radio</option>
                        <option value="text">text</option>
                        <option value="range">range</option>
                    </select>

                    @include('admin.includes.alerts.error', ['input' => 'edit_value_type'])
                </div>
{{--                <div class="col-sm-12 mt-2">--}}
{{--                    <label class="text-muted font-14" for="key_type">{{__('Property Type')}} <span style="color:red">*</span></label>--}}
{{--                    <select class="form-control" name="property_type">--}}
{{--                        <option disabled selected>{{__('Select Action')}}</option>--}}
ٌ{{--                        <option value="specification">{{__('Specification')}}</option>--}}
{{--                        <option value="features">{{__('Features')}}</option>--}}
{{--                    </select>--}}
{{--                    @include('admin.includes.alerts.error', ['input' => 'property_type'])--}}
{{--                </div>--}}
            </div>

        @endslot
    @endcomponent
    <!-- End edit category_fields -->

    <!-- Start delete category_fields -->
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
    <!-- End delete category_fields -->

@endsection

@section('script')
    @include('admin.includes.alerts.message')
    <!-- datatable scripts -->
    @include('admin.includes.datatable.scripts')
{{--    <script src="/admin_main/js/ajax-normal-file.js"></script>--}}

    <script>
        function openModalEdit(attribute)
        {
            console.log(attribute);
            $('#e_key_ar').val(attribute.name);

            $('#e_key_en').val(attribute.translation ? attribute.translation.name : "");

            // $('#e_value_type').val(attribute.value_type);
            $("#e_value_type option[value ='"+attribute.type+"' ]").prop('selected', true);

            $('.action_form').attr('action', '{{route('admin.property_fields.update', '')}}' + '/' + attribute.id);
            $('#editModal').modal('show');
        }

        $('#editModal').on('hide.bs.modal', function() {
            $('.action_form').attr('action', '{{route('admin.property_fields.store')}}');
        })

        function openModalDelete(category_fields_id)
        {
            $('.action_form').attr('action', '{{route('admin.property_fields.destroy', '')}}' + '/' + category_fields_id);
            $('#deleteModal').modal('show');
        }

        $('#deleteModal').on('hide.bs.modal', function() {
            $('.action_form').attr('action', '{{route('admin.property_fields.store')}}');
        })
    </script>
@endsection
