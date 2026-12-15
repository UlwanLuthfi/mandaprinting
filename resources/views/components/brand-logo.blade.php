@props([
    'size' => 'md',
])

@php
    $isSmall = $size === 'sm';
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 select-none']) }}>
    <span class="inline-flex flex-col items-start leading-none rounded-md bg-white px-2 py-1 border border-border-subtle">
        <span class="{{ $isSmall ? 'text-[10px]' : 'text-[11px]' }} font-extrabold tracking-tight text-pink-500">manda</span>
        <span class="{{ $isSmall ? 'text-[11px]' : 'text-xs' }} font-extrabold tracking-tight text-navy-900 -mt-0.5">printing</span>
    </span>
    {{ $slot }}
</span>
