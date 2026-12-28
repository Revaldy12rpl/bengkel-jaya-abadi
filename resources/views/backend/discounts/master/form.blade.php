@extends('admin.admin_master')
@section('admin')
<div class="page-content"><div class="container-fluid">
    <h4 class="mb-3">{{ $masterDiscount->exists ? 'Edit Master Diskon' : 'Tambah Master Diskon' }}</h4>
    @include('backend.discounts.partials.feedback')
    <div class="card"><div class="card-body">
        <form method="post" action="{{ $masterDiscount->exists ? route('master-discounts.update', $masterDiscount) : route('master-discounts.store') }}">
            @csrf
            @if($masterDiscount->exists) @method('PUT') @endif
            <div class="form-group mb-3">
                <label for="nama_diskon">Nama Diskon</label>
                <input id="nama_diskon" name="nama_diskon" class="form-control @error('nama_diskon') is-invalid @enderror" value="{{ old('nama_diskon', $masterDiscount->nama_diskon) }}" required maxlength="255">
                @error('nama_diskon')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group mb-3">
                <label for="status">Status</label>
                <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
                    <option value="aktif" @selected(old('status', $masterDiscount->status ?? 'aktif') === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(old('status', $masterDiscount->status) === 'nonaktif')>Nonaktif</option>
                </select>
                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a class="btn btn-light" href="{{ route('master-discounts.index') }}">Batal</a>
        </form>
    </div></div>
</div></div>
@endsection