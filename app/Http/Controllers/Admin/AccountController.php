<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Pengaturan akun admin yang sedang login (satu akun admin).
 * Username = email yang dipakai untuk login (kolom admins.email).
 */
class AccountController extends Controller
{
    public function index()
    {
        return view('admin.account.index', [
            'admin' => Auth::guard('admin')->user(),
        ]);
    }

    public function updateUsername(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $data = $request->validateWithBag('username', [
            'username' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('admins', 'email')->ignore($admin->id),
            ],
        ], [
            'username.required' => 'Username baru wajib diisi.',
            'username.email' => 'Username harus berupa alamat email yang valid, karena dipakai untuk login.',
            'username.max' => 'Username maksimal 255 karakter.',
            'username.unique' => 'Username tersebut sudah digunakan oleh akun lain.',
        ]);

        $username = strtolower(trim($data['username']));

        if ($username === strtolower($admin->email)) {
            return back()->with('error', 'Username baru sama dengan username saat ini. Tidak ada perubahan yang disimpan.');
        }

        $admin->email = $username;
        $admin->save();

        return back()->with('success', 'Username berhasil diperbarui. Gunakan "' . $username . '" untuk login berikutnya.');
    }

    public function updatePassword(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $request->validateWithBag('password', [
            'password' => [
                'required',
                'confirmed',
                Password::min(8)->letters()->mixedCase()->numbers(),
            ],
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok dengan password baru.',
        ], [
            'password' => 'Password baru',
        ]);

        $admin->password = Hash::make($request->input('password'));
        $admin->save();

        // Perbarui sesi agar hash password baru tersimpan dan admin tetap login
        $request->session()->regenerate();

        return back()->with('success', 'Password berhasil diperbarui. Gunakan password baru untuk login berikutnya.');
    }
}
