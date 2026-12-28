@extends('admin.admin_master')
@section('admin')

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Edit Customer</h4>

                        <form method="post" action="{{ route('customer.update') }}" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="id" value="{{ $customer->id }}">

                            @include('backend.customer.customer_form', ['customer' => $customer, 'submitLabel' => 'Update Customer'])
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection