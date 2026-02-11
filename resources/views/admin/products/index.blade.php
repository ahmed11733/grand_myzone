@extends('layouts.admin', ['title' => __('Products')])
@section('css')
    <!-- datatable style -->
    @include('admin.includes.datatable.style')
@endsection
@section('content')
    <div class="row">
        <div style="padding:15px">
            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#createModal">
                <i class="fa fa-plus"></i>
                {{__('Add')}}
            </button>
        </div>
        <div class="col-12">
            <div class="card-box">
                <h4 class="mt-0 header-title">{{__('View all')}}</h4>

                <table id="datatable" class="table table-bordered dt-responsive nowrap">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>{{(__('Image'))}}</th>
                        <th>{{(__('Category'))}}</th>
                        <th>{{(__('Name arabic'))}}</th>
                        <th>{{(__('Name english'))}}</th>
                        <th>{{(__('Price'))}}</th>
                        <th>{{(__('Price before'))}}</th>
                        <th>{{(__('Stock quantity'))}}</th>
                        <th>{{(__('On sale'))}}</th>
                        <th>{{(__('Stock status'))}}</th>
                        <th>{{(__('Brand'))}}</th>
                        <th>{{(__('Weight'))}}</th>
                        <th>{{(__('Type'))}}</th>
                        <th>{{(__('Validity period'))}}</th>
                        <th>{{(__('Is new'))}}</th>
                        <th>{{(__('Rating count'))}}</th>
                        <th>{{(__('Average rating'))}}</th>
                        <th>{{(__('Description arabic'))}}</th>
                        <th>{{(__('Description english'))}}</th>
                        <th>{{(__('Actions'))}}</th>
                    </tr>
                    </thead>


                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div> <!-- end row -->

    <!-- Start create product -->
    @component('admin.includes.modal')
        @slot('modalID')
            createModal
        @endslot
        @slot('modalTitle')
            {{__('Add')}}
        @endslot
        @slot('modalRoute')
            {{route('admin.products.store')}}
        @endslot
        @slot('modalContent')
            <div class="row">
                <div class="col-sm-12">
                    <label class="text-muted font-14" for="name_en">{{__('Categories')}}</label>
                    <select class="form-control" name="category_id">
                        <option disabled selected>{{__('Select Action')}}</option>
                        @foreach($categories as $category)
                            <option value="{{$category->id}}">{{$category->name}}</option>
                        @endforeach
                    </select>
                    @include('admin.includes.alerts.error', ['input' => 'category_id'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Name arabic')}} <span style="color:red">*</span></label>
                    <input type="text" name="name_ar" class="form-control" value="{{old('name_ar')}}" placeholder="{{__('Name arabic')}}" required>
                    @include('admin.includes.alerts.error', ['input' => 'name_ar'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Name english')}} <span style="color:red">*</span></label>
                    <input type="text" name="name_en" class="form-control" value="{{old('name_en')}}" placeholder="{{__('Name english')}}" required>
                    @include('admin.includes.alerts.error', ['input' => 'name_en'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('SKU')}} </label>
                    <input type="text" name="sku" class="form-control" value="{{old('sku')}}" placeholder="{{__('SKU')}}" required>
                    @include('admin.includes.alerts.error', ['input' => 'sku'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Price')}} <span style="color:red">*</span></label>
                    <input type="number" step="0.01" name="min_price" value="{{old('min_price')}}" class="form-control" placeholder="{{__('Price')}}" required>
                    @include('admin.includes.alerts.error', ['input' => 'min_price'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Price before')}}</label>
                    <input type="number" step="0.01" name="max_price" value="{{old('max_price')}}" class="form-control" placeholder="{{__('Price before')}}">
                    @include('admin.includes.alerts.error', ['input' => 'max_price'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Stock quantity')}} <span style="color:red">*</span></label>
                    <input type="number" step="0.01" name="stock_quantity" value="{{old('stock_quantity')}}" class="form-control" placeholder="{{__('Stock quantity')}}" required>
                    @include('admin.includes.alerts.error', ['input' => 'stock_quantity'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('On sale')}}</label>
                    <input type="checkbox" class="check" name="onsale">
                    @include('admin.includes.alerts.error', ['input' => 'on_sale'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14" for="stock_status">{{__('Stock status')}} <span style="color:red">*</span></label>
                    <select class="form-control" name="stock_status">
                        <option disabled selected>{{__('Select Action')}}</option>
                        <option value="in_stock">{{__('In stock')}}</option>
                        <option value="out_stock">{{__('Out stock')}}</option>
                    </select>
                    @include('admin.includes.alerts.error', ['input' => 'stock_status'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Brand ar')}}</label>
                    <input type="text" name="brand_ar" class="form-control" value="{{old('brand_ar')}}" placeholder="{{__('Brand')}}">
                    @include('admin.includes.alerts.error', ['input' => 'brand_ar'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Brand en')}}</label>
                    <input type="text" name="brand_en" class="form-control" value="{{old('brand_en')}}" placeholder="{{__('Brand')}}">
                    @include('admin.includes.alerts.error', ['input' => 'brand_en'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Weight ar')}}</label>
                    <input type="text" name="weight_ar" class="form-control" value="{{old('weight_ar')}}" placeholder="{{__('Weight')}}">
                    @include('admin.includes.alerts.error', ['input' => 'weight_ar'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Weight en')}}</label>
                    <input type="text" name="weight_en" class="form-control" value="{{old('weight_en')}}" placeholder="{{__('Weight')}}">
                    @include('admin.includes.alerts.error', ['input' => 'weight_en'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Type')}}</label>
                    <input type="text" name="type" class="form-control" value="{{old('type')}}" placeholder="{{__('Type')}}">
                    @include('admin.includes.alerts.error', ['input' => 'type'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Validity period')}}</label>
                    <input type="date" name="validity_period" class="form-control" value="{{old('validity_period')}}" placeholder="{{__('Validity period')}}">
                    @include('admin.includes.alerts.error', ['input' => 'validity_period'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Is new')}}</label>
                    <input type="checkbox" class="check" name="is_new">
                    @include('admin.includes.alerts.error', ['input' => 'is_new'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Description arabic')}}</label>
                    <textarea name="description_ar" rows="5" class="form-control"></textarea>
                    @include('admin.includes.alerts.error', ['input' => 'description_ar'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Description english')}}</label>
                    <textarea name="description_en" rows="5" class="form-control"></textarea>
                    @include('admin.includes.alerts.error', ['input' => 'description_en'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Image')}} <span style="color:red">*</span></label>
                    <input type="file" name="images[]" multiple/>
                    @include('admin.includes.alerts.error', ['input' => 'images'])
                </div>
            </div><!-- row -->
        @endslot
    @endcomponent
    <!-- End create product -->

    <!-- Start edit product -->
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
                    <label class="text-muted font-14">{{__('Categories')}}</label>
                    <select class="form-control" id="e_category_id" name="edit_category_id">
                        <option disabled selected>{{__('Select Action')}}</option>
                        @foreach($categories as $category)
                            <option value="{{$category->id}}">{{$category->name}}</option>
                        @endforeach
                    </select>
                    @include('admin.includes.alerts.error', ['input' => 'e_category_id'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Name arabic')}}</label>
                    <input type="text" id="e_name_ar" name="edit_name_ar" class="form-control" placeholder="{{__('Name arabic')}}" required>
                    @include('admin.includes.alerts.error', ['input' => 'edit_name_ar'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Name english')}}</label>
                    <input type="text" id="e_name_en" name="edit_name_en" class="form-control" placeholder="{{__('Name english')}}" required>
                    @include('admin.includes.alerts.error', ['input' => 'edit_name_en'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Price')}}</label>
                    <input type="number" step="0.01" id="e_min_price" name="edit_min_price" class="form-control" placeholder="{{__('Price')}}" required>
                    @include('admin.includes.alerts.error', ['input' => 'edit_min_price'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Price before')}}</label>
                    <input type="number" step="0.01" id="e_max_price" name="edit_max_price" class="form-control" placeholder="{{__('Price before')}}" required>
                    @include('admin.includes.alerts.error', ['input' => 'edit_max_price'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Stock quantity')}}</label>
                    <input type="number" step="0.01" id="e_stock_quantity" name="edit_stock_quantity" class="form-control" placeholder="{{__('Stock quantity')}}" required>
                    @include('admin.includes.alerts.error', ['input' => 'edit_stock_quantity'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('On sale')}}</label>
                    <input type="checkbox" class="check" id="e_onsale" name="edit_onsale" >
                    @include('admin.includes.alerts.error', ['input' => 'edit_onsale'])
                </div>

                <label class="text-muted font-14" for="stock_status">{{__('Stock status')}}</label>
                <select class="form-control" id="e_stock_status" name="edit_stock_status">
                    <option disabled selected>{{__('Select Action')}}</option>
                    <option>{{__('In stock')}}</option>
                    <option>{{__('Out stock')}}</option>
                </select>
                @include('admin.includes.alerts.error', ['input' => 'edit_stock_status'])

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Brand')}}</label>
                    <input type="text" id="e_brand" name="edit_brand" class="form-control" placeholder="{{__('Brand')}}">
                    @include('admin.includes.alerts.error', ['input' => 'edit_brand'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Weight')}}</label>
                    <input type="text" id="e_weight" name="edit_weight" class="form-control" placeholder="{{__('Weight')}}">
                    @include('admin.includes.alerts.error', ['input' => 'edit_weight'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Type')}}</label>
                    <input type="text" id="e_type" name="edit_type" class="form-control" placeholder="{{__('Type')}}">
                    @include('admin.includes.alerts.error', ['input' => 'edit_type'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Validity period')}}</label>
                    <input type="text" id="e_validity_period" name="edit_validity_period" class="form-control" placeholder="{{__('Validity period')}}">
                    @include('admin.includes.alerts.error', ['input' => 'edit_validity_period'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Is new')}}</label>
                    <input type="checkbox" id="e_is_new" name="edit_is_new" class="check"> {{__('Is new')}}
                    @include('admin.includes.alerts.error', ['input' => 'edit_is_new'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Description arabic')}}</label>
                    <textarea id="e_description_ar" name="edit_description_ar" rows="5" class="form-control"></textarea>
                    @include('admin.includes.alerts.error', ['input' => 'edit_description_ar'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Description english')}}</label>
                    <textarea id="e_description_en" name="edit_description_en" rows="5" class="form-control"></textarea>
                    @include('admin.includes.alerts.error', ['input' => 'edit_description_en'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14" for="example-name">{{__('Image')}}</label>
                    <input type="file" id="e_image" name="edit_image"/>
                    @include('admin.includes.alerts.error', ['input' => 'edit_image'])
                </div>
            </div><!-- row -->
        @endslot
    @endcomponent
    <!-- End edit product -->

    <!-- Start delete product -->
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
    <!-- End delete product -->

    <!-- Start product attributes-->
    @component('admin.includes.modal')
        @slot('modalID')
            createModalAttribute
        @endslot
        @slot('modalTitle')
            {{__('Add')}}
        @endslot
        @slot('modalRoute')
            {{route('admin.product_attributes.store')}}
        @endslot
        @slot('modalContent')
            <div class="row">

                <input type="hidden" id="product_id" name="product_id">

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Name arabic')}} <span style="color:red">*</span></label>
                    <input type="text" name="name_ar" class="form-control" value="{{old('name_ar')}}" placeholder="{{__('Name arabic')}}" required>
                    @include('admin.includes.alerts.error', ['input' => 'name_ar'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Name english')}} <span style="color:red">*</span></label>
                    <input type="text" name="name_en" class="form-control" value="{{old('name_en')}}" placeholder="{{__('Name english')}}" required>
                    @include('admin.includes.alerts.error', ['input' => 'name_en'])
                </div>

                <div class="col-sm-12 mt-2">
                    <label class="text-muted font-14">{{__('Color')}} <span style="color:red">*</span></label>
                    <input type="color" name="value" class="form-control" value="{{old('color')}}" placeholder="{{__('Name english')}}" required>
                    @include('admin.includes.alerts.error', ['input' => 'value'])
                </div>

                <div class="col-sm-4 mt-2">
                    <label class="text-muted font-14">{{__('Title ar')}} <span style="color:red">*</span></label>
                    <input type="text" name="title_ar[]" class="form-control" placeholder="{{__('Title')}}" required>
                    @include('admin.includes.alerts.error', ['input' => 'title_ar.*'])
                </div>

                <div class="col-sm-4 mt-2">
                    <label class="text-muted font-14">{{__('Title en')}} <span style="color:red">*</span></label>
                    <input type="text" name="title_en[]" class="form-control" placeholder="{{__('Title')}}" required>
                    @include('admin.includes.alerts.error', ['input' => 'title_en.*'])
                </div>

                <div class="col-sm-2 mt-2">
                    <label class="text-muted font-14">{{__('Price')}} <span style="color:red">*</span></label>
                    <input type="number" step="0.01" name="price[]" class="form-control" placeholder="{{__('Price')}}" required>
                    @include('admin.includes.alerts.error', ['input' => 'price.*'])
                </div>

                <div class="col-sm-2 mt-4">
                    <button class="add_titlePrice btn btn-primary btn-sm"><i class="fa fa-plus"></i></button>
                </div>
            </div><!-- row -->

            <div class="results"></div>
        @endslot
    @endcomponent
    <!-- End product attributes -->

@endsection

@section('script')
    @include('admin.includes.alerts.message')
    <!-- datatable scripts -->
    @include('admin.includes.datatable.scripts')

    <script>
        $(document).ready(function() {
            $("#datatable").DataTable({
                "responsive": true, "lengthChange": false, "autoWidth": true,
                "processing": true,
                "serverSide": true,
                "ajax": {
                    url: "/api/datatable/products",
                    "dataSrc": "data.data",
                },
                "columns": [
                    { data: 'id' },
                    { data: "image", render: function (data, type, row)
                        { return '<img src="'+row.image+'" style="width: 70px">' }
                    },
                    { data: 'category_name' },
                    { data: 'name_ar' },
                    { data: 'name_en' },
                    { data: 'min_price' },
                    { data: 'max_price' },
                    { data: 'stock_quantity' },
                    { data: 'onsale' },
                    { data: 'stock_status' },
                    { data: 'brand' },
                    { data: 'weight' },
                    { data: 'type' },
                    { data: 'validity_period' },
                    { data: 'is_new' },
                    { data: 'rating_count' },
                    { data: 'average_rating' },
                    { data: 'description_ar' },
                    { data: 'description_en' },
                    { data: "operations", render: function (data, type, row) {
                            $('#product_id').val(row.id);
                            return "<button title='{{__('Add attributes')}}' class='btn btn-dark btn-sm btn-condensed' data-toggle='modal' data-target='#createModalAttribute' >" +
                                '<i class="fa fa-plus"></i>' +
                                '</button> ' +
                                "<button title='{{__('Edit')}}' class='btn btn-warning btn-sm btn-condensed' onclick='openModalEdit("+JSON.stringify(row)+")' >" +
                                '<i class="fa fa-edit"></i>' +
                                '</button> ' +
                                '<button title="{{__('Delete')}}" class="btn btn-danger btn-sm btn-condensed" onclick=openModalDelete('+JSON.stringify(row.id)+') >' +
                                '<i class="fa fa-trash"></i>' +
                                '</button>'
                        }
                    },
                ],
            });

            $('.add_titlePrice').click(function (e) {
                console.log('asd')
                e.preventDefault();
                addFields('results', '', '', 'title_ar', 'title_en', 'price')
            });

            $('.e_add_titlePrice').click(function (e) {
                e.preventDefault();
                addFields('e_results', '', '', 'edit_title', 'edit_price')
            });

            $(document).on("click",".remove_field",function(){
                $(this).closest('.all_divs').remove();
            });

        });

        function openModalEdit(product) {
            $('#e_category_id').val(product.category_id);
            $('#e_name_en').val(product.name_en);
            $('#e_name_ar').val(product.name_ar);
            $('#e_min_price').val(product.min_price);
            $('#e_max_price').val(product.max_price);
            $('#e_stock_quantity').val(product.stock_quantity);
            $('#e_on_sale').val(product.on_sale);
            $('#e_stock_status').val(product.stock_status);
            $('#e_brand').val(product.brand);
            $('#e_weight').val(product.weight);
            $('#e_type').val(product.type);
            $('#e_validity_period').val(product.validity_period);
            $('#e_is_new').val(product.is_new);
            $('#e_description_en').val(product.description_en);
            $('#e_description_ar').val(product.description_ar);
            $("#e_image").addClass('dropify');
            $("#e_image").attr("data-height", 300);
            $("#e_image").attr("data-default-file", product.image);
            $('.dropify').dropify();

            $('.action_form').attr('action', '{{route('admin.products.update', '')}}' + '/' + product.id);
            $('#editModal').modal('show');
        }

        function addFields(className, title, price, nameTitleAr, nameTitleEn, namePrice)
        {
            $('.'+className).append('<div class="row all_divs"><div class="col-sm-4 mt-2">' +
                '<label class="text-muted font-14">{{__('Title ar')}} <span style="color:red">*</span></label>' +
                '<input type="text" name="'+nameTitleAr+'[]" class="form-control" value="'+title+'" placeholder="{{__('Title ar')}}" required>' +
                '</div>' +
                '<div class="col-sm-4 mt-2">' +
                '<label class="text-muted font-14">{{__('Title en')}} <span style="color:red">*</span></label>' +
                '<input type="text" name="'+nameTitleEn+'[]" class="form-control" value="'+title+'" placeholder="{{__('Title en')}}" required>' +
                '</div>' +
                '<div class="col-sm-2 mt-2">' +
                '<label class="text-muted font-14">{{__('Price')}} <span style="color:red">*</span></label>' +
                '<input type="number" step="0.01" name="'+namePrice+'[]" class="form-control" value="'+price+'" placeholder="{{__('Price')}}" required>' +
                '</div>'+
                '<div class="col-sm-2 mt-4">' +
                '<button class="remove_field btn btn-danger btn-sm"><i class="fa fa-times"></i></button>' +
                '</div>'+
                '</div>');
        }

        $('#editModal').on('hide.bs.modal', function() {
            $('.action_form').attr('action', '{{route('admin.products.store')}}');
        })

        function openModalDelete(product_id) {
            $('.action_form').attr('action', '{{route('admin.products.destroy', '')}}' + '/' + product_id);
            $('#deleteModal').modal('show');
        }

        $('#deleteModal').on('hide.bs.modal', function() {
            $('.action_form').attr('action', '{{route('admin.products.store')}}');
        })
    </script>
@endsection
