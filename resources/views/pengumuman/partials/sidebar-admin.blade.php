@php
    $statsAdmin = is_array($statistik ?? null) ? $statistik : [];
    $totalPengumumanAdmin = (int) ($totalPengumumanAdmin ?? ($statsAdmin['total_pengumuman'] ?? 0));
    $totalPendaftarAdmin = (int) ($totalPendaftarAdmin ?? ($statsAdmin['total_pendaftar'] ?? 0));
    $menungguCekAdmin = (int) ($menungguCekAdmin ?? ($statsAdmin['menunggu_verifikasi'] ?? 0));
    $lunasAdmin = (int) ($lunasAdmin ?? ($statsAdmin['lunas'] ?? 0));

    $urlVerifikasiBayar = \Illuminate\Support\Facades\Route::has('pengumuman.verifikasi-pembayaran')
        ? route('pengumuman.verifikasi-pembayaran')
        : (\Illuminate\Support\Facades\Route::has('pengumuman.verifikasi-bayar')
            ? route('pengumuman.verifikasi-bayar')
            : url('/pengumuman/verifikasi-pembayaran'));
@endphp

<style>
    .pattern-starburst-subtle {
        background-image: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%2399f6e4' stroke-opacity='0.12' stroke-width='1'%3E%3Cpath d='M40 4 L49 31 L76 40 L49 49 L40 76 L31 49 L4 40 L31 31 Z'/%3E%3Ccircle cx='40' cy='40' r='16'/%3E%3Ccircle cx='40' cy='40' r='6' stroke-opacity='0.18'/%3E%3C/g%3E%3C/svg%3E");
        background-size: 80px 80px;
    }
</style>

<!-- Backdrop Gelap Saat Sidebar Admin HP Diperluas -->
<div id="backdropSidebarAdminHp"
     onclick="toggleSidebarAdminHp(false)"
     class="fixed inset-0 z-20 bg-[#040d12]/55 backdrop-blur-[1px] hidden sm:hidden transition-opacity"></div>

<!-- Sidebar Admin: Ikon Saja di HP (w-14), Melebar Saat Diklik (w-52), Penuh di Tablet/Desktop -->
<aside id="sidebarAdmin"
       data-expanded="false"
       class="fixed inset-y-0 left-0 w-14 sm:w-56 lg:w-64 z-30 bg-gradient-to-b from-[#086b5e] via-[#142530] to-[#0f242e] text-white border-r border-white/10 flex flex-col justify-between overflow-y-auto shadow-[4px_0_24px_-6px_rgba(0,0,0,0.35)] transition-[width] duration-200 ease-out">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 pattern-starburst-subtle opacity-40 [mask-image:linear-gradient(to_bottom,black_52%,transparent_100%)]"></div>

    <div class="relative z-10 p-2 sm:p-4 space-y-3 sm:space-y-5">
        <!-- Logo PK: Di HP klik untuk buka/tutup nama menu; di sm+ mengarah ke Dashboard -->
        <div class="flex items-center justify-between gap-1">
            <button type="button"
                    onclick="handleBrandSidebarAdminClick(event)"
                    title="Tampilkan / sembunyikan nama menu"
                    class="group flex items-center gap-2.5 px-1 py-1 rounded-2xl hover:bg-white/5 transition min-w-0 flex-1 text-left cursor-pointer">
                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-br from-[#14a38f] to-[#085c51] border border-white/20 shadow-md flex items-center justify-center font-extrabold text-xs sm:text-sm tracking-tight text-white shrink-0 group-hover:border-teal-200/40 transition">
                    PK
                </div>
                <div class="sidebar-admin-label hidden sm:block leading-snug min-w-0">
                    <p class="font-bold text-sm tracking-tight text-white truncate">
                        Portal Kampus
                    </p>
                    <p class="text-[11px] text-teal-100/80 truncate">
                        Panel Administrator
                    </p>
                </div>
            </button>

            <a href="{{ route('pengumuman.index') }}"
               title="Ke Dashboard"
               class="sidebar-admin-label hidden sm:inline-flex p-1.5 rounded-lg text-teal-200/80 hover:text-white hover:bg-white/10 transition shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </a>
        </div>

        <!-- Menu Utama Admin -->
        <nav aria-label="Menu Admin" class="space-y-1">
            <p class="sidebar-admin-label hidden sm:block px-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-teal-200/80 truncate">
                Menu Admin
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
                    <span class="sidebar-admin-label hidden sm:inline truncate">Dashboard</span>
                </span>
                @if(request()->routeIs('pengumuman.index'))
                    <span class="sidebar-admin-label hidden sm:inline-block w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
                @endif
            </a>

            <!-- Tambah Berita -->
            <a href="{{ route('pengumuman.tambah-berita') }}"
                @if(request()->routeIs('pengumuman.tambah-berita')) aria-current="page" @endif
                title="Tambah Berita"
                class="flex items-center justify-center sm:justify-between px-2 sm:px-3.5 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('pengumuman.tambah-berita') ? 'bg-white/15 text-white ring-1 ring-teal-300/35 shadow-[inset_0_1px_0_rgba(255,255,255,0.14)]' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                <span class="flex items-center gap-3 min-w-0">
                    <svg class="w-4 h-4 shrink-0 text-teal-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span class="sidebar-admin-label hidden sm:inline truncate">Tambah Berita</span>
                </span>
                @if(request()->routeIs('pengumuman.tambah-berita'))
                    <span class="sidebar-admin-label hidden sm:inline-block w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
                @endif
            </a>

            <!-- Verifikasi Bayar -->
            <a href="{{ $urlVerifikasiBayar }}"
                @if(request()->routeIs('pengumuman.verifikasi-pembayaran') || request()->routeIs('pengumuman.verifikasi-bayar')) aria-current="page" @endif
                title="Verifikasi Bayar"
                class="flex items-center justify-center sm:justify-between px-2 sm:px-3.5 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('pengumuman.verifikasi-pembayaran') || request()->routeIs('pengumuman.verifikasi-bayar') ? 'bg-white/15 text-white ring-1 ring-teal-300/35 shadow-[inset_0_1px_0_rgba(255,255,255,0.14)]' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                <span class="flex items-center gap-3 min-w-0">
                    <svg class="w-4 h-4 shrink-0 text-teal-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="sidebar-admin-label hidden sm:inline truncate">Verifikasi Bayar</span>
                </span>
                <span class="sidebar-admin-label hidden sm:flex items-center gap-1.5 shrink-0">
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-white/15 text-amber-300">
                        {{ $menungguCekAdmin }}
                    </span>
                </span>
            </a>

            <!-- Profil Admin -->
            <a href="{{ route('pengumuman.profil-admin') }}"
                @if(request()->routeIs('pengumuman.profil-admin')) aria-current="page" @endif
                title="Profil Admin"
                class="flex items-center justify-center sm:justify-between px-2 sm:px-3.5 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('pengumuman.profil-admin') ? 'bg-white/15 text-white ring-1 ring-teal-300/35 shadow-[inset_0_1px_0_rgba(255,255,255,0.14)]' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                <span class="flex items-center gap-3 min-w-0">
                    <svg class="w-4 h-4 shrink-0 text-teal-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span class="sidebar-admin-label hidden sm:inline truncate">Profil Admin</span>
                </span>
                @if(request()->routeIs('pengumuman.profil-admin'))
                    <span class="sidebar-admin-label hidden sm:inline-block w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
                @endif
            </a>
        </nav>
    </div>

    <!-- Ringkasan Admin di Bagian Bawah Sidebar (Bisa Diklik) -->
    <div class="sidebar-admin-label hidden sm:block relative z-10 p-4 border-t border-white/10 space-y-2 shrink-0 bg-[#061419]/35">
        <p class="px-1 text-[10px] font-bold uppercase tracking-wider text-teal-200/80">Ringkasan Admin</p>
        <div class="grid grid-cols-2 gap-2 text-center">
            <a href="{{ route('pengumuman.index') }}"
               title="Lihat semua pengumuman"
               class="block rounded-xl bg-white/10 hover:bg-white/20 active:scale-95 p-2 shadow-[inset_0_1px_0_rgba(255,255,255,0.08)] transition cursor-pointer">
                <p class="text-sm font-bold text-white">{{ $totalPengumumanAdmin }}</p>
                <p class="text-[10px] text-slate-200">Pengumuman</p>
            </a>
            <a href="{{ $urlVerifikasiBayar }}"
               title="Lihat daftar pendaftar"
               class="block rounded-xl bg-white/10 hover:bg-white/20 active:scale-95 p-2 shadow-[inset_0_1px_0_rgba(255,255,255,0.08)] transition cursor-pointer">
                <p class="text-sm font-bold text-teal-200">{{ $totalPendaftarAdmin }}</p>
                <p class="text-[10px] text-slate-200">Pendaftar</p>
            </a>
            <a href="{{ $urlVerifikasiBayar }}"
               title="Cek pembayaran yang menunggu verifikasi"
               class="block rounded-xl bg-white/10 hover:bg-white/20 active:scale-95 p-2 shadow-[inset_0_1px_0_rgba(255,255,255,0.08)] transition cursor-pointer">
                <p class="text-sm font-bold text-amber-300">{{ $menungguCekAdmin }}</p>
                <p class="text-[10px] text-slate-200">Menunggu Cek</p>
            </a>
            <a href="{{ $urlVerifikasiBayar }}"
               title="Lihat pendaftaran berstatus lunas"
               class="block rounded-xl bg-white/10 hover:bg-white/20 active:scale-95 p-2 shadow-[inset_0_1px_0_rgba(255,255,255,0.08)] transition cursor-pointer">
                <p class="text-sm font-bold text-emerald-300">{{ $lunasAdmin }}</p>
                <p class="text-[10px] text-slate-200">Lunas</p>
            </a>
        </div>
    </div>
</aside>

<script>
    function setSidebarAdminHpExpanded(expanded) {
        const aside = document.getElementById('sidebarAdmin');
        const backdrop = document.getElementById('backdropSidebarAdminHp');
        if (!aside) return;

        aside.dataset.expanded = expanded ? 'true' : 'false';

        if (expanded) {
            aside.classList.remove('w-14');
            aside.classList.add('w-52');
            aside.querySelectorAll('.sidebar-admin-label').forEach((el) => {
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
            aside.querySelectorAll('.sidebar-admin-label').forEach((el) => {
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

    function toggleSidebarAdminHp(forceState) {
        if (window.innerWidth >= 640) return;
        const aside = document.getElementById('sidebarAdmin');
        if (!aside) return;
        const current = aside.dataset.expanded === 'true';
        const next = typeof forceState === 'boolean' ? forceState : !current;
        setSidebarAdminHpExpanded(next);
    }

    function handleBrandSidebarAdminClick(e) {
        if (window.innerWidth < 640) {
            e.preventDefault();
            toggleSidebarAdminHp();
        } else {
            window.location.href = "{{ route('pengumuman.index') }}";
        }
    }

    window.addEventListener('resize', function () {
        if (window.innerWidth >= 640) {
            const backdrop = document.getElementById('backdropSidebarAdminHp');
            if (backdrop) backdrop.classList.add('hidden');
            setSidebarAdminHpExpanded(false);
        }
    });
</script>