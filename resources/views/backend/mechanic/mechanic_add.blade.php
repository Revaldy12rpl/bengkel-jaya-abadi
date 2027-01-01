@extends('admin.admin_master')
@section('admin')

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Tambah Mekanik</h4>

                        <form method="post" action="{{ route('mechanic.store') }}">
                            @csrf

                            @include('backend.mechanic.mechanic_form', ['mechanic' => null, 'submitLabel' => 'Simpan'])
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
