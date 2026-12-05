@php
    $totalTersimpan = is_array($bookmarkedIds ?? null) ? count($bookmarkedIds) : 0;
    $totalPartisipasi = (int) ($jumlahRiwayat ?? 0);
@endphp

<style>
    .pattern-starburst-subtle {
        background-image: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%2399f6e4' stroke-opacity='0.12' stroke-width='1'%3E%3Cpath d='M40 4 L49 31 L76 40 L49 49 L40 76 L31 49 L4 40 L31 31 Z'/%3E%3Ccircle cx='40' cy='40' r='16'/%3E%3Ccircle cx='40' cy='40' r='6' stroke-opacity='0.18'/%3E%3C/g%3E%3C/svg%3E");
        background-size: 80px 80px;
    }
</style>

<!-- Backdrop Gelap Saat Sidebar HP Diperluas -->
<div id="backdropSidebarHp"
     onclick="toggleSidebarHp(false)"
     class="fixed inset-0 z-20 bg-[#040d12]/55 backdrop-blur-[1px] hidden sm:hidden transition-opacity"></div>

<!-- Sidebar: Ikon Saja di HP (w-14), Melebar Saat Diklik (w-52), Penuh di Tablet/Desktop -->
<aside id="sidebarMahasiswa"
       data-expanded="false"
       class="fixed inset-y-0 left-0 w-14 sm:w-56 lg:w-64 z-30 bg-gradient-to-b from-[#086b5e] via-[#142530] to-[#0f242e] text-white border-r border-white/10 flex flex-col justify-between overflow-y-auto shadow-[4px_0_24px_-6px_rgba(0,0,0,0.35)] transition-[width] duration-200 ease-out">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 pattern-starburst-subtle opacity-40 [mask-image:linear-gradient(to_bottom,black_52%,transparent_100%)]"></div>

    <div class="relative z-10 p-2 sm:p-4 space-y-3 sm:space-y-5">
        <!-- Logo PK: Di HP klik untuk buka/tutup nama menu; di sm+ mengarah ke Dashboard -->
        <div class="flex items-center justify-between gap-1">
            <button type="button"
                    onclick="handleBrandSidebarClick(event)"
                    title="Tampilkan / sembunyikan nama menu"
                    class="group flex items-center gap-2.5 px-1 py-1 rounded-2xl hover:bg-white/5 transition min-w-0 flex-1 text-left cursor-pointer">
                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-br from-[#14a38f] to-[#085c51] border border-white/20 shadow-md flex items-center justify-center font-extrabold text-xs sm:text-sm tracking-tight text-white shrink-0 group-hover:border-teal-200/40 transition">
                    PK
                </div>
                <div class="sidebar-label hidden sm:block leading-snug min-w-0">
                    <p class="font-bold text-sm tracking-tight text-white truncate">
                        Portal Kampus
                    </p>
                    <p class="text-[11px] text-teal-100/80 truncate">
                        Akademik &amp; Kemahasiswaan
                    </p>
                </div>
            </button>

            <a href="{{ route('pengumuman.index') }}"
               title="Ke Dashboard"
               class="sidebar-label hidden sm:inline-flex p-1.5 rounded-lg text-teal-200/80 hover:text-white hover:bg-white/10 transition shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </a>
        </div>

        <!-- Menu Utama Mahasiswa -->
        <nav aria-label="Menu Mahasiswa" class="space-y-1">
            <p class="sidebar-label hidden sm:block px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-teal-200/80 truncate">
                Menu Mahasiswa
            </p>

            <!-- Dashboard -->
            <a href="{{ route('pengumuman.index') }}"
                @if(request()->routeIs('pengumuman.index')) aria-current="page" @endif
                title="Dashboard"
                class="flex items-center justify-center sm:justify-between px-2 sm:px-3.5 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('pengumuman.index') ? 'bg-white/15 text-white ring-1 ring-teal-300/35 shadow-[inset_0_1px_0_rgba(255,255,255,0.14)]' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                <span class="flex items-center gap-3 min-w-0">
                    <svg class="w-4 h-4 shrink-0 text-teal-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z" />
                    </svg>
                    <span class="sidebar-label hidden sm:inline truncate">Dashboard</span>
                </span>
                @if(request()->routeIs('pengumuman.index'))
                    <span class="sidebar-label hidden sm:inline-block w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
                @endif
            </a>

            <!-- Riwayat Kegiatan -->
            <a href="{{ route('pengumuman.riwayat') }}"
                @if(request()->routeIs('pengumuman.riwayat')) aria-current="page" @endif
                title="Riwayat Kegiatan"
                class="flex items-center justify-center sm:justify-between px-2 sm:px-3.5 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('pengumuman.riwayat') ? 'bg-white/15 text-white ring-1 ring-teal-300/35 shadow-[inset_0_1px_0_rgba(255,255,255,0.14)]' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                <span class="flex items-center gap-3 min-w-0">
                    <svg class="w-4 h-4 shrink-0 text-teal-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="sidebar-label hidden sm:inline truncate">Riwayat Kegiatan</span>
                </span>
                <span class="sidebar-label hidden sm:flex items-center gap-1.5 shrink-0">
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-white/15 text-emerald-300">
                        {{ $totalPartisipasi }}
                    </span>
                </span>
            </a>

            <!-- Profil -->
            <a href="{{ route('pengumuman.profil') }}"
                @if(request()->routeIs('pengumuman.profil')) aria-current="page" @endif
                title="Profil"
                class="flex items-center justify-center sm:justify-between px-2 sm:px-3.5 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('pengumuman.profil') ? 'bg-white/15 text-white ring-1 ring-teal-300/35 shadow-[inset_0_1px_0_rgba(255,255,255,0.14)]' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                <span class="flex items-center gap-3 min-w-0">
                    <svg class="w-4 h-4 shrink-0 text-teal-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span class="sidebar-label hidden sm:inline truncate">Profil</span>
                </span>
                @if(request()->routeIs('pengumuman.profil'))
                    <span class="sidebar-label hidden sm:inline-block w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
                @endif
            </a>

            <!-- Tersimpan -->
            <a href="{{ route('pengumuman.tersimpan') }}"
                @if(request()->routeIs('pengumuman.tersimpan')) aria-current="page" @endif
                title="Tersimpan"
                class="flex items-center justify-center sm:justify-between px-2 sm:px-3.5 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('pengumuman.tersimpan') ? 'bg-white/15 text-white ring-1 ring-teal-300/35 shadow-[inset_0_1px_0_rgba(255,255,255,0.14)]' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                <span class="flex items-center gap-3 min-w-0">
                    <svg class="w-4 h-4 shrink-0 text-teal-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                    </svg>
                    <span class="sidebar-label hidden sm:inline truncate">Tersimpan</span>
                </span>
                <span class="sidebar-label hidden sm:flex items-center gap-1.5 shrink-0">
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-white/15 text-amber-300">
                        {{ $totalTersimpan }}
                    </span>
                </span>
            </a>

            <!-- Kalender Akademik -->
            <a href="{{ route('pengumuman.kalender-akademik') }}"
                @if(request()->routeIs('pengumuman.kalender-akademik')) aria-current="page" @endif
                title="Kalender Akademik"
                class="flex items-center justify-center sm:justify-between px-2 sm:px-3.5 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('pengumuman.kalender-akademik') ? 'bg-white/15 text-white ring-1 ring-teal-300/35 shadow-[inset_0_1px_0_rgba(255,255,255,0.14)]' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                <span class="flex items-center gap-3 min-w-0">
                    <svg class="w-4 h-4 shrink-0 text-teal-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="sidebar-label hidden sm:inline truncate">Kalender Akademik</span>
                </span>
                @if(request()->routeIs('pengumuman.kalender-akademik'))
                    <span class="sidebar-label hidden sm:inline-block w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
                @endif
            </a>

            <!-- Layanan Kemahasiswaan -->
            <a href="{{ route('pengumuman.layanan') }}"
                @if(request()->routeIs('pengumuman.layanan')) aria-current="page" @endif
                title="Layanan Kemahasiswaan"
                class="flex items-center justify-center sm:justify-between px-2 sm:px-3.5 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('pengumuman.layanan') ? 'bg-white/15 text-white ring-1 ring-teal-300/35 shadow-[inset_0_1px_0_rgba(255,255,255,0.14)]' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                <span class="flex items-center gap-3 min-w-0">
                    <svg class="w-4 h-4 shrink-0 text-teal-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    <span class="sidebar-label hidden sm:inline truncate">Layanan Kemahasiswaan</span>
                </span>
                @if(request()->routeIs('pengumuman.layanan'))
                    <span class="sidebar-label hidden sm:inline-block w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
                @endif
            </a>

            <!-- Pusat Bantuan -->
            <a href="{{ route('pengumuman.bantuan') }}"
                @if(request()->routeIs('pengumuman.bantuan')) aria-current="page" @endif
                title="Pusat Bantuan"
                class="flex items-center justify-center sm:justify-between px-2 sm:px-3.5 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('pengumuman.bantuan') ? 'bg-white/15 text-white ring-1 ring-teal-300/35 shadow-[inset_0_1px_0_rgba(255,255,255,0.14)]' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                <span class="flex items-center gap-3 min-w-0">
                    <svg class="w-4 h-4 shrink-0 text-teal-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="sidebar-label hidden sm:inline truncate">Pusat Bantuan</span>
                </span>
                @if(request()->routeIs('pengumuman.bantuan'))
                    <span class="sidebar-label hidden sm:inline-block w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
                @endif
            </a>
        </nav>
    </div>

    <!-- Ringkasan Singkat di Bagian Bawah Sidebar -->
    <div class="sidebar-label hidden sm:block relative z-10 p-4 border-t border-white/10 space-y-2 shrink-0 bg-[#061419]/35">
        <p class="px-1 text-[10px] font-bold uppercase tracking-wider text-teal-200/80">Ringkasan</p>
        <div class="grid grid-cols-2 gap-2 text-center">
            <a href="{{ route('pengumuman.riwayat') }}" class="rounded-xl bg-white/10 hover:bg-white/15 p-2 transition shadow-[inset_0_1px_0_rgba(255,255,255,0.08)]">
                <p class="text-sm font-bold text-emerald-300">{{ $totalPartisipasi }}</p>
                <p class="text-[10px] text-slate-200">Kegiatan</p>
            </a>
            <a href="{{ route('pengumuman.tersimpan') }}" class="rounded-xl bg-white/10 hover:bg-white/15 p-2 transition shadow-[inset_0_1px_0_rgba(255,255,255,0.08)]">
                <p class="text-sm font-bold text-amber-300">{{ $totalTersimpan }}</p>
                <p class="text-[10px] text-slate-200">Tersimpan</p>
            </a>
        </div>
    </div>
</aside>

<script>
    function setSidebarHpExpanded(expanded) {
        const aside = document.getElementById('sidebarMahasiswa');
        const backdrop = document.getElementById('backdropSidebarHp');
        if (!aside) return;

        aside.dataset.expanded = expanded ? 'true' : 'false';

        if (expanded) {
            aside.classList.remove('w-14');
            aside.classList.add('w-52');
            aside.querySelectorAll('.sidebar-label').forEach((el) => {
                el.classList.remove('hidden');
            });
            aside.querySelectorAll('nav a').forEach((el) => {
                el.classList.remove('justify-center');
                el.classList.add('justify-between');
            });
            if (backdrop) {
                backdrop.classList.remove('hidden');
            }
        } else {
            aside.classList.remove('w-52');
            aside.classList.add('w-14');
            aside.querySelectorAll('.sidebar-label').forEach((el) => {
                el.classList.add('hidden');
            });
            aside.querySelectorAll('nav a').forEach((el) => {
                el.classList.remove('justify-between');
                el.classList.add('justify-center');
            });
            if (backdrop) {
                backdrop.classList.add('hidden');
            }
        }
    }

    function toggleSidebarHp(forceState) {
        if (window.innerWidth >= 640) return;
        const aside = document.getElementById('sidebarMahasiswa');
        if (!aside) return;
        const current = aside.dataset.expanded === 'true';
        const next = typeof forceState === 'boolean' ? forceState : !current;
        setSidebarHpExpanded(next);
    }

    function handleBrandSidebarClick(e) {
        if (window.innerWidth < 640) {
            e.preventDefault();
            toggleSidebarHp();
        } else {
            window.location.href = "{{ route('pengumuman.index') }}";
        }
    }

    window.addEventListener('resize', function () {
        if (window.innerWidth >= 640) {
            const backdrop = document.getElementById('backdropSidebarHp');
            if (backdrop) backdrop.classList.add('hidden');
        }
    });
</script>