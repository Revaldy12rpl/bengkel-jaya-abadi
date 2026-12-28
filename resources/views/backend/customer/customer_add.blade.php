@extends('admin.admin_master')
@section('admin')

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Add Customer</h4>

                        <form method="post" action="{{ route('customer.store') }}" enctype="multipart/form-data">
                            @csrf

                            @include('backend.customer.customer_form', ['customer' => null, 'submitLabel' => 'Add Customer'])
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection