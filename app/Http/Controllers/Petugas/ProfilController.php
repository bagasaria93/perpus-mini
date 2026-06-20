<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function index(): View
    {
        return view('petugas.profil');
    }

    public function update(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $request->validate([
            'name'             => 'required|string|max:100',
            'password_baru'    => 'nullable|string|min:8|confirmed',
            'password_lama'    => 'nullable|required_with:password_baru|string',
        ], [
            'name.required'             => 'Nama tidak boleh kosong.',
            'name.max'                  => 'Nama maksimal 100 karakter.',
            'password_baru.min'         => 'Password baru minimal 8 karakter.',
            'password_baru.confirmed'   => 'Konfirmasi password tidak cocok.',
            'password_lama.required_with' => 'Password lama wajib diisi untuk mengganti password.',
        ]);

        if ($request->filled('password_baru')) {
            if (!Hash::check($request->password_lama, $user->password)) {
                return back()->withErrors(['password_lama' => 'Password lama tidak sesuai.'])->withInput();
            }
        }

        $data = ['name' => $request->name];

        if ($request->filled('password_baru')) {
            $data['password'] = $request->password_baru;
        }

        $user->update($data);

        return back()->with('sukses', 'Profil berhasil diperbarui.');
    }
}
