<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function register(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ], [
            'email.unique' => 'Email sudah terdaftar, silakan login.', // Custom error message
        ]);

        // Simpan user baru
        User::create([
            'name' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Redirect kembali dengan notifikasi toast
        return redirect()->route('daftar-email')->with('success', 'Pendaftaran selesai! Silakan login kembali.');
    }
}


