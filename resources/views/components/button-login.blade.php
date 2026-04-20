@props(['type' => 'submit'])

<button type="{{ $type }}" {{ $attributes->merge(['class' => 'btn btn-primary w-100 py-2 d-flex align-items-center justify-content-center gap-2']) }}>
    <i class="bi bi-box-arrow-in-right"></i>
    {{ $slot }}
</button>