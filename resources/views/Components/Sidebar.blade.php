<aside
    x-data
    :class="$store.layout.sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    class="fixed top-0 left-0 z-40 h-screen w-64 bg-slate-900 text-slate-100 flex flex-col transition-transform duration-200 ease-in-out"
>
    {{-- Brand --}}
    <div class="h-16 flex items-center gap-2 px-5 border-b border-slate-800 shrink-0">
        <div class="w-8 h-8 rounded-lg bg-amber-500 flex items-center justify-center font-bold text-slate-900">TJ</div>
        <div class="leading-tight">
            <p class="font-semibold text-sm">Tuai Jaya</p>
            <p class="text-xs text-slate-400">Sistem SO Outlet</p>
        </div>
    </div>

    {{-- Navigasi utama --}}
    <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">

        @php
            $menuUtama = [
                ['route' => 'Dashboard',      'label' => 'Dashboard'],
                ['route' => 'BarangMasuk',    'label' => 'Barang Masuk'],
                ['route' => 'InputPenjualan', 'label' => 'Input Stock Opname'],
            ];

            $menuMaster = [
                ['route' => 'Ingridients',   'label' => 'Bahan Baku'],
                ['route' => 'ProdukFormula', 'label' => 'Resep Produk'],
            ];
        @endphp

        @foreach ($menuUtama as $item)
            @php $active = request()->routeIs($item['route']); @endphp
            <a href="{{ route($item['route']) }}"
                @click="$store.layout.closeSidebar()"
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                    {{ $active ? 'bg-amber-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
            >
                <span class="w-1.5 h-1.5 rounded-full {{ $active ? 'bg-slate-900' : 'bg-slate-600' }}"></span>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach

        <p class="px-3 pt-5 pb-1 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
            Master Data
        </p>
        @foreach ($menuMaster as $item)
            @php $active = request()->routeIs($item['route']); @endphp
            <a href="{{ route($item['route']) }}"
                @click="$store.layout.closeSidebar()"
                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                    {{ $active ? 'bg-amber-500 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
            >
                <span class="w-1.5 h-1.5 rounded-full {{ $active ? 'bg-slate-900' : 'bg-slate-600' }}"></span>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    {{-- Info user (statis dulu, belum ada login) --}}
    <div class="border-t border-slate-800 p-4 text-xs text-slate-400 shrink-0">
        Login sebagai <span class="text-slate-200 font-medium">Tole</span>
    </div>
</aside>

{{-- Overlay mobile --}}
<div
    x-data
    x-show="$store.layout.sidebarOpen"
    x-cloak
    x-transition.opacity
    @click="$store.layout.closeSidebar()"
    class="fixed inset-0 z-30 bg-black/40 lg:hidden"
></div>