@extends('Layout.Index')
@section('title', 'Penjualan Harian')
@section('content')
{{-- BODY --}}
@php
        // DUMMY DATA — nanti diganti dari InputPenjualanController@Index
        $produk = $produk ?? [
            ['id' => 1, 'nama' => 'Kopi Susu Gula Aren', 'kategori' => 'Kopi', 'qty_terjual' => 45],
            ['id' => 2, 'nama' => 'Americano',            'kategori' => 'Kopi', 'qty_terjual' => 20],
            ['id' => 3, 'nama' => 'Cappuccino',           'kategori' => 'Kopi', 'qty_terjual' => 15],
            ['id' => 4, 'nama' => 'Es Teh Manis',         'kategori' => 'Teh',  'qty_terjual' => 30],
            ['id' => 5, 'nama' => 'Matcha Latte',         'kategori' => 'Teh',  'qty_terjual' => null], // belum diinput
        ];

        $totalTerjual = collect($produk)->sum('qty_terjual');
    @endphp

    {{-- Ringkasan --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 mb-6 flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-slate-700">Total Produk Terjual Hari Ini</p>
            <p class="text-xs text-slate-400">
                {{ collect($produk)->whereNotNull('qty_terjual')->count() }} / {{ count($produk) }} produk sudah diinput
            </p>
        </div>
        <p class="text-3xl font-bold text-amber-500">{{ $totalTerjual }}</p>
    </div>

    <form method="POST" action="{{ route('InputPenjualan') }}">
        @csrf

        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="text-left font-medium text-slate-500 px-5 py-3">Produk</th>
                        <th class="text-left font-medium text-slate-500 px-5 py-3">Kategori</th>
                        <th class="text-left font-medium text-slate-500 px-5 py-3 w-40">Qty Terjual</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($produk as $index => $item)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3 font-medium text-slate-700">
                                {{ $item['nama'] }}
                                <input type="hidden" name="items[{{ $index }}][product_id]" value="{{ $item['id'] }}">
                            </td>
                            <td class="px-5 py-3 text-slate-500">{{ $item['kategori'] }}</td>
                            <td class="px-5 py-3">
                                <input
                                    type="number" min="0"
                                    name="items[{{ $index }}][qty_terjual]"
                                    value="{{ $item['qty_terjual'] }}"
                                    placeholder="0"
                                    class="w-24 rounded-lg border-slate-300 text-sm focus:ring-amber-500 focus:border-amber-500"
                                >
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="sticky bottom-4 flex justify-end pt-4">
            <button
                type="submit"
                class="bg-amber-500 hover:bg-amber-600 text-slate-900 font-semibold text-sm px-6 py-3 rounded-xl shadow-lg transition-colors"
            >
                Simpan Penjualan Hari Ini
            </button>
        </div>
    </form>
@endsection