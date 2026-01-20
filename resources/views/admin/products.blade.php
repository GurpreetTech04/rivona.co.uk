@extends('layouts.admin')
@section('content')

<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>All Products</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li>
                    <a href="{{ route('admin.index') }}">
                        <div class="text-tiny">Dashboard</div>
                    </a>
                </li>
                <li>
                    <i class="icon-chevron-right"></i>
                </li>
                <li>
                    <div class="text-tiny">All Products</div>
                </li>
            </ul>
        </div>

        <div class="wg-box">
            <div class="flex items-center justify-between gap10 flex-wrap">
                <div class="wg-filter flex-grow">
                    <form class="form-search">
                        <fieldset class="name">
                            <input type="text" placeholder="Search here..." class="" name="name"
                                tabindex="2" value="" aria-required="true" required="">
                        </fieldset>
                        <div class="button-submit">
                            <button class="" type="submit"><i class="icon-search"></i></button>
                        </div>
                    </form>
                </div>
                <a class="tf-button style-1 w208" href="{{ route('admin.products.add') }}"><i
                        class="icon-plus"></i>Add new</a>
            </div>
            <div class="table-responsive" style="overflow-x:auto;">
                @if(Session::has('status'))
                <p class="alert alert-success">{{ Session::get('status') }}</p>
                @endif
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Released date</th>
                            <th>Region Code</th>
                            <th>Language</th>
                            <th>Duration</th>
                            <th>Price</th>
                            <th>SalePrice</th>
                            <th>Format</th>
                            <th>Category</th>
                            <th>Brand</th>
                            <th>Featured</th>
                            <th>Stock</th>
                            <th>Quantity</th>
                            <th>Product Code</th>
                            <th>Barcode</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product )


                        <tr>
                            <td>{{ $product->id }}</td>
                            <td class="pname" style="white-space:normal;">
                                <div class="image" style="width:80px; height:80px; overflow:hidden; flex:0 0 80px;">
                                    <img src="{{ asset('uploads/products/thumbnails') }}/{{ $product->image }}" alt="{{ $product->name }}" style="width:100%; height:100%; object-fit:fill;">
                                </div>
                                <div class="name" style="margin-left:10px;">
                                    <a href="#" class="body-title-2">{{ $product->name }}</a>
                                    <div class="text-tiny mt-3">{{ $product->slug }}</div>
                                </div>
                            </td>
                            <td>{{ $product->released_date }}</td>
                            <td>{{ $product->region_code }}</td>
                            <td>{{ $product->language }}</td>
                            <td>{{ $product->duration }}</td>
                            <td>£ {{ $product->regular_price }}</td>
                            <td>£ {{ $product->sale_price }}</td>
                            <td>{{ $product->SKU }}</td>
                           <td>{{ $product->category ? $product->category->name : 'No Category' }}</td>
                            <td>{{ $product->brand->name}}</td>
                            <td>{{ $product->featured }}</td>
                            <td>{{ $product->stock_status }}</td>
                            <td>{{ $product->quantity }}</td>
                            <td>{{ $product->productcode }}</td>
                            <td>{{ $product->barcode }}</td>
                            <td style="min-width:120px;">
                                <div class="list-icon-function d-flex gap-2 align-items-center">


                                 <button href="#" type="submit" form="delete-form-{{ $product->id }}" class="item text-danger delete"  data-form-id="{{ $product->id }}">
                                        <i class="icon-trash-2"></i>
                                 </button>
                                    <form id="delete-form-{{ $product->id }}" action="{{ route('admin.product.delete',['id'=>$product->id]) }}" method="POST" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    <a href="{{ route('admin.product.edit',['id'=>$product->id]) }}">
                                        <div class="item edit">
                                            <i class="icon-edit-3"></i>
                                        </div>
                                    </a>


                                </div>
                            </td>

                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="divider"></div>
            <div class="flex items-center justify-between flex-wrap gap10 wgp-pagination">

                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

@endsection
@push('scripts')
    <script>
      $(function(){
        $('.delete').on('click',function(e){
            e.preventDefault();
            var form=$('#delete-form-'+$(this).data('form-id'));
            swal({
                title:"Are You Sure?",
                text:"You Want to delete this record?",
                type:"Warning",
                buttons:["No","YES"],
                confirmButtonColor:'#dc3545'
            }).then(function(result){
                if(result){
                form.submit();
                }
            });
        });
        });
    </script>
@endpush

