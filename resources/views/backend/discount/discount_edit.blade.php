@extends('admin.admin_master')
@section('admin')
<div class="page-content"><div class="container-fluid">
    <div class="row"><div class="col-12"><div class="card"><div class="card-body">
        <h4 class="card-title">Edit Diskon</h4>
        @if($errors->any())
            <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <form method="post" action="{{ route('manage-discounts.update', $manageDiscount) }}" id="discountForm">
            @csrf @method('PUT')
            <div class="row mb-3"><label for="master_discount_id" class="col-sm-2 col-form-label">Master Diskon</label><div class="form-group col-sm-10">
                <select id="master_discount_id" name="master_discount_id" class="form-control @error('master_discount_id') is-invalid @enderror" required>
                    <option value="">Pilih Master Diskon</option>
                    @foreach($masterDiscounts as $master)
                        <option value="{{ $master->id }}" @selected((string) old('master_discount_id', $manageDiscount->master_discount_id) === (string) $master->id)>{{ $master->nama_diskon }}</option>
                    @endforeach
                </select>
                @error('master_discount_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div></div>
            <div class="row mb-3"><label for="product_id" class="col-sm-2 col-form-label">Produk</label><div class="form-group col-sm-10">
                <select id="product_id" name="product_id" class="form-control @error('product_id') is-invalid @enderror" required>
                    <option value="">Pilih Produk</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" @selected((string) old('product_id', $manageDiscount->product_id) === (string) $product->id)>{{ $product->name ?? 'Produk #'.$product->id }}</option>
                    @endforeach
                </select>
                @error('product_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div></div>
            <div class="row mb-3"><label for="nama" class="col-sm-2 col-form-label">Nama Diskon</label><div class="form-group col-sm-10">
                <input id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $manageDiscount->nama) }}" maxlength="255" required>
                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div></div>
            <div class="row mb-3"><label for="jenis_diskon" class="col-sm-2 col-form-label">Jenis Diskon</label><div class="form-group col-sm-10">
                <select id="jenis_diskon" name="jenis_diskon" class="form-control @error('jenis_diskon') is-invalid @enderror" required>
                    <option value="">Pilih Jenis Diskon</option>
                    <option value="persentase" @selected(old('jenis_diskon', $manageDiscount->jenis_diskon) === 'persentase')>Persentase</option>
                    <option value="nominal" @selected(old('jenis_diskon', $manageDiscount->jenis_diskon) === 'nominal')>Nominal</option>
                </select>
                @error('jenis_diskon')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div></div>
            <div class="row mb-3"><label for="jumlah_diskon" class="col-sm-2 col-form-label">Jumlah Diskon</label><div class="form-group col-sm-10">
                <input id="jumlah_diskon" name="jumlah_diskon" type="number" min="1" step="1" class="form-control @error('jumlah_diskon') is-invalid @enderror" value="{{ old('jumlah_diskon', $manageDiscount->jumlah_diskon) }}" required>
                @error('jumlah_diskon')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div></div>
            <div class="row mb-3"><label for="tanggal" class="col-sm-2 col-form-label">Tanggal</label><div class="form-group col-sm-10">
                <input id="tanggal" name="tanggal" type="date" class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', $manageDiscount->tanggal?->format('Y-m-d')) }}" required>
                @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div></div>
            <div class="row mb-3"><label for="status" class="col-sm-2 col-form-label">Status</label><div class="form-group col-sm-10">
                <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
                    <option value="aktif" @selected(old('status', $manageDiscount->status) === 'aktif')>Active</option>
                    <option value="nonaktif" @selected(old('status', $manageDiscount->status) === 'nonaktif')>Inactive</option>
                </select>
                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div></div>
            <button type="submit" class="btn btn-info waves-effect waves-light">Simpan Perubahan</button>
            <a href="{{ route('manage-discounts.index') }}" class="btn btn-light">Batal</a>
        </form>
    </div></div></div></div>
</div></div>
@endsection
