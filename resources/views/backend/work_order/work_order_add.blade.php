@extends('admin.admin_master')
@section('admin')

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Buat Work Order Baru</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Form Pendaftaran Servis</h4>

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('work-order.store') }}">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Kendaraan (Plat Nomor - Pemilik) <span class="text-danger">*</span></label>
                                <select name="vehicle_id" class="form-select" required>
                                    <option value="">-- Pilih Kendaraan --</option>
                                    @foreach($vehicles as $v)
                                        <option value="{{ $v->id }}" {{ old('vehicle_id') == $v->id ? 'selected' : '' }}>
                                            {{ $v->plat_nomor }} - {{ $v->merek }} {{ $v->model }} ({{ $v->customer->name ?? '-' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Mekanik (Opsional saat daftar)</label>
                                <select name="mechanic_id" class="form-select">
                                    <option value="">-- Pilih Mekanik --</option>
                                    @foreach($mechanics as $m)
                                        <option value="{{ $m->id }}" {{ old('mechanic_id') == $m->id ? 'selected' : '' }}>
                                            {{ $m->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Kilometer Saat Masuk</label>
                                <input type="number" name="kilometer" class="form-control" value="{{ old('kilometer') }}" placeholder="Contoh: 15400" min="0">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Keluhan Pelanggan <span class="text-danger">*</span></label>
                                <textarea name="keluhan" class="form-control" rows="3" required placeholder="Tuliskan keluhan motor pelanggan...">{{ old('keluhan') }}</textarea>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary waves-effect waves-light">
                                    <i class="fas fa-save"></i> Simpan Work Order
                                </button>
                                <a href="{{ route('work-order.all') }}" class="btn btn-secondary">Kembali</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
