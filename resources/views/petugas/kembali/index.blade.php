@extends('layouts.app')
@section('title', 'Kembalikan Buku')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Kembalikan Buku</h1>
    <p class="text-sm text-gray-500 mt-0.5">Proses pengembalian buku yang sedang dipinjam</p>
</div>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between gap-4 flex-wrap">
        <h2 class="text-sm font-semibold text-gray-700">Daftar Peminjaman Aktif</h2>
        <form method="GET" action="{{ route('petugas.kembali.index') }}" class="flex items-center gap-2">
            <input type="search" name="cari" value="{{ $cari }}" placeholder="Cari anggota, buku..."
                   class="px-3 py-1.5 border border-gray-200 rounded-lg text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition w-48">
            <button type="submit" class="px-3 py-1.5 bg-blue-700 hover:bg-blue-800 text-white text-xs font-medium rounded-lg transition-colors">Cari</button>
            @if($cari)
                <a href="{{ route('petugas.kembali.index') }}" class="px-3 py-1.5 border border-gray-200 hover:bg-gray-50 text-gray-500 text-xs font-medium rounded-lg transition-colors">Reset</a>
            @endif
            <span class="text-xs text-gray-400">{{ $peminjamanAktif->total() }} belum dikembalikan</span>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Anggota</th>
                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Buku</th>
                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Tgl Pinjam</th>
                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Tgl Kembali Rencana</th>
                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($peminjamanAktif as $item)
                    <tr class="hover:bg-gray-50/60 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-800">{{ $item->anggota->nama }}</div>
                            <div class="text-xs text-gray-400 font-mono mt-0.5">{{ $item->anggota->kode }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-800">{{ $item->buku->judul }}</div>
                            <div class="text-xs text-gray-400 font-mono mt-0.5">{{ $item->buku->kode }}</div>
                        </td>
                        <td class="px-6 py-4 text-gray-600">{{ $item->tgl_pinjam->format('d/m/Y') }}</td>
                        <td class="px-6 py-4">
                            @if ($item->terlambat)
                                <div class="flex items-center gap-1.5">
                                    <span class="font-semibold text-red-600">{{ $item->tgl_kembali_rencana->format('d/m/Y') }}</span>
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-red-100 text-red-700">
                                        Terlambat
                                    </span>
                                </div>
                            @else
                                <span class="text-gray-600">{{ $item->tgl_kembali_rencana->format('d/m/Y') }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div x-data="{ konfirmasi: false }">
                                <button @click="konfirmasi = true"
                                        class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-medium text-green-700 bg-green-50 hover:bg-green-100 rounded-md transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Kembalikan
                                </button>
                                <div x-show="konfirmasi" x-cloak
                                     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
                                    <div class="bg-white rounded-xl shadow-xl w-full max-w-sm" @click.stop>
                                        <div class="p-6">
                                            <h3 class="text-base font-semibold text-gray-800">Konfirmasi Pengembalian</h3>
                                            <p class="text-sm text-gray-500 mt-1">
                                                Kembalikan buku <span class="font-medium text-gray-700">{{ $item->buku->judul }}</span> dari <span class="font-medium text-gray-700">{{ $item->anggota->nama }}</span>?
                                            </p>
                                            @if ($item->terlambat)
                                                <p class="mt-2 text-sm text-red-600 bg-red-50 rounded-lg px-3 py-2">
                                                    Buku terlambat, denda akan dihitung otomatis.
                                                </p>
                                            @else
                                                <p class="mt-2 text-sm text-green-600 bg-green-50 rounded-lg px-3 py-2">
                                                    Pengembalian tepat waktu, tidak ada denda.
                                                </p>
                                            @endif
                                        </div>
                                        <div class="px-6 py-4 border-t border-gray-100 flex justify-end gap-3">
                                            <button @click="konfirmasi = false"
                                                    class="px-4 py-2 text-sm font-medium text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                                                Batal
                                            </button>
                                            <form method="POST" action="{{ route('petugas.kembali.proses') }}">
                                                @csrf
                                                <input type="hidden" name="peminjaman_id" value="{{ $item->id }}">
                                                <button type="submit"
                                                        class="px-4 py-2 text-sm font-medium bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors">
                                                    Ya, Kembalikan
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center">
                            <p class="text-sm text-gray-400">
                                @if($cari) Tidak ada hasil untuk "{{ $cari }}". @else Tidak ada peminjaman aktif. @endif
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$peminjamanAktif" :per-page="$perPage" />
</div>

@endsection
