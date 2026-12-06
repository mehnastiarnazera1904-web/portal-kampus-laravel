<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Pembayaran - Portal Kampus</title>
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
            <h2 class="text-sm sm:text-lg font-bold text-[#16272b] truncate min-w-0">Verifikasi Pembayaran</h2>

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

            <!-- Hero Banner dengan Corak Seimbang -->
            <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#086b5e] via-[#142530] to-[#0f242e] text-white p-4 sm:p-7 shadow-[0_18px_38px_-14px_rgba(15,36,46,0.45)] ring-1 ring-inset ring-white/15 flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4 min-w-0">
                <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 right-0 w-full lg:w-3/4 pattern-starburst-hero opacity-55 [mask-image:linear-gradient(to_left,black_55%,transparent_100%)]"></div>
                <div aria-hidden="true" class="pointer-events-none absolute -right-14 -top-14 w-56 h-56 rounded-full bg-teal-300/12 blur-2xl"></div>

                <div class="relative z-10 space-y-1.5 min-w-0">
                    <span class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1 rounded-full bg-white/10 border border-white/15 text-teal-200 text-[11px] sm:text-xs font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-300 shrink-0"></span>
                        <span class="truncate">Antrean &amp; Validasi Peserta</span>
                    </span>
                    <h1 class="text-lg sm:text-3xl font-bold tracking-tight break-words">Verifikasi Pembayaran Peserta</h1>
                    <p class="text-xs sm:text-sm text-slate-200 leading-relaxed">Periksa bukti pembayaran mahasiswa, setujui status Lunas, atau tolak dengan catatan di satu tempat.</p>
                </div>
                <a href="{{ route('pengumuman.index') }}" class="relative z-10 px-3.5 sm:px-4 py-2 sm:py-2.5 rounded-xl bg-white/15 hover:bg-white/25 border border-white/15 text-white text-xs font-semibold shrink-0 text-center transition">
                    ← Kembali ke Dashboard
                </a>
            </section>

            <!-- Filter Pendaftaran -->
            <section class="bg-white rounded-3xl border border-slate-200 p-4 sm:p-5 shadow-sm min-w-0">
                <form action="{{ route('pengumuman.verifikasi-pembayaran') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-2.5 sm:gap-3">
                    @if(request()->has('all'))
                        <input type="hidden" name="all" value="1">
                    @endif
                    <div class="md:col-span-4 min-w-0">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama peserta, NIM, atau prodi/kelas..."
                            class="w-full min-w-0 rounded-xl border border-slate-300 px-3 sm:px-4 py-2 text-xs sm:text-sm focus:border-[#0e7c6d] outline-none">
                    </div>
                    <div class="md:col-span-4 min-w-0">
                        <select name="pengumuman_id" class="w-full min-w-0 rounded-xl border border-slate-300 px-3 py-2 text-xs sm:text-sm focus:border-[#0e7c6d] outline-none">
                            <option value="">Semua Kegiatan / Pengumuman</option>
                            @foreach($pengumumans as $pg)
                                <option value="{{ $pg->id }}" {{ (string) request('pengumuman_id') === (string) $pg->id ? 'selected' : '' }}>
                                    {{ $pg->judul }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-2 min-w-0">
                        <select name="status_pembayaran" class="w-full min-w-0 rounded-xl border border-slate-300 px-3 py-2 text-xs sm:text-sm focus:border-[#0e7c6d] outline-none">
                            <option value="">Default (Menunggu Cek)</option>
                            @foreach(['Menunggu Verifikasi', 'Lunas', 'Ditolak', 'Gratis'] as $st)
                                <option value="{{ $st }}" {{ request('status_pembayaran') === $st ? 'selected' : '' }}>
                                    {{ $st }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-2 flex gap-2 min-w-0">
                        <button type="submit" class="flex-1 bg-[#0e7c6d] hover:bg-[#0b6357] text-white font-semibold text-xs rounded-xl px-3 py-2 transition cursor-pointer">
                            Filter
                        </button>
                        <a href="{{ route('pengumuman.verifikasi-pembayaran') }}" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold flex items-center justify-center">
                            Reset
                        </a>
                    </div>
                </form>
            </section>

            <!-- Tabel Pendaftaran -->
            <section class="bg-white rounded-3xl border border-slate-200 p-4 sm:p-6 shadow-sm space-y-4 min-w-0">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-sm sm:text-lg font-bold text-[#16272b]">Daftar Pendaftaran ({{ $pendaftarans->count() }})</h2>
                    <a href="{{ route('pengumuman.verifikasi-pembayaran', ['all' => 1]) }}" class="text-xs font-bold text-[#0e7c6d] hover:underline">
                        Tampilkan Semua Status →
                    </a>
                </div>

                @if($pendaftarans->isEmpty())
                    <div class="py-8 sm:py-10 text-center space-y-1">
                        <p class="text-xs sm:text-sm font-bold text-slate-700">Tidak ada pendaftaran pada filter ini</p>
                        <p class="text-[11px] sm:text-xs text-slate-500">Klik "Tampilkan Semua Status" untuk melihat seluruh pendaftaran mahasiswa.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-slate-200 text-slate-500 uppercase tracking-wider text-[11px]">
                                    <th class="py-3 pr-4">Peserta</th>
                                    <th class="py-3 px-4">Kegiatan</th>
                                    <th class="py-3 px-4">Bukti Bayar</th>
                                    <th class="py-3 px-4">Status</th>
                                    <th class="py-3 pl-4">Aksi Verifikasi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($pendaftarans as $p)
                                    @php
                                        $rawBukti = trim((string) ($p->bukti_bayar ?? ''));
                                        $buktiUrl = null;
                                        if ($rawBukti !== '') {
                                            $bersihBukti = ltrim($rawBukti, '/');
                                            if (\Illuminate\Support\Str::startsWith($bersihBukti, ['http://', 'https://'])) {
                                                $buktiUrl = $bersihBukti;
                                            } elseif (\Illuminate\Support\Str::startsWith($bersihBukti, ['storage/', 'images/'])) {
                                                $buktiUrl = asset($bersihBukti);
                                            } else {
                                                $buktiUrl = asset('storage/' . $bersihBukti);
                                            }
                                        }
                                    @endphp
                                    <tr class="align-top">
                                        <td class="py-3.5 pr-4">
                                            <p class="font-bold text-sm text-[#16272b]">{{ $p->nama_peserta }}</p>
                                            <p class="text-slate-500">NIM: {{ $p->nim }} • {{ $p->prodi_kelas ?? '-' }}</p>
                                            @if($p->no_hp)
                                                <p class="text-slate-500">HP: {{ $p->no_hp }}</p>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 max-w-xs">
                                            <a href="{{ route('pengumuman.show', $p->pengumuman_id) }}" class="font-bold text-[#16272b] hover:text-[#0e7c6d] line-clamp-2">
                                                {{ $p->pengumuman->judul ?? 'Kegiatan' }}
                                            </a>
                                            <p class="text-slate-500 mt-0.5">
                                                Biaya: Rp {{ number_format((int) ($p->pengumuman->biaya ?? 0), 0, ',', '.') }}
                                            </p>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            @if($buktiUrl)
                                                <a href="{{ $buktiUrl }}" target="_blank" rel="noopener noreferrer" class="inline-block group">
                                                    <img src="{{ $buktiUrl }}" alt="Bukti bayar {{ $p->nama_peserta }}" class="w-16 h-16 object-cover rounded-xl border border-slate-200 group-hover:opacity-90 transition" loading="lazy">
                                                    <span class="block text-[11px] font-semibold text-[#0e7c6d] mt-1 group-hover:underline">Lihat Penuh</span>
                                                </a>
                                            @else
                                                <span class="text-slate-400">Tidak ada bukti</span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 space-y-1.5">
                                            @php
                                                $stBayar = $p->status_pembayaran ?? 'Gratis';
                                                $badgeClass = match($stBayar) {
                                                    'Lunas' => 'bg-emerald-100 text-emerald-800',
                                                    'Menunggu Verifikasi' => 'bg-amber-100 text-amber-800',
                                                    'Ditolak' => 'bg-rose-100 text-rose-800',
                                                    default => 'bg-slate-100 text-slate-700',
                                                };
                                            @endphp
                                            <span class="inline-block px-2.5 py-1 rounded-full font-semibold {{ $badgeClass }}">
                                                {{ $stBayar }}
                                            </span>
                                            <p class="text-[11px] text-slate-500">Hadir: {{ $p->status_kehadiran ?? 'Terdaftar' }}</p>
                                        </td>
                                        <td class="py-3.5 pl-4 min-w-[220px]">
                                            <form action="{{ route('pendaftaran.pembayaran', $p->id) }}" method="POST" class="space-y-2">
                                                @csrf
                                                @method('PATCH')
                                                <select name="status_pembayaran" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                                                    @foreach(['Menunggu Verifikasi', 'Lunas', 'Ditolak', 'Gratis'] as $opt)
                                                        <option value="{{ $opt }}" {{ ($p->status_pembayaran ?? 'Gratis') === $opt ? 'selected' : '' }}>
                                                            {{ $opt }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <input type="text" name="catatan_pembayaran" value="{{ $p->catatan_pembayaran ?? '' }}" placeholder="Catatan (opsional)" class="w-full rounded-lg border border-slate-300 px-2.5 py-1 text-xs">
                                                <button type="submit" class="w-full py-1.5 rounded-lg bg-[#0e7c6d] hover:bg-[#0b6357] text-white font-semibold text-xs transition cursor-pointer">
                                                    Simpan Status
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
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