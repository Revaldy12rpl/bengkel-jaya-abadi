@extends('admin.admin_master')
@section('admin')

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Tambah Jasa</h4>

                        <form method="post" action="{{ route('service.store') }}">
                            @csrf

                            @include('backend.service.service_form', ['service' => null, 'submitLabel' => 'Simpan'])
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
