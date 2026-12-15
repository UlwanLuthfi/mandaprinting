@props([
    'status',
])

@php
    $styles = match ($status) {
        'Menunggu Konfirmasi' => 'bg-[#FDF0C9] text-[#7A4F00] border-[#E8CF82]',
        'Dikonfirmasi' => 'bg-[#DBEAFE] text-[#1E40AF] border-[#93C5FD]',
        'Diproses' => 'bg-[#F3E8FF] text-[#6B21A8] border-[#D8B4FE]',
        'Selesai' => 'bg-[#D8F3E2] text-[#14532D] border-[#86EFAC]',
        'Dibatalkan' => 'bg-[#FEE2E2] text-[#991B1B] border-[#FCA5A5]',
        default => 'bg-surface-tint text-navy-900 border-border-subtle',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-semibold whitespace-nowrap {$styles}"]) }}>
    @if ($status === 'Selesai')
        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 16 16" fill="none" aria-hidden="true">
            <path d="M3.5 8.5L6.5 11.5L12.5 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    @elseif ($status === 'Dibatalkan')
        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 16 16" fill="none" aria-hidden="true">
            <path d="M4.5 4.5L11.5 11.5M11.5 4.5L4.5 11.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg>
    @elseif ($status === 'Diproses')
        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 16 16" fill="none" aria-hidden="true">
            <circle cx="8" cy="8" r="5" stroke="currentColor" stroke-width="1.8" stroke-dasharray="6 3"/>
        </svg>
    @elseif ($status === 'Dikonfirmasi')
        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 16 16" fill="none" aria-hidden="true">
            <circle cx="8" cy="8" r="5" stroke="currentColor" stroke-width="1.8"/>
            <path d="M6 8L7.5 9.5L10.5 6.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    @else
        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 16 16" fill="none" aria-hidden="true">
            <circle cx="8" cy="8" r="5" stroke="currentColor" stroke-width="1.8"/>
            <path d="M8 5.2V8.2L10 9.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
        </svg>
    @endif
    <span>{{ $status }}</span>
</span>
