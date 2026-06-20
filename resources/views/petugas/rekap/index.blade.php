@extends('layouts.app')
@section('title', 'Rekap Peminjaman')

@section('content')

<div class="mb-6 flex items-start justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Rekap Peminjaman</h1>
        <p class="text-sm text-gray-500 mt-0.5">Riwayat seluruh transaksi peminjaman</p>
    </div>
    <a href="{{ route('petugas.rekap.export', request()->only('dari', 'sampai', 'cari')) }}"
       class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors shrink-0">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        Export CSV
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between gap-4 flex-wrap">
        <h2 class="text-sm font-semibold text-gray-700">Hasil Rekap</h2>
        <span class="text-xs text-gray-400">{{ $rekapList->total() }} transaksi</span>
    </div>
    <form method="GET" action="{{ route('petugas.rekap.index') }}">
        <div class="px-6 py-3 border-b border-gray-100 flex flex-wrap items-center gap-3">
            <span class="text-xs text-gray-500">Periode:</span>
            <input type="date" name="dari" value="{{ request('dari') }}"
                   class="px-3 py-1.5 border border-gray-200 rounded-lg text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
            <span class="text-xs text-gray-400">s/d</span>
            <input type="date" name="sampai" value="{{ request('sampai') }}"
                   class="px-3 py-1.5 border border-gray-200 rounded-lg text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
            <input type="search" name="cari" value="{{ $cari }}" placeholder="Cari nama, buku..."
                   class="px-3 py-1.5 border border-gray-200 rounded-lg text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition w-44">
            <button type="submit"
                    class="px-3 py-1.5 bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium rounded-lg transition-colors">
                Terapkan
            </button>
            @if(request('dari') || request('sampai') || $cari)
                <a href="{{ route('petugas.rekap.index') }}"
                   class="px-3 py-1.5 border border-gray-200 hover:bg-gray-50 text-gray-600 text-sm font-medium rounded-lg transition-colors">
                    Reset
                </a>
            @endif
        </div>
    </form>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Anggota</th>
                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Buku</th>
                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide whitespace-nowrap">Tgl Pinjam</th>
                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide whitespace-nowrap">Tgl Kembali</th>
                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Status</th>
                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Denda</th>
                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">WA</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($rekapList as $item)
                    @php $tglKembali = $item->tgl_kembali_aktual ?? $item->tgl_kembali_rencana; @endphp
                    <tr class="hover:bg-gray-50/60 transition-colors {{ ($item->status === 'dipinjam' && $item->terlambat) ? 'bg-red-50/40' : '' }}">
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-800">{{ $item->anggota->nama }}</div>
                            <div class="text-xs text-gray-400 font-mono mt-0.5">{{ $item->anggota->kode }}</div>
                        </td>
                        <td class="px-6 py-4 max-w-[200px]">
                            <div class="font-medium text-gray-800 truncate">{{ $item->buku->judul }}</div>
                            <div class="text-xs text-gray-400 font-mono mt-0.5">{{ $item->buku->kode }}</div>
                        </td>
                        <td class="px-6 py-4 text-gray-600 whitespace-nowrap">
                            {{ $item->tgl_pinjam->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4">
                            @if ($item->hari_terlambat > 0)
                                <div class="flex items-center gap-2 whitespace-nowrap">
                                    <span class="text-red-600 font-medium">{{ $tglKembali->format('d/m/Y') }}</span>
                                    <span class="text-xs bg-red-100 text-red-600 px-1.5 py-0.5 rounded font-medium">+{{ $item->hari_terlambat }} hari</span>
                                </div>
                            @else
                                <span class="text-gray-600 whitespace-nowrap">{{ $tglKembali->format('d/m/Y') }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <x-badge :status="$item->status" />
                        </td>
                        <td class="px-6 py-4">
                            @if ($item->denda)
                                <div class="font-medium text-red-600">Rp {{ number_format($item->denda->jumlah, 0, ',', '.') }}</div>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if ($item->anggota->nomor_wa)
                                <a href="https://wa.me/{{ $item->anggota->nomor_wa }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1.5 text-green-600 hover:text-green-700 transition-colors">
                                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                    </svg>
                                    <span class="text-xs font-mono">{{ $item->anggota->nomor_wa }}</span>
                                </a>
                            @else
                                <span class="text-gray-300">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-16 text-center">
                            <p class="text-sm text-gray-400">Tidak ada data rekap.</p>
                            @if(request('dari') || request('sampai') || $cari)
                                <a href="{{ route('petugas.rekap.index') }}" class="text-xs text-blue-500 hover:underline mt-1 inline-block">Hapus filter</a>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$rekapList" :per-page="$perPage" />
</div>

@endsection
