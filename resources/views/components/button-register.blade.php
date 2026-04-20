@props(['type' => 'submit'])

<button type="{{ $type }}" {{ $attributes->merge(['class' => 'btn btn-success w-100 py-2 d-flex align-items-center justify-content-center gap-2']) }}>
    <i class="bi bi-person-plus"></i>
    {{ $slot }}
</button>