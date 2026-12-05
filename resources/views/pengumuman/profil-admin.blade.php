<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Admin - Portal Kampus</title>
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
            <h2 class="text-sm sm:text-lg font-bold text-[#16272b] truncate min-w-0">Profil Admin</h2>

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
            <!-- Hero Banner dengan Corak Seimbang -->
            <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#086b5e] via-[#142530] to-[#0f242e] text-white p-4 sm:p-7 shadow-[0_18px_38px_-14px_rgba(15,36,46,0.45)] ring-1 ring-inset ring-white/15 flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4 min-w-0">
                <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 right-0 w-full lg:w-3/4 pattern-starburst-hero opacity-55 [mask-image:linear-gradient(to_left,black_55%,transparent_100%)]"></div>
                <div aria-hidden="true" class="pointer-events-none absolute -right-14 -top-14 w-56 h-56 rounded-full bg-teal-300/12 blur-2xl"></div>

                <div class="relative z-10 space-y-1.5 min-w-0">
                    <span class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1 rounded-full bg-white/10 border border-white/15 text-teal-200 text-[11px] sm:text-xs font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-300 shrink-0"></span>
                        <span class="truncate">Akun Pengelola Portal</span>
                    </span>
                    <h1 class="text-lg sm:text-3xl font-bold tracking-tight break-words">Profil Administrator</h1>
                    <p class="text-xs sm:text-sm text-slate-200 leading-relaxed">Informasi akun pengelola, ringkasan publikasi, dan status pendaftaran peserta.</p>
                </div>
                <div class="relative z-10 flex flex-wrap gap-2 shrink-0">
                    <a href="{{ route('pengumuman.tambah-berita') }}" class="px-3.5 sm:px-4 py-2 sm:py-2.5 rounded-xl bg-[#0e7c6d] hover:bg-[#0b6357] text-white text-xs font-semibold text-center transition">
                        + Tambah Berita
                    </a>
                    <a href="{{ route('pengumuman.index') }}" class="px-3.5 sm:px-4 py-2 sm:py-2.5 rounded-xl bg-white/15 hover:bg-white/25 border border-white/15 text-white text-xs font-semibold text-center transition">
                        ← Kembali ke Dashboard
                    </a>
                </div>
            </section>

            <!-- Kartu Statistik Admin -->
            <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 min-w-0">
                <div class="bg-white rounded-3xl border border-slate-200 p-4 sm:p-5 shadow-sm min-w-0">
                    <p class="text-xs font-semibold text-slate-500">Total Pengumuman</p>
                    <p class="text-xl sm:text-2xl font-bold text-[#16272b] mt-1">{{ $statistik['total_pengumuman'] ?? 0 }}</p>
                    <p class="text-[11px] text-slate-500 mt-1">Terbit: {{ $jumlahTerbit }} • Draft: {{ $jumlahDraft }}</p>
                </div>
                <div class="bg-white rounded-3xl border border-slate-200 p-4 sm:p-5 shadow-sm min-w-0">
                    <p class="text-xs font-semibold text-slate-500">Total Pendaftar</p>
                    <p class="text-xl sm:text-2xl font-bold text-[#0e7c6d] mt-1">{{ $statistik['total_pendaftar'] ?? 0 }}</p>
                    <p class="text-[11px] text-slate-500 mt-1">Seluruh kegiatan kampus</p>
                </div>
                <div class="bg-white rounded-3xl border border-slate-200 p-4 sm:p-5 shadow-sm min-w-0">
                    <p class="text-xs font-semibold text-slate-500">Menunggu Verifikasi</p>
                    <p class="text-xl sm:text-2xl font-bold text-amber-600 mt-1">{{ $statistik['menunggu_verifikasi'] ?? 0 }}</p>
                    <p class="text-[11px] text-slate-500 mt-1">Bukti bayar perlu dicek</p>
                </div>
                <div class="bg-white rounded-3xl border border-slate-200 p-4 sm:p-5 shadow-sm min-w-0">
                    <p class="text-xs font-semibold text-slate-500">Pembayaran Lunas &amp; Kategori</p>
                    <p class="text-xl sm:text-2xl font-bold text-emerald-700 mt-1">{{ $statistik['lunas'] ?? 0 }}</p>
                    <p class="text-[11px] text-slate-500 mt-1">{{ $jumlahKategori }} kategori aktif</p>
                </div>
            </section>

            <!-- Informasi Akun Admin -->
            <section class="bg-white rounded-3xl border border-slate-200 p-4 sm:p-6 shadow-sm space-y-4 min-w-0">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-sm sm:text-lg font-bold text-[#16272b]">Informasi Akun</h2>
                    <a href="{{ route('pengumuman.index') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-[#16272b] text-xs font-semibold transition">
                        Kelola Portal
                    </a>
                </div>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4 text-xs">
                    <div class="p-3.5 sm:p-4 rounded-2xl bg-slate-50 border border-slate-200/80 min-w-0">
                        <dt class="text-slate-500 font-semibold">Nama Pengelola</dt>
                        <dd class="text-sm font-bold text-[#16272b] mt-1 break-words">{{ $user->name }}</dd>
                    </div>
                    <div class="p-3.5 sm:p-4 rounded-2xl bg-slate-50 border border-slate-200/80 min-w-0">
                        <dt class="text-slate-500 font-semibold">Email Akun</dt>
                        <dd class="text-sm font-bold text-[#16272b] mt-1 break-all">{{ $user->email }}</dd>
                    </div>
                    <div class="p-3.5 sm:p-4 rounded-2xl bg-slate-50 border border-slate-200/80 min-w-0">
                        <dt class="text-slate-500 font-semibold">Peran Pengguna</dt>
                        <dd class="text-sm font-bold text-[#0e7c6d] mt-1">Administrator</dd>
                    </div>
                    <div class="p-3.5 sm:p-4 rounded-2xl bg-slate-50 border border-slate-200/80 min-w-0">
                        <dt class="text-slate-500 font-semibold">Akses Cepat Publikasi</dt>
                        <dd class="mt-1">
                            <a href="{{ route('pengumuman.tambah-berita') }}" class="text-xs font-bold text-[#0e7c6d] hover:underline">
                                Buat Pengumuman &amp; Kelola Kategori →
                            </a>
                        </dd>
                    </div>
                </dl>
            </section>

            <!-- Pengumuman Terbaru -->
            <section class="bg-white rounded-3xl border border-slate-200 p-4 sm:p-6 shadow-sm space-y-4 min-w-0">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-sm sm:text-lg font-bold text-[#16272b]">Pengumuman Terbaru</h2>
                    <a href="{{ route('pengumuman.index') }}" class="text-xs font-bold text-[#0e7c6d] hover:underline shrink-0">
                        Lihat Semua →
                    </a>
                </div>

                @if($pengumumanTerbaru->isEmpty())
                    <p class="text-xs text-slate-500 py-3">Belum ada pengumuman yang tercatat.</p>
                @else
                    <div class="divide-y divide-slate-100 text-xs">
                        @foreach($pengumumanTerbaru as $item)
                            <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-3 min-w-0">
                                <div class="min-w-0">
                                    <p class="font-bold text-sm text-[#16272b] break-words">{{ $item->judul }}</p>
                                    <p class="text-slate-500 mt-0.5 break-words">
                                        {{ $item->kategori->nama_kategori ?? 'Umum' }} • {{ $item->tanggal_terbit->format('d M Y') }} • {{ $item->pendaftarans_count }} pendaftar
                                    </p>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <span class="px-2.5 py-1 rounded-full font-semibold {{ $item->status === 'Terbit' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $item->status }}
                                    </span>
                                    <a href="{{ route('pengumuman.show', $item->id) }}" class="text-[#0e7c6d] font-bold hover:underline">
                                        Kelola →
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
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