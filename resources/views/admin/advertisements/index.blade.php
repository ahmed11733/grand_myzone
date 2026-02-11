@extends('layouts.admin', ['title' => __('Advertisements')])
@section('css')
    <!-- datatable style -->
    @include('admin.includes.datatable.style')
@endsection
@section('breadcrumb')
    <h3>{{__('Advertisements')}}</h3>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{route('admin.dashboard.index')}}"><i data-feather="home"></i></a></li>
        <li class="breadcrumb-item active">{{__('Advertisements')}}</li>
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

    <!-- Start view advertisement -->
    @component('admin.includes.modal')
        @slot('modalID')
            viewModal
        @endslot
        @slot('modalTitle')
            {{__('View details')}}
        @endslot
        @slot('modalContent')
            <table class="table" id="tableViewDetails">
                <tbody>
                </tbody>
            </table>
        @endslot
    @endcomponent
    <!-- End view advertisement -->

    <!-- Start view images advertisement -->
    @component('admin.includes.modal')
        @slot('modalID')
            viewImagesModal
        @endslot
        @slot('modalTitle')
            {{__('View Images')}}
        @endslot
        @slot('modalContent')
            <center id="viewImages">
            </center>
        @endslot
    @endcomponent
    <!-- End view images advertisement -->

    <!-- Start edit advertisement -->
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
                    <label class="text-muted font-14" for="category_id">{{__('Categories')}} <span style="color:red">*</span></label>
                    <select class="form-control" name="edit_category_id" id="e_category_id">
                        <option disabled selected>{{__('Select Action')}}</option>
                        @foreach($categories as $category)
                            <option value="{{$category->id}}">{{$category->name}}</option>
                        @endforeach
                    </select>
                    @include('admin.includes.alerts.error', ['input' => 'e_category_id'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Title')}}</label>
                    <input type="text" id="e_title" name="edit_title" class="form-control" placeholder="{{__('Title')}}" required>
                    @include('admin.includes.alerts.error', ['input' => 'edit_title'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Price')}}</label>
                    <input type="number" step="0.01" id="e_price" name="edit_price" class="form-control" placeholder="{{__('Price')}}" required>
                    @include('admin.includes.alerts.error', ['input' => 'edit_price'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14" for="e_government_id">{{__('Governments')}} <span style="color:red">*</span></label>
                    <select class="form-control" id="e_government_id" name="edit_government_id">
                        <option disabled selected>{{__('Select Action')}}</option>
                        @foreach($governments as $government)
                            <option value="{{$government->id}}">{{$government->name}}</option>
                        @endforeach
                    </select>
                    @include('admin.includes.alerts.error', ['input' => 'edit_government_id'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14" for="e_city_id">{{__('Cities')}} <span style="color:red">*</span></label>
                    <select class="form-control" id="e_city_id" name="edit_city_id">
                        <option disabled selected>{{__('Select Action')}}</option>
                        @foreach($cities as $city)
                            <option value="{{$city->id}}">{{$city->name}}</option>
                        @endforeach
                    </select>
                    @include('admin.includes.alerts.error', ['input' => 'edit_city_id'])
                </div>
                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Area')}}</label>
                    <input type="text" id="e_area_id" name="edit_area_id" class="form-control" placeholder="{{__('Area')}}" >
                    @include('admin.includes.alerts.error', ['input' => 'edit_area_id'])
                </div>

{{--                <div class="col-sm-12 mt-2">--}}
{{--                    <label class="text-muted font-14" id="e_" for="e_area_id">{{__('Areas')}} <span style="color:red">*</span></label>--}}
{{--                    <select class="form-control" id="e_area_id" name="edit_area_id">--}}
{{--                        <option disabled selected>{{__('Select Action')}}</option>--}}
{{--                        @foreach($areas as $area)--}}
{{--                            <option value="{{$area->id}}">{{$area->name}}</option>--}}
{{--                        @endforeach--}}
{{--                    </select>--}}
{{--                    @include('admin.includes.alerts.error', ['input' => 'edit_area_id'])--}}
{{--                </div>--}}

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14" for="e_negotiable">{{__('Negotiable')}}</label>
                    <input type="checkbox" id="e_negotiable" name="edit_negotiable" class="check">
                    @include('admin.includes.alerts.error', ['input' => 'edit_negotiable'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14" for="e_special">{{__('Special')}}</label>
                    <input type="checkbox" id="e_special" name="edit_special" class="check">
                    @include('admin.includes.alerts.error', ['input' => 'edit_special'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14" for="e_purchased">{{__('Purchased')}}</label>
                    <input type="checkbox" id="e_purchased" name="edit_purchased" class="check">
                    @include('admin.includes.alerts.error', ['input' => 'edit_purchased'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Description')}}</label>
                    <textarea id="e_description" name="edit_description" rows="5" class="form-control"></textarea>
                    @include('admin.includes.alerts.error', ['input' => 'edit_description'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Ended at')}}</label>
                    <input type="date" id="e_ended_at" name="edit_ended_at" class="form-control" >
                    @include('admin.includes.alerts.error', ['input' => 'edit_ended_at'])
                </div>

                <div class="col-sm-12 mt-2" id="e_images"></div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14" for="example-name">{{__('Image')}}</label>
                    <input type="file" id="e_image" name="edit_images[]"/>
                    @include('admin.includes.alerts.error', ['input' => 'edit_images'])
                </div>
            </div><!-- row -->
        @endslot
    @endcomponent
    <!-- End edit advertisement -->

    <!-- Start notes advertisement -->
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
                <textarea name="note" rows="5" class="form-control" maxlength="10" required></textarea>
                @include('admin.includes.alerts.error', ['input' => 'note'])
            </div>
        @endslot
    @endcomponent
    <!-- End notes advertisement -->

    <!-- Start visible advertisement -->
    @component('admin.includes.modal')
        @slot('modalID')
            rejectModal
        @endslot
        @slot('modalFormId')
            reject_form_id
        @endslot
        @slot('modalTitle')
            {{__('Status')}}
        @endslot
        @slot('modalButton')
            {{__('Save')}}
        @endslot
        @slot('modalContent')

            <div class="col-sm-12 mt-2" id="reject_reason">
                <label class="text-muted font-14">{{__('Reject reason')}}</label>
                <textarea name="reason" rows="5" class="form-control"></textarea>
                @include('admin.includes.alerts.error', ['input' => 'reason'])
            </div>
        @endslot
    @endcomponent
    <!-- End visible advertisement -->

@endsection

@section('script')
    @include('admin.includes.alerts.message')
    <!-- datatable scripts -->
    @include('admin.includes.datatable.scripts')

    <script src="/admin_main/js/calendar/moment.min.js"></script>
    <script src="/admin_main/js/ajax-file.js"></script>

    {!! $dataTable->scripts() !!}

    <script>
        function openModalEdit(advertisement) {
            console.log(advertisement);
            $('#e_category_id').val(advertisement.category_id);
            $('#e_title').val(advertisement.title);
            $('#e_price').val(advertisement.price);
            $('#e_government_id').val(advertisement.government_id);
            $('#e_city_id').val(advertisement.city_id);
            $('#e_area_id').val(advertisement.area);
            $('#e_latitude').val(advertisement.latitude);
            $('#e_longitude').val(advertisement.longitude);
            $('#e_negotiable').prop('checked', advertisement.negotiable)
            $('#e_special').prop('checked', advertisement.special)
            $('#e_purchased').prop('checked', advertisement.purchased)
            $('#e_description').val(advertisement.description);
            $('#e_ended_at').val(moment(advertisement.ended_at).format('YYYY-MM-DD'));

            $('.action_form').attr('action', '{{route('admin.advertisements.update', '')}}' + '/' + advertisement.id);
            $('#editModal').modal('show');
        }

        function openModalDelete(advertisement_id) {
            $('.action_form').attr('action', '{{route('admin.advertisements.destroy', '')}}' + '/' + advertisement_id);
            $('#deleteModal').modal('show');
        }

        function openModalChangeStatus(advertisement_id) {
            $('.action_form').attr('action', '{{route('admin.advertisements.changeStatus', '')}}' + '/' + advertisement_id);
            $('#rejectModal').modal('show');
        }

        function openModalNotes(data) {
            $('.action_form').attr('action', '{{route('admin.advertisements.addNotes', '')}}' + '/' + data.id);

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

        function openModalViewDetails(advertisement) {
            console.log(advertisement);
            $('#tableViewDetails tbody').empty();

            $('#tableViewDetails tbody').append(
                `<tr class="bg-light">
                    <th>Id</th>
                    <td>${advertisement.id}</td>
                </tr>
                <tr class="bg-light">
                    <th>Title</th>
                    <td>${advertisement.title}</td>
                </tr>
                <tr class="bg-light">
                    <th>User name</th>
                    <td>${advertisement.user.name}</td>
                </tr>
                <tr class="bg-light">
                    <th>User phone</th>
                    <td>${advertisement.user.phone}</td>
                </tr>
                <tr class="bg-light">
                    <th>Category</th>
                    <td>${advertisement.category.name}</td>
                </tr>
                <tr class="bg-light">
                    <th>Price</th>
                    <td>${advertisement.price}</td>
                </tr>
                <tr class="bg-light">
                    <th>Special</th>
                    <td>${ (advertisement.special == 1) ? "true" : "false"}</td>
                </tr>
                <tr class="bg-light">
                    <th>Sold out</th>
                    <td>${ (advertisement.purchased == 1) ? "true" : "false"}</td>
                </tr>
                <tr class="bg-light">
                    <th>Negotiable</th>
                    <td>${ (advertisement.negotiable == 1) ? "true" : "false"}</td>
                </tr>
                <tr class="bg-light">
                    <th>View count</th>
                    <td>${advertisement.view_count}</td>
                </tr>
                <tr class="bg-light">
                    <th>Government</th>
                    <td>${advertisement.government.name}</td>
                </tr>
                <tr class="bg-light">
                    <th>City</th>
                    <td>${advertisement.city.name}</td>
                </tr>
                <tr class="bg-light" id="area">
                    <th>Area</th>
                    <td>${advertisement.area}</td>
                </tr>`
            );

            $.each(advertisement.all_values, function(index, value) {
                $('#tableViewDetails tbody').append(
                    `<tr class="bg-light">
                        <th>${value.parent.key}</th>
                        <td>${value.value}</td>
                    </tr>`
                );
            })

            $('#tableViewDetails tbody').append(
                `<tr class="bg-light">
                    <th>Description</th>
                    <td>${advertisement.description}</td>
                </tr>
                <tr class="bg-light">
                    <th>Created at</th>
                    <td>${moment(advertisement.created_at).format('YYYY-MM-DD')}</td>
                </tr>
                <tr class="bg-light">
                    <th>Ended at</th>
                    <td>${ (advertisement.special == 1) ?
                    moment(advertisement.ended_at).format('YYYY-MM-DD') : '-'}</td>
                </tr>`
            );

            $('#viewModal').modal('show');
        }

        function openModalViewImages(images) {
            $('#viewImages').empty();

            $.each(images, function(index, value) {
                console.log(value)
                $('#viewImages').append(
                    `
                    <div class="image-area mb-3" >
                        <img src="${value.image}" alt="Preview">
                        <a class="remove-image" href="{{route('admin.advertisements.deleteImage', '')}}/${value.id}"
                         style="display: inline;">&#215;</a>
                    </div>
                    `
                );
            })

            $('#viewImagesModal').modal('show');
        }

        function changeStatus($id)
        {
            $.get( '{{route('admin.advertisements.changeStatus', '')}}' + '/' + $id,
                function( data ) {
                    $('#changeStatus'+$id).empty();
                    $('#datatable').DataTable().ajax.reload(null, false);
                    if (data === 1) {
                        $('#changeStatus').append(
                            ` <button class='btn btn-danger mt-1' onclick="changeStatus(${$id})" >
                                <i class="fa fa-user"></i> Un published
                            </button>`
                        )
                    }else {
                        $('#changeStatus'+$id).append(
                            ` <button class='btn btn-success mt-1' onclick="changeStatus(${$id})" >
                                <i class="fa fa-user"></i> Publish
                            </button>`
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

        function changeSpecial($id)
        {
            $.get( '{{route('admin.advertisements.changeSpecial', '')}}' + '/' + $id,
                function( data ) {
                    $('#changeSpecial'+$id).empty();
                    $('#datatable').DataTable().ajax.reload(null, false);
                    if (data === 1) {
                        $('#changeSpecial').append(
                            ` <button class='btn btn-danger mt-1' onclick="changeSpecial(${$id})" >
                                <i class="fa fa-user"></i> Not vip
                            </button>`
                        )
                    }else {
                        $('#changeSpecial'+$id).append(
                            ` <button class='btn btn-success mt-1' onclick="changeSpecial(${$id})" >
                                <i class="fa fa-user"></i> Vip
                            </button>`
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
