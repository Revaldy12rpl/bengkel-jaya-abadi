@extends('admin.admin_master')
@section('admin')
<div class="page-content"><div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Detail Diskon</h4>
        <div>
            <a class="btn btn-warning" href="{{ route('manage-discounts.edit', $manageDiscount) }}">Edit</a>
            <a class="btn btn-light" href="{{ route('manage-discounts.index') }}">Kembali</a>
        </div>
    </div>
    <div class="card"><div class="card-body table-responsive">
        <table class="table table-bordered mb-0">
            <tbody>
                <tr><th>Nama</th><td>{{ $manageDiscount->nama }}</td></tr>
                <tr><th>Master Diskon</th><td>{{ $manageDiscount->masterDiscount->nama_diskon }}</td></tr>
                <tr><th>Produk</th><td>{{ $manageDiscount->product->name ?? '-' }}</td></tr>
                <tr><th>Kategori</th><td>{{ $manageDiscount->category->name ?? '-' }}</td></tr>
                <tr><th>Merek</th><td>{{ $manageDiscount->merek ?: '-' }}</td></tr>
                <tr><th>Lokasi</th><td>{{ $manageDiscount->lokasi }}</td></tr>
                <tr><th>Prioritas</th><td>{{ $manageDiscount->prioritas }}</td></tr>
                <tr><th>Jenis Diskon</th><td>{{ ucfirst($manageDiscount->jenis_diskon) }}</td></tr>
                <tr><th>Jumlah Diskon</th><td>{{ $manageDiscount->jumlah_diskon }}{{ $manageDiscount->jenis_diskon === 'persentase' ? '%' : '' }}</td></tr>
                <tr><th>Periode</th><td>{{ $manageDiscount->mulai_pada?->format('d-m-Y') ?? '-' }} s.d. {{ $manageDiscount->berakhir?->format('d-m-Y') ?? '-' }}</td></tr>
                <tr><th>Kelompok Harga Jual</th><td>{{ $manageDiscount->kelompok_harga_jual }}</td></tr>
                <tr><th>Kelompok Pelanggan</th><td>{{ $manageDiscount->apply_in_customer_groups }}</td></tr>
                <tr><th>Status</th><td>{{ $manageDiscount->is_active ? 'Aktif' : 'Nonaktif' }}</td></tr>
            </tbody>
        </table>
    </div></div>
</div></div>
@endsection