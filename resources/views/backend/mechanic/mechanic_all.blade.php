@extends('admin.admin_master')
@section('admin')

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Data Mekanik</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @can('manage-master')
                            <a href="{{ route('mechanic.add') }}" class="btn btn-dark btn-rounded waves-effect waves-light" style="float:right;">
                                <i class="fas fa-plus-circle"></i> Tambah Mekanik
                            </a>
                            <br><br>
                        @endcan

                        <h4 class="card-title">Daftar Mekanik</h4>

                        <div class="table-responsive">
                            <table id="datatable" class="table table-bordered dt-responsive nowrap" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Akun Login</th>
                                        <th>Telepon</th>
                                        <th>Alamat</th>
                                        <th>Status</th>
                                        @can('manage-master')
                                            <th>Aksi</th>
                                        @endcan
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($mechanics as $key => $item)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>
                                                {{ $item->nama }}
                                                @if($item->work_orders_count > 0)
                                                    <span class="badge bg-secondary">Dipakai WO</span>
                                                @endif
                                            </td>
                                            <td>{{ $item->user->username ?? '-' }}</td>
                                            <td>{{ $item->telepon ?: '-' }}</td>
                                            <td>{{ $item->alamat ?: '-' }}</td>
                                            <td>{{ $item->status === \App\Models\Mechanic::STATUS_ACTIVE ? 'Aktif' : 'Nonaktif' }}</td>
                                            @can('manage-master')
                                                <td>
                                                    <a href="{{ route('mechanic.edit', $item->id) }}" class="btn btn-info btn-sm" title="Ubah Mekanik">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('mechanic.delete', $item->id) }}" method="post" class="d-inline" onsubmit="return confirm('{{ $item->work_orders_count > 0 ? 'Mekanik ini sudah dipakai Work Order dan akan dinonaktifkan. Lanjutkan?' : 'Hapus mekanik ini?' }}')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm" title="{{ $item->work_orders_count > 0 ? 'Nonaktifkan Mekanik' : 'Hapus Mekanik' }}">
                                                            <i class="fas {{ $item->work_orders_count > 0 ? 'fa-ban' : 'fa-trash-alt' }}"></i>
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
