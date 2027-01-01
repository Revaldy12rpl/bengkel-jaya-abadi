@php
    $status = old('status', $mechanic->status ?? \App\Models\Mechanic::STATUS_ACTIVE);
@endphp

<div class="row mb-3">
    <label for="user_id" class="col-sm-2 col-form-label">Akun Login</label>
    <div class="form-group col-sm-10">
        <select id="user_id" name="user_id" class="form-control @error('user_id') is-invalid @enderror">
            <option value="">-- Tanpa Akun Login --</option>
            @foreach($akunMekanik as $akun)
                <option value="{{ $akun->id }}" {{ (string) old('user_id', $mechanic->user_id ?? '') === (string) $akun->id ? 'selected' : '' }}>
                    {{ $akun->name }} ({{ $akun->username }})
                </option>
            @endforeach
        </select>
        @error('user_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>
</div>

@foreach([
    'nama' => ['Nama Mekanik', 'text'],
    'telepon' => ['Telepon', 'text'],
] as $field => [$label, $type])
    <div class="row mb-3">
        <label for="{{ $field }}" class="col-sm-2 col-form-label">{{ $label }}</label>
        <div class="form-group col-sm-10">
            <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" class="form-control @error($field) is-invalid @enderror" value="{{ old($field, $mechanic->$field ?? '') }}" @if($field === 'nama') maxlength="100" @else maxlength="20" @endif>
            @error($field)<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>
    </div>
@endforeach

<div class="row mb-3">
    <label for="alamat" class="col-sm-2 col-form-label">Alamat</label>
    <div class="form-group col-sm-10">
        <textarea id="alamat" name="alamat" rows="3" maxlength="255" class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $mechanic->alamat ?? '') }}</textarea>
        @error('alamat')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>
</div>

<div class="row mb-3">
    <label for="mechanic_status" class="col-sm-2 col-form-label">Status</label>
    <div class="form-group col-sm-10">
        <select id="mechanic_status" name="status" class="form-control @error('status') is-invalid @enderror">
            <option value="{{ \App\Models\Mechanic::STATUS_ACTIVE }}" {{ $status === \App\Models\Mechanic::STATUS_ACTIVE ? 'selected' : '' }}>Aktif</option>
            <option value="{{ \App\Models\Mechanic::STATUS_INACTIVE }}" {{ $status === \App\Models\Mechanic::STATUS_INACTIVE ? 'selected' : '' }}>Nonaktif</option>
        </select>
        @error('status')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>
</div>

<div class="row">
    <div class="col-sm-10 offset-sm-2">
        <button type="submit" class="btn btn-info waves-effect waves-light">{{ $submitLabel }}</button>
        <a href="{{ route('mechanic.all') }}" class="btn btn-light">Batal</a>
    </div>
</div>
