@props([
'label',
'name',
'type' => 'text',
'icon' => null,
'placeholder' => null,
'value' => null,
'autocomplete' => null,
])

<div class="mb-3">
    <label for="{{ $name }}" class="form-label">
        @if($icon)
        <i class="bi bi-{{ $icon }} me-2"></i>
        @endif
        <span>{{ $label }}</span>
    </label>
    <input
        type="{{ $type }}"
        class="form-control @error($name) is-invalid @enderror"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ $type === 'password' ? '' : ($value ?? old($name)) }}"
        placeholder="{{ $placeholder }}"
        autocomplete="{{ $autocomplete ?? $name }}"
        {{ $attributes }}>
    @error($name)
    <div class="invalid-feedback d-block">
        {{ $message }}
    </div>
    @enderror
</div>