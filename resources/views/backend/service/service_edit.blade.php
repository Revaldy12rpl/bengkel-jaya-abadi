@extends('admin.admin_master')
@section('admin')

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Ubah Jasa</h4>

                        <form method="post" action="{{ route('service.update') }}">
                            @csrf
                            <input type="hidden" name="id" value="{{ $service->id }}">

                            @include('backend.service.service_form', ['service' => $service, 'submitLabel' => 'Perbarui'])
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
