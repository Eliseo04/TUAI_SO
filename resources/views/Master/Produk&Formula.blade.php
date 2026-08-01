@extends('Layout.Index')
@section('title', 'Resep Produk')
@section('content')
{{-- BODY --}}
 @php
        // DUMMY DATA — nanti diganti dari ProdukFormulaController@Index
        $daftarBahanBaku = $daftarBahanBaku ?? [
            ['id' => 1, 'nama' => 'Biji Kopi Arabika', 'satuan' => 'gram'],
            ['id' => 2, 'nama' => 'Susu UHT Full Cream', 'satuan' => 'ml'],
            ['id' => 3, 'nama' => 'Gula Aren Cair', 'satuan' => 'ml'],
            ['id' => 4, 'nama' => 'Daun Teh Hitam', 'satuan' => 'gram'],
            ['id' => 5, 'nama' => 'Bubuk Matcha', 'satuan' => 'gram'],
        ];

        $produk = $produk ?? [
            [
                'id' => 1,
                'nama' => 'Kopi Susu Gula Aren',
                'resep' => [
                    ['ingredient_id' => 1, 'nama' => 'Biji Kopi Arabika', 'takaran' => 18, 'satuan' => 'gram'],
                    ['ingredient_id' => 2, 'nama' => 'Susu UHT Full Cream', 'takaran' => 150, 'satuan' => 'ml'],
                    ['ingredient_id' => 3, 'nama' => 'Gula Aren Cair', 'takaran' => 20, 'satuan' => 'ml'],
                ],
            ],
            [
                'id' => 2,
                'nama' => 'Americano',
                'resep' => [
                    ['ingredient_id' => 1, 'nama' => 'Biji Kopi Arabika', 'takaran' => 18, 'satuan' => 'gram'],
                ],
            ],
            [
                'id' => 3,
                'nama' => 'Matcha Latte',
                'resep' => [
                    ['ingredient_id' => 5, 'nama' => 'Bubuk Matcha', 'takaran' => 12, 'satuan' => 'gram'],
                    ['ingredient_id' => 2, 'nama' => 'Susu UHT Full Cream', 'takaran' => 180, 'satuan' => 'ml'],
                ],
            ],
        ];
    @endphp

    <div x-data="{ modalOpen: {{ $errors->any() ? 'true' : 'false' }} }">

        <div class="flex justify-between items-center mb-4">
            <p class="text-sm text-slate-500">{{ count($produk) }} produk terdaftar (resep global, dipakai semua outlet)</p>
            <button
                @click="modalOpen = true"
                class="bg-amber-500 hover:bg-amber-600 text-slate-900 font-semibold text-sm px-4 py-2.5 rounded-lg transition-colors"
            >
                + Tambah Produk
            </button>
        </div>

        {{-- Grid kartu resep --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach ($produk as $item)
                <div class="bg-white rounded-xl border border-slate-200 p-5">
                    <div class="flex items-start justify-between mb-3">
                        <h3 class="font-semibold text-slate-800">{{ $item['nama'] }}</h3>
                        <div class="flex gap-2">
                            <button class="text-amber-600 hover:text-amber-700 text-xs font-medium opacity-40 cursor-not-allowed" disabled title="Fitur edit resep menyusul">Edit</button>
                            <form method="POST" action="/ProdukFormula/{{ $item['id'] }}" class="inline"
                                  onsubmit="return confirm('Hapus resep {{ $item['nama'] }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-600 text-xs font-medium">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                    <ul class="space-y-1.5">
                        @foreach ($item['resep'] as $bahan)
                            <li class="flex items-center justify-between text-sm">
                                <span class="text-slate-600">{{ $bahan['nama'] }}</span>
                                <span class="text-slate-400 font-medium">{{ $bahan['takaran'] }} {{ $bahan['satuan'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>

        {{-- Modal Tambah Produk + Resep --}}
        <div
            x-data="{
                rows: [{ ingredient_id: '', takaran: '' }],
                addRow() { this.rows.push({ ingredient_id: '', takaran: '' }) },
                removeRow(i) { this.rows.splice(i, 1) },
            }"
            x-show="modalOpen"
            x-cloak
            x-transition.opacity
            class="fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4"
        >
            <div
                @click.outside="modalOpen = false"
                x-transition
                class="bg-white rounded-xl shadow-xl w-full max-w-lg p-6 max-h-[90vh] overflow-y-auto"
            >
                <h3 class="font-semibold text-slate-800 mb-4">Tambah Produk & Resep</h3>

                <form method="POST" action="{{ route('ProdukFormula') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-xs font-medium text-slate-500 mb-1">Nama Produk</label>
                        <input
                            type="text" name="nama_produk" required
                            class="w-full rounded-lg border-slate-300 text-sm focus:ring-amber-500 focus:border-amber-500"
                        >
                    </div>

                    <label class="block text-xs font-medium text-slate-500 mb-2">Komposisi Bahan Baku</label>

                    <div class="space-y-2 mb-3">
                        <template x-for="(row, index) in rows" :key="index">
                            <div class="flex gap-2 items-center">
                                <select
                                    :name="`resep[${index}][ingredient_id]`" required
                                    class="flex-1 rounded-lg border-slate-300 text-sm focus:ring-amber-500 focus:border-amber-500"
                                >
                                    <option value="">Pilih bahan baku</option>
                                    @foreach ($daftarBahanBaku as $bb)
                                        <option value="{{ $bb['id'] }}">{{ $bb['nama'] }} ({{ $bb['satuan'] }})</option>
                                    @endforeach
                                </select>
                                <input
                                    type="number" step="0.01" placeholder="Takaran" required
                                    :name="`resep[${index}][takaran]`"
                                    class="w-28 rounded-lg border-slate-300 text-sm focus:ring-amber-500 focus:border-amber-500"
                                >
                                <button
                                    type="button"
                                    @click="removeRow(index)"
                                    x-show="rows.length > 1"
                                    class="text-red-500 hover:text-red-600 shrink-0 p-1"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </template>
                    </div>

                    <button
                        type="button"
                        @click="addRow()"
                        class="text-amber-600 hover:text-amber-700 text-xs font-medium mb-6"
                    >
                        + Tambah bahan baku
                    </button>

                    <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                        <button
                            type="button"
                            @click="modalOpen = false"
                            class="px-4 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-100"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="px-4 py-2 rounded-lg text-sm font-semibold bg-amber-500 hover:bg-amber-600 text-slate-900"
                        >
                            Simpan Resep
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection