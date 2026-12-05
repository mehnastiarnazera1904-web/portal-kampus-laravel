<div id="modalKeluar" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
    <div class="w-full max-w-sm rounded-2xl bg-white p-6 text-slate-800 shadow-xl">
        <h3 class="text-lg font-bold text-slate-900">Yakin mau keluar?</h3>
        <p class="mt-2 text-sm text-slate-600">
            Sesi login kamu akan diakhiri dan perlu masuk kembali untuk mengakses Portal Kampus.
        </p>
        <div class="mt-5 flex justify-end gap-2">
            <button type="button"
                    onclick="document.getElementById('modalKeluar').classList.add('hidden'); document.getElementById('modalKeluar').classList.remove('flex');"
                    class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                Batal
            </button>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700">
                    Ya, Keluar
                </button>
            </form>
        </div>
    </div>
</div>