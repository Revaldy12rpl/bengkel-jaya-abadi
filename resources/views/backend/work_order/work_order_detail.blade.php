@extends('admin.admin_master')
@section('admin')

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Detail Work Order: {{ $workOrder->nomor_wo }}</h4>
                    <a href="{{ route('work-order.all') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-3">Informasi Kendaraan &amp; Keluhan</h4>
                        <table class="table table-sm table-borderless mb-0">
                            <tr><th width="35%">Nomor WO</th><td>: <strong>{{ $workOrder->nomor_wo }}</strong></td></tr>
                            <tr><th>Status</th><td>: <span class="badge bg-primary">{{ strtoupper($workOrder->status) }}</span></td></tr>
                            <tr><th>Pelanggan</th><td>: {{ $workOrder->vehicle->customer->name ?? '-' }} ({{ $workOrder->vehicle->customer->mobile_no ?? '-' }})</td></tr>
                            <tr><th>Kendaraan</th><td>: {{ $workOrder->vehicle->plat_nomor ?? '-' }} - {{ $workOrder->vehicle->merek ?? '' }} {{ $workOrder->vehicle->model ?? '' }}</td></tr>
                            <tr><th>Kilometer</th><td>: {{ number_format($workOrder->kilometer ?? 0, 0, ',', '.') }} km</td></tr>
                            <tr><th>Mekanik</th><td>: {{ $workOrder->mechanic->nama ?? 'Belum ditunjuk' }}</td></tr>
                            <tr><th>Tanggal Masuk</th><td>: {{ $workOrder->tanggal_masuk ? $workOrder->tanggal_masuk->format('d/m/Y H:i') : '-' }}</td></tr>
                            <tr><th>Keluhan</th><td>: {{ $workOrder->keluhan }}</td></tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-3">Kontrol Estimasi &amp; Status Pengerjaan</h4>

                        @if($workOrder->isEditable())
                            @can('manage-wo')
                                <div class="mb-3 p-2 border rounded bg-light">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong>Estimasi Biaya:</strong> Rp {{ number_format($workOrder->total_biaya, 0, ',', '.') }}<br>
                                            <small class="text-muted">
                                                Status Persetujuan:
                                                @if($workOrder->hasApprovedEstimate())
                                                    <span class="text-success fw-bold">Sudah Disetujui (Versi {{ $workOrder->latestEstimate->versi ?? 1 }})</span>
                                                @else
                                                    <span class="text-danger fw-bold">Belum Disetujui</span>
                                                @endif
                                            </small>
                                        </div>
                                        <form method="POST" action="{{ route('work-order.approve-estimate', $workOrder->id) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm">
                                                <i class="fas fa-check-circle"></i> Setujui Estimasi
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endcan

                            @if($workOrder->status === 'menunggu')
                                <form method="POST" action="{{ route('work-order.status', $workOrder->id) }}" class="mb-2">
                                    @csrf
                                    <input type="hidden" name="status" value="dikerjakan">
                                    <div class="row g-2 align-items-center">
                                        <div class="col-md-7">
                                            <select name="mechanic_id" class="form-select form-select-sm" required>
                                                <option value="">-- Pilih Mekanik Pelaksana --</option>
                                                @foreach($mechanics as $m)
                                                    <option value="{{ $m->id }}" {{ $workOrder->mechanic_id == $m->id ? 'selected' : '' }}>
                                                        {{ $m->nama }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-5">
                                            <button type="submit" class="btn btn-info btn-sm w-100">
                                                <i class="fas fa-play"></i> Mulai Dikerjakan
                                            </button>
                                        </div>
                                    </div>
                                </form>

                                @can('manage-wo')
                                    <form method="POST" action="{{ route('work-order.status', $workOrder->id) }}" onsubmit="return confirm('Batalkan Work Order ini?')">
                                        @csrf
                                        <input type="hidden" name="status" value="dibatalkan">
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="fas fa-times"></i> Batalkan WO
                                        </button>
                                    </form>
                                @endcan
                            @endif

                            @if($workOrder->status === 'dikerjakan')
                                <form method="POST" action="{{ route('work-order.status', $workOrder->id) }}" onsubmit="return confirm('Tandai pengerjaan servis selesai?')">
                                    @csrf
                                    <input type="hidden" name="status" value="selesai">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="fas fa-flag-checkered"></i> Tandai Pekerjaan Selesai
                                    </button>
                                </form>
                            @endif
                        @else
                            <div class="alert alert-secondary mb-0">
                                <i class="fas fa-lock"></i> Dokumen Work Order ini berstatus <strong>{{ strtoupper($workOrder->status) }}</strong> dan sudah terkunci.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-3">Rincian Jasa Servis</h4>

                        @if($workOrder->isEditable())
                            <form method="POST" action="{{ route('work-order.add-service', $workOrder->id) }}" class="row g-2 mb-3">
                                @csrf
                                <div class="col-md-6">
                                    <select name="service_id" class="form-select" required>
                                        <option value="">-- Pilih Jasa Servis --</option>
                                        @foreach($services as $s)
                                            <option value="{{ $s->id }}">{{ $s->nama_jasa }} (Rp {{ number_format($s->tarif, 0, ',', '.') }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <input type="number" name="jumlah" class="form-control" value="1" min="1" required>
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" class="btn btn-dark"><i class="fas fa-plus"></i> Tambah Jasa</button>
                                </div>
                            </form>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Jasa</th>
                                        <th>Jumlah</th>
                                        <th>Tarif</th>
                                        <th>Subtotal</th>
                                        @if($workOrder->isEditable())
                                                                                @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($workOrder->services as $k => $srv)
                                        <tr>
                                            <td>{{ $k + 1 }}</td>
                                            <td>{{ $srv->service->nama_jasa ?? '-' }}</td>
                                            <td>{{ $srv->jumlah }}</td>
                                            <td>Rp {{ number_format($srv->harga, 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format($srv->subtotal, 0, ',', '.') }}</td>
                                            @if($workOrder->isEditable())
                                                <td>
                                                    <form method="POST" action="{{ route('work-order.service.remove', $srv->id) }}" onsubmit="return confirm('Hapus item jasa ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                                    </form>
                                                </td>
                                            @endif
                                        </tr>
                                    @empty
                                        <tr><td colspan="6" class="text-center text-muted">Belum ada item jasa.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-3">Rincian Sparepart</h4>

                        @if($workOrder->isEditable())
                            <form method="POST" action="{{ route('work-order.add-part', $workOrder->id) }}" class="row g-2 mb-3">
                                @csrf
                                <div class="col-md-6">
                                    <select name="product_id" class="form-select" required>
                                        <option value="">-- Pilih Sparepart --</option>
                                        @foreach($products as $p)
                                            <option value="{{ $p->id }}">{{ $p->name }} (Stok: {{ $p->quantity }} | Rp {{ number_format($p->harga_jual, 0, ',', '.') }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <input type="number" name="jumlah" class="form-control" value="1" min="1" required>
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" class="btn btn-dark"><i class="fas fa-plus"></i> Tambah Sparepart</button>
                                </div>
                            </form>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Sparepart</th>
                                        <th>Jumlah</th>
                                        <th>Harga Satuan</th>
                                        <th>Subtotal</th>
                                        <th>Status Pemakaian</th>
                                        @if($workOrder->isEditable()) <th>Aksi</th> @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($workOrder->parts as $k => $prt)
                                        <tr>
                                            <td>{{ $k + 1 }}</td>
                                            <td>{{ $prt->product->name ?? '-' }}</td>
                                            <td>{{ $prt->jumlah }}</td>
                                            <td>Rp {{ number_format($prt->harga, 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format($prt->subtotal, 0, ',', '.') }}</td>
                                            <td>
                                                @if($prt->terpakai)
                                                    <span class="badge bg-success">Terpakai ({{ $prt->terpakai_at ? $prt->terpakai_at->format('d/m H:i') : '' }})</span>
                                                @else
                                                    <span class="badge bg-warning text-dark">Belum Dipakai</span>
                                                @endif
                                            </td>
                                            @if($workOrder->isEditable())
                                                <td class="d-flex gap-1">
                                                    @if(! $prt->terpakai)
                                                        <form method="POST" action="{{ route('work-order.part.used', $prt->id) }}">
                                                            @csrf
                                                            <button type="submit" class="btn btn-success btn-sm" title="Tandai Terpakai & Potong Stok">
                                                                <i class="fas fa-check"></i> Terpakai
                                                            </button>
                                                        </form>
                                                    @endif
                                                    <form method="POST" action="{{ route('work-order.part.remove', $prt->id) }}" onsubmit="return confirm('Hapus sparepart ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                                    </form>
                                                </td>
                                            @endif
                                        </tr>
                                    @empty
                                        <tr><td colspan="7" class="text-center text-muted">Belum ada item sparepart.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3 text-end">
                            <h5>Total Jasa: Rp {{ number_format($workOrder->total_jasa, 0, ',', '.') }}</h5>
                            <h5>Total Sparepart: Rp {{ number_format($workOrder->total_sparepart, 0, ',', '.') }}</h5>
                            <h4 class="text-primary"><strong>Total Biaya: Rp {{ number_format($workOrder->total_biaya, 0, ',', '.') }}</strong></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if($workOrder->status === 'selesai')
            @can('manage-wo')
                <div class="row">
                    <div class="col-lg-6">
                        <div class="card border-success">
                            <div class="card-body">
                                <h4 class="card-title text-success mb-3">Pembayaran Work Order</h4>
                                <form method="POST" action="{{ route('work-order.payment', $workOrder->id) }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label">Total Tagihan</label>
                                        <input type="text" class="form-control fw-bold" value="Rp {{ number_format($workOrder->total_biaya, 0, ',', '.') }}" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                                        <select name="metode" class="form-select" required>
                                            <option value="tunai">Tunai</option>
                                            <option value="transfer">Transfer Bank</option>
                                            <option value="qris">QRIS</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Jumlah Bayar (Rp) <span class="text-danger">*</span></label>
                                        <input type="number" name="jumlah_bayar" class="form-control" min="{{ $workOrder->total_biaya }}" value="{{ (int) $workOrder->total_biaya }}" required>
                                    </div>
                                    <button type="submit" class="btn btn-success waves-effect waves-light">
                                        <i class="fas fa-money-bill-wave"></i> Proses Pembayaran & Kunci WO
                                    </button>
                                    </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endcan
        @elseif($workOrder->payment)
            <div class="row">
                <div class="col-lg-6">
                    <div class="card border-success">
                        <div class="card-body">
                            <h4 class="card-title text-success mb-3">Bukti Pembayaran Lunas</h4>
                            <table class="table table-sm table-borderless mb-0">
                                <tr><th width="40%">Tanggal Bayar</th><td>: {{ $workOrder->payment->tanggal_bayar ? $workOrder->payment->tanggal_bayar->format('d/m/Y H:i') : '-' }}</td></tr>
                                <tr><th>Metode</th><td>: {{ strtoupper($workOrder->payment->metode) }}</td></tr>
                                <tr><th>Total Tagihan</th><td>: Rp {{ number_format($workOrder->payment->total_tagihan, 0, ',', '.') }}</td></tr>
                                <tr><th>Jumlah Bayar</th><td>: Rp {{ number_format($workOrder->payment->jumlah_bayar, 0, ',', '.') }}</td></tr>
                                <tr><th>Kembalian</th><td>: Rp {{ number_format($workOrder->payment->kembalian, 0, ',', '.') }}</td></tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </div>
</div>

@endsection
