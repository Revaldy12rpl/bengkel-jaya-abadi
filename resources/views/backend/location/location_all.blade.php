@extends('admin.admin_master')
@section('admin')
<div class="page-content">
    <div class="container-fluid">
        <div class="row"><div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Master Lokasi</h4>
                <a href="{{ route('location.add') }}" class="btn btn-dark">Tambah Lokasi</a>
            </div>
        </div></div>

        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

        <div class="row"><div class="col-12"><div class="card"><div class="card-body table-responsive">
            <h4 class="card-title">Daftar Lokasi</h4>
            <table class="table table-bordered dt-responsive nowrap" style="width: 100%;">
                <thead><tr><th>No</th><th>Nama Lokasi</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse($locations as $location)
                    <tr>
                        <td>{{ $locations->firstItem() + $loop->index }}</td>
                        <td>{{ $location->nama_lokasi }}</td>
                        <td>{{ $location->status === 'aktif' ? 'Active' : 'Inactive' }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('location.edit', $location->id) }}" class="btn btn-info btn-sm" title="Edit Lokasi"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('location.delete', $location->id) }}" method="post" class="d-inline" onsubmit="return confirm('Hapus lokasi ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus Lokasi"><i class="fas fa-trash-alt"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center">Belum ada data lokasi.</td></tr>
                @endforelse
                </tbody>
            </table>
            {{ $locations->links() }}
        </div></div></div></div>
    </div>
</div>
@endsection
