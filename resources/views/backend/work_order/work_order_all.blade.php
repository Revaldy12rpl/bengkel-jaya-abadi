@extends('admin.admin_master')
@section('admin')

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Data Work Order (Servis)</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @can('manage-wo')
                            <a href="{{ route('work-order.add') }}" class="btn btn-dark btn-rounded waves-effect waves-light" style="float:right;">
                                <i class="fas fa-plus-circle"></i> Buat Work Order
                            </a>
                            <br><br>
                        @endcan

                        <h4 class="card-title mb-3">Filter Work Order</h4>
                        <form method="GET" action="{{ route('work-order.all') }}" class="row g-2 mb-4">
                            <div class="col-md-3">
                                <select name="status" class="form-select">
                                    <option value="">-- Semua Status --</option>
                                    <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                    <option value="dikerjakan" {{ request('status') == 'dikerjakan' ? 'selected' : '' }}>Dikerjakan</option>
                                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    <option value="dibayar" {{ request('status') == 'dibayar' ? 'selected' : '' }}>Dibayar</option>
                                    <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                            </div>
                            <div class="col-md-3">
                                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
                                <a href="{{ route('work-order.all') }}" class="btn btn-secondary">Reset</a>
                            </div>
                        </form>

                        <h4 class="card-title">Daftar Work Order</h4>
                        <div class="table-responsive">
                            <table id="datatable" class="table table-bordered dt-responsive nowrap" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nomor WO</th>
                                        <th>Tanggal Masuk</th>
                                        <th>Plat Nomor</th>
                                        <th>Pelanggan</th>
                                        <th>Mekanik</th>
                                        <th>Total Biaya</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($workOrders as $key => $item)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td><strong>{{ $item->nomor_wo }}</strong></td>
                                            <td>{{ $item->tanggal_masuk ? $item->tanggal_masuk->format('d/m/Y H:i') : '-' }}</td>
                                            <td>{{ $item->vehicle->plat_nomor ?? '-' }}</td>
                                            <td>{{ $item->vehicle->customer->name ?? '-' }}</td>
                                            <td>{{ $item->mechanic->nama ?? 'Belum ditunjuk' }}</td>
                                            <td>Rp {{ number_format($item->total_biaya, 0, ',', '.') }}</td>
                                            <td>
                                                @php
                                                    $badge = match($item->status) {
                                                        'menunggu'   => 'bg-warning text-dark',
                                                        'dikerjakan' => 'bg-info',
                                                        'selesai'    => 'bg-primary',
                                                        'dibayar'    => 'bg-success',
                                                        'dibatalkan' => 'bg-danger',
                                                        default      => 'bg-secondary',
                                                    };
                                                @endphp
                                                <span class="badge {{ $badge }}">{{ strtoupper($item->status) }}</span>
                                            </td>
                                            <td>
                                                <a href="{{ route('work-order.show', $item->id) }}" class="btn btn-info btn-sm" title="Detail WO">
                                                    <i class="fas fa-eye"></i> Detail
                                                </a>
                                            </td>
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
