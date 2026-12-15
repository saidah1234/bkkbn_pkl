<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\User;
use App\Models\DataImpor;
use App\Imports\PendaftaranImport;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date;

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
        $isLocal = in_array($request->getHost(), [
            '127.0.0.1',
            'localhost',
        ]);

        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (!$isLocal || $request->filled('g-recaptcha-response')) {
            $request->validate([
                'g-recaptcha-response' => 'required',
            ], [
                'g-recaptcha-response.required' =>
                    'Silakan centang "I\'m not a robot" terlebih dahulu.',
            ]);

            $secretKey = config('services.recaptcha.secret_key')
                ?: env('RECAPTCHA_SECRET_KEY');

            $verify = Http::asForm()->post(
                'https://www.google.com/recaptcha/api/siteverify',
                [
                    'secret' => $secretKey,
                    'response' => $request->input('g-recaptcha-response'),
                    'remoteip' => $request->ip(),
                ]
            );

            $verifyData = $verify->json();

            if (!($verifyData['success'] ?? false)) {
                return back()->withErrors([
                    'g-recaptcha-response' =>
                        'Verifikasi reCAPTCHA gagal. Silakan coba lagi.',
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
        return redirect()->route('halaman.tengah')
            ->with(
                'status',
                $user->role === 'admin'
                    ? 'Login berhasil sebagai Admin.'
                    : 'Login berhasil sebagai User.'
            );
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
            'password.regex' =>
                'Password harus mengandung huruf kapital, huruf kecil, angka, dan karakter khusus.',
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
            'password.regex' =>
                'Password harus mengandung huruf kapital, huruf kecil, angka, dan karakter khusus.',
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

        $query = Pendaftaran::with('user');

        if ($user->role === 'admin') {

            if ($request->filled('search')) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('nik', 'like', "%{$search}%")
                        ->orWhere('nama_kepala_keluarga', 'like', "%{$search}%")
                        ->orWhere('jenis_layanan', 'like', "%{$search}%")
                        ->orWhere('alamat', 'like', "%{$search}%");
                });
            }

            if ($request->filled('tanggal')) {
                $query->whereDate('created_at', $request->tanggal);
            }

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            if ($request->filled('program')) {
                $query->where('jenis_layanan', $request->program);
            }

            $sortNama = in_array($request->sort_nama, ['asc', 'desc'])
                ? $request->sort_nama
                : 'asc';

            $sortTanggal = in_array($request->sort_tanggal, ['asc', 'desc'])
                ? $request->sort_tanggal
                : 'desc';

            $query->orderBy('created_at', $sortTanggal)
                ->orderBy('nama_kepala_keluarga', $sortNama);

        } else {
            $query->where('user_id', $user->id)
                ->latest();
        }

        $items = $query->get();

        // Statistik dashboard admin
        $totalAnggota = Pendaftaran::count();

        $totalMenunggu = Pendaftaran::where('status', 'Menunggu')->count();

        $totalDisetujui = Pendaftaran::where('status', 'Disetujui')->count();

        $totalDitolak = Pendaftaran::where('status', 'Ditolak')->count();

        return view('tengah', compact(
            'user',
            'items',
            'totalAnggota',
            'totalMenunggu',
            'totalDisetujui',
            'totalDitolak'
        ));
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

        return redirect()->route('halaman.tengah')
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
    // HAPUS DATA UTAMA TERPILIH
    // =========================

    public function deletePendaftaran(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'data_ids' => 'required|array|min:1',
            'data_ids.*' => 'required|integer|distinct|exists:pendaftarans,id',
        ]);

        $jumlah = Pendaftaran::whereIn('id', $request->data_ids)->delete();

        return redirect()->route('halaman.tengah')
            ->with('success', "{$jumlah} data pendaftaran berhasil dihapus dari Data Utama.");
    }


    // =========================
    // HALAMAN UPLOAD EXCEL
    // =========================

    public function showImport()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        return view('impor');
    }


    // =========================
    // MEMBACA DAN MENYIMPAN DATA EXCEL KE TABEL SEMENTARA
    // =========================

    public function storeImport(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'file' => 'required|file|mimes:xlsx,csv,txt|max:5120',
        ]);

        $path = $request->file('file')->store('temp-imports', 'local');

        try {
            $import = new PendaftaranImport();

            Excel::import($import, $path, 'local');

            $rows = $import->rows;

            if ($rows->isEmpty()) {
                return back()->withErrors([
                    'file' => 'File Excel tidak memiliki data.',
                ]);
            }

            $batchId = (string) Str::uuid();
            $namaFile = $request->file('file')->getClientOriginalName();

            $nikDalamFile = [];
            $isFirstRow = true;

            DB::transaction(function () use (
                $rows,
                $batchId,
                $namaFile,
                &$nikDalamFile,
                &$isFirstRow
            ) {
                foreach ($rows as $row) {
                    $tanggalAsli = $row[1] ?? null;
                    $nik = trim((string) ($row[2] ?? ''));
                    $nama = trim((string) ($row[3] ?? ''));
                    $layanan = trim((string) ($row[4] ?? ''));
                    $alamat = trim((string) ($row[5] ?? ''));
                    $statusAsli = trim((string) ($row[6] ?? ''));

                    // Lewati baris pertama jika merupakan header kolom
                    if ($isFirstRow) {
                        $isFirstRow = false;

                        if (
                            in_array(strtolower(trim((string) $tanggalAsli)), ['tanggal', 'date'], true) ||
                            strtolower($nik) === 'nik'
                        ) {
                            continue;
                        }
                    }

                    // Lewati baris yang benar-benar kosong
                    if (
                        $tanggalAsli === null &&
                        $nik === '' &&
                        $nama === '' &&
                        $layanan === '' &&
                        $alamat === '' &&
                        $statusAsli === ''
                    ) {
                        continue;
                    }

                    $tanggal = $this->parseImportDate($tanggalAsli);

                    $statusMapping = [
                        'menunggu' => 'Menunggu',
                        'disetujui' => 'Disetujui',
                        'ditolak' => 'Ditolak',
                    ];

                    $statusKey = strtolower($statusAsli);
                    $statusFinal = $statusMapping[$statusKey] ?? null;

                    $masalah = [];

                    if (!preg_match('/^\d{16}$/', $nik)) {
                        $masalah[] = 'NIK harus terdiri dari 16 digit.';
                    }

                    if ($nama === '') {
                        $masalah[] = 'Nama kepala keluarga wajib diisi.';
                    }

                    if ($layanan === '') {
                        $masalah[] = 'Jenis layanan wajib diisi.';
                    }

                    if ($alamat === '') {
                        $masalah[] = 'Alamat wajib diisi.';
                    }

                    if (!$tanggal) {
                        $masalah[] = 'Tanggal tidak valid.';
                    }

                    if (!$statusFinal) {
                        $masalah[] = 'Status harus Menunggu, Disetujui, atau Ditolak.';
                    }

                    if ($nik !== '' && in_array($nik, $nikDalamFile, true)) {
                        $masalah[] = 'NIK duplikat dalam file Excel.';
                    }

                    if ($nik !== '' && Pendaftaran::where('nik', $nik)->exists()) {
                        $masalah[] = 'NIK sudah ada di Data Utama.';
                    }

                    if ($nik !== '') {
                        $nikDalamFile[] = $nik;
                    }

                    DataImpor::create([
                        'user_id' => Auth::id(),
                        'batch_id' => $batchId,
                        'nama_file' => $namaFile,
                        'tanggal' => $tanggal,
                        'nik' => $nik !== '' ? $nik : null,
                        'nama_kepala_keluarga' => $nama !== '' ? $nama : null,
                        'jenis_layanan' => $layanan !== '' ? $layanan : null,
                        'alamat' => $alamat !== '' ? $alamat : null,
                        'status' => $statusFinal ?? 'Menunggu',
                        'is_valid' => count($masalah) === 0,
                        'keterangan' => count($masalah) === 0
                            ? 'Data siap dipindahkan.'
                            : implode(' ', $masalah),
                    ]);
                }
            });

            return redirect()->route('impor.data')
                ->with('success', 'File berhasil dibaca. Periksa data sebelum memasukkannya ke Data Utama.');

        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors([
                'file' => 'File gagal diproses: ' . $e->getMessage(),
            ]);

        } finally {
            Storage::disk('local')->delete($path);
        }
    }

    // =========================
    // KONVERSI TANGGAL EXCEL
    // =========================

    private function parseImportDate($value): ?Carbon
    {
        if ($value === null || $value === '') {
            return null;
        }

        try {
            if ($value instanceof \DateTimeInterface) {
                return Carbon::instance($value);
            }

            if (is_numeric($value)) {
                return Carbon::instance(
                    Date::excelToDateTimeObject((float) $value)
                );
            }

            $tanggalString = trim((string) $value);

            $formats = [
                'd-m-Y H:i:s',
                'd-m-Y H:i',
                'd/m/Y H:i:s',
                'd/m/Y H:i',
                'Y-m-d H:i:s',
                'Y-m-d H:i',
                'd-m-Y',
                'd/m/Y',
                'Y-m-d',
            ];

            foreach ($formats as $format) {
                try {
                    $tanggal = Carbon::createFromFormat($format, $tanggalString);

                    if ($tanggal !== false) {
                        return $tanggal;
                    }
                } catch (\Throwable $e) {
                    // Coba format berikutnya
                }
            }

            return null;

        } catch (\Throwable $e) {
            return null;
        }
    }


    // =========================
    // HALAMAN DATA IMPOR
    // =========================

    public function showDataImpor(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        // Query utama data impor
        $query = DataImpor::query();

        // =========================
        // PENCARIAN
        // =========================

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('nik', 'like', "%{$search}%")
                    ->orWhere('nama_kepala_keluarga', 'like', "%{$search}%")
                    ->orWhere('jenis_layanan', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        // =========================
        // FILTER TANGGAL
        // =========================

        if ($request->filled('tanggal')) {
            $request->validate([
                'tanggal' => 'date',
            ]);

            $query->whereDate('tanggal', $request->tanggal);
        }

        // =========================
        // FILTER STATUS
        // =========================

        if ($request->filled('status')) {
            $request->validate([
                'status' => 'in:Menunggu,Disetujui,Ditolak',
            ]);

            $query->where('status', $request->status);
        }

        // =========================
        // FILTER VALIDASI
        // =========================

        if ($request->filled('validasi')) {
            $request->validate([
                'validasi' => 'in:valid,bermasalah',
            ]);

            if ($request->validasi === 'valid') {
                $query->where('is_valid', true);
            } elseif ($request->validasi === 'bermasalah') {
                $query->where('is_valid', false);
            }
        }

        // =========================
        // SORTING TANGGAL
        // =========================

        $sortTanggal = in_array($request->sort_tanggal, ['asc', 'desc'])
            ? $request->sort_tanggal
            : 'desc';

        $query->orderBy('tanggal', $sortTanggal)
            ->orderBy('id', $sortTanggal);

        // =========================
        // PAGINATION
        // =========================

        $dataImpor = $query->paginate(50)->withQueryString();

        // =========================
        // STATISTIK
        // =========================

        // Statistik tetap menghitung seluruh data,
        // bukan hanya hasil pencarian atau filter.
        $totalDataImpor = DataImpor::count();

        $totalValid = DataImpor::where('is_valid', true)->count();

        $totalBermasalah = DataImpor::where('is_valid', false)->count();

        return view('data-impor', compact(
            'dataImpor',
            'totalDataImpor',
            'totalValid',
            'totalBermasalah'
        ));
    }


    // =========================
    // PINDAHKAN DATA TERPILIH KE DATA UTAMA
    // =========================

    public function confirmImport(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'data_ids' => 'required|array|min:1',
            'data_ids.*' => 'required|integer|distinct|exists:data_impors,id',
        ]);

        $berhasil = 0;
        $gagal = 0;

        DB::transaction(function () use ($request, &$berhasil, &$gagal) {

            $dataTerpilih = DataImpor::whereIn('id', $request->data_ids)
                ->where('is_valid', true)
                ->lockForUpdate()
                ->get();

            foreach ($dataTerpilih as $item) {

                // Periksa ulang agar NIK tidak masuk dua kali
                if (Pendaftaran::where('nik', $item->nik)->exists()) {
                    $item->update([
                        'is_valid' => false,
                        'keterangan' => 'NIK sudah ada di Data Utama.',
                    ]);

                    $gagal++;
                    continue;
                }

                // Periksa ulang kelengkapan data
                if (
                    !preg_match('/^\d{16}$/', (string) $item->nik) ||
                    !$item->nama_kepala_keluarga ||
                    !$item->jenis_layanan ||
                    !$item->alamat ||
                    !$item->tanggal ||
                    !in_array($item->status, [
                        'Menunggu',
                        'Disetujui',
                        'Ditolak',
                    ], true)
                ) {
                    $item->update([
                        'is_valid' => false,
                        'keterangan' => 'Data tidak memenuhi validasi Data Utama.',
                    ]);

                    $gagal++;
                    continue;
                }

                Pendaftaran::create([
                    'user_id' => Auth::id(),
                    'nik' => $item->nik,
                    'nama_kepala_keluarga' => $item->nama_kepala_keluarga,
                    'jenis_layanan' => $item->jenis_layanan,
                    'alamat' => $item->alamat,
                    'status' => $item->status,
                    'created_at' => $item->tanggal,
                ]);

                // Hapus dari tabel sementara setelah berhasil dipindahkan
                $item->delete();

                $berhasil++;
            }
        });

        return redirect()->route('impor.data')
            ->with(
                'success',
                "Pemindahan selesai. Berhasil: {$berhasil} data, gagal: {$gagal} data."
            );
    }


    // =========================
    // HAPUS DATA IMPOR TERPILIH
    // =========================

    public function deleteDataImpor(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'data_ids' => 'required|array|min:1',
            'data_ids.*' => 'required|integer|distinct|exists:data_impors,id',
        ]);

        $jumlah = DataImpor::whereIn('id', $request->data_ids)->delete();

        return redirect()->route('impor.data')
            ->with('success', "{$jumlah} data sementara berhasil dihapus.");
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
