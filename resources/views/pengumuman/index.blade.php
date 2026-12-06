<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Portal Pengumuman &amp; Berita Kampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        /* Corak halus untuk thumbnail kosong */
        .pattern-starburst-subtle {
            background-image: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%2399f6e4' stroke-opacity='0.14' stroke-width='1'%3E%3Cpath d='M40 4 L49 31 L76 40 L49 49 L40 76 L31 49 L4 40 L31 31 Z'/%3E%3Ccircle cx='40' cy='40' r='16'/%3E%3Ccircle cx='40' cy='40' r='6' stroke-opacity='0.22'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 80px 80px;
        }

        /* Corak hero banner seimbang: cukup kelihatan tapi tidak terlalu terang */
        .pattern-starburst-hero {
            background-image: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%2399f6e4' stroke-opacity='0.18' stroke-width='1.05'%3E%3Cpath d='M40 4 L49 31 L76 40 L49 49 L40 76 L31 49 L4 40 L31 31 Z'/%3E%3Ccircle cx='40' cy='40' r='16'/%3E%3Ccircle cx='40' cy='40' r='6' stroke-opacity='0.24'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 80px 80px;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col selection:bg-[#0e7c6d]/20 selection:text-[#0b6357]">

    @php
        $apresiasiList = $apresiasiIds ?? [];
        $bookmarkList = $bookmarkedIds ?? [];
    @endphp

    @if($isAdmin)
        @include('pengumuman.partials.sidebar-admin')
    @else
        @include('pengumuman.partials.sidebar-mahasiswa')
    @endif

    <div class="pl-14 sm:pl-56 lg:pl-64 flex-1 flex flex-col min-w-0">
        <!-- Topbar Tetap Saat Scroll -->
        <header class="bg-white/95 backdrop-blur border-b border-slate-200/90 sticky top-0 z-20 h-16 flex items-center justify-between px-3 sm:px-6 lg:px-8 gap-2 sm:gap-4 shadow-2xs">
            <h2 class="text-sm sm:text-lg font-bold text-[#16272b] truncate min-w-0">Dashboard</h2>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-100 border border-slate-200 text-xs shadow-2xs">
                    <span class="w-2 h-2 rounded-full bg-[#0e7c6d]"></span>
                    <span class="font-semibold text-[#0e7c6d]">{{ $isAdmin ? 'Admin' : 'Mahasiswa' }}</span>
                    <span class="text-slate-400">|</span>
                    <span class="font-semibold text-[#16272b]">{{ auth()->user()->name }}</span>
                </div>

                <button type="button"
                        onclick="bukaModalKeluar()"
                        class="px-3 sm:px-3.5 py-1.5 rounded-xl bg-rose-600 hover:bg-rose-500 active:translate-y-0.5 text-white text-xs font-semibold shadow-xs transition cursor-pointer">
                    Keluar
                </button>
            </div>
        </header>

        <main class="max-w-7xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-4 sm:py-6 space-y-4 sm:space-y-6 flex-1 min-w-0">

            <!-- Alert Flash -->
            @if(session('success'))
                <div class="p-3.5 sm:p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-semibold shadow-2xs">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="p-3.5 sm:p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm font-semibold shadow-2xs">
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="p-3.5 sm:p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm shadow-2xs">
                    <p class="font-bold mb-1">Periksa kembali isian form:</p>
                    <ul class="list-disc list-inside text-xs space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Hero Banner Teal & Navy dengan Corak Seimbang -->
            <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#086b5e] via-[#142530] to-[#0f242e] text-white p-4 sm:p-7 shadow-[0_18px_38px_-14px_rgba(15,36,46,0.45)] ring-1 ring-inset ring-white/15">
                <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 right-0 w-full lg:w-3/4 pattern-starburst-hero opacity-55 [mask-image:linear-gradient(to_left,black_55%,transparent_100%)]"></div>
                <div aria-hidden="true" class="pointer-events-none absolute -right-14 -top-14 w-56 h-56 rounded-full bg-teal-300/12 blur-2xl"></div>

                <div class="relative z-10 flex flex-col xl:flex-row xl:items-center justify-between gap-4 sm:gap-6 min-w-0">
                    <div class="space-y-1.5 sm:space-y-2 max-w-2xl min-w-0">
                        <span class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1 rounded-full bg-white/10 border border-white/15 text-teal-200 text-[11px] sm:text-xs font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-300 shrink-0"></span>
                            <span class="truncate">Sistem Informasi Akademik &amp; Kemahasiswaan</span>
                        </span>
                        <h1 class="text-lg sm:text-3xl font-bold tracking-tight break-words">
                            Halo, {{ auth()->user()->name }}
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-200 leading-relaxed">
                            Pantau pengumuman resmi akademik, prestasi mahasiswa, seminar nasional, serta daftarkan diri kamu langsung pada kegiatan kampus yang tersedia.
                        </p>
                    </div>

                    <!-- Statistik Ringkas (Bisa Diklik) -->
                    <div class="grid {{ $isAdmin ? 'grid-cols-2 sm:grid-cols-4' : 'grid-cols-3' }} gap-2 sm:gap-3 shrink-0 min-w-0">
                        <a href="{{ route('pengumuman.index') }}" class="bg-[#061419]/55 hover:bg-[#061419]/75 backdrop-blur border border-white/15 rounded-2xl p-2.5 sm:p-4 text-center shadow-[inset_0_1px_0_rgba(255,255,255,0.12)] transition active:scale-95 min-w-0">
                            <p class="text-lg sm:text-2xl font-bold text-white">{{ $statistik['total_pengumuman'] ?? $pengumumans->count() }}</p>
                            <p class="text-[11px] sm:text-xs text-teal-200 font-medium mt-0.5 leading-tight">Total Info →</p>
                        </a>

                        @if($isAdmin)
                            <a href="{{ route('pengumuman.verifikasi-pembayaran') }}" class="bg-[#061419]/55 hover:bg-[#061419]/75 backdrop-blur border border-white/15 rounded-2xl p-2.5 sm:p-4 text-center shadow-[inset_0_1px_0_rgba(255,255,255,0.12)] transition active:scale-95 min-w-0">
                                <p class="text-lg sm:text-2xl font-bold text-amber-300">{{ $statistik['menunggu_verifikasi'] ?? 0 }}</p>
                                <p class="text-[11px] sm:text-xs text-teal-200 font-medium mt-0.5 leading-tight">Menunggu Cek →</p>
                            </a>
                            <a href="{{ route('pengumuman.verifikasi-pembayaran') }}" class="bg-[#061419]/55 hover:bg-[#061419]/75 backdrop-blur border border-white/15 rounded-2xl p-2.5 sm:p-4 text-center shadow-[inset_0_1px_0_rgba(255,255,255,0.12)] transition active:scale-95 min-w-0">
                                <p class="text-lg sm:text-2xl font-bold text-emerald-300">{{ $statistik['lunas'] ?? 0 }}</p>
                                <p class="text-[11px] sm:text-xs text-teal-200 font-medium mt-0.5 leading-tight">Lunas →</p>
                            </a>
                            <a href="{{ route('pengumuman.verifikasi-pembayaran') }}" class="bg-[#061419]/55 hover:bg-[#061419]/75 backdrop-blur border border-white/15 rounded-2xl p-2.5 sm:p-4 text-center shadow-[inset_0_1px_0_rgba(255,255,255,0.12)] transition active:scale-95 min-w-0">
                                <p class="text-lg sm:text-2xl font-bold text-teal-200">{{ $statistik['total_pendaftar'] ?? 0 }}</p>
                                <p class="text-[11px] sm:text-xs text-teal-200 font-medium mt-0.5 leading-tight">Pendaftar →</p>
                            </a>
                        @else
                            <a href="{{ route('pengumuman.riwayat') }}" class="bg-[#061419]/55 hover:bg-[#061419]/75 backdrop-blur border border-white/15 rounded-2xl p-2.5 sm:p-4 text-center shadow-[inset_0_1px_0_rgba(255,255,255,0.12)] transition active:scale-95 min-w-0">
                                <p class="text-lg sm:text-2xl font-bold text-amber-300">{{ $statistik['menunggu_verifikasi'] ?? 0 }}</p>
                                <p class="text-[11px] sm:text-xs text-teal-200 font-medium mt-0.5 leading-tight">Menunggu Cek →</p>
                            </a>
                            <a href="{{ route('pengumuman.riwayat') }}" class="bg-[#061419]/55 hover:bg-[#061419]/75 backdrop-blur border border-white/15 rounded-2xl p-2.5 sm:p-4 text-center shadow-[inset_0_1px_0_rgba(255,255,255,0.12)] transition active:scale-95 min-w-0">
                                <p class="text-lg sm:text-2xl font-bold text-emerald-300">{{ $jumlahRiwayat ?? ($riwayatPendaftaran->count() ?? 0) }}</p>
                                <p class="text-[11px] sm:text-xs text-teal-200 font-medium mt-0.5 leading-tight">Partisipasi Saya →</p>
                            </a>
                        @endif
                    </div>
                </div>
            </section>

            <!-- Filter & Chip Kategori -->
            <section class="bg-white rounded-3xl border border-slate-200/80 p-3.5 sm:p-6 shadow-sm space-y-3 sm:space-y-4 min-w-0">
                <form action="{{ route('pengumuman.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-2.5 sm:gap-3">
                    <div class="{{ $isAdmin ? 'md:col-span-6' : 'md:col-span-4' }} min-w-0">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari judul, isi pengumuman, juara, atau narasumber..."
                            class="w-full rounded-xl border border-slate-300 px-3 sm:px-4 py-2 sm:py-2.5 text-xs sm:text-sm focus:border-[#0e7c6d] focus:ring-2 focus:ring-teal-500/20 outline-none">
                    </div>
                    <div class="{{ $isAdmin ? 'md:col-span-4' : 'md:col-span-2' }} min-w-0">
                        <select name="kategori_id" class="w-full rounded-xl border border-slate-300 px-2.5 sm:px-3 py-2 sm:py-2.5 text-xs sm:text-sm focus:border-[#0e7c6d] outline-none">
                            <option value="">Semua Kategori</option>
                            @foreach($kategoris as $kat)
                                <option value="{{ $kat->id }}" {{ (string) request('kategori_id') === (string) $kat->id ? 'selected' : '' }}>
                                    {{ $kat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @unless($isAdmin)
                        <div class="md:col-span-2 min-w-0">
                            <select name="status_pembayaran" class="w-full rounded-xl border border-slate-300 px-2.5 sm:px-3 py-2 sm:py-2.5 text-xs sm:text-sm focus:border-[#0e7c6d] outline-none">
                                <option value="">Status Bayar</option>
                                @foreach(['Gratis', 'Menunggu Verifikasi', 'Lunas', 'Ditolak'] as $stBayar)
                                    <option value="{{ $stBayar }}" {{ request('status_pembayaran') === $stBayar ? 'selected' : '' }}>
                                        {{ $stBayar }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-2 min-w-0">
                            <select name="status_kehadiran" class="w-full rounded-xl border border-slate-300 px-2.5 sm:px-3 py-2 sm:py-2.5 text-xs sm:text-sm focus:border-[#0e7c6d] outline-none">
                                <option value="">Status Hadir</option>
                                @foreach(['Terdaftar', 'Hadir', 'Dibatalkan'] as $stHadir)
                                    <option value="{{ $stHadir }}" {{ request('status_kehadiran') === $stHadir ? 'selected' : '' }}>
                                        {{ $stHadir }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endunless
                    <div class="md:col-span-2 flex gap-2 min-w-0">
                        <button type="submit" class="flex-1 bg-[#0e7c6d] hover:bg-[#0b6357] text-white font-semibold text-xs sm:text-sm rounded-xl px-3 sm:px-4 py-2 sm:py-2.5 transition cursor-pointer">
                            Filter
                        </button>
                        <a href="{{ route('pengumuman.index') }}" class="px-3 sm:px-3.5 py-2 sm:py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-sm font-semibold flex items-center justify-center">
                            Reset
                        </a>
                    </div>
                </form>

                <!-- Chip Kategori -->
                <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 pt-1">
                    <a href="{{ route('pengumuman.index') }}"
                        class="px-3 py-1.5 rounded-full text-[11px] sm:text-xs font-semibold transition {{ !request('kategori_id') ? 'bg-[#16272b] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        Semua
                    </a>
                    @foreach($kategoris as $kat)
                        <a href="{{ route('pengumuman.index', ['kategori_id' => $kat->id]) }}"
                            class="px-3 py-1.5 rounded-full text-[11px] sm:text-xs font-semibold transition {{ (string) request('kategori_id') === (string) $kat->id ? 'bg-[#0e7c6d] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            {{ $kat->nama_kategori }} ({{ $kat->pengumumans_count }})
                        </a>
                    @endforeach
                </div>
            </section>

            <!-- Grid Daftar Pengumuman (3 Kartu per Baris di Desktop) -->
            <section class="space-y-3 sm:space-y-4 min-w-0">
                <div class="flex flex-wrap items-center justify-between gap-2 sm:gap-3">
                    <h2 class="text-base sm:text-xl font-bold text-[#16272b]">Daftar Pengumuman &amp; Berita Terbaru</h2>
                    <div class="flex items-center gap-2 sm:gap-3">
                        <span class="text-[11px] sm:text-xs font-medium text-slate-500">Menampilkan {{ $pengumumans->count() }} informasi</span>
                        @if($isAdmin)
                            <a href="{{ route('pengumuman.tambah-berita') }}" class="px-3 sm:px-3.5 py-1.5 sm:py-2 rounded-xl bg-[#0e7c6d] hover:bg-[#0b6357] text-white text-xs font-semibold transition">
                                + Tambah Berita
                            </a>
                        @endif
                    </div>
                </div>

                @if($pengumumans->isEmpty())
                    <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-12 text-center space-y-2">
                        <p class="text-sm sm:text-lg font-bold text-slate-700">Belum ada pengumuman yang sesuai filter</p>
                        <p class="text-xs sm:text-sm text-slate-500">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                        @foreach($pengumumans as $item)
                            @php
                                $sisaKuota = $item->kuota ? max(0, $item->kuota - $item->pendaftarans_count) : null;
                                $lewatBatas = $item->batas_daftar && now()->startOfDay()->gt($item->batas_daftar);
                                $biayaAcara = (int) ($item->biaya ?? 0);

                                $rawGambar = trim((string) ($item->gambar ?? ''));
                                $gambarUrl = null;
                                if ($rawGambar !== '') {
                                    $bersih = ltrim($rawGambar, '/');
                                    if (\Illuminate\Support\Str::startsWith($bersih, ['http://', 'https://'])) {
                                        $gambarUrl = $bersih;
                                    } elseif (\Illuminate\Support\Str::startsWith($bersih, ['images/', 'storage/'])) {
                                        $gambarUrl = asset($bersih);
                                    } else {
                                        $gambarUrl = asset('storage/' . $bersih);
                                    }
                                }
                            @endphp
                            <article class="bg-white rounded-3xl border {{ $item->is_pinned ? 'border-amber-400 ring-2 ring-amber-200/60' : 'border-slate-200/90' }} overflow-hidden shadow-sm hover:shadow-[0_14px_28px_-10px_rgba(15,36,46,0.14)] hover:-translate-y-0.5 transition-all duration-200 flex flex-col min-w-0">
                                <!-- Thumbnail -->
                                <div class="relative h-36 sm:h-44 bg-gradient-to-br from-[#086b5e] via-[#142530] to-[#0f242e] overflow-hidden">
                                    @if($gambarUrl)
                                        <img src="{{ $gambarUrl }}" alt="{{ $item->judul }}" class="w-full h-full object-cover" loading="lazy" decoding="async">
                                    @else
                                        <div aria-hidden="true" class="pointer-events-none absolute inset-0 pattern-starburst-subtle opacity-45"></div>
                                        <div class="relative z-10 w-full h-full flex items-center justify-center text-white/85 text-xs font-semibold px-4 sm:px-6 text-center">
                                            {{ $item->kategori->nama_kategori ?? 'Informasi Kampus' }}
                                        </div>
                                    @endif

                                    <div class="relative z-10 absolute top-2.5 left-2.5 sm:top-3 sm:left-3 flex flex-wrap gap-1.5">
                                        <span class="px-2.5 sm:px-3 py-1 rounded-full text-[10.5px] sm:text-[11px] font-semibold bg-[#16272b]/90 text-teal-200 backdrop-blur">
                                            {{ $item->kategori->nama_kategori ?? 'Umum' }}
                                        </span>
                                        @if($item->is_pinned)
                                            <span class="px-2.5 py-1 rounded-full text-[10.5px] sm:text-[11px] font-semibold bg-amber-400 text-slate-900 shadow">
                                                Disematkan
                                            </span>
                                        @endif
                                        @if($item->status === 'Draft')
                                            <span class="px-2.5 py-1 rounded-full text-[10.5px] sm:text-[11px] font-semibold bg-rose-600 text-white">
                                                Draft
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Konten Kartu -->
                                <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between space-y-3 sm:space-y-4 min-w-0">
                                    <div class="space-y-2 sm:space-y-2.5 min-w-0">
                                        <div class="flex items-center justify-between gap-2 text-[11px] sm:text-xs text-slate-500">
                                            <span>{{ $item->tanggal_terbit->format('d M Y') }}</span>
                                            @if($item->bisa_daftar)
                                                <span class="font-semibold {{ $biayaAcara > 0 ? 'text-amber-700' : 'text-[#0e7c6d]' }}">
                                                    {{ $biayaAcara > 0 ? 'Rp ' . number_format($biayaAcara, 0, ',', '.') : 'Gratis' }}
                                                </span>
                                            @endif
                                        </div>

                                        @if($item->bisa_daftar)
                                            <div class="text-[11px] sm:text-xs">
                                                @if($lewatBatas)
                                                    <span class="text-rose-600 font-semibold">Pendaftaran tutup</span>
                                                @elseif(!is_null($sisaKuota))
                                                    <span class="{{ $sisaKuota > 0 ? 'text-[#0e7c6d]' : 'text-rose-600' }} font-semibold">
                                                        {{ $sisaKuota > 0 ? "Sisa {$sisaKuota} kursi" : 'Kuota penuh' }}
                                                    </span>
                                                @else
                                                    <span class="text-[#0e7c6d] font-semibold">Pendaftaran buka</span>
                                                @endif
                                            </div>
                                        @endif

                                        <h3 class="font-bold text-sm sm:text-base text-[#16272b] line-clamp-2 leading-snug break-words">
                                            <a href="{{ route('pengumuman.show', $item->id) }}" class="hover:text-[#0e7c6d] transition">
                                                {{ $item->judul }}
                                            </a>
                                        </h3>

                                        @if($item->pemenang_atau_pembicara)
                                            <p class="text-[11px] sm:text-xs text-slate-700 bg-slate-100 border border-slate-200/80 rounded-lg px-2.5 sm:px-3 py-1.5 line-clamp-1">
                                                <span class="font-semibold text-[#0e7c6d]">Keterangan:</span> {{ $item->pemenang_atau_pembicara }}
                                            </p>
                                        @endif

                                        <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed">
                                            {{ $item->isi }}
                                        </p>
                                    </div>

                                    <!-- Footer Kartu: Apresiasi, Bookmark, Detail -->
                                    <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            @unless($isAdmin)
                                                <form action="{{ route('pengumuman.apresiasi', $item->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="px-2.5 py-1.5 rounded-xl text-[11px] sm:text-xs font-semibold transition cursor-pointer {{ in_array($item->id, $apresiasiList) ? 'bg-[#0e7c6d] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                                        Apresiasi ({{ $item->apresiasis_count }})
                                                    </button>
                                                </form>

                                                <form action="{{ route('pengumuman.bookmark', $item->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="px-2.5 py-1.5 rounded-xl text-[11px] sm:text-xs font-semibold transition cursor-pointer {{ in_array($item->id, $bookmarkList) ? 'bg-[#16272b] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                                        {{ in_array($item->id, $bookmarkList) ? 'Tersimpan' : 'Simpan' }}
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-xs text-slate-500 font-medium">
                                                    Apresiasi: {{ $item->apresiasis_count }}
                                                </span>
                                            @endunless
                                        </div>

                                        <a href="{{ route('pengumuman.show', $item->id) }}" class="text-[11px] sm:text-xs font-bold text-[#0e7c6d] hover:underline">
                                            {{ $isAdmin ? 'Kelola & Detail →' : 'Lihat Detail →' }}
                                        </a>
                                    </div>
                                </div>
                            </article>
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