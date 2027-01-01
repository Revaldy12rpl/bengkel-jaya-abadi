@extends('admin.admin_master')
@section('admin')

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Riwayat Servis Kendaraan</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Cari Berdasarkan Plat Nomor</h4>

                        <form method="get" action="{{ route('service-history.all') }}" class="row g-2 align-items-end mb-4">
                            <div class="col-sm-6 col-md-4">
                                <label for="plat_nomor" class="form-label">Plat Nomor</label>
                                <input id="plat_nomor" name="plat_nomor" type="text" class="form-control @error('plat_nomor') is-invalid @enderror" value="{{ old('plat_nomor', $plat) }}" maxlength="20" placeholder="Contoh: B 1001 ABC atau b1001abc">
                                @error('plat_nomor')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-info waves-effect waves-light">
                                    <i class="fas fa-search"></i> Cari
                                </button>
                                <a href="{{ route('service-history.all') }}" class="btn btn-light">Reset</a>
                            </div>
                        </form>

                        @if($notFound)
                            <div class="alert alert-info mb-4">
                                Kendaraan dengan plat nomor <strong>{{ $plat }}</strong> tidak ditemukan.
                            </div>
                        @endif

                        @if($vehicle)
                            <div class="card border mb-4">
                                <div class="card-body">
                                    <h5 class="card-title">Data Kendaraan</h5>
                                    <div class="row">
                                        <div class="col-md-4 mb-2"><strong>Plat Nomor:</strong> {{ $vehicle->plat_nomor }}</div>
                                        <div class="col-md-4 mb-2"><strong>Merek:</strong> {{ $vehicle->merek }}</div>
                                        <div class="col-md-4 mb-2"><strong>Tahun:</strong> {{ $vehicle->tahun ?? '-' }}</div>
                                        <div class="col-md-4 mb-2"><strong>Model:</strong> {{ $vehicle->model }}</div>
                                        <div class="col-md-8 mb-2"><strong>Pemilik:</strong> {{ $vehicle->customer->name ?? '-' }}</div>
                                    </div>
                                </div>
                            </div>

                            <h4 class="card-title">Daftar Kunjungan Servis (Selesai / Dibayar)</h4>

                            @if($visits->isEmpty())
                                <div class="alert alert-secondary">
                                    Belum ada riwayat servis selesai atau dibayar untuk kendaraan ini.
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table id="datatable" class="table table-bordered dt-responsive nowrap" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Tanggal</th>
                                                <th>Nomor WO</th>
                                                <th>Kilometer</th>
                                                <th>Keluhan</th>
                                                <th>Jasa</th>
                                                <th>Sparepart Diganti</th>
                                                <th>Mekanik</th>
                                                <th>Total Biaya</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($visits as $key => $visit)
                                                <tr>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td>{{ $visit->tanggal_masuk ? $visit->tanggal_masuk->format('d/m/Y H:i') : '-' }}</td>
                                                    <td><strong>{{ $visit->nomor_wo }}</strong></td>
                                                    <td>{{ $visit->kilometer !== null ? number_format($visit->kilometer, 0, ',', '.') : '-' }}</td>
                                                    <td>{{ $visit->keluhan ?: '-' }}</td>
                                                    <td>
                                                        @forelse($visit->services as $serviceDetail)
                                                            {{ $serviceDetail->service->nama_jasa ?? '-' }}@if(! $loop->last), @endif
                                                        @empty
                                                            -
                                                        @endforelse
                                                    </td>
                                                    <td>
                                                        @forelse($visit->parts->where('terpakai', true) as $partDetail)
                                                            {{ $partDetail->product->name ?? '-' }}@if(! $loop->last), @endif
                                                        @empty
                                                            -
                                                        @endforelse
                                                    </td>
                                                    <td>{{ $visit->mechanic->nama ?? '-' }}</td>
                                                    <td>Rp {{ number_format($visit->total_biaya, 0, ',', '.') }}</td>
                                                    <td>
                                                        <span class="badge {{ $visit->status === \App\Models\WorkOrder::STATUS_PAID ? 'bg-success' : 'bg-primary' }}">
                                                            {{ $visit->status === \App\Models\WorkOrder::STATUS_PAID ? 'Dibayar' : 'Selesai' }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        @elseif($plat === '')
                            <div class="alert alert-info mb-0">
                                Masukkan plat nomor kendaraan untuk melihat riwayat servisnya.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
