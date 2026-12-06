<?php

namespace App\Http\Controllers;

use App\Models\Dinas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DinasAuthController extends Controller
{
    /**
     * Tampilkan halaman login dinas (Searchable Dropdown + PIN)
     */
    public function showLogin()
    {
        if (Auth::guard('dinas')->check()) {
            return redirect()->route('dinas.portal');
        }

        $dinasList = Dinas::orderBy('nama_dinas', 'asc')->get(['id', 'nama_dinas']);
        return view('dinas.login', compact('dinasList'));
    }

    /**
     * Proses autentikasi login dinas
     */
    public function login(Request $request)
    {
        $request->validate([
            'dinas_id' => 'required|exists:dinas,id',
            'pin' => 'required|string',
        ], [
            'dinas_id.required' => 'Silakan pilih dinas Anda terlebih dahulu.',
            'dinas_id.exists' => 'Dinas yang dipilih tidak ditemukan dalam sistem.',
            'pin.required' => 'Silakan masukkan PIN.',
        ]);

        $dinas = Dinas::findOrFail($request->dinas_id);

        if (!$dinas->verifyPin($request->pin)) {
            return back()->withInput()->with('error', 'PIN yang Anda masukkan salah. Silakan periksa kembali atau hubungi Admin BPS.');
        }

        // Login ke guard dinas
        Auth::guard('dinas')->login($dinas);

        $dinas->update([
            'last_login_at' => now(),
        ]);

        return redirect()->route('dinas.portal')->with('success', 'Selamat datang, ' . $dinas->nama_dinas . '!');
    }

    /**
     * Logout role dinas
     */
    public function logout(Request $request)
    {
        Auth::guard('dinas')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('dinas.login')->with('info', 'Anda telah berhasil keluar dari sesi.');
    }
}

