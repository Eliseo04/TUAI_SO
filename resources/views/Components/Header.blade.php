<header
    x-data
    class="fixed top-0 right-0 left-0 lg:left-64 z-20 h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4 lg:px-6"
>
    <div class="flex items-center gap-3">
        <button
            @click="$store.layout.toggleSidebar()"
            class="lg:hidden p-2 rounded-lg hover:bg-slate-100 text-slate-600"
            aria-label="Toggle sidebar"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <h1 class="text-lg font-semibold text-slate-800">{{ $title ?? 'Dashboard' }}</h1>
    </div>

    <div class="flex items-center gap-4">
        {{-- Tanggal operasional aktif --}}
        <div class="hidden sm:flex flex-col text-right leading-tight">
            <span class="text-xs text-slate-400">Tanggal Operasional</span>
            <span class="text-sm font-medium text-slate-700">
                {{ ($tanggalOperasional ?? now())->translatedFormat('d F Y') }}
            </span>
        </div>

        <div class="w-px h-8 bg-slate-200 hidden sm:block"></div>

        {{-- User (statis dulu, belum ada login) --}}
        <div class="flex items-center gap-2">
            <div class="w-9 h-9 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center font-semibold text-sm">
                T
            </div>
            <div class="hidden sm:block leading-tight">
                <p class="text-sm font-medium text-slate-700">Tole</p>
                <p class="text-xs text-slate-400">Auditor</p>
            </div>
        </div>
    </div>
</header>