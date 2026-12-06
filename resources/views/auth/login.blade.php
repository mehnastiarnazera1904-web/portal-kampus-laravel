<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk - Portal Pengumuman &amp; Berita Kampus</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; }

    /* Corak roset / bintang geometris berdimensi untuk panel kiri */
    .pattern-starburst-dark {
      background-image: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%2399f6e4' stroke-opacity='0.13' stroke-width='1'%3E%3Cpath d='M40 4 L49 31 L76 40 L49 49 L40 76 L31 49 L4 40 L31 31 Z'/%3E%3Ccircle cx='40' cy='40' r='16'/%3E%3Ccircle cx='40' cy='40' r='6' stroke-opacity='0.2'/%3E%3C/g%3E%3C/svg%3E");
      background-size: 80px 80px;
    }

    @keyframes floatSlow {
      0%, 100% { transform: translateY(0px) rotate(-3deg); }
      50% { transform: translateY(-6px) rotate(-1deg); }
    }

    @keyframes floatAlt {
      0%, 100% { transform: translateY(0px) rotate(3deg); }
      50% { transform: translateY(6px) rotate(5deg); }
    }

    .clay-float-a { animation: floatSlow 5.5s ease-in-out infinite; }
    .clay-float-b { animation: floatAlt 6.2s ease-in-out infinite; }
  </style>
</head>
<body class="relative min-h-screen bg-[#040d12] text-[#172830] flex items-center justify-center p-4 sm:p-6 overflow-x-hidden selection:bg-[#0e7c6d]/20 selection:text-[#0b6357]">

  <!-- Background Foto Kampus / Perpustakaan Gelap Tanpa Corak -->
  <div aria-hidden="true" class="fixed inset-0 z-0 overflow-hidden bg-[#040d12]">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=1600&q=80')] bg-cover bg-center scale-105 opacity-40"></div>
    <div class="absolute inset-0 bg-gradient-to-br from-[#040d12]/80 via-[#071820]/75 to-[#041216]/85 backdrop-blur-[3px]"></div>
  </div>

  @php
    $defaultTab = ($errors->has('email') || $errors->has('password') || $errors->has('admin_error')) ? 'admin' : 'mhs';
  @endphp

  <!-- Bingkai Luar Glass-Teal 3D -->
  <div class="relative z-10 w-full max-w-5xl p-2 sm:p-2.5 rounded-[36px] bg-gradient-to-br from-teal-300/25 via-white/25 to-emerald-400/20 backdrop-blur-2xl border border-white/30 shadow-[0_38px_95px_-15px_rgba(0,0,0,0.9),0_0_50px_-10px_rgba(20,184,166,0.22)]">
    <div class="w-full bg-white/96 rounded-[30px] ring-1 ring-inset ring-white/90 shadow-[0_18px_40px_-12px_rgba(0,0,0,0.35)] overflow-hidden grid grid-cols-1 md:grid-cols-12">

      <!-- Panel Kiri dengan Ilustrasi 3D Soft-Relief -->
      <div class="relative md:col-span-5 bg-gradient-to-br from-[#086b5e] via-[#0d4d54] to-[#0f242e] text-white p-7 sm:p-8 flex flex-col justify-between overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 pattern-starburst-dark opacity-90"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -right-14 top-16 w-56 h-56 rounded-full bg-teal-300/15 blur-2xl"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -left-12 -bottom-12 w-48 h-48 rounded-full bg-emerald-400/15 blur-2xl"></div>

        <!-- Ilustrasi 3D Megaphone & NEWS di Sisi Kanan Atas/Tengah -->
        <div aria-hidden="true" class="hidden sm:flex flex-col items-end gap-3.5 pointer-events-none select-none absolute right-4 top-20 z-10">
          <!-- Megaphone 3D -->
          <div class="clay-float-a w-20 h-20 rounded-3xl bg-gradient-to-br from-teal-100 via-teal-300 to-emerald-500 p-3.5 shadow-[0_18px_30px_-8px_rgba(0,0,0,0.55),inset_0_3px_6px_rgba(255,255,255,0.75),inset_0_-4px_8px_rgba(6,78,59,0.45)] border border-white/40 flex items-center justify-center">
            <svg class="w-11 h-11 text-[#093b37] drop-shadow-[0_2px_3px_rgba(255,255,255,0.5)]" viewBox="0 0 24 24" fill="currentColor">
              <path d="M18 4.5a1.5 1.5 0 0 0-2.1 1.37v.42L7.4 9.6A3.5 3.5 0 0 0 4 13v.5a3.5 3.5 0 0 0 2.2 3.24l1.1 4.12A1.75 1.75 0 0 0 9 21.7h1.2a1.75 1.75 0 0 0 1.69-2.21l-.57-2.13 4.58 1.53v.42A1.5 1.5 0 0 0 18 20.68a1.5 1.5 0 0 0 1.5-1.5V6A1.5 1.5 0 0 0 18 4.5ZM8.55 17.16l.57 2.13a.25.25 0 0 1-.24.31H7.68a.25.25 0 0 1-.24-.19l-.52-1.95 1.63-.3Z"/>
            </svg>
          </div>

          <!-- Kartu NEWS 3D -->
          <div class="clay-float-b w-24 h-28 rounded-2xl bg-gradient-to-b from-white via-slate-50 to-slate-200 p-2.5 shadow-[0_20px_32px_-8px_rgba(0,0,0,0.55),inset_0_2px_4px_rgba(255,255,255,0.95),inset_0_-3px_6px_rgba(15,23,42,0.16)] border border-white/80 flex flex-col justify-between text-[#132933]">
            <div class="flex items-center justify-between">
              <span class="text-[10px] font-extrabold tracking-wider text-sky-700 bg-sky-100 px-1.5 py-0.5 rounded">NEWS</span>
              <span class="w-2.5 h-2.5 rounded-full bg-amber-400 shadow-2xs"></span>
            </div>
            <div class="w-full h-9 rounded-lg bg-gradient-to-br from-sky-200 via-teal-100 to-emerald-200 border border-sky-300/50 flex items-center justify-center">
              <span class="w-3.5 h-3.5 rounded-full bg-amber-400/90 shadow-2xs"></span>
            </div>
            <div class="space-y-1">
              <div class="h-1.5 w-full rounded-full bg-slate-300"></div>
              <div class="h-1.5 w-3/4 rounded-full bg-slate-200"></div>
            </div>
          </div>
        </div>

        <div class="relative z-20 space-y-4 sm:pr-20">
          <div class="w-12 h-12 rounded-2xl bg-gradient-to-b from-white to-slate-100 text-[#0e7c6d] flex items-center justify-center text-2xl shadow-[0_12px_22px_-6px_rgba(0,0,0,0.5),inset_0_1px_0_rgba(255,255,255,0.95)] ring-4 ring-white/20">
            📢
          </div>

          <span class="inline-flex items-center gap-1.5 text-[11px] font-bold tracking-wide px-3 py-1 rounded-full bg-white/14 text-teal-100 border border-white/25 shadow-[0_4px_12px_rgba(0,0,0,0.25)] backdrop-blur-xs">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-300"></span>
            Informasi &amp; Prestasi Akademik
          </span>

          <h1 class="text-2xl sm:text-[26px] font-extrabold leading-snug tracking-tight text-white drop-shadow-[0_2px_8px_rgba(0,0,0,0.35)]">
            Portal Pengumuman &amp; Berita Kampus
          </h1>

          <p class="text-xs text-teal-100/90 leading-relaxed max-w-[16.5rem]">
            Pantau prestasi lomba, seminar, event kampus, dan pengumuman akademik serta daftar kegiatan langsung dalam satu portal.
          </p>
        </div>

        <!-- Kotak Panduan Akses Sejajar per Baris -->
        <div class="relative z-20 mt-8 p-4 rounded-2xl bg-[#061419]/82 backdrop-blur-md border border-white/20 text-[11.5px] space-y-2 shadow-[0_14px_26px_-8px_rgba(0,0,0,0.55),inset_0_1px_0_rgba(255,255,255,0.14)]">
          <p class="text-[10.5px] font-bold uppercase tracking-wider text-teal-200">Panduan Akses</p>
          <div class="space-y-1.5 text-slate-100/95">
            <div class="flex items-center gap-2 min-w-0">
              <span class="w-4 h-4 rounded-full bg-emerald-400/20 border border-emerald-300/40 text-emerald-300 flex items-center justify-center text-[10px] font-extrabold shrink-0">✓</span>
              <p class="truncate"><strong class="text-white">Mahasiswa:</strong> Nama Lengkap &amp; NIM (angka).</p>
            </div>
            <div class="flex items-center gap-2 min-w-0">
              <span class="w-4 h-4 rounded-full bg-teal-400/20 border border-teal-300/40 text-teal-200 flex items-center justify-center text-[10px] font-extrabold shrink-0">✓</span>
              <p class="truncate"><strong class="text-white">Admin:</strong> Email &amp; Password admin.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Panel Kanan Form -->
      <div class="relative md:col-span-7 p-7 sm:p-9 flex flex-col justify-center space-y-6 bg-gradient-to-b from-white via-white to-slate-50/80 overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute -right-12 -bottom-12 w-56 h-56 rounded-full bg-teal-500/8 blur-2xl"></div>

        <div class="relative z-10 flex flex-wrap items-center justify-between gap-3 border-b border-slate-200/80 pb-4">
          <div>
            <h2 class="text-xl font-extrabold tracking-tight text-[#152832]">Selamat Datang Kembali</h2>
            <p class="text-xs text-slate-500 mt-0.5">Pilih peran untuk masuk ke dashboard portal</p>
          </div>

          <div role="tablist" aria-label="Mode Masuk" class="inline-flex rounded-full bg-slate-100 p-1 border border-slate-200/90 text-xs font-bold shadow-[inset_0_2px_4px_rgba(15,23,42,0.08)]">
            <button type="button" id="tab-mhs" onclick="switchTab('mhs')" class="px-4 py-1.5 rounded-full inline-flex items-center gap-1.5 transition-all duration-200 cursor-pointer">
              <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422A12.083 12.083 0 0121 16.5c0 .7-.12 1.37-.34 2M12 14l-6.16-3.422A12.083 12.083 0 003 16.5c0 .7.12 1.37.34 2"/>
              </svg>
              <span>Mahasiswa</span>
            </button>
            <button type="button" id="tab-admin" onclick="switchTab('admin')" class="px-4 py-1.5 rounded-full inline-flex items-center gap-1.5 transition-all duration-200 cursor-pointer">
              <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 4v5c0 5-3.2 8.7-7 10-3.8-1.3-7-5-7-10V7l7-4z"/>
              </svg>
              <span>Admin</span>
            </button>
          </div>
        </div>

        @if(session('success'))
          <div class="relative z-10 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-xs font-semibold flex items-center gap-2 shadow-xs">
            <span>✨</span>
            <span>{{ session('success') }}</span>
          </div>
        @endif

        @if($errors->any())
          <div class="relative z-10 bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-2xl text-xs shadow-xs">
            <ul class="list-disc pl-4 space-y-1 font-medium">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <!-- Form Masuk Mahasiswa -->
        <form id="form-mhs" action="{{ route('masuk.mahasiswa') }}" method="POST" autocomplete="on" class="relative z-10 space-y-4">
          @csrf
          <div>
            <label for="nama_mahasiswa" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap Mahasiswa</label>
            <div class="relative">
              <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
              </span>
              <input id="nama_mahasiswa" type="text" name="nama_mahasiswa" value="{{ old('nama_mahasiswa') }}" required autocomplete="name" placeholder="Contoh: Mehnastiar Nazera"
                class="w-full bg-white border border-slate-200/90 rounded-2xl pl-10 pr-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 shadow-[inset_0_1px_2px_rgba(15,23,42,0.04),0_3px_8px_-3px_rgba(15,23,42,0.08)] transition-all duration-200 focus:bg-white focus:-translate-y-0.5 focus:outline-none focus:border-[#0e7c6d] focus:ring-4 focus:ring-[#0e7c6d]/12 focus:shadow-[0_10px_20px_-6px_rgba(14,124,109,0.24)]">
            </div>
          </div>

          <div>
            <label for="nim" class="block text-xs font-bold text-slate-700 mb-1.5">NIM</label>
            <div class="relative">
              <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <rect x="3" y="5" width="18" height="14" rx="2"/>
                  <path stroke-linecap="round" d="M7 10h4M7 14h2"/>
                </svg>
              </span>
              <input id="nim" type="text" name="nim" value="{{ old('nim') }}" required maxlength="12" inputmode="numeric" pattern="[0-9]*" autocomplete="off" placeholder="Masukkan Nomor Induk Mahasiswa (maks. 12 angka)"
                class="w-full bg-white border border-slate-200/90 rounded-2xl pl-10 pr-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 shadow-[inset_0_1px_2px_rgba(15,23,42,0.04),0_3px_8px_-3px_rgba(15,23,42,0.08)] transition-all duration-200 focus:bg-white focus:-translate-y-0.5 focus:outline-none focus:border-[#0e7c6d] focus:ring-4 focus:ring-[#0e7c6d]/12 focus:shadow-[0_10px_20px_-6px_rgba(14,124,109,0.24)]">
            </div>
            <p class="text-[11px] text-slate-500 mt-1">Hanya boleh diisi angka (0–9), maksimal 12 digit, tanpa spasi atau huruf.</p>
          </div>

          <div class="flex items-center justify-between pt-0.5 text-xs text-slate-600">
            <label for="remember_mhs" class="inline-flex items-center gap-2.5 cursor-pointer select-none hover:text-slate-900 transition">
              <input id="remember_mhs" type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}
                class="w-4 h-4 rounded border-slate-300 text-[#0e7c6d] focus:ring-[#0e7c6d] shadow-2xs">
              <span>Ingat saya di perangkat ini</span>
            </label>
          </div>

          <button type="submit" class="w-full py-3 rounded-2xl bg-gradient-to-r from-[#0e8f7d] via-[#0c7a6b] to-[#085c52] hover:from-[#12a38f] hover:to-[#0b6e62] active:translate-y-0.5 text-white font-bold text-sm shadow-[0_12px_26px_-6px_rgba(11,118,104,0.55),inset_0_1px_0_rgba(255,255,255,0.28)] transition-all duration-200 inline-flex items-center justify-center gap-2 cursor-pointer">
            <span>Masuk sebagai Mahasiswa</span>
            <span aria-hidden="true">→</span>
          </button>
        </form>

        <!-- Form Login Admin -->
        <form id="form-admin" action="{{ route('login.post') }}" method="POST" autocomplete="on" class="relative z-10 space-y-4 hidden">
          @csrf
          <div>
            <label for="admin_email" class="block text-xs font-bold text-slate-700 mb-1.5">Email Administrator</label>
            <div class="relative">
              <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
              </span>
              <input id="admin_email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="admin@gmail.com"
                class="w-full bg-white border border-slate-200/90 rounded-2xl pl-10 pr-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 shadow-[inset_0_1px_2px_rgba(15,23,42,0.04),0_3px_8px_-3px_rgba(15,23,42,0.08)] transition-all duration-200 focus:bg-white focus:-translate-y-0.5 focus:outline-none focus:border-[#0e7c6d] focus:ring-4 focus:ring-[#0e7c6d]/12 focus:shadow-[0_10px_20px_-6px_rgba(14,124,109,0.24)]">
            </div>
          </div>

          <div>
            <label for="admin_password" class="block text-xs font-bold text-slate-700 mb-1.5">Password</label>
            <div class="relative">
              <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <rect x="5" y="11" width="14" height="10" rx="2"/>
                  <path stroke-linecap="round" d="M8 11V7a4 4 0 018 0v4"/>
                </svg>
              </span>
              <input id="admin_password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••"
                class="w-full bg-white border border-slate-200/90 rounded-2xl pl-10 pr-16 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 shadow-[inset_0_1px_2px_rgba(15,23,42,0.04),0_3px_8px_-3px_rgba(15,23,42,0.08)] transition-all duration-200 focus:bg-white focus:-translate-y-0.5 focus:outline-none focus:border-[#0e7c6d] focus:ring-4 focus:ring-[#0e7c6d]/12 focus:shadow-[0_10px_20px_-6px_rgba(14,124,109,0.24)]">
              <button type="button" onclick="togglePassword()" id="btn-toggle-pass"
                class="absolute right-3 top-1/2 -translate-y-1/2 text-[11px] font-bold text-slate-500 hover:text-[#0e7c6d] px-2 py-1 rounded-lg transition cursor-pointer">
                Lihat
              </button>
            </div>
          </div>

          <div class="flex items-center justify-between pt-0.5 text-xs text-slate-600">
            <label for="remember_admin" class="inline-flex items-center gap-2.5 cursor-pointer select-none hover:text-slate-900 transition">
              <input id="remember_admin" type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}
                class="w-4 h-4 rounded border-slate-300 text-[#0e7c6d] focus:ring-[#0e7c6d] shadow-2xs">
              <span>Ingat saya di perangkat ini</span>
            </label>
          </div>

          <button type="submit" class="w-full py-3 rounded-2xl bg-gradient-to-r from-[#0e8f7d] via-[#0c7a6b] to-[#085c52] hover:from-[#12a38f] hover:to-[#0b6e62] active:translate-y-0.5 text-white font-bold text-sm shadow-[0_12px_26px_-6px_rgba(11,118,104,0.55),inset_0_1px_0_rgba(255,255,255,0.28)] transition-all duration-200 inline-flex items-center justify-center gap-2 cursor-pointer">
            <span>Masuk sebagai Admin</span>
            <span aria-hidden="true">→</span>
          </button>
        </form>
      </div>
    </div>
  </div>

  <script>
    function switchTab(mode) {
      const formMhs = document.getElementById('form-mhs');
      const formAdmin = document.getElementById('form-admin');
      const tabMhs = document.getElementById('tab-mhs');
      const tabAdmin = document.getElementById('tab-admin');

      const activeClass = 'px-4 py-1.5 rounded-full bg-gradient-to-b from-[#119684] to-[#0b685b] text-white inline-flex items-center gap-1.5 shadow-[0_4px_10px_-2px_rgba(14,124,109,0.5),inset_0_1px_0_rgba(255,255,255,0.25)] transition-all duration-200 cursor-pointer';
      const inactiveClass = 'px-4 py-1.5 rounded-full text-slate-600 hover:text-slate-900 inline-flex items-center gap-1.5 transition-all duration-200 cursor-pointer';

      if (mode === 'admin') {
        formMhs.classList.add('hidden');
        formAdmin.classList.remove('hidden');
        tabAdmin.className = activeClass;
        tabMhs.className = inactiveClass;
      } else {
        formAdmin.classList.add('hidden');
        formMhs.classList.remove('hidden');
        tabMhs.className = activeClass;
        tabAdmin.className = inactiveClass;
      }
    }

    function togglePassword() {
      const input = document.getElementById('admin_password');
      const btn = document.getElementById('btn-toggle-pass');
      if (!input || !btn) return;
      if (input.type === 'password') {
        input.type = 'text';
        btn.textContent = 'Sembunyi';
      } else {
        input.type = 'password';
        btn.textContent = 'Lihat';
      }
    }

    const MAX_NIM_DIGITS = 12;
    const nimInput = document.getElementById('nim');
    const formMhsEl = document.getElementById('form-mhs');

    function sanitizeNim(val) {
      return String(val || '').replace(/[^0-9]/g, '').slice(0, MAX_NIM_DIGITS);
    }

    if (nimInput) {
      nimInput.value = sanitizeNim(nimInput.value);

      nimInput.addEventListener('input', function () {
        this.value = sanitizeNim(this.value);
      });

      nimInput.addEventListener('paste', function (e) {
        e.preventDefault();
        const pasted = (e.clipboardData || window.clipboardData).getData('text') || '';
        const digitsOnly = pasted.replace(/[^0-9]/g, '');
        if (!digitsOnly) return;

        const start = this.selectionStart ?? this.value.length;
        const end = this.selectionEnd ?? this.value.length;
        const nextValue = sanitizeNim(
          this.value.slice(0, start) + digitsOnly + this.value.slice(end)
        );
        this.value = nextValue;
        const cursorPos = Math.min(start + digitsOnly.length, MAX_NIM_DIGITS);
        this.setSelectionRange(cursorPos, cursorPos);
      });
    }

    if (formMhsEl && nimInput) {
      formMhsEl.addEventListener('submit', function (e) {
        nimInput.value = sanitizeNim(nimInput.value);
        if (!/^[0-9]{1,12}$/.test(nimInput.value)) {
          e.preventDefault();
          nimInput.focus();
        }
      });
    }

    switchTab("{{ $defaultTab }}");
  </script>
</body>
</html>