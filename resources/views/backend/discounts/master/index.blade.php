@extends('admin.admin_master')
@section('admin')
<div class="page-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Master Diskon</h4>
            <div>
                <a href="{{ route('manage-discounts.index') }}" class="btn btn-light">Manage Diskon</a>
                <a href="{{ route('master-discounts.create') }}" class="btn btn-primary">Tambah Master</a>
            </div>
        </div>

        @include('backend.discounts.partials.feedback')

        <div class="card"><div class="card-body table-responsive">
            <table class="table table-bordered">
                <thead><tr><th>No</th><th>Nama Diskon</th><th>Status</th><th>Jumlah Manage</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse($masterDiscounts as $masterDiscount)
                    <tr>
                        <td>{{ $masterDiscounts->firstItem() + $loop->index }}</td>
                        <td>{{ $masterDiscount->nama_diskon }}</td>
                        <td>{{ ucfirst($masterDiscount->status) }}</td>
                        <td>{{ $masterDiscount->manage_discounts_count }}</td>
                        <td class="text-nowrap">
                            <a class="btn btn-sm btn-info" href="{{ route('manage-discounts.index', ['master_discount_id' => $masterDiscount->id]) }}">Manage</a>
                            <a class="btn btn-sm btn-warning" href="{{ route('master-discounts.edit', $masterDiscount) }}">Edit</a>
                            <form action="{{ route('master-discounts.destroy', $masterDiscount) }}" method="post" class="d-inline" onsubmit="return confirm('Hapus master diskon ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center">Belum ada master diskon.</td></tr>
                @endforelse
                </tbody>
            </table>
            {{ $masterDiscounts->links() }}
        </div></div>
    </div>
</div>
@endsection