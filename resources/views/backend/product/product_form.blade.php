@php
    $currentProduct = $product ?? null;
@endphp

@foreach([
    'supplier_id' => ['label' => 'Supplier', 'options' => $suppliers],
    'unit_id' => ['label' => 'Unit', 'options' => $units],
    'category_id' => ['label' => 'Category', 'options' => $categories],
] as $field => $select)
<div class="row mb-3">
    <label for="{{ $field }}" class="col-sm-2 col-form-label">{{ $select['label'] }}</label>
    <div class="form-group col-sm-10">
        <select id="{{ $field }}" name="{{ $field }}" class="form-control @error($field) is-invalid @enderror" required>
            <option value="">Select {{ strtolower($select['label']) }}</option>
            @foreach($select['options'] as $option)
                <option value="{{ $option->id }}" {{ (string) old($field, $currentProduct?->{$field}) === (string) $option->id ? 'selected' : '' }}>
                    {{ $option->name }}
                </option>
            @endforeach
        </select>
        @error($field)<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>
</div>
@endforeach

<div class="row mb-3">
    <label for="name" class="col-sm-2 col-form-label">Product Name</label>
    <div class="form-group col-sm-10">
        <input id="name" name="name" value="{{ old('name', $currentProduct?->name) }}" class="form-control @error('name') is-invalid @enderror" type="text">
        @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>
</div>

<div class="row mb-3">
    <label for="quantity" class="col-sm-2 col-form-label">Quantity</label>
    <div class="form-group col-sm-10">
        <input id="quantity" name="quantity" value="{{ old('quantity', $currentProduct?->quantity ?? 0) }}" class="form-control @error('quantity') is-invalid @enderror" type="number" step="any" min="0" required>
        @error('quantity')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>
</div>

<div class="row mb-3">
    <label for="status" class="col-sm-2 col-form-label">Status</label>
    <div class="form-group col-sm-10">
        <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
            <option value="1" {{ (string) old('status', $currentProduct?->status ?? 1) === '1' ? 'selected' : '' }}>Active</option>
            <option value="0" {{ (string) old('status', $currentProduct?->status ?? 1) === '0' ? 'selected' : '' }}>Inactive</option>
        </select>
        @error('status')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>
</div>

<button type="submit" class="btn btn-info waves-effect waves-light">{{ $buttonText }}</button>
<a href="{{ route('product.all') }}" class="btn btn-light">Cancel</a>
