@props([
    'sidebar' => false,
])

@php
    $appName = trim((string) config('app.name', 'Laravel'));
    $parts = preg_split('/\s+/', $appName, -1, PREG_SPLIT_NO_EMPTY);
    $lastWord = count($parts) > 1 ? array_pop($parts) : null;
    $prefix = implode(' ', $parts);
@endphp

@if ($sidebar)
    <flux:sidebar.brand {{ $attributes->class('group') }}>
        <x-slot name="logo">
            <x-app-logo-icon class="size-5.5 group-hover:text-accent-content" />
        </x-slot>
        <x-slot name="name">
            @if ($lastWord)
                <span class="font-normal text-lg! group-hover:text-accent-content">{{ $prefix }}</span> <span
                    class="font-bold text-lg! group-hover:text-accent-content">{{ $lastWord }}</span>
            @else
                <span class="font-bold text-lg!">{{ $prefix }}</span>
            @endif
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand {{ $attributes->class('group') }}>
        <x-slot name="logo">
            <x-app-logo-icon class="size-5.5 fill-current group-hover:text-accent-content" />
        </x-slot>
        <x-slot name="name">
            @if ($lastWord)
                <span class="font-normal text-lg! group-hover:text-accent-content">{{ $prefix }}</span> <span
                    class="font-bold text-lg! group-hover:text-accent-content">{{ $lastWord }}</span>
            @else
                <span class="font-bold text-lg! group-hover:text-accent-content">{{ $prefix }}</span>
            @endif
        </x-slot>
    </flux:brand>
@endif
