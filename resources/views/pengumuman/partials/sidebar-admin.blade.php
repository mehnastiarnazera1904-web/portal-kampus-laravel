@php
    $totalInfo = (int) ($statistik['total_pengumuman'] ?? (isset($pengumumans) ? $pengumumans->count() : 0));
    $totalPendaftar = (int) ($statistik['total_pendaftar'] ?? 0);
    $menungguVerifikasi = (int) ($statistik['menunggu_verifikasi'] ?? 0);
    $lunas = (int) ($statistik['lunas'] ?? 0);
@endphp

<style>
    .pattern-starburst-subtle {
        background-image: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%2399f6e4' stroke-opacity='0.12' stroke-width='1'%3E%3Cpath d='M40 4 L49 31 L76 40 L49 49 L40 76 L31 49 L4 40 L31 31 Z'/%3E%3Ccircle cx='40' cy='40' r='16'/%3E%3Ccircle cx='40' cy='40' r='6' stroke-opacity='0.18'/%3E%3C/g%3E%3C/svg%3E");
        background-size: 80px 80px;
    }
</style>

<!-- Sidebar Tetap Admin (Fixed di Desktop, Responsif di Mobile) -->
<aside class="relative w-full lg:fixed lg:inset-y-0 lg:left-0 lg:w-64 z-30 bg-gradient-to-b from-[#086b5e] via-[#142530] to-[#0f242e] text-white border-b lg:border-b-0 lg:border-r border-white/10 flex flex-col justify-between overflow-y-auto shadow-[4px_0_24px_-6px_rgba(0,0,0,0.35)]">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 pattern-starburst-subtle opacity-40 [mask-image:linear-gradient(to_bottom,black_52%,transparent_100%)]"></div>

    <div class="relative z-10 p-4 space-y-5">
        <!-- Brand Sidebar Simpel & Bersih -->
        <a href="{{ route('pengumuman.index') }}" class="group flex items-center gap-3 px-1.5 py-1 rounded-2xl hover:bg-white/5 transition">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#14a38f] to-[#085c51] border border-white/20 shadow-md flex items-center justify-center font-extrabold text-sm tracking-tight text-white shrink-0 group-hover:border-teal-200/40 transition">
                PK
            </div>
            <div class="leading-snug min-w-0">
                <p class="font-bold text-sm tracking-tight text-white truncate">
                    Portal Kampus
                </p>
                <p class="text-[11px] text-teal-100/80 truncate">
                    Panel Administrator
                </p>
            </div>
        </a>

        <!-- Menu Utama Admin -->
        <nav aria-label="Menu Admin" class="space-y-1">
            <p class="px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-teal-200/80">
                Menu Admin
            </p>

            <!-- Dashboard -->
            <a href="{{ route('pengumuman.index') }}"
                @if(request()->routeIs('pengumuman.index')) aria-current="page" @endif
                class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('pengumuman.index') ? 'bg-white/15 text-white ring-1 ring-teal-300/35 shadow-[inset_0_1px_0_rgba(255,255,255,0.14)]' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                <span class="flex items-center gap-3 min-w-0">
                    <svg class="w-4 h-4 shrink-0 text-teal-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z" />
                    </svg>
                    <span class="truncate">Dashboard</span>
                </span>
                @if(request()->routeIs('pengumuman.index'))
                    <span class="w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
                @endif
            </a>

            <!-- Tambah Berita -->
            <a href="{{ route('pengumuman.tambah-berita') }}"
                @if(request()->routeIs('pengumuman.tambah-berita')) aria-current="page" @endif
                class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('pengumuman.tambah-berita') ? 'bg-white/15 text-white ring-1 ring-teal-300/35 shadow-[inset_0_1px_0_rgba(255,255,255,0.14)]' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                <span class="flex items-center gap-3 min-w-0">
                    <svg class="w-4 h-4 shrink-0 text-teal-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span class="truncate">Tambah Berita</span>
                </span>
                @if(request()->routeIs('pengumuman.tambah-berita'))
                    <span class="w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
                @endif
            </a>

            <!-- Verifikasi Pembayaran -->
            <a href="{{ route('pengumuman.verifikasi-pembayaran') }}"
                @if(request()->routeIs('pengumuman.verifikasi-pembayaran')) aria-current="page" @endif
                class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('pengumuman.verifikasi-pembayaran') ? 'bg-white/15 text-white ring-1 ring-teal-300/35 shadow-[inset_0_1px_0_rgba(255,255,255,0.14)]' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                <span class="flex items-center gap-3 min-w-0">
                    <svg class="w-4 h-4 shrink-0 text-teal-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="truncate">Verifikasi Bayar</span>
                </span>
                <span class="ml-2 flex items-center gap-1.5 shrink-0">
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-white/15 text-amber-300">
                        {{ $menungguVerifikasi }}
                    </span>
                    @if(request()->routeIs('pengumuman.verifikasi-pembayaran'))
                        <span class="w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
                    @endif
                </span>
            </a>

            <!-- Profil Admin -->
            <a href="{{ route('pengumuman.profil-admin') }}"
                @if(request()->routeIs('pengumuman.profil-admin')) aria-current="page" @endif
                class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('pengumuman.profil-admin') ? 'bg-white/15 text-white ring-1 ring-teal-300/35 shadow-[inset_0_1px_0_rgba(255,255,255,0.14)]' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                <span class="flex items-center gap-3 min-w-0">
                    <svg class="w-4 h-4 shrink-0 text-teal-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span class="truncate">Profil Admin</span>
                </span>
                @if(request()->routeIs('pengumuman.profil-admin'))
                    <span class="w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
                @endif
            </a>
        </nav>
    </div>

    <!-- Ringkasan Singkat Admin di Bagian Bawah Sidebar -->
    <div class="relative z-10 p-4 border-t border-white/10 space-y-2 shrink-0 bg-[#061419]/35">
        <p class="px-1 text-[10px] font-bold uppercase tracking-wider text-teal-200/80">Ringkasan Admin</p>
        <div class="grid grid-cols-2 gap-2 text-center">
            <a href="{{ route('pengumuman.index') }}" class="rounded-xl bg-white/10 hover:bg-white/15 p-2 transition shadow-[inset_0_1px_0_rgba(255,255,255,0.08)]">
                <p class="text-sm font-bold text-white">{{ $totalInfo }}</p>
                <p class="text-[10px] text-slate-200">Pengumuman</p>
            </a>
            <a href="{{ route('pengumuman.verifikasi-pembayaran', ['all' => 1]) }}" class="rounded-xl bg-white/10 hover:bg-white/15 p-2 transition shadow-[inset_0_1px_0_rgba(255,255,255,0.08)]">
                <p class="text-sm font-bold text-teal-200">{{ $totalPendaftar }}</p>
                <p class="text-[10px] text-slate-200">Pendaftar</p>
            </a>
            <a href="{{ route('pengumuman.verifikasi-pembayaran') }}" class="rounded-xl bg-white/10 hover:bg-white/15 p-2 transition shadow-[inset_0_1px_0_rgba(255,255,255,0.08)]">
                <p class="text-sm font-bold text-amber-300">{{ $menungguVerifikasi }}</p>
                <p class="text-[10px] text-slate-200">Menunggu Cek</p>
            </a>
            <a href="{{ route('pengumuman.verifikasi-pembayaran', ['status_pembayaran' => 'Lunas']) }}" class="rounded-xl bg-white/10 hover:bg-white/15 p-2 transition shadow-[inset_0_1px_0_rgba(255,255,255,0.08)]">
                <p class="text-sm font-bold text-emerald-300">{{ $lunas }}</p>
                <p class="text-[10px] text-slate-200">Lunas</p>
            </a>
        </div>
    </div>
</aside>