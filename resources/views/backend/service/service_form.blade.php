@php
    $status = old('status', $service->status ?? \App\Models\Service::STATUS_ACTIVE);
@endphp

<div class="row mb-3">
    <label for="nama_jasa" class="col-sm-2 col-form-label">Nama Jasa</label>
    <div class="form-group col-sm-10">
        <input id="nama_jasa" name="nama_jasa" type="text" class="form-control @error('nama_jasa') is-invalid @enderror" value="{{ old('nama_jasa', $service->nama_jasa ?? '') }}" maxlength="100">
        @error('nama_jasa')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>
</div>

<div class="row mb-3">
    <label for="tarif" class="col-sm-2 col-form-label">Tarif (Rp)</label>
    <div class="form-group col-sm-10">
        <input id="tarif" name="tarif" type="number" min="0" step="0.01" class="form-control @error('tarif') is-invalid @enderror" value="{{ old('tarif', $service->tarif ?? '') }}">
        @error('tarif')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>
</div>

<div class="row mb-3">
    <label for="deskripsi" class="col-sm-2 col-form-label">Deskripsi</label>
    <div class="form-group col-sm-10">
        <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="255" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $service->deskripsi ?? '') }}</textarea>
        @error('deskripsi')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>
</div>

<div class="row mb-3">
    <label for="service_status" class="col-sm-2 col-form-label">Status</label>
    <div class="form-group col-sm-10">
        <select id="service_status" name="status" class="form-control @error('status') is-invalid @enderror">
            <option value="{{ \App\Models\Service::STATUS_ACTIVE }}" {{ $status === \App\Models\Service::STATUS_ACTIVE ? 'selected' : '' }}>Aktif</option>
            <option value="{{ \App\Models\Service::STATUS_INACTIVE }}" {{ $status === \App\Models\Service::STATUS_INACTIVE ? 'selected' : '' }}>Nonaktif</option>
        </select>
        @error('status')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>
</div>

<div class="row">
    <div class="col-sm-10 offset-sm-2">
        <button type="submit" class="btn btn-info waves-effect waves-light">{{ $submitLabel }}</button>
        <a href="{{ route('service.all') }}" class="btn btn-light">Batal</a>
    </div>
</div>
