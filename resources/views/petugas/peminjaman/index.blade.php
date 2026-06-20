@extends('layouts.app')
@section('title', 'Pinjam Buku')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Pinjam Buku</h1>
    <p class="text-sm text-gray-500 mt-0.5">Catat peminjaman buku untuk anggota</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Form Card --}}
    <div class="lg:col-span-1">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-gray-700">Form Peminjaman</h2>
                <span class="text-xs text-gray-400">Maks {{ $maksPinjaman }} buku/anggota</span>
            </div>
            <form method="POST" action="{{ route('petugas.peminjaman.proses') }}" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Anggota</label>
                    <select name="anggota_id" required
                            class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white">
                        <option value="">Pilih Anggota</option>
                        @foreach ($anggotaList as $anggota)
                            <option value="{{ $anggota->id }}">{{ $anggota->kode }} &nbsp;{{ $anggota->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Buku</label>
                    <select name="buku_id" required
                            class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white">
                        <option value="">Pilih Buku</option>
                        @foreach ($bukuList as $buku)
                            <option value="{{ $buku->id }}">{{ $buku->kode }} &nbsp;{{ $buku->judul }} (stok: {{ $buku->stok }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="pt-1">
                    <button type="submit"
                            class="w-full bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium py-2.5 rounded-lg transition-colors">
                        Proses Pinjam
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Active Loans Table --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between gap-4 flex-wrap">
                <h2 class="text-sm font-semibold text-gray-700">Peminjaman Aktif</h2>
                <form method="GET" action="{{ route('petugas.peminjaman.index') }}" class="flex items-center gap-2">
                    <input type="search" name="cari" value="{{ $cari }}" placeholder="Cari anggota, buku..."
                           class="px-3 py-1.5 border border-gray-200 rounded-lg text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition w-44">
                    <button type="submit" class="px-3 py-1.5 bg-blue-700 hover:bg-blue-800 text-white text-xs font-medium rounded-lg transition-colors">Cari</button>
                    @if($cari)
                        <a href="{{ route('petugas.peminjaman.index') }}" class="px-3 py-1.5 border border-gray-200 hover:bg-gray-50 text-gray-500 text-xs font-medium rounded-lg transition-colors">Reset</a>
                    @endif
                    <span class="text-xs text-gray-400">{{ $peminjamanAktif->total() }} dipinjam</span>
                </form>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Anggota</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Buku</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Tgl Pinjam</th>
                            <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Tgl Kembali</th>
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
                                    <span class="{{ $item->terlambat ? 'text-red-600 font-semibold' : 'text-gray-600' }}">
                                        {{ $item->tgl_kembali_rencana->format('d/m/Y') }}
                                    </span>
                                    @if($item->terlambat)
                                        <span class="ml-1 text-xs bg-red-100 text-red-600 px-1.5 py-0.5 rounded">Terlambat</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-16 text-center">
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
    </div>

</div>
@endsection
