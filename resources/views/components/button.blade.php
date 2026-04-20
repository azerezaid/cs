@props(['type' => 'submit'])

<button type="{{ $type }}" {{ $attributes->merge(["class" => "inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#1b1b18] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#333333] focus:outline-none focus:ring-2 focus:ring-[#1b1b18]/30"] ) }}>
    {{ $slot }}
</button>