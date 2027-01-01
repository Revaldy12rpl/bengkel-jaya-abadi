@extends('admin.admin_master')
@section('admin')

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Data Kendaraan</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @can('manage-customer-vehicle')
                            <a href="{{ route('vehicle.add') }}" class="btn btn-dark btn-rounded waves-effect waves-light" style="float:right;">
                                <i class="fas fa-plus-circle"></i> Tambah Kendaraan
                            </a>
                            <br><br>
                        @endcan

                        <h4 class="card-title">Daftar Kendaraan</h4>

                        <div class="table-responsive">
                            <table id="datatable" class="table table-bordered dt-responsive nowrap" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Plat Nomor</th>
                                        <th>Pemilik</th>
                                        <th>Merek</th>
                                        <th>Model</th>
                                        <th>Tahun</th>
                                        <th>Status</th>
                                        @can('manage-customer-vehicle')
                                            <th>Aksi</th>
                                        @endcan
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($vehicles as $key => $item)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $item->plat_nomor }}</td>
                                            <td>{{ $item->customer->name ?? '-' }}</td>
                                            <td>{{ $item->merek }}</td>
                                            <td>{{ $item->model }}</td>
                                            <td>{{ $item->tahun ?? '-' }}</td>
                                            <td>{{ $item->status === \App\Models\Vehicle::STATUS_ACTIVE ? 'Aktif' : 'Nonaktif' }}</td>
                                            @can('manage-customer-vehicle')
                                                <td>
                                                    <a href="{{ route('vehicle.edit', $item->id) }}" class="btn btn-info btn-sm" title="Ubah Kendaraan">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('vehicle.delete', $item->id) }}" method="post" class="d-inline" onsubmit="return confirm('Hapus kendaraan ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus Kendaraan">
                                                            <i class="fas fa-trash-alt"></i>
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
