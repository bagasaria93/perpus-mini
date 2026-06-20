@props(['status'])

@php
    $map = [
        'Tersedia'     => 'bg-green-100 text-green-800',
        'Habis'        => 'bg-red-100 text-red-800',
        'dikembalikan' => 'bg-green-100 text-green-800',
        'dipinjam'     => 'bg-red-100 text-red-800',
        'lunas'        => 'bg-green-100 text-green-800',
        'belum_lunas'  => 'bg-red-100 text-red-800',
    ];
    $class = $map[$status] ?? 'bg-gray-100 text-gray-800';
    $label = match($status) {
        'dikembalikan' => 'Dikembalikan',
        'dipinjam'     => 'Dipinjam',
        'lunas'        => 'Lunas',
        'belum_lunas'  => 'Belum Lunas',
        default        => $status,
    };
@endphp

<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $class }}">
    {{ $label }}
</span>
