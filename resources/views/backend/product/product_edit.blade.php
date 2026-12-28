@extends('admin.admin_master')
@section('admin')
<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Edit Product</h4>
                        <br>

                        <form method="POST" action="{{ route('product.update') }}">
                            @csrf
                            <input type="hidden" name="id" value="{{ $product->id }}">
                            @include('backend.product.product_form', ['buttonText' => 'Update Product'])
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
