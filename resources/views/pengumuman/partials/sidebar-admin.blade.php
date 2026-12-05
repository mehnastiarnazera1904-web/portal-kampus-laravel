<!-- Verifikasi Bayar -->
            @php
                $urlVerifikasiBayar = \Illuminate\Support\Facades\Route::has('pengumuman.verifikasi-bayar')
                    ? route('pengumuman.verifikasi-bayar')
                    : (\Illuminate\Support\Facades\Route::has('pengumuman.verifikasi')
                        ? route('pengumuman.verifikasi')
                        : url('/pengumuman?status_pembayaran=Menunggu+Verifikasi'));
            @endphp
            <a href="{{ $urlVerifikasiBayar }}"
                @if(request()->routeIs('pengumuman.verifikasi-bayar') || request()->routeIs('pengumuman.verifikasi')) aria-current="page" @endif
                title="Verifikasi Bayar"
                class="flex items-center justify-center sm:justify-between px-2 sm:px-3.5 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('pengumuman.verifikasi-bayar') || request()->routeIs('pengumuman.verifikasi') ? 'bg-white/15 text-white ring-1 ring-teal-300/35 shadow-[inset_0_1px_0_rgba(255,255,255,0.14)]' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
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