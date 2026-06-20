@extends('layouts.app')
@section('title', 'Denda')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Denda</h1>
    <p class="text-sm text-gray-500 mt-0.5">Kelola denda keterlambatan pengembalian buku</p>
</div>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between gap-4 flex-wrap">
        <h2 class="text-sm font-semibold text-gray-700">Daftar Denda</h2>
        <form method="GET" action="{{ route('petugas.denda.index') }}" class="flex items-center gap-2 flex-wrap">
            <select name="status" onchange="this.form.submit()"
                    class="px-3 py-1.5 border border-gray-200 rounded-lg text-xs text-gray-700 focus:outline-none focus:ring-1 focus:ring-blue-500 bg-white cursor-pointer">
                <option value="belum_lunas" {{ $status === 'belum_lunas' ? 'selected' : '' }}>Belum Lunas</option>
                <option value="lunas" {{ $status === 'lunas' ? 'selected' : '' }}>Lunas</option>
                <option value="semua" {{ $status === 'semua' ? 'selected' : '' }}>Semua</option>
            </select>
            <input type="search" name="cari" value="{{ $cari }}" placeholder="Cari anggota, buku..."
                   class="px-3 py-1.5 border border-gray-200 rounded-lg text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition w-48">
            <button type="submit" class="px-3 py-1.5 bg-blue-700 hover:bg-blue-800 text-white text-xs font-medium rounded-lg transition-colors">Cari</button>
            @if($cari)
                <a href="{{ route('petugas.denda.index', ['status' => $status]) }}" class="px-3 py-1.5 border border-gray-200 hover:bg-gray-50 text-gray-500 text-xs font-medium rounded-lg transition-colors">Reset</a>
            @endif
            <span class="text-xs text-gray-400">{{ $dendaList->total() }} denda</span>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Anggota</th>
                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Buku</th>
                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Tgl Kembali Rencana</th>
                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Tgl Kembali Aktual</th>
                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Jumlah Denda</th>
                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Status</th>
                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($dendaList as $denda)
                    <tr class="hover:bg-gray-50/60 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-800">{{ $denda->peminjaman->anggota->nama }}</div>
                            <div class="text-xs text-gray-400 font-mono mt-0.5">{{ $denda->peminjaman->anggota->kode }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-800">{{ $denda->peminjaman->buku->judul }}</div>
                            <div class="text-xs text-gray-400 font-mono mt-0.5">{{ $denda->peminjaman->buku->kode }}</div>
                        </td>
                        <td class="px-6 py-4 text-gray-600">{{ $denda->peminjaman->tgl_kembali_rencana->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $denda->peminjaman->tgl_kembali_aktual?->format('d/m/Y') ?? '-' }}</td>
                        <td class="px-6 py-4">
                            <span class="font-semibold text-red-600">Rp {{ number_format($denda->jumlah, 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-4"><x-badge :status="$denda->status" /></td>
                        <td class="px-6 py-4">
                            @if($denda->status === 'belum_lunas')
                                <div x-data="{ konfirmasi: false }">
                                    <button @click="konfirmasi = true"
                                            class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-medium text-green-700 bg-green-50 hover:bg-green-100 rounded-md transition-colors">
                                        Tandai Lunas
                                    </button>
                                    <div x-show="konfirmasi" x-cloak
                                         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
                                        <div class="bg-white rounded-xl shadow-xl w-full max-w-sm" @click.stop>
                                            <div class="p-6">
                                                <h3 class="text-base font-semibold text-gray-800">Tandai Denda Lunas</h3>
                                                <p class="text-sm text-gray-500 mt-1">
                                                    Konfirmasi pelunasan denda atas nama <span class="font-medium text-gray-700">{{ $denda->peminjaman->anggota->nama }}</span>?
                                                </p>
                                                <div class="mt-3 bg-gray-50 rounded-lg px-4 py-3 flex items-center justify-between">
                                                    <span class="text-sm text-gray-500">Jumlah denda</span>
                                                    <span class="text-sm font-bold text-gray-800">Rp {{ number_format($denda->jumlah, 0, ',', '.') }}</span>
                                                </div>
                                            </div>
                                            <div class="px-6 py-4 border-t border-gray-100 flex justify-end gap-3">
                                                <button @click="konfirmasi = false"
                                                        class="px-4 py-2 text-sm font-medium text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                                                    Batal
                                                </button>
                                                <form method="POST" action="{{ route('petugas.denda.lunas', $denda->id) }}">
                                                    @csrf
                                                    <button type="submit"
                                                            class="px-4 py-2 text-sm font-medium bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors">
                                                        Ya, Lunas
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <span class="text-xs text-gray-400">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-16 text-center">
                            <p class="text-sm text-gray-400">Tidak ada denda yang ditemukan.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$dendaList" :per-page="$perPage" />
</div>

@endsection
