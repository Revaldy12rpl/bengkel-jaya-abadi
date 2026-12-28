@extends('admin.admin_master')
@section('admin')
<div class="page-content">
    <div class="container-fluid">
        <div class="row"><div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Master Diskon</h4>
                <div>
                    <a href="{{ route('manage-discounts.index') }}" class="btn btn-light">Manage Diskon</a>
                    <a href="{{ route('master-discounts.create') }}" class="btn btn-dark">Tambah Master Diskon</a>
                </div>
            </div>
        </div></div>

        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

        <div class="row"><div class="col-12"><div class="card"><div class="card-body table-responsive">
            <h4 class="card-title">Daftar Master Diskon</h4>
            <table id="datatable" class="table table-bordered dt-responsive nowrap" style="width: 100%;">
                <thead><tr><th>No</th><th>Nama Diskon</th><th>Status</th><th>Jumlah Manage Diskon</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse($masterDiscounts as $masterDiscount)
                    <tr>
                        <td>{{ $masterDiscounts->firstItem() + $loop->index }}</td>
                        <td>{{ $masterDiscount->nama_diskon }}</td>
                        <td>{{ $masterDiscount->status === 'aktif' ? 'Active' : 'Inactive' }}</td>
                        <td>{{ $masterDiscount->manage_discounts_count }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('master-discounts.edit', $masterDiscount) }}" class="btn btn-info btn-sm" title="Edit Master Diskon"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('master-discounts.destroy', $masterDiscount) }}" method="post" class="d-inline" onsubmit="return confirm('Hapus master diskon ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus Master Diskon"><i class="fas fa-trash-alt"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center">Belum ada master diskon.</td></tr>
                @endforelse
                </tbody>
            </table>
            {{ $masterDiscounts->links() }}
        </div></div></div></div>
    </div>
</div>
@endsection
