@extends('admin.admin_master')
@section('admin')
<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Add Product</h4>
                        <br>

                        <form method="POST" action="{{ route('product.store') }}">
                            @csrf
                            @include('backend.product.product_form', ['buttonText' => 'Add Product'])
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
