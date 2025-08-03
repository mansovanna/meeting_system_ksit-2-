{{-- resources/views/components/badge.blade.php --}}
@props(['color' => 'gray', 'text' => ''])

@php
    $bg = "bg-{$color}-100";
    $textColor = "text-{$color}-700";
    $border = "border-{$color}-500";
    $ping = "bg-{$color}-400";
    $dot = "bg-{$color}-500";
@endphp

<span class="inline-block px-2 py-1 relative text-xs {{ $bg }} {{ $textColor }} rounded-full border {{ $border }}">
    <span>{{ $text }}</span>
    <div class="size-3 rounded-full absolute -top-1 -right-1">
        <span class="absolute inline-flex h-full w-full animate-ping rounded-full {{ $ping }} opacity-75"></span>
        <span class="relative inline-flex size-3 rounded-full {{ $dot }}"></span>
    </div>
</span>
