@extends('admin.admin_master')
@section('admin')
<div class="page-content"><div class="container-fluid">
    <h4 class="mb-3">{{ $manageDiscount->exists ? 'Edit Diskon' : 'Tambah Diskon' }}</h4>
    @include('backend.discounts.partials.feedback')
    <div class="card"><div class="card-body">
        <form method="post" action="{{ $manageDiscount->exists ? route('manage-discounts.update', $manageDiscount) : route('manage-discounts.store') }}">
            @csrf
            @if($manageDiscount->exists) @method('PUT') @endif
            <div class="form-row">
                <div class="form-group col-md-6 mb-3">
                    <label for="master_discount_id">Master Diskon</label>
                    <select id="master_discount_id" name="master_discount_id" class="form-control @error('master_discount_id') is-invalid @enderror" required>
                        <option value="">Pilih master diskon</option>
                        @foreach($masterDiscounts as $masterDiscount)
                            <option value="{{ $masterDiscount->id }}" @selected((string) old('master_discount_id', $manageDiscount->master_discount_id) === (string) $masterDiscount->id)>{{ $masterDiscount->nama_diskon }}</option>
                        @endforeach
                    </select>
                    @error('master_discount_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group col-md-6 mb-3">
                    <label for="nama">Nama</label>
                    <input id="nama" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $manageDiscount->nama) }}" required maxlength="255">
                    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group col-md-6 mb-3">
                    <label for="product_id">Produk (opsional)</label>
                    <select id="product_id" name="product_id" class="form-control @error('product_id') is-invalid @enderror">
                        <option value="">Semua produk</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" @selected((string) old('product_id', $manageDiscount->product_id) === (string) $product->id)>{{ $product->name ?? 'Produk #'.$product->id }}</option>
                        @endforeach
                    </select>
                    @error('product_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group col-md-6 mb-3">
                    <label for="category_id">Kategori (opsional)</label>
                    <select id="category_id" name="category_id" class="form-control @error('category_id') is-invalid @enderror">
                        <option value="">Semua kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id', $manageDiscount->category_id) === (string) $category->id)>{{ $category->name ?? 'Kategori #'.$category->id }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group col-md-6 mb-3">
                    <label for="merek">Merek (opsional)</label>
                    <input id="merek" name="merek" class="form-control @error('merek') is-invalid @enderror" value="{{ old('merek', $manageDiscount->merek) }}" maxlength="255">
                    @error('merek')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group col-md-6 mb-3">
                    <label for="lokasi">Lokasi</label>
                    <select id="lokasi" name="lokasi" class="form-control @error('lokasi') is-invalid @enderror" required>
                        <option value="">Pilih lokasi</option>
                        @foreach($locations as $location)
                            <option value="{{ $location }}" @selected(old('lokasi', $manageDiscount->lokasi) === $location)>{{ $location }}</option>
                        @endforeach
                    </select>
                    @error('lokasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group col-md-6 mb-3">
                    <label for="prioritas">Prioritas</label>
                    <input id="prioritas" name="prioritas" type="number" min="0" class="form-control @error('prioritas') is-invalid @enderror" value="{{ old('prioritas', $manageDiscount->prioritas ?? 0) }}" required>
                    @error('prioritas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group col-md-6 mb-3">
                    <label for="jenis_diskon">Jenis Diskon</label>
                    <select id="jenis_diskon" name="jenis_diskon" class="form-control @error('jenis_diskon') is-invalid @enderror" required>
                        <option value="">Pilih jenis</option>
                        <option value="persentase" @selected(old('jenis_diskon', $manageDiscount->jenis_diskon) === 'persentase')>Persentase</option>
                        <option value="nominal" @selected(old('jenis_diskon', $manageDiscount->jenis_diskon) === 'nominal')>Nominal</option>
                    </select>
                    @error('jenis_diskon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group col-md-6 mb-3">
                    <label for="jumlah_diskon">Jumlah Diskon</label>
                    <input id="jumlah_diskon" name="jumlah_diskon" type="number" min="0.01" step="0.01" class="form-control @error('jumlah_diskon') is-invalid @enderror" value="{{ old('jumlah_diskon', $manageDiscount->jumlah_diskon) }}" required>
                    @error('jumlah_diskon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group col-md-6 mb-3">
                    <label for="mulai_pada">Mulai Pada (opsional)</label>
                    <input id="mulai_pada" name="mulai_pada" type="date" class="form-control @error('mulai_pada') is-invalid @enderror" value="{{ old('mulai_pada', $manageDiscount->mulai_pada?->format('Y-m-d')) }}">
                    @error('mulai_pada')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group col-md-6 mb-3">
                    <label for="berakhir">Berakhir (opsional)</label>
                    <input id="berakhir" name="berakhir" type="date" class="form-control @error('berakhir') is-invalid @enderror" value="{{ old('berakhir', $manageDiscount->berakhir?->format('Y-m-d')) }}">
                    @error('berakhir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group col-md-6 mb-3">
                    <label for="kelompok_harga_jual">Kelompok Harga Jual</label>
                    <select id="kelompok_harga_jual" name="kelompok_harga_jual" class="form-control @error('kelompok_harga_jual') is-invalid @enderror" required>
                        @foreach($priceGroups as $group)
                            <option value="{{ $group }}" @selected(old('kelompok_harga_jual', $manageDiscount->kelompok_harga_jual ?? 'All') === $group)>{{ $group }}</option>
                        @endforeach
                    </select>
                    @error('kelompok_harga_jual')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group col-md-6 mb-3">
                    <label for="apply_in_customer_groups">Kelompok Pelanggan</label>
                    <select id="apply_in_customer_groups" name="apply_in_customer_groups" class="form-control @error('apply_in_customer_groups') is-invalid @enderror" required>
                        @foreach($customerGroups as $group)
                            <option value="{{ $group }}" @selected(old('apply_in_customer_groups', $manageDiscount->apply_in_customer_groups ?? 'All') === $group)>{{ $group }}</option>
                        @endforeach
                    </select>
                    @error('apply_in_customer_groups')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group col-md-6 mb-3">
                    <label for="is_active">Status</label>
                    <select id="is_active" name="is_active" class="form-control @error('is_active') is-invalid @enderror" required>
                        <option value="1" @selected((string) old('is_active', $manageDiscount->is_active ?? '1') === '1')>Aktif</option>
                        <option value="0" @selected((string) old('is_active', $manageDiscount->is_active) === '0')>Nonaktif</option>
                    </select>
                    @error('is_active')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a class="btn btn-light" href="{{ route('manage-discounts.index') }}">Batal</a>
        </form>
    </div></div>
</div></div>
@endsection