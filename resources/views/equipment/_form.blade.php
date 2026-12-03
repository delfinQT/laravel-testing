@php
    $statuses = ['available' => 'Available', 'in_use' => 'In use', 'repair' => 'Under repair'];
@endphp

<div class="mb-3">
    <label for="name" class="form-label">Name</label>
    <input type="text" id="name" name="name" value="{{ old('name', $equipment->name) }}"
        class="form-control @error('name') is-invalid @enderror">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="serial_number" class="form-label">Serial number</label>
    <input type="text" id="serial_number" name="serial_number" value="{{ old('serial_number', $equipment->serial_number) }}"
        class="form-control @error('serial_number') is-invalid @enderror">
    @error('serial_number')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="category" class="form-label">Category</label>
    <input type="text" id="category" name="category" value="{{ old('category', $equipment->category) }}"
        class="form-control @error('category') is-invalid @enderror">
    @error('category')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="status" class="form-label">Status</label>
    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
        @foreach ($statuses as $value => $label)
            <option value="{{ $value }}" @selected(old('status', $equipment->status ?? 'available') === $value)>
                {{ $label }}
            </option>
        @endforeach
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="purchased_at" class="form-label">Purchased</label>
    <input type="date" id="purchased_at" name="purchased_at"
        value="{{ old('purchased_at', $equipment->purchased_at?->format('Y-m-d')) }}"
        class="form-control @error('purchased_at') is-invalid @enderror">
    @error('purchased_at')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="notes" class="form-label">Notes</label>
    <textarea id="notes" name="notes" rows="3"
        class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $equipment->notes) }}</textarea>
    @error('notes')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>