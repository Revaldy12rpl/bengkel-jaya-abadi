@extends('admin.admin_master')

@section('admin')
<div class="page-content">
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Mutasi Stok (Sparepart)</h4>
                    <div class="d-flex gap-2">
                        <button type="button"
                                class="btn btn-dark btn-rounded"
                                data-bs-toggle="modal"
                                data-bs-target="#modalTambahMutasi">
                            <i class="fas fa-plus-circle me-1"></i> Buat Mutasi Stok
                        </button>
                        <a href="{{ route('work-order.all') }}" class="btn btn-outline-secondary btn-rounded">
                            Kembali ke Work Order
                        </a>
                    </div>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error') || $errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') ?? $errors->first() }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card mb-3">
            <div class="card-body">
                <form method="GET" action="{{ route('stock-movements.index') }}" class="row g-2">
                    <div class="col-md-4">
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               class="form-control"
                               placeholder="Cari sparepart, referensi WO, atau catatan...">
                    </div>
                    <div class="col-md-2">
                        <select name="type" class="form-select">
                            <option value="">Semua Tipe</option>
                            <option value="in" @selected(request('type') === 'in')>Masuk / Restok</option>
                            <option value="out" @selected(request('type') === 'out')>Keluar / Pakai</option>
                            <option value="adjustment" @selected(request('type') === 'adjustment')>Penyesuaian</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control">
                    </div>
                    <div class="col-md-2 d-flex gap-1">
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                        <a href="{{ route('stock-movements.index') }}" class="btn btn-light">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Tanggal</th>
                            <th>Sparepart</th>
                            <th>Tipe</th>
                            <th class="text-end">Qty</th>
                            <th class="text-end">Stok Sebelum</th>
                            <th class="text-end">Stok Sesudah</th>
                            <th>Referensi</th>
                            <th>User</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($movements as $i => $movement)
                            @php
                                $type = data_get($movement, 'type', '-');
                                $badge = match ($type) {
                                    'out', 'keluar' => 'bg-danger',
                                    'in', 'masuk', 'cancel', 'batal' => 'bg-success',
                                    default => 'bg-secondary',
                                };
                            @endphp
                            <tr>
                                <td>{{ $movements->firstItem() + $i }}</td>
                                <td>{{ optional($movement->created_at)->format('d/m/Y H:i') }}</td>
                                <td>{{ data_get($movement, 'product.name') ?? ('Produk #' . data_get($movement, 'product_id', '-')) }}</td>
                                <td><span class="badge {{ $badge }}">{{ strtoupper($type) }}</span></td>
                                <td class="text-end">{{ data_get($movement, 'qty', data_get($movement, 'quantity', 0)) }}</td>
                                <td class="text-end">{{ data_get($movement, 'stock_before', data_get($movement, 'before_stock', '-')) }}</td>
                                <td class="text-end">{{ data_get($movement, 'stock_after', data_get($movement, 'after_stock', '-')) }}</td>
                                <td>{{ data_get($movement, 'reference', data_get($movement, 'reference_code', '-')) }}</td>
                                <td>{{ data_get($movement, 'user.name', '-') }}</td>
                                <td>{{ data_get($movement, 'notes', '-') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">
                                    Belum ada data mutasi stok.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-3">
                    {{ $movements->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahMutasi" tabindex="-1" aria-labelledby="modalTambahMutasiLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('stock-movements.store') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="modalTambahMutasiLabel">Buat Mutasi Stok Sparepart</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Sparepart</label>
                    <select name="product_id" class="form-select" required>
                        <option value="">-- Pilih Sparepart --</option>
                        @foreach ($products ?? [] as $product)
                            <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>
                                {{ $product->name }} (Stok: {{ $product->stock ?? $product->quantity ?? 0 }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tipe Mutasi</label>
                    <select name="type" class="form-select" required>
                        <option value="in" @selected(old('type') === 'in')>Masuk / Restok</option>
                        <option value="adjustment" @selected(old('type') === 'adjustment')>Penyesuaian / Koreksi Kurang</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jumlah (Qty)</label>
                    <input type="number" name="qty" min="1" value="{{ old('qty', 1) }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Referensi (Opsional)</label>
                    <input type="text"
                           name="reference"
                           value="{{ old('reference') }}"
                           class="form-control"
                           placeholder="Contoh: PO-001 / OPNAME-JAN">
                </div>
                <div class="mb-0">
                    <label class="form-label">Catatan (Opsional)</label>
                    <textarea name="notes" rows="2" class="form-control" placeholder="Keterangan mutasi stok...">{{ old('notes') }}</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-dark">Simpan Mutasi</button>
            </div>
        </form>
    </div>
</div>
@endsection
