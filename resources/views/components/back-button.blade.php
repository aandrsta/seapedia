@props([
    'href' => null,
    'label' => 'Kembali'
])

@php
    $fallbackUrl = ($href && $href !== '#') ? $href : url()->previous();
@endphp

<a href="{{ $fallbackUrl }}"
   onclick="if (document.referrer && document.referrer.indexOf(window.location.host) !== -1 && document.referrer !== window.location.href) { event.preventDefault(); window.history.back(); }"
   {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-sand-100/80 hover:bg-sand-200 text-teal-700 hover:text-teal-800 font-bold text-xs rounded-xl shadow-xs border border-sand-300/60 transition-all duration-200 active:scale-95 group cursor-pointer']) }}>
    <svg class="w-4 h-4 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
    </svg>
    <span>{{ $slot->isEmpty() ? $label : $slot }}</span>
</a>
