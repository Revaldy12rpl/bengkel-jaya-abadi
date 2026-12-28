@extends('admin.admin_master')
@section('admin')
<div class="page-content">
    <div class="container-fluid">
        <div class="row"><div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Manage Diskon</h4>
                <a href="{{ route('manage-discounts.create') }}" class="btn btn-dark">Tambah Diskon</a>
            </div>
        </div></div>

        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

        <div class="row"><div class="col-12"><div class="card"><div class="card-body table-responsive">
            <h4 class="card-title">Daftar Diskon</h4>
            <table id="datatable" class="table table-bordered dt-responsive nowrap" style="width: 100%;">
                <thead><tr><th>No</th><th>Nama Diskon</th><th>Master Diskon</th><th>Produk</th><th>Jenis Diskon</th><th>Jumlah Diskon</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse($manageDiscounts as $discount)
                    <tr>
                        <td>{{ $manageDiscounts->firstItem() + $loop->index }}</td>
                        <td>{{ $discount->nama }}</td>
                        <td>{{ $discount->masterDiscount->nama_diskon }}</td>
                        <td>{{ $discount->product->name ?? '-' }}</td>
                        <td>{{ ucfirst($discount->jenis_diskon) }}</td>
                        <td>{{ number_format($discount->jumlah_diskon, 0, ',', '.') }}</td>
                        <td>{{ $discount->tanggal?->format('d-m-Y') ?? '-' }}</td>
                        <td>{{ $discount->status === 'aktif' ? 'Active' : 'Inactive' }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('manage-discounts.edit', $discount) }}" class="btn btn-info btn-sm" title="Edit Diskon"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('manage-discounts.destroy', $discount) }}" method="post" class="d-inline" onsubmit="return confirm('Hapus diskon ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus Diskon"><i class="fas fa-trash-alt"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center">Belum ada data diskon.</td></tr>
                @endforelse
                </tbody>
            </table>
            {{ $manageDiscounts->links() }}
        </div></div></div></div>
    </div>
</div>
@endsection
