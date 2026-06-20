@props(['label', 'value', 'color' => 'blue', 'icon'])

@php
    $colorMap = [
        'blue'   => 'bg-blue-100 text-blue-700',
        'green'  => 'bg-green-100 text-green-700',
        'yellow' => 'bg-yellow-100 text-yellow-700',
        'red'    => 'bg-red-100 text-red-700',
    ];
    $colorClass = $colorMap[$color] ?? $colorMap['blue'];
@endphp

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
    <div class="w-12 h-12 rounded-lg flex items-center justify-center {{ $colorClass }} shrink-0">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"/>
        </svg>
    </div>
    <div>
        <p class="text-sm text-gray-500">{{ $label }}</p>
        <p class="text-2xl font-bold text-gray-800">{{ $value }}</p>
    </div>
</div>
