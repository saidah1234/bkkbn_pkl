<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

class BkkbnPortalController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('login');
    }

    public function login(Request $request)
    {
        $isLocal = in_array($request->getHost(), ['127.0.0.1', 'localhost']);

        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (! $isLocal || $request->filled('g-recaptcha-response')) {
            $request->validate([
                'g-recaptcha-response' => 'required',
            ], [
                'g-recaptcha-response.required' => 'Silakan centang "I\'m not a robot" terlebih dahulu.',
            ]);

            $secretKey = config('services.recaptcha.secret_key') ?: env('RECAPTCHA_SECRET_KEY');

            $verify = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $secretKey,
                'response' => $request->input('g-recaptcha-response'),
                'remoteip' => $request->ip(),
            ]);

            $verifyData = $verify->json();

            if (! ($verifyData['success'] ?? false)) {
                return back()->withErrors([
                    'g-recaptcha-response' => 'Verifikasi reCAPTCHA gagal. Silakan coba lagi.',
                ])->withInput();
            }
        }

        if (Auth::attempt([
            'email' => trim($request->email),
            'password' => $request->password,
        ])) {
            $request->session()->regenerate();

            return $this->redirectByRole(Auth::user());
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput();
    }

    protected function redirectByRole(User $user)
    {
        if ($user->role === 'admin') {
            return redirect()->route('halaman.tengah')->with('status', 'Login berhasil sebagai Admin.');
        }

        return redirect()->route('halaman.tengah')->with('status', 'Login berhasil sebagai User.');
    }

    public function showForgot()
    {
        return view('forgot');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'username' => 'required|string|exists:users,username',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'username.exists' => 'Username tidak dapat ditemukan.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $user = User::where('username', $request->username)->firstOrFail();
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('status', 'Password berhasil diperbarui. Silakan login.');
    }

    public function tengah()
    {
        $user = Auth::user();

        $items = $user->role === 'admin'
            ? Pendaftaran::with('user')->latest()->get()
            : Pendaftaran::where('user_id', $user->id)->latest()->get();

        return view('tengah', compact('user', 'items'));
    }

    public function storePendaftaran(Request $request)
    {
        if (Auth::user()->role !== 'user') {
            abort(403);
        }

        $request->validate([
            'nik' => 'required|digits:16',
            'nama_kepala_keluarga' => 'required|string|max:150',
            'jenis_layanan' => 'required|string|max:100',
            'alamat' => 'required|string',
        ]);

        Pendaftaran::create([
            'user_id' => Auth::id(),
            'nik' => $request->nik,
            'nama_kepala_keluarga' => $request->nama_kepala_keluarga,
            'jenis_layanan' => $request->jenis_layanan,
            'alamat' => $request->alamat,
            'status' => 'Menunggu',
        ]);

        return back()->with('status', 'Data pendaftaran PK/layanan berhasil disimpan.');
    }

    public function updateStatus(Request $request, Pendaftaran $pendaftaran)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:Menunggu,Disetujui,Ditolak',
        ]);

        $pendaftaran->update([
            'status' => $request->status,
        ]);

        return back()->with('status', 'Status pengajuan diperbarui.');
    }

    public function keluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('halaman.akhir');
    }

    public function akhir()
    {
        return view('akhir');
    }
}