@extends('layouts.app')
@section('title', 'Buku')

@section('content')
<div x-data="{
    modalTambah: false,
    modalEdit: false,
    editId: null, editJudul: '', editPengarang: '', editStok: 1,
    bukaEdit(id, judul, pengarang, stok) {
        this.editId = id;
        this.editJudul = judul;
        this.editPengarang = pengarang;
        this.editStok = stok;
        this.modalEdit = true;
    }
}">

    <div class="mb-6 flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Manajemen Buku</h1>
            <p class="text-sm text-gray-500 mt-0.5">Kelola koleksi buku perpustakaan</p>
        </div>
        <button @click="modalTambah = true"
                class="inline-flex items-center gap-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Buku
        </button>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between gap-4 flex-wrap">
            <h2 class="text-sm font-semibold text-gray-700">Daftar Buku</h2>
            <form method="GET" action="{{ route('petugas.buku.index') }}" class="flex items-center gap-2 flex-wrap">
                <input type="search" name="cari" value="{{ $cari }}" placeholder="Cari judul, pengarang..."
                       class="px-3 py-1.5 border border-gray-200 rounded-lg text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition w-52">
                <button type="submit" class="px-3 py-1.5 bg-blue-700 hover:bg-blue-800 text-white text-xs font-medium rounded-lg transition-colors">Cari</button>
                @if($cari)
                    <a href="{{ route('petugas.buku.index') }}" class="px-3 py-1.5 border border-gray-200 hover:bg-gray-50 text-gray-500 text-xs font-medium rounded-lg transition-colors">Reset</a>
                @endif
                <span class="text-xs text-gray-400">{{ $bukuList->total() }} buku</span>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Kode</th>
                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Judul</th>
                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Pengarang</th>
                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Stok</th>
                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Status</th>
                        <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($bukuList as $buku)
                        <tr class="hover:bg-gray-50/60 transition-colors">
                            <td class="px-6 py-4 font-mono text-xs text-gray-400">{{ $buku->kode }}</td>
                            <td class="px-6 py-4 font-medium text-gray-800">{{ $buku->judul }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $buku->pengarang }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $buku->stok }}</td>
                            <td class="px-6 py-4"><x-badge :status="$buku->status" /></td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <button @click="bukaEdit({{ $buku->id }}, @js($buku->judul), @js($buku->pengarang), {{ $buku->stok }})"
                                            class="inline-flex items-center px-3 py-1 text-xs font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 rounded-md transition-colors">
                                        Edit
                                    </button>
                                    <div x-data="{ konfirmasi: false }">
                                        <button @click="konfirmasi = true"
                                                class="inline-flex items-center px-3 py-1 text-xs font-medium text-red-700 bg-red-50 hover:bg-red-100 rounded-md transition-colors">
                                            Hapus
                                        </button>
                                        <div x-show="konfirmasi" x-cloak
                                             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
                                            <div class="bg-white rounded-xl shadow-xl w-full max-w-sm" @click.stop>
                                                <div class="p-6">
                                                    <h3 class="text-base font-semibold text-gray-800">Hapus Buku</h3>
                                                    <p class="text-sm text-gray-500 mt-1">
                                                        Yakin ingin menghapus <span class="font-medium text-gray-700">{{ $buku->judul }}</span>?
                                                    </p>
                                                </div>
                                                <div class="px-6 py-4 border-t border-gray-100 flex justify-end gap-3">
                                                    <button @click="konfirmasi = false"
                                                            class="px-4 py-2 text-sm font-medium text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                                                        Batal
                                                    </button>
                                                    <form method="POST" action="{{ route('petugas.buku.hapus', $buku->id) }}">
                                                        @csrf @method('DELETE')
                                                        <button type="submit"
                                                                class="px-4 py-2 text-sm font-medium bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <p class="text-sm text-gray-400">
                                    @if($cari) Tidak ada buku dengan kata kunci "{{ $cari }}". @else Belum ada data buku. @endif
                                </p>
                                @if($cari)
                                    <a href="{{ route('petugas.buku.index') }}" class="text-xs text-blue-500 hover:underline mt-1 inline-block">Hapus filter</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$bukuList" :per-page="$perPage" />
    </div>

    {{-- Modal Tambah --}}
    <div x-show="modalTambah" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md" @click.stop>
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-base font-semibold text-gray-800">Tambah Buku Baru</h3>
                <button @click="modalTambah = false" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <form method="POST" action="{{ route('petugas.buku.simpan') }}">
                @csrf
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Judul Buku</label>
                        <input type="text" name="judul" required placeholder="Masukkan judul buku"
                               class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Pengarang</label>
                        <input type="text" name="pengarang" required placeholder="Nama pengarang"
                               class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Stok</label>
                        <input type="number" name="stok" min="0" value="1" required
                               class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-gray-100 flex justify-end gap-3">
                    <button type="button" @click="modalTambah = false"
                            class="px-4 py-2 text-sm font-medium text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-4 py-2 text-sm font-medium bg-blue-700 hover:bg-blue-800 text-white rounded-lg transition-colors">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit --}}
    <div x-show="modalEdit" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md" @click.stop>
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-base font-semibold text-gray-800">Edit Buku</h3>
                <button @click="modalEdit = false" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <form method="POST" :action="`{{ url('petugas/buku') }}/${editId}`">
                @csrf
                @method('PUT')
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Judul Buku</label>
                        <input type="text" name="judul" x-model="editJudul" required
                               class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Pengarang</label>
                        <input type="text" name="pengarang" x-model="editPengarang" required
                               class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Stok</label>
                        <input type="number" name="stok" x-model="editStok" min="0" required
                               class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-gray-100 flex justify-end gap-3">
                    <button type="button" @click="modalEdit = false"
                            class="px-4 py-2 text-sm font-medium text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-4 py-2 text-sm font-medium bg-blue-700 hover:bg-blue-800 text-white rounded-lg transition-colors">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
