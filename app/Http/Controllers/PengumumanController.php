<?php

namespace App\Http\Controllers;

use App\Models\Apresiasi;
use App\Models\Bookmark;
use App\Models\Kategori;
use App\Models\Pendaftaran;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PengumumanController extends Controller
{
    private function normalizeBiayaInput(Request $request): void
    {
        if ($request->has('biaya')) {
            $cleaned = preg_replace('/[^\d]/', '', (string) $request->input('biaya'));
            $request->merge([
                'biaya' => $cleaned === '' ? 0 : (int) $cleaned,
            ]);
        }
    }

    private function statistikRingkas(bool $isAdmin): array
    {
        $queryPendaftaran = Pendaftaran::query()
            ->when(! $isAdmin, fn ($q) => $q->where('user_id', auth()->id()));

        return [
            'total_pengumuman' => Pengumuman::when(! $isAdmin, fn ($q) => $q->where('status', 'Terbit'))->count(),
            'total_pendaftar' => (clone $queryPendaftaran)->count(),
            'menunggu_verifikasi' => (clone $queryPendaftaran)->where('status_pembayaran', 'Menunggu Verifikasi')->count(),
            'lunas' => (clone $queryPendaftaran)->where('status_pembayaran', 'Lunas')->count(),
        ];
    }

    private function escapeIcsText(string $text): string
    {
        $clean = str_replace(["\r\n", "\r", "\n"], ' ', $text);
        $clean = str_replace(['\\', ';', ','], ['\\\\', '\\;', '\\,'], $clean);

        return trim($clean);
    }

    private function uploadBuktiBayarKeCloudinary(UploadedFile $file): ?string
{
    $cloudName = trim((string) config('services.cloudinary.cloud_name'));
    $apiKey = trim((string) config('services.cloudinary.api_key'));
    $apiSecret = trim((string) config('services.cloudinary.api_secret'));

    $folder = trim((string) config(
        'services.cloudinary.folder',
        'portal-kampus/bukti-bayar'
    ));

    // Pastikan kredensial Cloudinary tersedia.
    if ($cloudName === '' || $apiKey === '' || $apiSecret === '') {
        \Illuminate\Support\Facades\Log::error(
            'Cloudinary gagal: konfigurasi credentials belum lengkap.'
        );

        return null;
    }

    // Pastikan file upload valid dan bisa dibaca.
    $filePath = $file->getRealPath();

    if (! $filePath || ! is_readable($filePath)) {
        \Illuminate\Support\Facades\Log::error(
            'Cloudinary gagal: file bukti pembayaran tidak dapat dibaca.'
        );

        return null;
    }

    $fileContents = file_get_contents($filePath);

    if ($fileContents === false) {
        \Illuminate\Support\Facades\Log::error(
            'Cloudinary gagal: file_get_contents tidak berhasil.'
        );

        return null;
    }

    $timestamp = time();

    // Parameter yang digunakan untuk signature Cloudinary.
    $paramsToSign = [
        'folder' => $folder,
        'timestamp' => $timestamp,
    ];

    ksort($paramsToSign);

    $signatureBase = collect($paramsToSign)
        ->map(fn ($value, $key) => $key . '=' . $value)
        ->implode('&');

    $signature = sha1($signatureBase . $apiSecret);

    try {
        $response = \Illuminate\Support\Facades\Http::timeout(60)
            ->connectTimeout(15)
            ->attach(
                'file',
                $fileContents,
                $file->getClientOriginalName()
            )
            ->post(
                "https://api.cloudinary.com/v1_1/{$cloudName}/image/upload",
                [
                    'api_key' => $apiKey,
                    'timestamp' => $timestamp,
                    'folder' => $folder,
                    'signature' => $signature,
                ]
            );

        // Catat detail jika Cloudinary menolak upload.
        if (! $response->successful()) {
            \Illuminate\Support\Facades\Log::error(
                'Cloudinary menolak upload bukti pembayaran.',
                [
                    'http_status' => $response->status(),
                    'message' => $response->json('error.message')
                        ?? substr($response->body(), 0, 1500),
                ]
            );

            return null;
        }

        $secureUrl = $response->json('secure_url');

        if (! is_string($secureUrl) || $secureUrl === '') {
            \Illuminate\Support\Facades\Log::error(
                'Cloudinary tidak mengembalikan secure_url.'
            );

            return null;
        }

        return $secureUrl;

    } catch (\Throwable $e) {
        \Illuminate\Support\Facades\Log::error(
            'Exception saat upload bukti pembayaran ke Cloudinary.',
            [
                'message' => $e->getMessage(),
            ]
        );

        return null;
    }
}

    public function index(Request $request)
    {
        $isAdmin = optional(auth()->user())->role === 'admin';
        $userId = auth()->id();
        $kategoris = Kategori::withCount('pengumumans')->orderBy('nama_kategori')->get();

        $pengumumans = Pengumuman::with(['kategori', 'user'])
            ->withCount(['pendaftarans', 'apresiasis'])
            ->when(! $isAdmin, fn ($q) => $q->where('status', 'Terbit'))
            ->when($request->filled('search'), function ($q) use ($request) {
                $s = $request->search;
                $q->where(function ($sub) use ($s) {
                    $sub->where('judul', 'like', "%{$s}%")
                        ->orWhere('isi', 'like', "%{$s}%")
                        ->orWhere('pemenang_atau_pembicara', 'like', "%{$s}%");
                });
            })
            ->when($request->filled('kategori_id'), fn ($q) => $q->where('kategori_id', $request->kategori_id))
            ->when($request->filled('tanggal'), fn ($q) => $q->whereDate('tanggal_terbit', $request->tanggal))
            ->when(! $isAdmin && $request->boolean('saved_only'), function ($q) use ($userId) {
                $q->whereHas('bookmarks', fn ($b) => $b->where('user_id', $userId));
            })
            ->when($request->filled('status_pembayaran'), function ($q) use ($request, $isAdmin, $userId) {
                $statusBayar = $request->status_pembayaran;

                if ($statusBayar === 'Gratis') {
                    $q->where(function ($sub) {
                        $sub->whereNull('biaya')
                            ->orWhere('biaya', '<=', 0);
                    });
                } else {
                    $q->whereHas('pendaftarans', function ($p) use ($statusBayar, $isAdmin, $userId) {
                        $p->where('status_pembayaran', $statusBayar)
                            ->when(! $isAdmin, fn ($u) => $u->where('user_id', $userId));
                    });
                }
            })
            ->when($request->filled('status_kehadiran'), function ($q) use ($request, $isAdmin, $userId) {
                $statusHadir = $request->status_kehadiran;

                $q->whereHas('pendaftarans', function ($p) use ($statusHadir, $isAdmin, $userId) {
                    $p->where('status_kehadiran', $statusHadir)
                        ->when(! $isAdmin, fn ($u) => $u->where('user_id', $userId));
                });
            })
            ->orderByDesc('is_pinned')
            ->latest('tanggal_terbit')
            ->latest('id')
            ->get();

        $bookmarkedIds = Bookmark::where('user_id', $userId)
            ->pluck('pengumuman_id')
            ->toArray();

        $apresiasiIds = Apresiasi::where('user_id', $userId)
            ->pluck('pengumuman_id')
            ->toArray();

        $riwayatPendaftaran = Pendaftaran::with('pengumuman.kategori')
            ->where('user_id', $userId)
            ->latest()
            ->get();

        $jumlahRiwayat = $riwayatPendaftaran->count();
        $statistik = $this->statistikRingkas($isAdmin);

        return view('pengumuman.index', compact(
            'pengumumans',
            'kategoris',
            'isAdmin',
            'bookmarkedIds',
            'apresiasiIds',
            'riwayatPendaftaran',
            'jumlahRiwayat',
            'statistik'
        ));
    }

    public function tambahBerita()
    {
        $isAdmin = optional(auth()->user())->role === 'admin';
        abort_unless($isAdmin, 403);

        $kategoris = Kategori::withCount('pengumumans')->orderBy('nama_kategori')->get();
        $statistik = $this->statistikRingkas($isAdmin);

        return view('pengumuman.tambah-berita', compact(
            'kategoris',
            'isAdmin',
            'statistik'
        ));
    }

    public function profilAdmin()
    {
        $isAdmin = optional(auth()->user())->role === 'admin';
        abort_unless($isAdmin, 403);

        $user = auth()->user();
        $statistik = $this->statistikRingkas($isAdmin);
        $jumlahKategori = Kategori::count();
        $jumlahTerbit = Pengumuman::where('status', 'Terbit')->count();
        $jumlahDraft = Pengumuman::where('status', 'Draft')->count();

        $pengumumanTerbaru = Pengumuman::with('kategori')
            ->withCount(['pendaftarans', 'apresiasis'])
            ->latest('tanggal_terbit')
            ->latest('id')
            ->take(5)
            ->get();

        return view('pengumuman.profil-admin', compact(
            'user',
            'isAdmin',
            'statistik',
            'jumlahKategori',
            'jumlahTerbit',
            'jumlahDraft',
            'pengumumanTerbaru'
        ));
    }

    public function verifikasiPembayaran(Request $request)
    {
        $isAdmin = optional(auth()->user())->role === 'admin';
        abort_unless($isAdmin, 403);

        $statistik = $this->statistikRingkas($isAdmin);
        $pengumumans = Pengumuman::orderBy('judul')->get();

        $pendaftarans = Pendaftaran::with(['pengumuman.kategori', 'user'])
            ->when($request->filled('status_pembayaran'), function ($q) use ($request) {
                $q->where('status_pembayaran', $request->status_pembayaran);
            }, function ($q) {
                if (! request()->has('all')) {
                    $q->where('status_pembayaran', 'Menunggu Verifikasi');
                }
            })
            ->when($request->filled('pengumuman_id'), fn ($q) => $q->where('pengumuman_id', $request->pengumuman_id))
            ->when($request->filled('search'), function ($q) use ($request) {
                $s = $request->search;
                $q->where(function ($sub) use ($s) {
                    $sub->where('nama_peserta', 'like', "%{$s}%")
                        ->orWhere('nim', 'like', "%{$s}%")
                        ->orWhere('prodi_kelas', 'like', "%{$s}%");
                });
            })
            ->latest()
            ->get();

        return view('pengumuman.verifikasi-pembayaran', compact(
            'pendaftarans',
            'pengumumans',
            'statistik',
            'isAdmin'
        ));
    }

    public function riwayatSaya(Request $request)
    {
        $isAdmin = optional(auth()->user())->role === 'admin';
        abort_if($isAdmin, 403);

        $userId = auth()->id();

        $riwayatPendaftaran = Pendaftaran::with('pengumuman.kategori')
            ->where('user_id', $userId)
            ->when($request->filled('status_pembayaran'), fn ($q) => $q->where('status_pembayaran', $request->status_pembayaran))
            ->when($request->filled('status_kehadiran'), fn ($q) => $q->where('status_kehadiran', $request->status_kehadiran))
            ->latest()
            ->get();

        $bookmarkedIds = Bookmark::where('user_id', $userId)
            ->pluck('pengumuman_id')
            ->toArray();

        $jumlahRiwayat = Pendaftaran::where('user_id', $userId)->count();

        return view('pengumuman.riwayat', compact(
            'riwayatPendaftaran',
            'bookmarkedIds',
            'jumlahRiwayat',
            'isAdmin'
        ));
    }

    public function tersimpan()
    {
        $isAdmin = optional(auth()->user())->role === 'admin';
        abort_if($isAdmin, 403);

        $userId = auth()->id();

        $bookmarkedIds = Bookmark::where('user_id', $userId)
            ->pluck('pengumuman_id')
            ->toArray();

        $apresiasiIds = Apresiasi::where('user_id', $userId)
            ->pluck('pengumuman_id')
            ->toArray();

        $pengumumans = Pengumuman::with(['kategori', 'user'])
            ->withCount(['pendaftarans', 'apresiasis'])
            ->where('status', 'Terbit')
            ->whereIn('id', $bookmarkedIds)
            ->orderByDesc('is_pinned')
            ->latest('tanggal_terbit')
            ->latest('id')
            ->get();

        $jumlahRiwayat = Pendaftaran::where('user_id', $userId)->count();

        return view('pengumuman.tersimpan', compact(
            'pengumumans',
            'bookmarkedIds',
            'apresiasiIds',
            'jumlahRiwayat',
            'isAdmin'
        ));
    }

    public function profil()
    {
        $isAdmin = optional(auth()->user())->role === 'admin';
        abort_if($isAdmin, 403);

        $user = auth()->user();
        $bookmarkedIds = Bookmark::where('user_id', $user->id)
            ->pluck('pengumuman_id')
            ->toArray();

        $riwayatTerbaru = Pendaftaran::with('pengumuman.kategori')
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $jumlahRiwayat = Pendaftaran::where('user_id', $user->id)->count();
        $jumlahApresiasi = Apresiasi::where('user_id', $user->id)->count();

        return view('pengumuman.profil', compact(
            'user',
            'bookmarkedIds',
            'riwayatTerbaru',
            'jumlahRiwayat',
            'jumlahApresiasi',
            'isAdmin'
        ));
    }

    public function kalenderAkademik()
    {
        $isAdmin = optional(auth()->user())->role === 'admin';
        abort_if($isAdmin, 403);

        $userId = auth()->id();
        $bookmarkedIds = Bookmark::where('user_id', $userId)
            ->pluck('pengumuman_id')
            ->toArray();

        $jumlahRiwayat = Pendaftaran::where('user_id', $userId)->count();

        $agendaPengumuman = Pengumuman::with('kategori')
            ->where('status', 'Terbit')
            ->where(function ($q) {
                $q->whereNotNull('batas_daftar')
                    ->orWhere('bisa_daftar', true);
            })
            ->orderByRaw('COALESCE(batas_daftar, tanggal_terbit) ASC')
            ->get();

        $agendaAkademik = [
            [
                'tanggal' => '04 Des 2026',
                'judul' => 'Batas Akhir Pelaporan Kegiatan & Administrasi Semester Ganjil',
                'kategori' => 'Akademik',
                'keterangan' => 'Pastikan seluruh berkas pendaftaran dan konfirmasi kegiatan telah tercatat.',
            ],
            [
                'tanggal' => '14 Des 2026',
                'judul' => 'Penutupan Perkuliahan Tatap Muka & Praktikum Semester Ganjil',
                'kategori' => 'Perkuliahan',
                'keterangan' => 'Pengumpulan nilai praktikum dan penyelesaian tugas kelompok.',
            ],
            [
                'tanggal' => '21 Des 2026',
                'judul' => 'Periode Ujian Akhir Semester (UAS)',
                'kategori' => 'Evaluasi',
                'keterangan' => 'Cek jadwal ruang dan ketentuan ujian masing-masing mata kuliah.',
            ],
            [
                'tanggal' => '08 Jan 2027',
                'judul' => 'Pengisian KRS & Persiapan Semester Genap',
                'kategori' => 'Registrasi',
                'keterangan' => 'Konsultasi dosen wali dan pengajuan mata kuliah semester berikutnya.',
            ],
        ];

        return view('pengumuman.kalender-akademik', compact(
            'bookmarkedIds',
            'jumlahRiwayat',
            'agendaPengumuman',
            'agendaAkademik',
            'isAdmin'
        ));
    }

    public function layananKemahasiswaan()
    {
        $isAdmin = optional(auth()->user())->role === 'admin';
        abort_if($isAdmin, 403);

        $userId = auth()->id();
        $bookmarkedIds = Bookmark::where('user_id', $userId)
            ->pluck('pengumuman_id')
            ->toArray();

        $jumlahRiwayat = Pendaftaran::where('user_id', $userId)->count();

        $daftarLayanan = [
            [
                'nama' => 'Pendaftaran Kegiatan, Seminar & Lomba',
                'deskripsi' => 'Daftar langsung pada event kampus yang membuka pendaftaran, cek kuota, dan unduh file .ics ke kalender.',
                'aksi_label' => 'Buka Dashboard',
                'route' => route('pengumuman.index'),
            ],
            [
                'nama' => 'Pelacakan Status Pembayaran & Kehadiran',
                'deskripsi' => 'Pantau status Gratis, Menunggu Verifikasi, Lunas, atau Ditolak beserta status kehadiran peserta.',
                'aksi_label' => 'Lihat Riwayat',
                'route' => route('pengumuman.riwayat'),
            ],
            [
                'nama' => 'Daftar Baca & Simpan Informasi',
                'deskripsi' => 'Simpan pengumuman penting atau beasiswa ke daftar tersimpan agar mudah dibuka kembali.',
                'aksi_label' => 'Lihat Tersimpan',
                'route' => route('pengumuman.tersimpan'),
            ],
            [
                'nama' => 'Informasi Akun & Ringkasan Partisipasi',
                'deskripsi' => 'Periksa identitas akun mahasiswa, jumlah kegiatan diikuti, dan total apresiasi yang diberikan.',
                'aksi_label' => 'Buka Profil',
                'route' => route('pengumuman.profil'),
            ],
        ];

        return view('pengumuman.layanan-kemahasiswaan', compact(
            'bookmarkedIds',
            'jumlahRiwayat',
            'daftarLayanan',
            'isAdmin'
        ));
    }

    public function pusatBantuan()
    {
        $isAdmin = optional(auth()->user())->role === 'admin';
        abort_if($isAdmin, 403);

        $userId = auth()->id();
        $bookmarkedIds = Bookmark::where('user_id', $userId)
            ->pluck('pengumuman_id')
            ->toArray();

        $jumlahRiwayat = Pendaftaran::where('user_id', $userId)->count();

        $faqList = [
            [
                'tanya' => 'Bagaimana cara mendaftar seminar, lomba, atau kegiatan kampus?',
                'jawab' => 'Buka kartu pengumuman pada Dashboard, klik Lihat Detail, lalu lengkapi form pendaftaran peserta (dan unggah bukti bayar jika kegiatan berbayar).',
            ],
            [
                'tanya' => 'Mengapa status pembayaran masih Menunggu Verifikasi?',
                'jawab' => 'Bukti pembayaran sedang diperiksa oleh admin. Kamu dapat memantau perubahannya di menu Riwayat Kegiatan.',
            ],
            [
                'tanya' => 'Bagaimana cara menyimpan pengumuman untuk dibaca nanti?',
                'jawab' => 'Klik tombol Simpan pada kartu pengumuman di Dashboard, lalu akses kapan saja melalui menu Tersimpan di sidebar kiri.',
            ],
            [
                'tanya' => 'Bagaimana cara menambahkan jadwal kegiatan ke kalender pribadi?',
                'jawab' => 'Masuk ke halaman detail kegiatan atau menu Kalender Akademik untuk mengunduh berkas kalender (.ics).',
            ],
        ];

        return view('pengumuman.pusat-bantuan', compact(
            'bookmarkedIds',
            'jumlahRiwayat',
            'faqList',
            'isAdmin'
        ));
    }

    public function store(Request $request)
    {
        abort_unless(optional(auth()->user())->role === 'admin', 403);
        $this->normalizeBiayaInput($request);

        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'tanggal_terbit' => 'required|date',
            'batas_daftar' => 'nullable|date',
            'pemenang_atau_pembicara' => 'nullable|string|max:255',
            'kuota' => 'nullable|integer|min:1',
            'biaya' => 'nullable|integer|min:0',
            'info_pembayaran' => 'nullable|string|max:255',
            'status' => 'required|in:Terbit,Draft',
            'isi' => 'required|string',
            'gambar' => 'nullable|image|max:10240',
        ]);

        $data['user_id'] = auth()->id();
        $data['biaya'] = (int) ($request->input('biaya') ?? 0);
        $data['info_pembayaran'] = $data['biaya'] > 0 ? ($request->input('info_pembayaran') ?: null) : null;
        $data['bisa_daftar'] = $request->boolean('bisa_daftar');
        $data['is_pinned'] = $request->boolean('is_pinned');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('pengumuman', 'public');
        }

        Pengumuman::create($data);

        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil diterbitkan.');
    }

    public function show(Pengumuman $pengumuman)
    {
        $isAdmin = optional(auth()->user())->role === 'admin';
        abort_if(! $isAdmin && $pengumuman->status !== 'Terbit', 404);

        $pengumuman->load(['kategori', 'user', 'pendaftarans' => fn ($q) => $q->latest()]);
        $pengumuman->loadCount(['pendaftarans', 'apresiasis']);

        $userId = auth()->id();
        $sudahDaftar = $pengumuman->pendaftarans->contains('user_id', $userId);
        $isBookmarked = Bookmark::where('user_id', $userId)->where('pengumuman_id', $pengumuman->id)->exists();
        $isApresiasi = Apresiasi::where('user_id', $userId)->where('pengumuman_id', $pengumuman->id)->exists();
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        $sisaKuota = $pengumuman->kuota
            ? max(0, (int) $pengumuman->kuota - (int) $pengumuman->pendaftarans_count)
            : null;

        return view('pengumuman.show', compact(
            'pengumuman',
            'isAdmin',
            'sudahDaftar',
            'isBookmarked',
            'isApresiasi',
            'kategoris',
            'sisaKuota'
        ));
    }

    public function update(Request $request, Pengumuman $pengumuman)
    {
        abort_unless(optional(auth()->user())->role === 'admin', 403);
        $this->normalizeBiayaInput($request);

        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'tanggal_terbit' => 'required|date',
            'batas_daftar' => 'nullable|date',
            'pemenang_atau_pembicara' => 'nullable|string|max:255',
            'kuota' => 'nullable|integer|min:1',
            'biaya' => 'nullable|integer|min:0',
            'info_pembayaran' => 'nullable|string|max:255',
            'status' => 'required|in:Terbit,Draft',
            'isi' => 'required|string',
            'gambar' => 'nullable|image|max:10240',
        ]);

        $data['biaya'] = (int) ($request->input('biaya') ?? 0);
        $data['info_pembayaran'] = $data['biaya'] > 0 ? ($request->input('info_pembayaran') ?: null) : null;
        $data['bisa_daftar'] = $request->boolean('bisa_daftar');
        $data['is_pinned'] = $request->boolean('is_pinned');

        if ($request->hasFile('gambar')) {
            if ($pengumuman->gambar) {
                Storage::disk('public')->delete($pengumuman->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('pengumuman', 'public');
        }

        $pengumuman->update($data);

        return back()->with('success', 'Perubahan pengumuman berhasil disimpan.');
    }

    public function destroy(Pengumuman $pengumuman)
    {
        abort_unless(optional(auth()->user())->role === 'admin', 403);

        if ($pengumuman->gambar) {
            Storage::disk('public')->delete($pengumuman->gambar);
        }

        foreach ($pengumuman->pendaftarans as $pendaftaran) {
            if ($pendaftaran->bukti_bayar && ! str_starts_with($pendaftaran->bukti_bayar, 'http')) {
                Storage::disk('public')->delete($pendaftaran->bukti_bayar);
            }
        }

        $pengumuman->delete();

        return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil dihapus.');
    }

    public function daftar(Request $request, Pengumuman $pengumuman)
    {
        abort_unless($pengumuman->bisa_daftar, 403);

        if ($pengumuman->batas_daftar && now()->startOfDay()->gt($pengumuman->batas_daftar)) {
            return back()->with('error', 'Maaf, batas waktu pendaftaran kegiatan ini sudah berakhir.');
        }

        $jumlahTerdaftar = $pengumuman->pendaftarans()->count();
        if ($pengumuman->kuota && $jumlahTerdaftar >= $pengumuman->kuota) {
            return back()->with('error', 'Maaf, kuota peserta untuk kegiatan ini sudah penuh.');
        }

        $userId = auth()->id();
        $sudahAda = $pengumuman->pendaftarans()->where('user_id', $userId)->exists();
        if ($sudahAda) {
            return back()->with('error', 'Kamu sudah terdaftar pada kegiatan ini.');
        }

        $isBerbayar = ((int) preg_replace('/[^\d]/', '', (string) ($pengumuman->biaya ?? 0))) > 0;

        $data = $request->validate([
            'nama_peserta' => 'required|string|max:255',
            'nim' => 'required|string|max:50',
            'prodi_kelas' => 'nullable|string|max:100',
            'no_hp' => 'nullable|string|max:30',
            'metode_pembayaran' => $isBerbayar ? 'required|in:qris,transfer' : 'nullable|string|max:30',
            'kanal_pembayaran' => $isBerbayar ? 'required|string|max:100' : 'nullable|string|max:100',
            'nama_pengirim' => $isBerbayar ? 'required|string|max:255' : 'nullable|string|max:255',
            'bukti_bayar' => $isBerbayar ? 'required|image|max:10240' : 'nullable|image|max:10240',
        ], [
            'kanal_pembayaran.required' => 'Aplikasi atau bank yang dipakai wajib diisi untuk kegiatan berbayar.',
            'nama_pengirim.required' => 'Nama pemilik akun wajib diisi untuk kegiatan berbayar.',
            'bukti_bayar.required' => 'Bukti pembayaran wajib diunggah untuk kegiatan berbayar.',
        ]);

        if ($request->hasFile('bukti_bayar')) {
            $cloudinaryUrl = $this->uploadBuktiBayarKeCloudinary($request->file('bukti_bayar'));

            if (! $cloudinaryUrl) {
                return back()
                    ->withInput()
                    ->withErrors(['bukti_bayar' => 'Gagal mengunggah bukti pembayaran ke penyimpanan cloud.']);
            }

            $data['bukti_bayar'] = $cloudinaryUrl;
        }

        foreach (['metode_pembayaran', 'kanal_pembayaran', 'nama_pengirim'] as $kolom) {
            if (array_key_exists($kolom, $data) && ! Schema::hasColumn('pendaftarans', $kolom)) {
                unset($data[$kolom]);
            }
        }

        $data['user_id'] = $userId;
        $data['pengumuman_id'] = $pengumuman->id;
        $data['status_kehadiran'] = 'Terdaftar';
        $data['status_pembayaran'] = $isBerbayar ? 'Menunggu Verifikasi' : 'Gratis';

        Pendaftaran::create($data);

        $pesan = $isBerbayar
            ? 'Pendaftaran & bukti pembayaran berhasil dikirim. Menunggu verifikasi admin.'
            : 'Pendaftaran kegiatan berhasil! Data kamu sudah tercatat.';

        return back()->with('success', $pesan);
    }

    public function toggleBookmark(Pengumuman $pengumuman)
    {
        $userId = auth()->id();
        $existing = Bookmark::where('user_id', $userId)
            ->where('pengumuman_id', $pengumuman->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $pesan = 'Pengumuman dihapus dari daftar tersimpan.';
        } else {
            Bookmark::create([
                'user_id' => $userId,
                'pengumuman_id' => $pengumuman->id,
            ]);
            $pesan = 'Pengumuman disimpan ke daftar baca nanti.';
        }

        return back()->with('success', $pesan);
    }

    public function toggleApresiasi(Pengumuman $pengumuman)
    {
        $userId = auth()->id();
        $existing = Apresiasi::where('user_id', $userId)
            ->where('pengumuman_id', $pengumuman->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $pesan = 'Apresiasi dibatalkan.';
        } else {
            Apresiasi::create([
                'user_id' => $userId,
                'pengumuman_id' => $pengumuman->id,
            ]);
            $pesan = 'Terima kasih atas apresiasi kamu!';
        }

        return back()->with('success', $pesan);
    }

    public function exportPeserta(Pengumuman $pengumuman): StreamedResponse
    {
        abort_unless(optional(auth()->user())->role === 'admin', 403);

        $fileName = 'peserta-' . Str::slug($pengumuman->judul) . '.csv';

        return response()->streamDownload(function () use ($pengumuman) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'No',
                'Nama Peserta',
                'NIM',
                'Prodi / Kelas',
                'No. HP',
                'Status Kehadiran',
                'Status Pembayaran',
                'Waktu Daftar',
            ]);

            foreach ($pengumuman->pendaftarans as $i => $p) {
                fputcsv($handle, [
                    $i + 1,
                    $p->nama_peserta,
                    $p->nim,
                    $p->prodi_kelas ?? '-',
                    $p->no_hp ?? '-',
                    $p->status_kehadiran ?? 'Terdaftar',
                    $p->status_pembayaran ?? 'Gratis',
                    optional($p->created_at)->format('d-m-Y H:i'),
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function updateStatusPeserta(Request $request, Pendaftaran $pendaftaran)
    {
        abort_unless(optional(auth()->user())->role === 'admin', 403);

        $data = $request->validate([
            'status_kehadiran' => 'required|in:Terdaftar,Hadir,Dibatalkan',
        ]);

        $pendaftaran->update($data);

        return back()->with('success', 'Status kehadiran peserta diperbarui.');
    }

    public function updateStatusPembayaran(Request $request, Pendaftaran $pendaftaran)
    {
        abort_unless(optional(auth()->user())->role === 'admin', 403);

        $data = $request->validate([
            'status_pembayaran' => 'required|in:Gratis,Menunggu Verifikasi,Lunas,Ditolak',
            'catatan_pembayaran' => 'nullable|string|max:255',
        ]);

        if (array_key_exists('catatan_pembayaran', $data) && ! Schema::hasColumn('pendaftarans', 'catatan_pembayaran')) {
            unset($data['catatan_pembayaran']);
        }

        $pendaftaran->update($data);

        return back()->with('success', 'Status pembayaran peserta diperbarui.');
    }

    public function storeKategori(Request $request)
    {
        abort_unless(optional(auth()->user())->role === 'admin', 403);

        $data = $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategoris,nama_kategori',
        ]);

        if (Schema::hasColumn('kategoris', 'warna_badge')) {
            $data['warna_badge'] = 'emerald';
        }

        Kategori::create($data);

        return back()->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    public function destroyKategori(Kategori $kategori)
    {
        abort_unless(optional(auth()->user())->role === 'admin', 403);

        if ($kategori->pengumumans()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki pengumuman.');
        }

        $kategori->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    public function downloadKalender(Pengumuman $pengumuman)
    {
        $targetDate = $pengumuman->batas_daftar ?? $pengumuman->tanggal_terbit;
        $start = $targetDate->format('Ymd');
        $end = $targetDate->copy()->addDay()->format('Ymd');
        $title = $this->escapeIcsText($pengumuman->judul);
        $desc = $this->escapeIcsText(Str::limit($pengumuman->isi, 250));

        $ics = implode("\r\n", [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//Portal Kampus//ID',
            'BEGIN:VEVENT',
            'UID:' . $pengumuman->id . '@portalkampus.local',
            'DTSTAMP:' . now()->format('Ymd\THis\Z'),
            'DTSTART;VALUE=DATE:' . $start,
            'DTEND;VALUE=DATE:' . $end,
            'SUMMARY:' . $title,
            'DESCRIPTION:' . $desc,
            'END:VEVENT',
            'END:VCALENDAR',
        ]);

        return response($ics, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="event-' . $pengumuman->id . '.ics"',
        ]);
    }
}