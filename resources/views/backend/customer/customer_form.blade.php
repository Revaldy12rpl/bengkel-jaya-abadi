@php
    $status = old('status', $customer->status ?? 1);
@endphp

@foreach(['name' => 'Name', 'mobile_no' => 'Mobile Number', 'email' => 'Email', 'address' => 'Address'] as $field => $label)
    <div class="row mb-3">
        <label for="{{ $field }}" class="col-sm-2 col-form-label">{{ $label }}</label>
        <div class="form-group col-sm-10">
            <input id="{{ $field }}" name="{{ $field }}" class="form-control @error($field) is-invalid @enderror" type="{{ $field === 'email' ? 'email' : 'text' }}" value="{{ old($field, $customer->$field ?? '') }}">
            @error($field)<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>
    </div>
@endforeach

<div class="row mb-3">
    <label for="customer_image" class="col-sm-2 col-form-label">Customer Photo</label>
    <div class="form-group col-sm-10">
        <input id="customer_image" name="customer_image" class="form-control @error('customer_image') is-invalid @enderror" type="file" accept="image/jpeg,image/png,image/webp">
        @error('customer_image')<span class="invalid-feedback">{{ $message }}</span>@enderror
        @if($customer && $customer->customer_image)
            <div class="mt-2"><img src="{{ asset('upload/customer_images/'.$customer->customer_image) }}" alt="Current customer photo" width="96" height="96" style="object-fit: cover;"></div>
        @endif
        <small class="form-text text-muted">JPG, JPEG, PNG, atau WebP; maksimum 2 MB.</small>
    </div>
</div>

<div class="row mb-3">
    <label for="status" class="col-sm-2 col-form-label">Status</label>
    <div class="form-group col-sm-10">
        <select id="status" name="status" class="form-control @error('status') is-invalid @enderror">
            <option value="1" {{ (string) $status === '1' ? 'selected' : '' }}>Active</option>
            <option value="0" {{ (string) $status === '0' ? 'selected' : '' }}>Inactive</option>
        </select>
        @error('status')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>
</div>

<div class="row">
    <div class="col-sm-10 offset-sm-2">
        <button type="submit" class="btn btn-info waves-effect waves-light">{{ $submitLabel }}</button>
        <a href="{{ route('customer.all') }}" class="btn btn-light">Cancel</a>
    </div>
</div>