<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tersimpan - Portal Pengumuman &amp; Berita Kampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        /* Corak hero banner seimbang: disamakan dengan dashboard, riwayat & profil */
        .pattern-starburst-hero {
            background-image: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%2399f6e4' stroke-opacity='0.18' stroke-width='1.05'%3E%3Cpath d='M40 4 L49 31 L76 40 L49 49 L40 76 L31 49 L4 40 L31 31 Z'/%3E%3Ccircle cx='40' cy='40' r='16'/%3E%3Ccircle cx='40' cy='40' r='6' stroke-opacity='0.24'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 80px 80px;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col selection:bg-[#0e7c6d]/20 selection:text-[#0b6357]">

    @include('pengumuman.partials.sidebar-mahasiswa')

    <div class="pl-14 sm:pl-56 lg:pl-64 flex-1 flex flex-col min-w-0">
        <!-- Topbar Tetap Saat Scroll -->
        <header class="bg-white/95 backdrop-blur border-b border-slate-200/90 sticky top-0 z-20 h-16 flex items-center justify-between px-3 sm:px-6 lg:px-8 gap-2 sm:gap-4 shadow-2xs">
            <h2 class="text-sm sm:text-lg font-bold text-[#16272b] truncate">Tersimpan</h2>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-100 border border-slate-200 text-xs">
                    <span class="w-2 h-2 rounded-full bg-[#0e7c6d]"></span>
                    <span class="font-semibold text-[#0e7c6d]">Mahasiswa</span>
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

        <main class="max-w-7xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-4 sm:py-6 space-y-4 sm:space-y-6 flex-1">
            @if(session('success'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#086b5e] via-[#142530] to-[#0f242e] text-white p-4 sm:p-7 shadow-[0_18px_38px_-14px_rgba(15,36,46,0.45)] ring-1 ring-inset ring-white/15 flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
                <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 right-0 w-full lg:w-3/4 pattern-starburst-hero opacity-55 [mask-image:linear-gradient(to_left,black_55%,transparent_100%)]"></div>
                <div aria-hidden="true" class="pointer-events-none absolute -right-14 -top-14 w-56 h-56 rounded-full bg-teal-300/12 blur-2xl"></div>

                <div class="relative z-10 space-y-1 sm:space-y-1.5 min-w-0">
                    <span class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1 rounded-full bg-white/10 border border-white/15 text-teal-200 text-[11px] sm:text-xs font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-300"></span>
                        Daftar Baca Nanti
                    </span>
                    <h1 class="text-xl sm:text-3xl font-bold tracking-tight">Tersimpan</h1>
                    <p class="text-xs sm:text-sm text-slate-200">Pengumuman, beasiswa, dan kegiatan kampus yang sudah kamu simpan.</p>
                </div>
                <a href="{{ route('pengumuman.index') }}" class="relative z-10 px-3.5 sm:px-4 py-2 sm:py-2.5 rounded-xl bg-white/15 hover:bg-white/25 border border-white/15 text-white text-xs font-semibold shrink-0 text-center transition">
                    ← Kembali ke Dashboard
                </a>
            </section>

            @if($pengumumans->isEmpty())
                <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-12 text-center space-y-2 shadow-sm">
                    <p class="text-sm sm:text-base font-bold text-[#16272b]">Belum ada pengumuman yang disimpan</p>
                    <p class="text-xs text-slate-500">Klik tombol <strong>Simpan</strong> pada kartu pengumuman di Dashboard untuk menyimpannya di sini.</p>
                    <a href="{{ route('pengumuman.index') }}" class="inline-block mt-2 px-4 py-2 rounded-xl bg-[#0e7c6d] hover:bg-[#0b6357] text-white text-xs font-semibold transition">
                        Jelajahi Dashboard
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                    @foreach($pengumumans as $item)
                        @php
                            $biayaAcara = (int) ($item->biaya ?? 0);
                        @endphp
                        <article class="bg-white rounded-3xl border border-slate-200/90 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between">
                            <div class="p-4 sm:p-5 space-y-3">
                                <div class="flex items-center justify-between gap-2 text-xs text-slate-500">
                                    <span class="px-2.5 py-1 rounded-full bg-teal-50 text-[#0e7c6d] font-semibold">
                                        {{ $item->kategori->nama_kategori ?? 'Umum' }}
                                    </span>
                                    <span>{{ $item->tanggal_terbit->format('d M Y') }}</span>
                                </div>

                                @if($item->bisa_daftar)
                                    <p class="text-xs font-semibold {{ $biayaAcara > 0 ? 'text-amber-700' : 'text-[#0e7c6d]' }}">
                                        {{ $biayaAcara > 0 ? 'Biaya: Rp ' . number_format($biayaAcara, 0, ',', '.') : 'Pendaftaran Gratis' }}
                                    </p>
                                @endif

                                <h2 class="font-bold text-sm sm:text-base text-[#16272b] leading-snug">
                                    <a href="{{ route('pengumuman.show', $item->id) }}" class="hover:text-[#0e7c6d] transition">
                                        {{ $item->judul }}
                                    </a>
                                </h2>

                                <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed">
                                    {{ $item->isi }}
                                </p>
                            </div>

                            <div class="px-4 sm:px-5 py-3.5 border-t border-slate-100 flex items-center justify-between gap-2">
                                <form action="{{ route('pengumuman.bookmark', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition cursor-pointer">
                                        Hapus Simpan
                                    </button>
                                </form>
                                <a href="{{ route('pengumuman.show', $item->id) }}" class="text-xs font-bold text-[#0e7c6d] hover:underline">
                                    Lihat Detail →
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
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