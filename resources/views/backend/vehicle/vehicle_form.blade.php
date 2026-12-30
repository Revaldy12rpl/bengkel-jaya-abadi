@php
    $status = old('status', $vehicle->status ?? \App\Models\Vehicle::STATUS_ACTIVE);
@endphp

<div class="row mb-3">
    <label for="customer_id" class="col-sm-2 col-form-label">Pemilik</label>
    <div class="form-group col-sm-10">
        <select id="customer_id" name="customer_id" class="form-control @error('customer_id') is-invalid @enderror">
            <option value="">-- Pilih Pemilik --</option>
            @foreach($customers as $customer)
                <option value="{{ $customer->id }}" {{ (string) old('customer_id', $vehicle->customer_id ?? '') === (string) $customer->id ? 'selected' : '' }}>
                    {{ $customer->name }} {{ $customer->mobile_no ? '('.$customer->mobile_no.')' : '' }}
                </option>
            @endforeach
        </select>
        @error('customer_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>
</div>

@foreach([
    'plat_nomor' => ['Plat Nomor', 'text'],
    'merek' => ['Merek', 'text'],
    'model' => ['Model', 'text'],
    'tahun' => ['Tahun', 'number'],
] as $field => [$label, $type])
    <div class="row mb-3">
        <label for="{{ $field }}" class="col-sm-2 col-form-label">{{ $label }}</label>
        <div class="form-group col-sm-10">
            <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" class="form-control @error($field) is-invalid @enderror" value="{{ old($field, $vehicle->$field ?? '') }}" @if($field === 'tahun') min="1900" max="{{ now()->year + 1 }}" @endif>
            @error($field)<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>
    </div>
@endforeach

<div class="row mb-3">
    <label for="status" class="col-sm-2 col-form-label">Status</label>
    <div class="form-group col-sm-10">
        <select id="status" name="status" class="form-control @error('status') is-invalid @enderror">
            <option value="{{ \App\Models\Vehicle::STATUS_ACTIVE }}" {{ $status === \App\Models\Vehicle::STATUS_ACTIVE ? 'selected' : '' }}>Aktif</option>
            <option value="{{ \App\Models\Vehicle::STATUS_INACTIVE }}" {{ $status === \App\Models\Vehicle::STATUS_INACTIVE ? 'selected' : '' }}>Nonaktif</option>
        </select>
        @error('status')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>
</div>

<div class="row">
    <div class="col-sm-10 offset-sm-2">
        <button type="submit" class="btn btn-info waves-effect waves-light">{{ $submitLabel }}</button>
        <a href="{{ route('vehicle.all') }}" class="btn btn-light">Batal</a>
    </div>
</div>
