@extends('admin.admin_master')
@section('admin')

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Ubah Kendaraan</h4>

                        <form method="post" action="{{ route('vehicle.update') }}">
                            @csrf
                            <input type="hidden" name="id" value="{{ $vehicle->id }}">

                            @include('backend.vehicle.vehicle_form', ['vehicle' => $vehicle, 'submitLabel' => 'Perbarui'])
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
