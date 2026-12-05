<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Berita - Portal Kampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        /* Corak hero banner seimbang: disamakan dengan halaman lain */
        .pattern-starburst-hero {
            background-image: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%2399f6e4' stroke-opacity='0.18' stroke-width='1.05'%3E%3Cpath d='M40 4 L49 31 L76 40 L49 49 L40 76 L31 49 L4 40 L31 31 Z'/%3E%3Ccircle cx='40' cy='40' r='16'/%3E%3Ccircle cx='40' cy='40' r='6' stroke-opacity='0.24'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 80px 80px;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col overflow-x-hidden selection:bg-[#0e7c6d]/20 selection:text-[#0b6357]">

    @include('pengumuman.partials.sidebar-admin')

    <div class="pl-14 sm:pl-56 lg:pl-64 flex-1 flex flex-col min-w-0">
        <!-- Topbar Tetap Saat Scroll -->
        <header class="bg-white/95 backdrop-blur border-b border-slate-200/90 sticky top-0 z-20 h-16 flex items-center justify-between px-3 sm:px-6 lg:px-8 gap-2 sm:gap-4 shadow-2xs">
            <h2 class="text-sm sm:text-lg font-bold text-[#16272b] truncate min-w-0">Tambah Berita</h2>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-100 border border-slate-200 text-xs">
                    <span class="w-2 h-2 rounded-full bg-[#0e7c6d]"></span>
                    <span class="font-semibold text-[#0e7c6d]">Admin</span>
                    <span class="text-slate-400">|</span>
                    <span class="font-semibold text-[#16272b]">{{ auth()->user()->name }}</span>
                </div>

                <button type="button"
                        onclick="bukaModalKeluar()"
                        class="px-3 sm:px-3.5 py-1.5 rounded-xl bg-rose-600 hover:bg-rose-500 active:translate-y-0.5 text-white text-xs font-semibold transition cursor-pointer">
                    Keluar
                </button>
            </div>
        </header>

        <main class="max-w-7xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-4 sm:py-6 space-y-4 sm:space-y-6 flex-1 min-w-0">
            @if(session('success'))
                <div class="p-3.5 sm:p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="p-3.5 sm:p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm font-semibold">
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="p-3.5 sm:p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm">
                    <p class="font-bold mb-1">Periksa kembali isian form:</p>
                    <ul class="list-disc list-inside text-xs space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Hero Banner dengan Corak Seimbang -->
            <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#086b5e] via-[#142530] to-[#0f242e] text-white p-4 sm:p-7 shadow-[0_18px_38px_-14px_rgba(15,36,46,0.45)] ring-1 ring-inset ring-white/15 flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4 min-w-0">
                <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 right-0 w-full lg:w-3/4 pattern-starburst-hero opacity-55 [mask-image:linear-gradient(to_left,black_55%,transparent_100%)]"></div>
                <div aria-hidden="true" class="pointer-events-none absolute -right-14 -top-14 w-56 h-56 rounded-full bg-teal-300/12 blur-2xl"></div>

                <div class="relative z-10 space-y-1.5 min-w-0">
                    <span class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1 rounded-full bg-white/10 border border-white/15 text-teal-200 text-[11px] sm:text-xs font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-300 shrink-0"></span>
                        <span class="truncate">Publikasi &amp; Kategori</span>
                    </span>
                    <h1 class="text-lg sm:text-3xl font-bold tracking-tight break-words">Tambah Pengumuman / Berita Baru</h1>
                    <p class="text-xs sm:text-sm text-slate-200 leading-relaxed">Terbitkan informasi resmi, event, atau kelola kategori pengumuman kampus.</p>
                </div>
                <a href="{{ route('pengumuman.index') }}" class="relative z-10 px-3.5 sm:px-4 py-2 sm:py-2.5 rounded-xl bg-white/15 hover:bg-white/25 border border-white/15 text-white text-xs font-semibold shrink-0 text-center transition">
                    ← Lihat Daftar Pengumuman
                </a>
            </section>

            <section class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6 min-w-0">
                <!-- Form Tambah Pengumuman -->
                <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-200 p-4 sm:p-6 shadow-sm min-w-0">
                    <div class="flex items-center justify-between gap-2 mb-4">
                        <h2 class="text-sm sm:text-lg font-bold text-[#16272b]">Form Pengumuman / Berita</h2>
                        <span class="px-2.5 py-1 rounded-lg bg-teal-50 text-[#0e7c6d] text-[11px] sm:text-xs font-semibold shrink-0">Mode Admin</span>
                    </div>

                    <form action="{{ route('pengumuman.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5 sm:space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 sm:gap-4">
                            <div class="sm:col-span-2 min-w-0">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Pengumuman / Berita *</label>
                                <input type="text" name="judul" value="{{ old('judul') }}" required class="w-full min-w-0 rounded-xl border border-slate-300 px-3 sm:px-3.5 py-2 text-xs sm:text-sm">
                            </div>

                            <div class="min-w-0">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori *</label>
                                <select name="kategori_id" required class="w-full min-w-0 rounded-xl border border-slate-300 px-3 sm:px-3.5 py-2 text-xs sm:text-sm">
                                    @foreach($kategoris as $kat)
                                        <option value="{{ $kat->id }}" {{ (string) old('kategori_id') === (string) $kat->id ? 'selected' : '' }}>
                                            {{ $kat->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="min-w-0">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Terbit *</label>
                                <input type="date" name="tanggal_terbit" value="{{ old('tanggal_terbit', date('Y-m-d')) }}" required class="w-full min-w-0 rounded-xl border border-slate-300 px-3 sm:px-3.5 py-2 text-xs sm:text-sm">
                            </div>

                            <div class="min-w-0">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Juara Lomba / Tim / Narasumber</label>
                                <input type="text" name="pemenang_atau_pembicara" value="{{ old('pemenang_atau_pembicara') }}" placeholder="Opsional" class="w-full min-w-0 rounded-xl border border-slate-300 px-3 sm:px-3.5 py-2 text-xs sm:text-sm">
                            </div>

                            <div class="min-w-0">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Kuota Peserta (Opsional)</label>
                                <input type="number" name="kuota" min="1" value="{{ old('kuota') }}" placeholder="Contoh: 100" class="w-full min-w-0 rounded-xl border border-slate-300 px-3 sm:px-3.5 py-2 text-xs sm:text-sm">
                            </div>

                            <div class="min-w-0">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Biaya Pendaftaran (Rp, 0 = Gratis)</label>
                                <input type="number" name="biaya" min="0" value="{{ old('biaya', 0) }}" placeholder="Contoh: 25000" class="w-full min-w-0 rounded-xl border border-slate-300 px-3 sm:px-3.5 py-2 text-xs sm:text-sm">
                            </div>

                            <div class="min-w-0">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Info Rekening / E-Wallet</label>
                                <input type="text" name="info_pembayaran" value="{{ old('info_pembayaran', 'BCA 1234567890 a.n. Panitia Portal Kampus • DANA/OVO 081200001234') }}" class="w-full min-w-0 rounded-xl border border-slate-300 px-3 sm:px-3.5 py-2 text-xs sm:text-sm">
                            </div>

                            <div class="min-w-0">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Batas Waktu Pendaftaran</label>
                                <input type="date" name="batas_daftar" value="{{ old('batas_daftar') }}" class="w-full min-w-0 rounded-xl border border-slate-300 px-3 sm:px-3.5 py-2 text-xs sm:text-sm">
                            </div>

                            <div class="min-w-0">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Status Publikasi *</label>
                                <select name="status" class="w-full min-w-0 rounded-xl border border-slate-300 px-3 sm:px-3.5 py-2 text-xs sm:text-sm">
                                    <option value="Terbit" {{ old('status', 'Terbit') === 'Terbit' ? 'selected' : '' }}>Terbit</option>
                                    <option value="Draft" {{ old('status') === 'Draft' ? 'selected' : '' }}>Draft</option>
                                </select>
                            </div>

                            <div class="sm:col-span-2 min-w-0">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Foto Juara / Poster Event (JPG/PNG, maks 2MB)</label>
                                <input type="file" name="gambar" accept="image/*" class="w-full max-w-full text-xs text-slate-600 file:mr-2 sm:file:mr-3 file:py-2 file:px-3 sm:file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-[#0e7c6d]">
                            </div>

                            <div class="sm:col-span-2 flex flex-wrap gap-4 sm:gap-6 pt-1">
                                <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                                    <input type="checkbox" name="bisa_daftar" value="1" {{ old('bisa_daftar') ? 'checked' : '' }} class="rounded text-[#0e7c6d] shrink-0">
                                    <span>Buka Pendaftaran Event / Seminar / Lomba</span>
                                </label>
                                <label class="inline-flex items-center gap-2 text-xs font-semibold text-amber-700 cursor-pointer">
                                    <input type="checkbox" name="is_pinned" value="1" {{ old('is_pinned') ? 'checked' : '' }} class="rounded text-amber-600 shrink-0">
                                    <span>Sematkan di Paling Atas (Pin)</span>
                                </label>
                            </div>

                            <div class="sm:col-span-2 min-w-0">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Isi Detail Pengumuman *</label>
                                <textarea name="isi" rows="4" required class="w-full min-w-0 rounded-xl border border-slate-300 px-3 sm:px-3.5 py-2 text-xs sm:text-sm">{{ old('isi') }}</textarea>
                            </div>
                        </div>

                        <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-[#0e7c6d] hover:bg-[#0b6357] text-white text-xs sm:text-sm font-semibold transition cursor-pointer">
                            + Terbitkan Pengumuman
                        </button>
                    </form>
                </div>

                <!-- Kelola Kategori Dinamis -->
                <div class="bg-white rounded-3xl border border-slate-200 p-4 sm:p-6 shadow-sm flex flex-col justify-between space-y-5 min-w-0">
                    <div class="space-y-4 min-w-0">
                        <h2 class="text-sm sm:text-lg font-bold text-[#16272b]">Kelola Kategori</h2>
                        <form action="{{ route('kategori.store') }}" method="POST" class="space-y-3">
                            @csrf
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Kategori Baru</label>
                                <input type="text" name="nama_kategori" required placeholder="Contoh: Beasiswa & Magang" class="w-full min-w-0 rounded-xl border border-slate-300 px-3 sm:px-3.5 py-2 text-xs sm:text-sm">
                            </div>
                            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#16272b] hover:bg-[#142530] text-white text-xs font-semibold transition cursor-pointer">
                                + Tambah Kategori
                            </button>
                        </form>

                        <div class="pt-2 border-t border-slate-100 space-y-2">
                            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Daftar Kategori Aktif</p>
                            @foreach($kategoris as $kat)
                                <div class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200/70 text-xs min-w-0">
                                    <span class="font-semibold text-slate-700 truncate">{{ $kat->nama_kategori }} ({{ $kat->pengumumans_count }})</span>
                                    @if($kat->pengumumans_count === 0)
                                        <form action="{{ route('kategori.destroy', $kat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')" class="shrink-0 m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:underline font-semibold cursor-pointer">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- Modal Konfirmasi Keluar -->
    <div id="modalKeluar"
         role="dialog"
         aria-modal="true"
         aria-labelledby="judulModalKeluar"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-[#040d12]/65 backdrop-blur-xs p-4 opacity-0 transition-opacity duration-200">
        <div id="kartuModalKeluar"
             class="relative w-full max-w-sm rounded-[28px] bg-gradient-to-b from-white via-white to-slate-50/90 p-6 text-slate-800 shadow-[0_28px_65px_-12px_rgba(0,0,0,0.48),inset_0_1px_0_rgba(255,255,255,0.95)] ring-1 ring-teal-900/10 border border-white/80 overflow-hidden scale-95 transition-all duration-200">

            <div class="flex items-start gap-3.5">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-rose-50 to-rose-100 border border-rose-200/80 text-rose-600 flex items-center justify-center shrink-0 shadow-[0_8px_16px_-6px_rgba(225,29,72,0.28),inset_0_1px_0_rgba(255,255,255,0.9)]">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </div>

                <div class="min-w-0 flex-1">
                    <span class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-[#0e7c6d] bg-teal-50 border border-teal-200/70 px-2.5 py-0.5 rounded-full">
                        Konfirmasi Sesi
                    </span>
                    <h3 id="judulModalKeluar" class="mt-1.5 text-lg font-extrabold tracking-tight text-[#16272b]">
                        Yakin mau keluar?
                    </h3>
                </div>
            </div>

            <p class="mt-3 text-xs sm:text-sm text-slate-600 leading-relaxed">
                Sesi login kamu akan diakhiri dan kamu perlu masuk kembali untuk mengakses <strong class="font-semibold text-[#16272b]">Portal Kampus</strong>.
            </p>

            <div class="mt-6 pt-4 border-t border-slate-200/80 flex items-center justify-end gap-2.5">
                <button type="button"
                        onclick="tutupModalKeluar()"
                        class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 active:translate-y-0.5 text-slate-700 text-xs font-bold shadow-2xs transition cursor-pointer">
                    Batal
                </button>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit"
                            class="px-4 py-2 rounded-xl bg-gradient-to-r from-rose-600 to-rose-500 hover:from-rose-500 hover:to-rose-600 active:translate-y-0.5 text-white text-xs font-bold shadow-[0_10px_20px_-6px_rgba(225,29,72,0.55),inset_0_1px_0_rgba(255,255,255,0.25)] transition inline-flex items-center gap-1.5 cursor-pointer">
                        <span>Ya, Keluar</span>
                        <span aria-hidden="true">→</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function bukaModalKeluar() {
            const modal = document.getElementById('modalKeluar');
            const kartu = document.getElementById('kartuModalKeluar');
            if (!modal || !kartu) return;

            modal.classList.remove('hidden');
            modal.classList.add('flex');

            requestAnimationFrame(() => {
                modal.classList.remove('opacity-0');
                modal.classList.add('opacity-100');
                kartu.classList.remove('scale-95');
                kartu.classList.add('scale-100');
            });
        }

        function tutupModalKeluar() {
            const modal = document.getElementById('modalKeluar');
            const kartu = document.getElementById('kartuModalKeluar');
            if (!modal || !kartu) return;

            modal.classList.remove('opacity-100');
            modal.classList.add('opacity-0');
            kartu.classList.remove('scale-100');
            kartu.classList.add('scale-95');

            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 180);
        }

        document.getElementById('modalKeluar')?.addEventListener('click', function (e) {
            if (e.target === this) {
                tutupModalKeluar();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                const modal = document.getElementById('modalKeluar');
                if (modal && !modal.classList.contains('hidden')) {
                    tutupModalKeluar();
                }
            }
        });
    </script>

</body>
</html>