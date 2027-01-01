@extends('admin.admin_master')
@section('admin')

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Data Jasa</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @can('manage-master')
                            <a href="{{ route('service.add') }}" class="btn btn-dark btn-rounded waves-effect waves-light" style="float:right;">
                                <i class="fas fa-plus-circle"></i> Tambah Jasa
                            </a>
                            <br><br>
                        @endcan

                        <h4 class="card-title">Daftar Jasa dan Tarif</h4>

                        <div class="table-responsive">
                            <table id="datatable" class="table table-bordered dt-responsive nowrap" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Jasa</th>
                                        <th>Tarif</th>
                                        <th>Deskripsi</th>
                                        <th>Status</th>
                                        @can('manage-master')
                                            <th>Aksi</th>
                                        @endcan
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($services as $key => $item)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>
                                                {{ $item->nama_jasa }}
                                                @if($item->work_order_services_count > 0)
                                                    <span class="badge bg-secondary">Dipakai WO</span>
                                                @endif
                                            </td>
                                            <td>Rp {{ number_format($item->tarif, 0, ',', '.') }}</td>
                                            <td>{{ $item->deskripsi ?: '-' }}</td>
                                            <td>{{ $item->status === \App\Models\Service::STATUS_ACTIVE ? 'Aktif' : 'Nonaktif' }}</td>
                                            @can('manage-master')
                                                <td>
                                                    <a href="{{ route('service.edit', $item->id) }}" class="btn btn-info btn-sm" title="Ubah Jasa">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('service.delete', $item->id) }}" method="post" class="d-inline" onsubmit="return confirm('{{ $item->work_order_services_count > 0 ? 'Jasa ini sudah dipakai Work Order dan akan dinonaktifkan. Lanjutkan?' : 'Hapus jasa ini?' }}')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm" title="{{ $item->work_order_services_count > 0 ? 'Nonaktifkan Jasa' : 'Hapus Jasa' }}">
                                                            <i class="fas {{ $item->work_order_services_count > 0 ? 'fa-ban' : 'fa-trash-alt' }}"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            @endcan
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
