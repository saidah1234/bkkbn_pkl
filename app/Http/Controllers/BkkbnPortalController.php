<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class BkkbnPortalController extends Controller
{
    // =========================
    // LOGIN
    // =========================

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
            return redirect()->route('halaman.tengah')
                ->with('status', 'Login berhasil sebagai Admin.');
        }

        return redirect()->route('halaman.tengah')
            ->with('status', 'Login berhasil sebagai User.');
    }

    // =========================
    // REGISTER
    // =========================

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username',
            'email' => 'required|email|unique:users,email',

            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'regex:/[^A-Za-z0-9]/',
                'confirmed',
            ],
        ], [
            'username.unique' => 'Username sudah digunakan.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.regex' => 'Password harus mengandung huruf kapital, huruf kecil, angka, dan karakter khusus.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'user',
        ]);

        return redirect()->route('login')
            ->with('status', 'Registrasi berhasil. Silakan login.');
    }

    // =========================
    // FORGOT PASSWORD
    // =========================

    public function showForgot()
    {
        return view('forgot');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'username' => 'required|string|exists:users,username',

            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'regex:/[^A-Za-z0-9]/',
                'confirmed',
            ],
        ], [
            'username.exists' => 'Username tidak dapat ditemukan.',
            'password.min' => 'Password minimal harus 8 karakter.',
            'password.regex' => 'Password harus mengandung huruf kapital, huruf kecil, angka, dan karakter khusus.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $user = User::where('username', $request->username)->firstOrFail();

        $user->update([
            'password' => $request->password,
        ]);

        return redirect()->route('login')
            ->with('status', 'Password berhasil diperbarui. Silakan login.');
    }

    // =========================
    // DASHBOARD
    // =========================

    public function tengah(Request $request)
    {
        $user = Auth::user();

        $query = Pendaftaran::query()->with('user');

        if ($user->role === 'admin') {

            // Filter status
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            // Filter program
            if ($request->filled('program')) {
                $query->where('jenis_layanan', $request->program);
            }

            // Pencarian tanggal pendaftaran
            if ($request->filled('tanggal')) {
                $request->validate([
                    'tanggal' => 'date',
                ]);

                $query->whereDate('created_at', $request->tanggal);
            }

            // Pengurutan nama
            $sortNama = $request->input('sort_nama', '');

            // Pengurutan tanggal
            $sortTanggal = $request->input('sort_tanggal', 'desc');

            if (! in_array($sortNama, ['', 'asc', 'desc'])) {
                $sortNama = '';
            }

            if (! in_array($sortTanggal, ['asc', 'desc'])) {
                $sortTanggal = 'desc';
            }

            // Jika nama dipilih, nama menjadi urutan utama.
            if ($sortNama !== '') {
                $query->orderBy('nama_kepala_keluarga', $sortNama)
                      ->orderBy('created_at', $sortTanggal);
            } else {
                // Jika nama tidak dipilih, tanggal menjadi urutan utama.
                $query->orderBy('created_at', $sortTanggal);
            }

        } else {
            // User hanya dapat melihat pendaftarannya sendiri.
            $query->where('user_id', $user->id)
                  ->latest();
        }

        $items = $query->get();

        return view('tengah', compact('user', 'items'));
    }

    // =========================
    // PENDAFTARAN LAYANAN
    // =========================

    public function storePendaftaran(Request $request)
{
    if (Auth::user()->role !== 'user') {
        abort(403);
    }

    $request->validate([
        'nik' => 'required|digits:16',
        'nama_kepala_keluarga' => 'required|string|max:255',
        'jenis_layanan' => 'required|string|max:255',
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

    return redirect()
        ->route('halaman.tengah')
        ->with('success', 'Pendaftaran berhasil dikirim!');
}

    // =========================
    // UPDATE STATUS
    // =========================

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

    // =========================
    // LOGOUT
    // =========================

    public function keluar(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('halaman.akhir');
    }

    // =========================
    // HALAMAN AKHIR
    // =========================

    public function akhir()
    {
        return view('akhir');
    }
}