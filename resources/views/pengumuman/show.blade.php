<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pengumuman->judul }} — Portal Kampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen">

    @php
        $sisaKuota = $pengumuman->kuota ? max(0, $pengumuman->kuota - $pengumuman->pendaftarans_count) : null;
        $lewatBatas = $pengumuman->batas_daftar && now()->startOfDay()->gt($pengumuman->batas_daftar);
        $biayaAcara = (int) preg_replace('/[^\d]/', '', (string) ($pengumuman->biaya ?? 0));
        $infoBayar = $pengumuman->info_pembayaran ?: 'Bank BRI 0123-01-000777-50-3 a.n. Panitia Portal Kampus • QRIS Panitia Portal Kampus';

        $rawGambar = trim((string) ($pengumuman->gambar ?? ''));
        $gambarPengumumanUrl = null;
        if ($rawGambar !== '') {
            $bersihGambar = ltrim($rawGambar, '/');
            if (\Illuminate\Support\Str::startsWith($bersihGambar, ['http://', 'https://'])) {
                $gambarPengumumanUrl = $bersihGambar;
            } elseif (\Illuminate\Support\Str::startsWith($bersihGambar, ['images/', 'storage/'])) {
                $gambarPengumumanUrl = asset($bersihGambar);
            } else {
                $gambarPengumumanUrl = asset('storage/' . $bersihGambar);
            }
        }
    @endphp

    <!-- Navbar -->
    <nav class="bg-[#16272b] text-white border-b border-white/10 sticky top-0 z-40">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ route('pengumuman.index') }}" class="text-xs sm:text-sm font-semibold text-teal-200 hover:text-white flex items-center gap-2">
                ← Kembali ke Daftar Pengumuman
            </a>
            <span class="text-xs text-slate-300 font-medium">{{ auth()->user()->name }}</span>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 py-8 space-y-8">

        @if(session('success'))
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold">
                {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                <p class="font-bold mb-1">Periksa kembali isian form:</p>
                <ul class="list-disc list-inside text-xs space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Kartu Detail Utama -->
        <article class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm">
            @if($gambarPengumumanUrl)
                <div class="w-full max-h-[420px] overflow-hidden bg-slate-900">
                    <img src="{{ $gambarPengumumanUrl }}" alt="{{ $pengumuman->judul }}" class="w-full h-full object-cover" loading="lazy">
                </div>
            @endif

            <div class="p-6 sm:p-8 space-y-6">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 rounded-full bg-[#16272b] text-teal-200 text-xs font-semibold">
                        {{ $pengumuman->kategori->nama_kategori ?? 'Umum' }}
                    </span>
                    @if($pengumuman->is_pinned)
                        <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-semibold">
                            Disematkan
                        </span>
                    @endif
                    @if($pengumuman->bisa_daftar)
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $biayaAcara > 0 ? 'bg-amber-100 text-amber-900' : 'bg-teal-50 text-[#0e7c6d]' }}">
                            {{ $biayaAcara > 0 ? 'Biaya: Rp ' . number_format($biayaAcara, 0, ',', '.') : 'Gratis' }}
                        </span>
                    @endif
                    <span class="text-xs font-medium text-slate-500">
                        Diterbitkan {{ $pengumuman->tanggal_terbit->format('d M Y') }}
                    </span>
                    @if($pengumuman->batas_daftar)
                        <span class="text-xs font-semibold {{ $lewatBatas ? 'text-rose-600' : 'text-amber-700' }}">
- Batas Daftar: {{ $pengumuman->batas_daftar->format('d M Y') }}
                        </span>
                    @endif
                </div>

                <h1 class="text-2xl sm:text-3xl font-bold text-[#16272b] leading-tight">
                    {{ $pengumuman->judul }}
                </h1>

                @if($pengumuman->pemenang_atau_pembicara)
                    <div class="p-4 rounded-2xl bg-slate-100 border border-slate-200/80 text-sm text-slate-800 font-medium">
                        <span class="font-semibold text-[#0e7c6d]">Keterangan:</span> {{ $pengumuman->pemenang_atau_pembicara }}
                    </div>
                @endif

                <!-- Baris Aksi Cepat -->
                <div class="flex flex-wrap items-center gap-3 pt-1">
                    @unless($isAdmin)
                        <form action="{{ route('pengumuman.apresiasi', $pengumuman->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-xl text-xs font-semibold transition cursor-pointer {{ $isApresiasi ? 'bg-[#0e7c6d] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                                Apresiasi ({{ $pengumuman->apresiasis_count }})
                            </button>
                        </form>

                        <form action="{{ route('pengumuman.bookmark', $pengumuman->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-xl text-xs font-semibold transition cursor-pointer {{ $isBookmarked ? 'bg-[#16272b] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                                {{ $isBookmarked ? 'Tersimpan di Daftar Baca' : 'Simpan Pengumuman' }}
                            </button>
                        </form>
                    @else
                        <span class="px-3.5 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-semibold">
                            Total Apresiasi: {{ $pengumuman->apresiasis_count }}
                        </span>
                    @endunless

                    <a href="{{ route('pengumuman.kalender', $pengumuman->id) }}"
                        class="px-4 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#0e7c6d] border border-teal-200 text-xs font-semibold transition">
                        Tambah ke Kalender (.ics)
                    </a>
                </div>

                <!-- Isi Pengumuman Lengkap -->
                <div class="pt-4 border-t border-slate-100 text-sm sm:text-base text-slate-700 leading-relaxed whitespace-pre-line">
                    {{ $pengumuman->isi }}
                </div>
            </div>
        </article>

        <!-- Form Pendaftaran Kegiatan (Khusus Mahasiswa) -->
        @unless($isAdmin)
            @if($pengumuman->bisa_daftar)
                <section class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-6">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="text-lg font-bold text-[#16272b]">Formulir Pendaftaran Kegiatan</h2>
                            <p class="text-xs text-slate-500">Lengkapi data diri untuk mengamankan kursi partisipasi.</p>
                        </div>
                        @if($pengumuman->kuota)
                            <span class="px-3.5 py-1.5 rounded-full text-xs font-semibold {{ $sisaKuota > 0 ? 'bg-teal-50 text-[#0e7c6d]' : 'bg-rose-50 text-rose-700' }}">
                                Terisi {{ $pengumuman->pendaftarans_count }} / {{ $pengumuman->kuota }} Peserta (Sisa {{ $sisaKuota }})
                            </span>
                        @endif
                    </div>

                    @if($sudahDaftar)
                        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm font-semibold">
                            Kamu sudah terdaftar pada kegiatan ini. Cek status pembayaran dan kehadiran pada bagian Riwayat Pendaftaran di halaman utama.
                        </div>
                    @elseif($lewatBatas)
                        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold">
                            Batas waktu pendaftaran ({{ $pengumuman->batas_daftar->format('d M Y') }}) telah berakhir.
                        </div>
                    @elseif(!is_null($sisaKuota) && $sisaKuota <= 0)
                        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold">
                            Kuota peserta untuk kegiatan ini sudah penuh.
                        </div>
                    @else
                        <form action="{{ route('pengumuman.daftar', $pengumuman->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                            @csrf

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap *</label>
                                    <input type="text" name="nama_peserta" value="{{ old('nama_peserta', auth()->user()->name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">NIM *</label>
                                    <input type="text" name="nim" value="{{ old('nim', auth()->user()->nim ?? '') }}" required placeholder="Contoh: 241011700001" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Program Studi / Kelas</label>
                                    <input type="text" name="prodi_kelas" value="{{ old('prodi_kelas') }}" placeholder="Contoh: Sistem Informasi - 05SIFP002" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">No. WhatsApp / HP</label>
                                    <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                                </div>
                            </div>

                            @if($biayaAcara > 0)
                                @php
                                    $metodeAwal = old('metode_pembayaran', 'qris');
                                @endphp
                                <input type="hidden" name="metode_pembayaran" id="metodePembayaranInput" value="{{ $metodeAwal }}">

                                <!-- Pilihan Metode Pembayaran (QRIS / Transfer Bank) -->
                                <div class="rounded-2xl border border-slate-200 bg-slate-50/80 p-5 space-y-5">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div>
                                            <span class="text-xs font-bold uppercase tracking-wide text-[#0e7c6d]">Metode Pembayaran</span>
                                            <p class="text-xs text-slate-500 mt-0.5">Pilih QRIS atau Transfer bank, lalu bayar sesuai nominal tertera.</p>
                                        </div>
                                        <div class="inline-flex rounded-xl bg-slate-200/80 p-1">
                                            <button type="button" id="btnTabQris" onclick="switchPaymentTab('qris')"
                                                class="px-4 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer {{ $metodeAwal === 'qris' ? 'bg-[#0e7c6d] text-white shadow-sm' : 'text-slate-700 hover:text-[#16272b]' }}">
                                                QRIS
                                            </button>
                                            <button type="button" id="btnTabTransfer" onclick="switchPaymentTab('transfer')"
                                                class="px-4 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer {{ $metodeAwal === 'transfer' ? 'bg-[#0e7c6d] text-white shadow-sm' : 'text-slate-700 hover:text-[#16272b]' }}">
                                                Transfer bank
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Panel QRIS -->
                                    <div id="panelQris" class="{{ $metodeAwal === 'qris' ? 'grid' : 'hidden' }} grid-cols-1 md:grid-cols-12 gap-5 items-center pt-1">
                                        <div class="md:col-span-5 flex flex-col items-center justify-center rounded-2xl bg-white border border-slate-200 p-4 text-center space-y-2">
                                            <div class="w-40 h-40 rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 flex flex-col items-center justify-center p-2">
                                                <span class="text-xs font-extrabold text-[#16272b] tracking-wider">QRIS KAMPUS</span>
                                                <span class="text-[11px] text-slate-500 mt-1">Scan via E-Wallet / M-Banking</span>
                                            </div>
                                            <p class="text-[11px] font-semibold text-slate-600">a.n. Panitia Portal Kampus</p>
                                        </div>

                                        <div class="md:col-span-7 space-y-3 text-xs sm:text-sm text-slate-700">
                                            <div class="flex items-start gap-3">
                                                <span class="w-6 h-6 rounded-full bg-[#0e7c6d] text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">1</span>
                                                <p>Buka aplikasi <strong>GoPay, OVO, DANA, ShopeePay</strong>, atau <strong>mobile banking</strong> kamu.</p>
                                            </div>
                                            <div class="flex items-start gap-3">
                                                <span class="w-6 h-6 rounded-full bg-[#0e7c6d] text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">2</span>
                                                <p>Pilih menu <strong>Scan atau QRIS</strong>, lalu arahkan kamera ke kode di samping.</p>
                                            </div>
                                            <div class="flex items-start gap-3">
                                                <span class="w-6 h-6 rounded-full bg-[#0e7c6d] text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">3</span>
                                                <p>Masukkan nominal <strong class="text-[#16272b]">Rp {{ number_format($biayaAcara, 0, ',', '.') }}</strong> persis, lalu selesaikan pembayaran.</p>
                                            </div>
                                            <div class="flex items-start gap-3">
                                                <span class="w-6 h-6 rounded-full bg-[#0e7c6d] text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">4</span>
                                                <p>Screenshot bukti pembayaran, lalu lengkapi form <strong>Upload bukti</strong> di bawah.</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Panel Transfer Bank -->
                                    <div id="panelTransfer" class="{{ $metodeAwal === 'transfer' ? 'block' : 'hidden' }} pt-1 space-y-3">
                                        <div class="rounded-2xl bg-white border border-slate-200 p-4 sm:p-5 space-y-1.5">
                                            <p class="text-xs font-semibold text-slate-500">Informasi Rekening / Tujuan Pembayaran</p>
                                            <p class="text-sm sm:text-base font-extrabold text-[#16272b] break-words">{{ $infoBayar }}</p>
                                            <p class="text-xs text-slate-600 pt-1">
                                                Transfer sebesar <strong class="text-[#0e7c6d]">Rp {{ number_format($biayaAcara, 0, ',', '.') }}</strong>, lalu unggah bukti transfernya pada form di bawah.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Form Upload Bukti Pembayaran -->
                                <div class="rounded-2xl border border-amber-200 bg-amber-50/70 p-5 space-y-4">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <h3 class="text-sm font-bold text-[#16272b]">Upload bukti pembayaran</h3>
                                        <span class="text-xs font-bold text-amber-900">Tagihan: Rp {{ number_format($biayaAcara, 0, ',', '.') }}</span>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-xs font-semibold text-slate-700 mb-1">Aplikasi / bank yang dipakai *</label>
                                            <input type="text" name="kanal_pembayaran" value="{{ old('kanal_pembayaran') }}" required placeholder="GoPay, DANA, BCA, BRI..." class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-slate-700 mb-1">Nama pemilik akun *</label>
                                            <input type="text" name="nama_pengirim" value="{{ old('nama_pengirim', auth()->user()->name) }}" required placeholder="Nama sesuai rekening / e-wallet" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm">
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Bukti pembayaran (JPG, PNG, maks 2MB) *</label>
                                        <label class="flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-300 bg-white hover:border-[#0e7c6d] px-4 py-6 text-center cursor-pointer transition">
                                            <span class="text-xs sm:text-sm font-bold text-[#16272b]">Pilih screenshot / file bukti pembayaran</span>
                                            <span class="text-[11px] text-slate-500 mt-1">JPG atau PNG, maksimal 2 MB</span>
                                            <input type="file" name="bukti_bayar" accept="image/*" required class="mt-3 text-xs text-slate-700 file:mr-3 file:py-1.5 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#16272b] file:text-white">
                                        </label>
                                    </div>
                                </div>
                            @endif

                            <div>
                                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0e7c6d] hover:bg-[#0b6357] text-white text-sm font-semibold transition cursor-pointer">
                                    {{ $biayaAcara > 0 ? 'Kirim bukti pembayaran' : 'Daftar Sekarang' }}
                                </button>
                            </div>
                        </form>
                    @endif
                </section>
            @endif
        @endunless

        <!-- Panel Admin: Rekap Peserta, Export CSV, Pembayaran, Status Kehadiran, Edit & Hapus -->
        @if($isAdmin)
            @if($pengumuman->bisa_daftar)
                <section class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-bold text-[#16272b]">Daftar Peserta Terdaftar ({{ $pengumuman->pendaftarans->count() }})</h2>
                            <p class="text-xs text-slate-500">Verifikasi bukti pembayaran, kelola status kehadiran peserta, atau unduh rekap CSV.</p>
                        </div>
                        <a href="{{ route('pengumuman.export', $pengumuman->id) }}"
                            class="px-4 py-2 rounded-xl bg-[#16272b] hover:bg-[#142530] text-white text-xs font-semibold transition">
                            Export Peserta (.CSV)
                        </a>
                    </div>

                    @if($pengumuman->pendaftarans->isEmpty())
                        <p class="text-xs text-slate-500">Belum ada peserta yang mendaftar.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead>
                                    <tr class="border-b border-slate-200 text-slate-500 uppercase">
                                        <th class="py-2.5 px-3">No</th>
                                        <th class="py-2.5 px-3">Nama Peserta</th>
                                        <th class="py-2.5 px-3">NIM</th>
                                        <th class="py-2.5 px-3">Prodi / Kelas</th>
                                        <th class="py-2.5 px-3">Bukti &amp; Pembayaran</th>
                                        <th class="py-2.5 px-3">Status Kehadiran</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach($pengumuman->pendaftarans as $i => $peserta)
                                        <tr>
                                            <td class="py-2.5 px-3">{{ $i + 1 }}</td>
                                            <td class="py-2.5 px-3 font-bold text-[#16272b]">{{ $peserta->nama_peserta }}</td>
                                            <td class="py-2.5 px-3">{{ $peserta->nim }}</td>
                                            <td class="py-2.5 px-3">{{ $peserta->prodi_kelas ?? '-' }}</td>
                                            <td class="py-2.5 px-3 space-y-1.5">
                                                @if(!empty($peserta->kanal_pembayaran) || !empty($peserta->nama_pengirim))
                                                    <div class="text-[11px] text-slate-600 leading-snug">
                                                        @if(!empty($peserta->kanal_pembayaran))
                                                            <span>{{ strtoupper($peserta->metode_pembayaran ?? 'BAYAR') }} ({{ $peserta->kanal_pembayaran }})</span>
                                                        @endif
                                                        @if(!empty($peserta->nama_pengirim))
                                                            <br><span>a.n. {{ $peserta->nama_pengirim }}</span>
                                                        @endif
                                                    </div>
                                                @endif
                                                @if($peserta->bukti_bayar)
                                                    <div>
                                                        <a href="{{ asset('storage/' . $peserta->bukti_bayar) }}" target="_blank" class="text-[#0e7c6d] font-semibold underline">
                                                            Lihat Bukti Transfer
                                                        </a>
                                                    </div>
                                                @endif
                                                <form action="{{ route('pendaftaran.pembayaran', $peserta->id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select name="status_pembayaran" onchange="this.form.submit()" class="rounded-lg border border-slate-300 px-2.5 py-1 text-xs font-semibold">
                                                        <option value="Gratis" {{ ($peserta->status_pembayaran ?? 'Gratis') === 'Gratis' ? 'selected' : '' }}>Gratis</option>
                                                        <option value="Menunggu Verifikasi" {{ $peserta->status_pembayaran === 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                                                        <option value="Lunas" {{ $peserta->status_pembayaran === 'Lunas' ? 'selected' : '' }}>Lunas</option>
                                                        <option value="Ditolak" {{ $peserta->status_pembayaran === 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                                                    </select>
                                                </form>
                                            </td>
                                            <td class="py-2.5 px-3">
                                                <form action="{{ route('pendaftaran.status', $peserta->id) }}" method="POST" class="flex items-center gap-2">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select name="status_kehadiran" onchange="this.form.submit()" class="rounded-lg border border-slate-300 px-2.5 py-1 text-xs font-semibold">
                                                        <option value="Terdaftar" {{ ($peserta->status_kehadiran ?? 'Terdaftar') === 'Terdaftar' ? 'selected' : '' }}>Terdaftar</option>
                                                        <option value="Hadir" {{ $peserta->status_kehadiran === 'Hadir' ? 'selected' : '' }}>Hadir</option>
                                                        <option value="Dibatalkan" {{ $peserta->status_kehadiran === 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                                    </select>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>
            @endif

            <!-- Form Edit Pengumuman -->
            <section class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-[#16272b]">Edit Pengumuman</h2>
                    <form action="{{ route('pengumuman.destroy', $pengumuman->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pengumuman ini permanen?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold cursor-pointer">
                            Hapus Pengumuman
                        </button>
                    </form>
                </div>

                <form action="{{ route('pengumuman.update', $pengumuman->id) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @csrf
                    @method('PUT')
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Judul *</label>
                        <input type="text" name="judul" value="{{ old('judul', $pengumuman->judul) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori *</label>
                        <select name="kategori_id" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                            @foreach($kategoris as $kat)
                                <option value="{{ $kat->id }}" {{ (int) old('kategori_id', $pengumuman->kategori_id) === $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Terbit *</label>
                        <input type="date" name="tanggal_terbit" value="{{ old('tanggal_terbit', $pengumuman->tanggal_terbit->format('Y-m-d')) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Juara / Tim / Narasumber</label>
                        <input type="text" name="pemenang_atau_pembicara" value="{{ old('pemenang_atau_pembicara', $pengumuman->pemenang_atau_pembicara) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kuota</label>
                        <input type="number" name="kuota" value="{{ old('kuota', $pengumuman->kuota) }}" min="1" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Biaya Pendaftaran (Rp, 0 = Gratis)</label>
                        <input type="number" name="biaya" value="{{ old('biaya', $biayaAcara) }}" min="0" step="1" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Info Rekening / E-Wallet</label>
                        <input type="text" name="info_pembayaran" value="{{ old('info_pembayaran', $pengumuman->info_pembayaran ?: 'Bank BRI 0123-01-000777-50-3 a.n. Panitia Portal Kampus') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Batas Waktu Pendaftaran</label>
                        <input type="date" name="batas_daftar" value="{{ old('batas_daftar', optional($pengumuman->batas_daftar)->format('Y-m-d')) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Status *</label>
                        <select name="status" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                            <option value="Terbit" {{ old('status', $pengumuman->status) === 'Terbit' ? 'selected' : '' }}>Terbit</option>
                            <option value="Draft" {{ old('status', $pengumuman->status) === 'Draft' ? 'selected' : '' }}>Draft</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Ganti Foto / Poster (Opsional)</label>
                        <input type="file" name="gambar" accept="image/*" class="w-full text-xs text-slate-600">
                    </div>
                    <div class="sm:col-span-2 flex flex-wrap gap-6">
                        <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                            <input type="checkbox" name="bisa_daftar" value="1" {{ old('bisa_daftar', $pengumuman->bisa_daftar) ? 'checked' : '' }}>
                            Buka Pendaftaran
                        </label>
                        <label class="inline-flex items-center gap-2 text-xs font-semibold text-amber-700 cursor-pointer">
                            <input type="checkbox" name="is_pinned" value="1" {{ old('is_pinned', $pengumuman->is_pinned) ? 'checked' : '' }}>
                            Sematkan di Paling Atas (Pin)
                        </label>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Isi Detail Pengumuman *</label>
                        <textarea name="isi" rows="6" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('isi', $pengumuman->isi) }}</textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#0e7c6d] hover:bg-[#0b6357] text-white text-sm font-semibold transition cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </section>
        @endif

    </main>

    <script>
        function switchPaymentTab(mode) {
            const input = document.getElementById('metodePembayaranInput');
            const panelQris = document.getElementById('panelQris');
            const panelTransfer = document.getElementById('panelTransfer');
            const btnQris = document.getElementById('btnTabQris');
            const btnTransfer = document.getElementById('btnTabTransfer');

            if (input) input.value = mode;

            if (mode === 'qris') {
                panelQris?.classList.remove('hidden');
                panelQris?.classList.add('grid');
                panelTransfer?.classList.add('hidden');
                panelTransfer?.classList.remove('block');

                btnQris.className = 'px-4 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer bg-[#0e7c6d] text-white shadow-sm';
                btnTransfer.className = 'px-4 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer text-slate-700 hover:text-[#16272b]';
            } else {
                panelTransfer?.classList.remove('hidden');
                panelTransfer?.classList.add('block');
                panelQris?.classList.add('hidden');
                panelQris?.classList.remove('grid');

                btnTransfer.className = 'px-4 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer bg-[#0e7c6d] text-white shadow-sm';
                btnQris.className = 'px-4 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer text-slate-700 hover:text-[#16272b]';
            }
        }
    </script>

</body>
</html>