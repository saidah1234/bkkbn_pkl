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

            // PENCARIAN
            if ($request->filled('search')) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('nik', 'like', "%{$search}%")
                        ->orWhere('nama_kepala_keluarga', 'like', "%{$search}%")
                        ->orWhere('jenis_layanan', 'like', "%{$search}%")
                        ->orWhere('alamat', 'like', "%{$search}%");
                });
            }

            // FILTER TANGGAL
            if ($request->filled('tanggal')) {
                $query->whereDate('created_at', $request->tanggal);
            }

            // FILTER STATUS
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            // FILTER PROGRAM
            if ($request->filled('program')) {
                $query->where('jenis_layanan', $request->program);
            }

            // PENGURUTAN
            $sortNama = in_array($request->sort_nama, ['asc', 'desc'])
                ? $request->sort_nama
                : 'asc';

            $sortTanggal = in_array($request->sort_tanggal, ['asc', 'desc'])
                ? $request->sort_tanggal
                : 'desc';

            $query->orderBy('created_at', $sortTanggal)
                ->orderBy('nama_kepala_keluarga', $sortNama);

        } else {

            $query->where('user_id', $user->id)->latest();

        }

        $items = $query->get();

        // JIKA REQUEST AJAX, KIRIM TABEL SAJA
        if ($request->ajax()) {
            return view('partials.tabel-pendaftaran', compact(
                'user',
                'items'
            ));
        }

        // STATISTIK DASHBOARD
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
    // UPDATE DATA PENDAFTARAN (ADMIN)
    // =========================

    public function updatePendaftaran(Request $request, Pendaftaran $pendaftaran)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'nik' => ['required', 'digits:16', 'unique:pendaftarans,nik,' . $pendaftaran->id],
            'nama_kepala_keluarga' => ['required', 'string', 'max:255'],
            'jenis_layanan' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
            'status' => ['required', 'in:Menunggu,Disetujui,Ditolak'],
        ]);

        $pendaftaran->update([
            'nik' => trim($validated['nik']),
            'nama_kepala_keluarga' => trim($validated['nama_kepala_keluarga']),
            'jenis_layanan' => trim($validated['jenis_layanan']),
            'alamat' => trim($validated['alamat']),
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('halaman.tengah')
            ->with('success', 'Data pendaftaran berhasil diperbarui.');
    }


    // =========================
    // UPDATE STATUS
    // =========================

    
public function updateStatus(Request $request, Pendaftaran $pendaftaran)
{
    if (Auth::user()->role !== 'admin') {
        abort(403);
    }

    $validated = $request->validate([
        'status' => 'required|in:Menunggu,Disetujui,Ditolak',
    ]);

    $pendaftaran->update([
        'status' => $validated['status'],
    ]);

    // Jika request AJAX, kirim respons JSON
    if ($request->expectsJson()) {
        return response()->json([
            'success' => true,
            'message' => 'Status pendaftaran berhasil diperbarui.',
        ]);
    }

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

    $validated = $request->validate([
        'data_ids' => 'required|array|min:1',
        'data_ids.*' => 'required|integer|distinct|exists:pendaftarans,id',
    ]);

    $jumlah = Pendaftaran::whereIn('id', $validated['data_ids'])->delete();

    // Jika request AJAX, kirim respons JSON
    if ($request->expectsJson()) {
        return response()->json([
            'success' => true,
            'message' => "{$jumlah} data pendaftaran berhasil dihapus.",
            'jumlah' => $jumlah,
        ]);
    }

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
            $berhasil = 0;
            $gagal = 0;
            $laporanGagal = [];
            $isFirstRow = true;

            DB::transaction(function () use (
                $rows,
                $batchId,
                $namaFile,
                &$nikDalamFile,
                &$berhasil,
                &$gagal,
                &$laporanGagal,
                &$isFirstRow
            ) {
                foreach ($rows as $index => $row) {
                    $tanggalAsli = $row[1] ?? null;
                    $nik = trim((string) ($row[2] ?? ''));
                    $nama = trim((string) ($row[3] ?? ''));
                    $layanan = trim((string) ($row[4] ?? ''));
                    $alamat = trim((string) ($row[5] ?? ''));
                    $statusAsli = trim((string) ($row[6] ?? ''));

                    if ($isFirstRow) {
                        $isFirstRow = false;

                        if (
                            in_array(strtolower(trim((string) $tanggalAsli)), ['tanggal', 'date'], true) ||
                            strtolower($nik) === 'nik'
                        ) {
                            continue;
                        }
                    }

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

                    if (!isset($statusMapping[$statusKey])) {
                        $masalah[] = 'Status tidak valid.';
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

                    if (!empty($masalah)) {
                        $gagal++;

                        $laporanGagal[] = [
                            'baris' => $index + 3,
                            'nik' => $nik ?: '-',
                            'nama' => $nama ?: '-',
                            'alasan' => implode(' ', $masalah),
                        ];

                        continue;
                    }

                    DataImpor::create([
                        'user_id' => Auth::id(),
                        'batch_id' => $batchId,
                        'nama_file' => $namaFile,
                        'tanggal' => $tanggal,
                        'nik' => $nik,
                        'nama_kepala_keluarga' => $nama,
                        'jenis_layanan' => $layanan,
                        'alamat' => $alamat,
                        'status' => $statusMapping[$statusKey],
                        'is_valid' => true,
                        'keterangan' => 'Data siap dipindahkan.',
                    ]);

                    $berhasil++;
                }
            });

            return redirect()->route('impor.data')
                ->with('success', "Impor selesai. {$berhasil} data berhasil disimpan, {$gagal} data gagal.")
                ->with('laporanGagal', $laporanGagal);

        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors([
                'file' => 'File gagal diproses. Periksa format dan isi Excel.',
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

        // QUERY DATA IMPOR
        $query = DataImpor::query();

        // PENCARIAN
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('nik', 'like', "%{$search}%")
                    ->orWhere('nama_kepala_keluarga', 'like', "%{$search}%")
                    ->orWhere('jenis_layanan', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        // FILTER TANGGAL
        if ($request->filled('tanggal')) {
            $request->validate([
                'tanggal' => 'date',
            ]);

            $query->whereDate('tanggal', $request->tanggal);
        }

        // FILTER STATUS
        if ($request->filled('status')) {
            $request->validate([
                'status' => 'in:Menunggu,Disetujui,Ditolak',
            ]);

            $query->where('status', $request->status);
        }

        // FILTER VALIDASI
        if ($request->filled('validasi')) {
            if ($request->validasi === 'valid') {
                $query->where('is_valid', true);
            } elseif ($request->validasi === 'bermasalah') {
                $query->where('is_valid', false);
            }
        }

        // PENGURUTAN TANGGAL
        $sortTanggal = in_array($request->sort_tanggal, ['asc', 'desc'])
            ? $request->sort_tanggal
            : 'desc';

        $query->orderBy('tanggal', $sortTanggal)
            ->orderBy('id', $sortTanggal);

        // PAGINATION
        $dataImpor = $query->paginate(50)->withQueryString();

        // JIKA REQUEST AJAX, KIRIM TABEL SAJA
        if ($request->ajax()) {
            return view('partials.tabel-data-impor', compact(
                'dataImpor'
            ));
        }

        // STATISTIK
        $totalDataImpor = DataImpor::count();

        $totalValid = DataImpor::where('is_valid', true)->count();

        $totalBermasalah = DataImpor::where('is_valid', false)->count();

        // TAMPILKAN HALAMAN UTAMA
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
    // UPDATE DATA IMPOR
    // =========================

    public function updateDataImpor(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'tanggal' => ['nullable', 'date'],
            'nik' => ['nullable', 'string', 'max:30'],
            'nama_kepala_keluarga' => ['nullable', 'string', 'max:255'],
            'jenis_layanan' => ['nullable', 'string', 'max:255'],
            'alamat' => ['nullable', 'string'],
            'status' => ['required', 'in:Menunggu,Disetujui,Ditolak'],
        ]);

        $data = DataImpor::findOrFail($id);

        $nik = trim((string) ($validated['nik'] ?? ''));
        $nama = trim((string) ($validated['nama_kepala_keluarga'] ?? ''));
        $layanan = trim((string) ($validated['jenis_layanan'] ?? ''));
        $alamat = trim((string) ($validated['alamat'] ?? ''));
        $status = $validated['status'];
        $tanggal = !empty($validated['tanggal'])
            ? Carbon::parse($validated['tanggal'])
            : $data->tanggal;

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

        if ($nik !== '' && DataImpor::where('id', '!=', $data->id)->where('nik', $nik)->exists()) {
            $masalah[] = 'NIK duplikat di Data Impor.';
        }

        if ($nik !== '' && Pendaftaran::where('nik', $nik)->exists()) {
            $masalah[] = 'NIK sudah ada di Data Utama.';
        }

        $isValid = count($masalah) === 0;

        $data->update([
            'tanggal' => $tanggal,
            'nik' => $nik !== '' ? $nik : null,
            'nama_kepala_keluarga' => $nama !== '' ? $nama : null,
            'jenis_layanan' => $layanan !== '' ? $layanan : null,
            'alamat' => $alamat !== '' ? $alamat : null,
            'status' => $status,
            'is_valid' => $isValid,
            'keterangan' => $isValid
                ? 'Data siap dipindahkan.'
                : implode(' ', $masalah),
        ]);

        return redirect()
            ->route('impor.data')
            ->with('success', 'Data impor berhasil diperbarui.');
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