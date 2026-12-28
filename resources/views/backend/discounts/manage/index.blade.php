@extends('admin.admin_master')
@section('admin')
<div class="page-content"><div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Manage Diskon</h4>
        <div>
            <a href="{{ route('master-discounts.index') }}" class="btn btn-light">Master Diskon</a>
            <a href="{{ route('manage-discounts.create') }}" class="btn btn-primary">Tambah Diskon</a>
        </div>
    </div>
    @include('backend.discounts.partials.feedback')
    <div class="card"><div class="card-body table-responsive">
        <table class="table table-bordered">
            <thead><tr><th>No</th><th>Nama Diskon</th><th>Master Diskon</th><th>Produk</th><th>Kategori</th><th>Jenis Diskon</th><th>Jumlah Diskon</th><th>Periode</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($manageDiscounts as $manageDiscount)
                <tr>
                    <td>{{ $manageDiscounts->firstItem() + $loop->index }}</td>
                    <td>{{ $manageDiscount->nama }}</td>
                    <td>{{ $manageDiscount->masterDiscount->nama_diskon }}</td>
                    <td>{{ $manageDiscount->product->name ?? '-' }}</td>
                    <td>{{ $manageDiscount->category->name ?? '-' }}</td>
                    <td>{{ ucfirst($manageDiscount->jenis_diskon) }}</td>
                    <td>{{ $manageDiscount->jumlah_diskon }}{{ $manageDiscount->jenis_diskon === 'persentase' ? '%' : '' }}</td>
                    <td>{{ $manageDiscount->mulai_pada?->format('d-m-Y') ?? '-' }} s.d. {{ $manageDiscount->berakhir?->format('d-m-Y') ?? '-' }}</td>
                    <td>{{ $manageDiscount->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                    <td class="text-nowrap">
                        <a class="btn btn-sm btn-info" href="{{ route('manage-discounts.show', $manageDiscount) }}">Detail</a>
                        <a class="btn btn-sm btn-warning" href="{{ route('manage-discounts.edit', $manageDiscount) }}">Edit</a>
                        <form action="{{ route('manage-discounts.destroy', $manageDiscount) }}" method="post" class="d-inline" onsubmit="return confirm('Hapus diskon ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="10" class="text-center">Belum ada data diskon.</td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $manageDiscounts->links() }}
    </div></div>
</div></div>
@endsection