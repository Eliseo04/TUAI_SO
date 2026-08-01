@extends('Layout.Index')
@section('title', 'Bahan Baku')
@section('content')
{{-- BODY --}}
  @php
        // Fallback dummy — dipakai kalau controller belum mengirim $bahanBaku
        $bahanBaku = $bahanBaku ?? [
            ['id' => 1, 'nama' => 'Biji Kopi Arabika',      'satuan' => 'gram', 'stok_minimal' => 500],
            ['id' => 2, 'nama' => 'Susu UHT Full Cream',    'satuan' => 'ml',   'stok_minimal' => 3000],
            ['id' => 3, 'nama' => 'Gula Aren Cair',         'satuan' => 'ml',   'stok_minimal' => 1000],
            ['id' => 4, 'nama' => 'Daun Teh Hitam',         'satuan' => 'gram', 'stok_minimal' => 300],
            ['id' => 5, 'nama' => 'Bubuk Matcha',           'satuan' => 'gram', 'stok_minimal' => 200],
        ];
    @endphp

    <div x-data="{ modalOpen: {{ $errors->any() ? 'true' : 'false' }}, editing: null }">

        {{-- Tombol tambah --}}
        <div class="flex justify-between items-center mb-4">
            <p class="text-sm text-slate-500">{{ count($bahanBaku) }} bahan baku terdaftar (global, dipakai semua outlet)</p>
            <button
                @click="editing = null; modalOpen = true"
                class="bg-amber-500 hover:bg-amber-600 text-slate-900 font-semibold text-sm px-4 py-2.5 rounded-lg transition-colors"
            >
                + Tambah Bahan Baku
            </button>
        </div>

        {{-- Tabel --}}
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="text-left font-medium text-slate-500 px-5 py-3">Nama Bahan Baku</th>
                        <th class="text-left font-medium text-slate-500 px-5 py-3">Satuan</th>
                        <th class="text-left font-medium text-slate-500 px-5 py-3">Stok Minimal (outlet aktif)</th>
                        <th class="text-right font-medium text-slate-500 px-5 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($bahanBaku as $item)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3 font-medium text-slate-700">{{ $item['nama'] }}</td>
                            <td class="px-5 py-3 text-slate-500">{{ $item['satuan'] }}</td>
                            <td class="px-5 py-3 text-slate-500">{{ $item['stok_minimal'] }}</td>
                            <td class="px-5 py-3 text-right">
                                <button
                                    @click='editing = @json($item); modalOpen = true'
                                    class="text-amber-600 hover:text-amber-700 font-medium text-xs mr-3"
                                >
                                    Edit
                                </button>
                                <form method="POST" action="/Ingridients/{{ $item['id'] }}" class="inline"
                                      onsubmit="return confirm('Hapus {{ $item['nama'] }}? Ini akan menghapus resep produk yang memakainya.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-600 font-medium text-xs">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Modal Tambah/Edit --}}
        <div
            x-show="modalOpen"
            x-cloak
            x-transition.opacity
            class="fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4"
        >
            <div
                @click.outside="modalOpen = false"
                x-transition
                class="bg-white rounded-xl shadow-xl w-full max-w-md p-6"
            >
                <h3 class="font-semibold text-slate-800 mb-4" x-text="editing ? 'Edit Bahan Baku' : 'Tambah Bahan Baku'"></h3>

                <form method="POST" :action="editing ? `/Ingridients/${editing.id}` : '/Ingridients'">
                    @csrf
                    <template x-if="editing">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-medium text-slate-500 mb-1">Nama Bahan Baku</label>
                            <input
                                type="text" name="nama" required
                                x-bind:value="editing ? editing.nama : ''"
                                class="w-full rounded-lg border-slate-300 text-sm focus:ring-amber-500 focus:border-amber-500"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-500 mb-1">Satuan</label>
                            <select
                                name="satuan" required
                                x-bind:value="editing ? editing.satuan : ''"
                                class="w-full rounded-lg border-slate-300 text-sm focus:ring-amber-500 focus:border-amber-500"
                            >
                                <option value="gram">gram</option>
                                <option value="ml">ml</option>
                                <option value="pcs">pcs</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-500 mb-1">Stok Minimal (outlet ini)</label>
                            <input
                                type="number" name="stok_minimal" required
                                x-bind:value="editing ? editing.stok_minimal : ''"
                                class="w-full rounded-lg border-slate-300 text-sm focus:ring-amber-500 focus:border-amber-500"
                            >
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 mt-6">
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
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection