@extends('layouts.app')
@section('title', 'Profil')

@section('content')
<div class="max-w-lg">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Profil Saya</h1>
        <p class="text-sm text-gray-500 mt-0.5">Ubah nama dan password akun</p>
    </div>

    <form method="POST" action="{{ route('petugas.profil.update') }}" class="space-y-5">
        @csrf
        @method('PUT')

        {{-- Nama --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 space-y-4">
            <h2 class="text-sm font-semibold text-gray-700">Informasi Akun</h2>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama</label>
                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-800
                              focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition
                              @error('name') border-red-400 @enderror">
                @error('name')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Username</label>
                <input type="text" value="{{ auth()->user()->username }}" disabled
                       class="w-full px-3 py-2 border border-gray-100 rounded-lg text-sm text-gray-400 bg-gray-50 cursor-not-allowed">
                <p class="mt-1 text-xs text-gray-400">Username tidak dapat diubah.</p>
            </div>
        </div>

        {{-- Ganti Password --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 space-y-4">
            <div>
                <h2 class="text-sm font-semibold text-gray-700">Ganti Password</h2>
                <p class="text-xs text-gray-400 mt-0.5">Kosongkan jika tidak ingin mengganti password.</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Password Lama</label>
                <input type="password" name="password_lama" autocomplete="current-password"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-800
                              focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition
                              @error('password_lama') border-red-400 @enderror">
                @error('password_lama')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Password Baru</label>
                <input type="password" name="password_baru" autocomplete="new-password"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-800
                              focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition
                              @error('password_baru') border-red-400 @enderror">
                @error('password_baru')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Konfirmasi Password Baru</label>
                <input type="password" name="password_baru_confirmation" autocomplete="new-password"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm text-gray-800
                              focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit"
                    class="px-5 py-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium rounded-lg transition-colors">
                Simpan Perubahan
            </button>
        </div>
    </form>

</div>
@endsection
