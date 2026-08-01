@extends('Layout.Index')
@section('title', 'Stock Opname')
@section('content')
{{-- BODY --}}
 @php
        // DUMMY DATA — nanti diganti dari BarangMasukController@Index
        // Struktur ini merepresentasikan join outlet_ingredients + ingredients + daily_stock
        $bahanBaku = $bahanBaku ?? [
            [
                'id' => 1,
                'nama' => 'Biji Kopi Arabika',
                'satuan' => 'gram',
                'stok_minimal' => 500,
                'stok_awal' => 2000,
                'stok_masuk' => 1000,
                'barang_masuk_dari' => 'Supplier Kopi Nusantara',
                'stok_akhir' => null, // belum diinput
                'stok_awal_masuk' => 3000, // otomatis
                'barang_terpakai' => 850,  // otomatis
                'barang_terbuang' => null, // otomatis, null krn stok_akhir belum diisi
            ],
            [
                'id' => 2,
                'nama' => 'Susu UHT Full Cream',
                'satuan' => 'ml',
                'stok_minimal' => 3000,
                'stok_awal' => 5000,
                'stok_masuk' => 0,
                'barang_masuk_dari' => null,
                'stok_akhir' => 1200,
                'stok_awal_masuk' => 5000,
                'barang_terpakai' => 3700,
                'barang_terbuang' => 100, // surplus
            ],
            [
                'id' => 3,
                'nama' => 'Gula Aren Cair',
                'satuan' => 'ml',
                'stok_minimal' => 1000,
                'stok_awal' => 2500,
                'stok_masuk' => 0,
                'barang_masuk_dari' => null,
                'stok_akhir' => 400,
                'stok_awal_masuk' => 2500,
                'barang_terpakai' => 2050,
                'barang_terbuang' => -50, // loss
            ],
        ];
    @endphp

    {{-- Ringkasan progress input hari ini --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 mb-6">
        <div class="flex items-center justify-between mb-2">
            <p class="text-sm font-medium text-slate-700">Progress Input SO</p>
            <p class="text-sm text-slate-500">
                {{ collect($bahanBaku)->whereNotNull('stok_akhir')->count() }} / {{ count($bahanBaku) }} bahan baku
            </p>
        </div>
        <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
            @php
                $persen = count($bahanBaku) > 0
                    ? round(collect($bahanBaku)->whereNotNull('stok_akhir')->count() / count($bahanBaku) * 100)
                    : 0;
            @endphp
            <div class="h-full bg-amber-500 rounded-full transition-all" style="width: {{ $persen }}%"></div>
        </div>
    </div>

    <form method="POST" action="{{ route('BarangMasuk') }}" class="space-y-4">
        @csrf

        @foreach ($bahanBaku as $index => $item)
            @php
                $status = null;
                if (!is_null($item['barang_terbuang'])) {
                    $status = $item['barang_terbuang'] < 0 ? 'loss' : ($item['barang_terbuang'] > 0 ? 'surplus' : 'pas');
                }
                $statusColor = match($status) {
                    'loss' => 'bg-red-100 text-red-700',
                    'surplus' => 'bg-blue-100 text-blue-700',
                    'pas' => 'bg-green-100 text-green-700',
                    default => 'bg-slate-100 text-slate-400',
                };
                $statusLabel = match($status) {
                    'loss' => 'Loss',
                    'surplus' => 'Surplus',
                    'pas' => 'Pas',
                    default => 'Belum diinput',
                };
            @endphp

            <div class="bg-white rounded-xl border border-slate-200 p-5">
                {{-- Header kartu --}}
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h3 class="font-semibold text-slate-800">{{ $item['nama'] }}</h3>
                        <p class="text-xs text-slate-400">Satuan: {{ $item['satuan'] }} · Stok minimal: {{ $item['stok_minimal'] }}</p>
                    </div>
                    <span class="text-xs font-medium px-2.5 py-1 rounded-full {{ $statusColor }}">
                        {{ $statusLabel }}
                    </span>
                </div>

                <input type="hidden" name="items[{{ $index }}][ingredient_id]" value="{{ $item['id'] }}">

                <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                    {{-- FIELD MANUAL --}}
                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1">Stok Awal</label>
                        <input
                            type="number" step="0.01"
                            name="items[{{ $index }}][stok_awal]"
                            value="{{ $item['stok_awal'] }}"
                            class="w-full rounded-lg border-slate-300 text-sm focus:ring-amber-500 focus:border-amber-500"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1">Stok Masuk</label>
                        <input
                            type="number" step="0.01"
                            name="items[{{ $index }}][stok_masuk]"
                            value="{{ $item['stok_masuk'] }}"
                            class="w-full rounded-lg border-slate-300 text-sm focus:ring-amber-500 focus:border-amber-500"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1">Barang Masuk Dari</label>
                        <input
                            type="text"
                            name="items[{{ $index }}][barang_masuk_dari]"
                            value="{{ $item['barang_masuk_dari'] }}"
                            placeholder="Nama supplier"
                            class="w-full rounded-lg border-slate-300 text-sm focus:ring-amber-500 focus:border-amber-500"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-500 mb-1">Stok Akhir</label>
                        <input
                            type="number" step="0.01"
                            name="items[{{ $index }}][stok_akhir]"
                            value="{{ $item['stok_akhir'] }}"
                            placeholder="Input fisik"
                            class="w-full rounded-lg border-amber-300 text-sm font-medium focus:ring-amber-500 focus:border-amber-500"
                        >
                    </div>

                    {{-- FIELD OTOMATIS (readonly + gembok) --}}
                    <div>
                        <label class="flex items-center gap-1 text-xs font-medium text-slate-400 mb-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            Awal + Masuk
                        </label>
                        <input
                            type="text" readonly tabindex="-1"
                            value="{{ $item['stok_awal_masuk'] }}"
                            class="w-full rounded-lg border-slate-200 bg-slate-50 text-sm text-slate-500 cursor-not-allowed"
                        >
                    </div>

                    <div>
                        <label class="flex items-center gap-1 text-xs font-medium text-slate-400 mb-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            Terpakai
                        </label>
                        <input
                            type="text" readonly tabindex="-1"
                            value="{{ $item['barang_terpakai'] }}"
                            class="w-full rounded-lg border-slate-200 bg-slate-50 text-sm text-slate-500 cursor-not-allowed"
                        >
                    </div>
                </div>

                {{-- Barang Terbuang, ditampilkan terpisah biar lebih menonjol --}}
                <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <label class="flex items-center gap-1 text-xs font-medium text-slate-400">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        Barang Terbuang (otomatis)
                    </label>
                    <span class="text-sm font-semibold {{ $status === 'loss' ? 'text-red-600' : ($status === 'surplus' ? 'text-blue-600' : 'text-slate-600') }}">
                        {{ is_null($item['barang_terbuang']) ? '—' : $item['barang_terbuang'] }} {{ $item['satuan'] }}
                    </span>
                </div>
            </div>
        @endforeach

        {{-- Tombol simpan, sticky di bawah --}}
        <div class="sticky bottom-4 flex justify-end pt-2">
            <button
                type="submit"
                class="bg-amber-500 hover:bg-amber-600 text-slate-900 font-semibold text-sm px-6 py-3 rounded-xl shadow-lg transition-colors"
            >
                Simpan SO Hari Ini
            </button>
        </div>
    </form>
@endsection