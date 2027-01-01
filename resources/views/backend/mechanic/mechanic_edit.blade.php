@extends('admin.admin_master')
@section('admin')

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Ubah Mekanik</h4>

                        <form method="post" action="{{ route('mechanic.update') }}">
                            @csrf
                            <input type="hidden" name="id" value="{{ $mechanic->id }}">

                            @include('backend.mechanic.mechanic_form', ['mechanic' => $mechanic, 'submitLabel' => 'Perbarui'])
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
