@extends('admin.admin_master')
@section('admin')
<div class="page-content"><div class="container-fluid">
    <div class="row"><div class="col-12"><div class="card"><div class="card-body">
        <h4 class="card-title">Edit Master Diskon</h4>
        @if($errors->any())
            <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <form method="post" action="{{ route('master-discounts.update', $masterDiscount) }}">
            @csrf @method('PUT')
            <div class="row mb-3"><label for="nama_diskon" class="col-sm-2 col-form-label">Nama Diskon</label><div class="form-group col-sm-10">
                <input id="nama_diskon" name="nama_diskon" class="form-control @error('nama_diskon') is-invalid @enderror" value="{{ old('nama_diskon', $masterDiscount->nama_diskon) }}" maxlength="255" required>
                @error('nama_diskon')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div></div>
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Status</label>
                <div class="form-group col-sm-10">
                    <div class="form-check form-check-inline">
                        <input id="status-aktif" name="status" type="radio" class="form-check-input @error('status') is-invalid @enderror" value="aktif" @checked(old('status', $masterDiscount->status) === 'aktif') required>
                        <label for="status-aktif" class="form-check-label">Active</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input id="status-nonaktif" name="status" type="radio" class="form-check-input @error('status') is-invalid @enderror" value="nonaktif" @checked(old('status', $masterDiscount->status) === 'nonaktif') required>
                        <label for="status-nonaktif" class="form-check-label">Inactive</label>
                    </div>
                    @error('status')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
            </div>
            <button type="submit" class="btn btn-info waves-effect waves-light">Simpan Perubahan</button>
            <a href="{{ route('master-discounts.index') }}" class="btn btn-light">Batal</a>
        </form>
    </div></div></div></div>
</div></div>
@endsection
