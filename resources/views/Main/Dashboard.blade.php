@extends('Layout.Index')
@section('title', 'Dashboard')

@section('content')
@php
    // ------------------------------------------------------------------
    // Data dummy fallback — dipakai selama halaman ini belum disambungkan
    // ke controller/backend (masih dikerjakan di branch lain). Begitu
    // controller sudah mengirim $tanggalOperasional, $stats, dan
    // $stockRows, nilai di bawah ini otomatis diabaikan (dipakai punya
    // controller), jadi file ini tidak perlu diubah lagi nanti.
    // ------------------------------------------------------------------
    $tanggalOperasional = $tanggalOperasional ?? now();

    // Field & angka mengikuti persis "Contoh_Outlet_Stok.docx":
    // Nama Ingridients, Stok Awal, Stok Masuk, Barang Masuk Dari? (Sumber),
    // Stok Awal + Barang Masuk, Barang Terpakai, Barang Terbuang, Stok Akhir,
    // Stok Minimal. Barang Terpakai/Terbuang/Stok Akhir yang sudah terisi
    // memakai contoh perhitungan di Spesifikasi Sistem SO (Bagian 4 & 5.3).
    $stockRows = $stockRows ?? collect([
        ['nama' => 'Coffee Beans Robusta', 'stok_awal' => 184,  'stok_masuk' => 1000, 'sumber' => 'Gudang', 'stok_awal_masuk' => 1184,  'barang_terpakai' => 90, 'stok_akhir' => 1080,  'barang_terbuang' => -14, 'stok_minimal' => 2000, 'status' => 'loss'],
        ['nama' => 'Coffee Beans Arabika', 'stok_awal' => 1625, 'stok_masuk' => 1000, 'sumber' => 'Gudang', 'stok_awal_masuk' => 2625,  'barang_terpakai' => 90, 'stok_akhir' => 2540,  'barang_terbuang' => 5,   'stok_minimal' => 1500, 'status' => 'surplus'],
        ['nama' => 'UHT',                  'stok_awal' => 3749, 'stok_masuk' => 12000,'sumber' => 'Gudang', 'stok_awal_masuk' => 15749, 'barang_terpakai' => 75, 'stok_akhir' => 15674, 'barang_terbuang' => 0,   'stok_minimal' => 15000,'status' => 'pas'],
        ['nama' => 'SKM',                  'stok_awal' => 1389, 'stok_masuk' => 3000, 'sumber' => 'Gudang', 'stok_awal_masuk' => 4389,  'barang_terpakai' => 0,  'stok_akhir' => null,  'barang_terbuang' => null,'stok_minimal' => 3000, 'status' => 'belum_so'],
        ['nama' => 'Krimer Bubuk',         'stok_awal' => null, 'stok_masuk' => 3000, 'sumber' => 'Gudang', 'stok_awal_masuk' => 3000,  'barang_terpakai' => 30, 'stok_akhir' => null,  'barang_terbuang' => null,'stok_minimal' => 4000, 'status' => 'belum_so'],
        ['nama' => 'Gula Pasir',           'stok_awal' => null, 'stok_masuk' => 6000, 'sumber' => 'Gudang', 'stok_awal_masuk' => 6000,  'barang_terpakai' => 0,  'stok_akhir' => null,  'barang_terbuang' => null,'stok_minimal' => 5000, 'status' => 'belum_so'],
        ['nama' => 'Butter Unsalted',      'stok_awal' => 257,  'stok_masuk' => null, 'sumber' => 'Gudang', 'stok_awal_masuk' => 257,   'barang_terpakai' => 20, 'stok_akhir' => null,  'barang_terbuang' => null,'stok_minimal' => 400,  'status' => 'belum_so'],
        ['nama' => 'Fanta Putih',          'stok_awal' => 258,  'stok_masuk' => null, 'sumber' => 'Gudang', 'stok_awal_masuk' => 258,   'barang_terpakai' => 0,  'stok_akhir' => null,  'barang_terbuang' => null,'stok_minimal' => 2250, 'status' => 'belum_so'],
    ]);

    $stats = $stats ?? [
        'total_ingredient'   => $stockRows->count(),
        'so_selesai'         => $stockRows->where('status', '!=', 'belum_so')->count(),
        'loss_terdeteksi'    => $stockRows->where('status', 'loss')->count(),
        'surplus_terdeteksi' => $stockRows->where('status', 'surplus')->count(),
    ];

    $totalIngredient   = $stats['total_ingredient'];
    $soSelesai         = $stats['so_selesai'];
    $lossTerdeteksi    = $stats['loss_terdeteksi'];
    $surplusTerdeteksi = $stats['surplus_terdeteksi'];

    $persenSelesai = $totalIngredient > 0
        ? round(($soSelesai / $totalIngredient) * 100)
        : 0;

    // Geometri donut (SVG murni, tanpa library chart)
    $radius        = 70;
    $circumference = 2 * pi() * $radius;
    $dashSelesai   = ($persenSelesai / 100) * $circumference;

    $badgeMap = [
        'loss'     => ['label' => 'Loss',     'class' => 'bg-red-50 text-red-600 border-red-100'],
        'surplus'  => ['label' => 'Surplus',  'class' => 'bg-emerald-50 text-emerald-600 border-emerald-100'],
        'pas'      => ['label' => 'Pas',      'class' => 'bg-slate-100 text-slate-600 border-slate-200'],
        'belum_so' => ['label' => 'Belum SO', 'class' => 'bg-slate-50 text-slate-400 border-slate-200'],
    ];
@endphp

<div class="max-w-7xl mx-auto space-y-6">

    {{-- ============ Greeting ============ --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Selamat datang, Tole!</h2>
            <p class="text-sm text-slate-500 mt-0.5">Berikut ringkasan Stock Opname yang sudah berjalan hari ini. 🌾</p>
        </div>

        <span class="inline-flex items-center gap-2 self-start sm:self-auto px-3 py-1.5 rounded-full bg-white border border-slate-200 text-sm text-slate-600 shadow-sm">
            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
            {{ $tanggalOperasional->translatedFormat('l, d F Y') }}
        </span>
    </div>

    {{-- ============ Stat cards ============ --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

        {{-- Total Ingredient --}}
        <div class="bg-white rounded-xl border border-slate-200 p-4 flex items-center gap-3 shadow-sm">
            <div class="w-11 h-11 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
            <div>
                <p class="text-xs text-slate-400">Total Ingredient</p>
                <p class="text-xl font-bold text-slate-800">{{ $totalIngredient }}</p>
            </div>
        </div>

        {{-- SO Selesai --}}
        <div class="bg-white rounded-xl border border-slate-200 p-4 flex items-center gap-3 shadow-sm">
            <div class="w-11 h-11 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <div>
                <p class="text-xs text-slate-400">SO Selesai (Tanggal Kerja)</p>
                <p class="text-xl font-bold text-slate-800">{{ $soSelesai }}/{{ $totalIngredient }}</p>
            </div>
        </div>

        {{-- Loss Terdeteksi --}}
        <div class="bg-white rounded-xl border border-slate-200 p-4 flex items-center gap-3 shadow-sm">
            <div class="w-11 h-11 rounded-lg bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3.75m0 3.75h.008M10.29 3.86L1.82 18a1.5 1.5 0 001.29 2.25h17.78a1.5 1.5 0 001.29-2.25L13.71 3.86a1.5 1.5 0 00-2.42 0z" />
                </svg>
            </div>
            <div>
                <p class="text-xs text-slate-400">Loss Terdeteksi</p>
                <p class="text-xl font-bold text-slate-800">{{ $lossTerdeteksi }}</p>
            </div>
        </div>

        {{-- Surplus Terdeteksi --}}
        <div class="bg-white rounded-xl border border-slate-200 p-4 flex items-center gap-3 shadow-sm">
            <div class="w-11 h-11 rounded-lg bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v18h18M8 17V9m4 8V5m4 12v-6" />
                </svg>
            </div>
            <div>
                <p class="text-xs text-slate-400">Surplus Terdeteksi</p>
                <p class="text-xl font-bold text-slate-800">{{ $surplusTerdeteksi }}</p>
            </div>
        </div>
    </div>

    {{-- ============ Tabel Ringkasan Outlet Stok (read-only, full field) ============ --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
        <div class="flex items-center justify-between gap-3 p-4 border-b border-slate-100">
            <div>
                <h3 class="font-semibold text-slate-800">Ringkasan Stock Opname Hari Ini</h3>
                <p class="text-xs text-slate-400 mt-0.5">Data ditampilkan otomatis, tidak dapat diedit dari halaman ini.</p>
            </div>
            <button
                type="button"
                onclick="exportDashboardTable()"
                class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-slate-900 text-sm font-semibold shrink-0 transition-colors"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v12m0 0l-4-4m4 4l4-4M4 17v2a2 2 0 002 2h12a2 2 0 002-2v-2" />
                </svg>
                Export ke Spreadsheet
            </button>
        </div>

        <div class="overflow-x-auto">
            <table id="tabel-dashboard-so" class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs text-slate-400 uppercase tracking-wide border-b border-slate-100">
                        <th class="px-4 py-3 font-medium whitespace-nowrap">Nama Ingridients</th>
                        <th class="px-4 py-3 font-medium text-right whitespace-nowrap">Stok Awal</th>
                        <th class="px-4 py-3 font-medium text-right whitespace-nowrap">Stok Masuk</th>
                        <th class="px-4 py-3 font-medium whitespace-nowrap">Barang Masuk Dari?</th>
                        <th class="px-4 py-3 font-medium text-right whitespace-nowrap">Stok Awal + Masuk</th>
                        <th class="px-4 py-3 font-medium text-right whitespace-nowrap">Barang Terpakai</th>
                        <th class="px-4 py-3 font-medium text-right whitespace-nowrap">Barang Terbuang</th>
                        <th class="px-4 py-3 font-medium text-right whitespace-nowrap">Stok Akhir</th>
                        <th class="px-4 py-3 font-medium text-right whitespace-nowrap">Stok Minimal</th>
                        <th class="px-4 py-3 font-medium whitespace-nowrap">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach ($stockRows as $row)
                        @php $badge = $badgeMap[$row['status']]; @endphp
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-4 py-3 font-medium text-slate-700 whitespace-nowrap">{{ $row['nama'] }}</td>
                            <td class="px-4 py-3 text-right text-slate-600">
                                {{ $row['stok_awal'] !== null ? number_format($row['stok_awal']).' g' : '–' }}
                            </td>
                            <td class="px-4 py-3 text-right text-slate-600">
                                {{ $row['stok_masuk'] !== null ? number_format($row['stok_masuk']).' g' : '–' }}
                            </td>
                            <td class="px-4 py-3 text-slate-600 whitespace-nowrap">{{ $row['sumber'] }}</td>
                            <td class="px-4 py-3 text-right text-slate-700 font-medium">{{ number_format($row['stok_awal_masuk']) }} g</td>
                            <td class="px-4 py-3 text-right text-slate-600">{{ number_format($row['barang_terpakai']) }} g</td>
                            <td class="px-4 py-3 text-right font-medium
                                {{ $row['status'] === 'loss' ? 'text-red-600' : ($row['status'] === 'surplus' ? 'text-emerald-600' : 'text-slate-400') }}">
                                {{ $row['barang_terbuang'] !== null
                                    ? ($row['barang_terbuang'] > 0 ? '+' : '').number_format($row['barang_terbuang']).' g'
                                    : '–' }}
                            </td>
                            <td class="px-4 py-3 text-right text-slate-600">
                                {{ $row['stok_akhir'] !== null ? number_format($row['stok_akhir']).' g' : '–' }}
                            </td>
                            <td class="px-4 py-3 text-right text-slate-400">{{ number_format($row['stok_minimal']) }} g</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium border whitespace-nowrap {{ $badge['class'] }}">
                                    {{ $badge['label'] }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- ============ Donut Status Stock Opname ============ --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 max-w-sm">
        <h3 class="font-semibold text-slate-800">Status Stock Opname</h3>
        <p class="text-xs text-slate-400 mt-0.5 mb-4">Proporsi ingredient yang sudah di-SO hari ini.</p>

        <div class="flex flex-col items-center">
            <div class="relative w-44 h-44">
                <svg viewBox="0 0 200 200" class="w-full h-full -rotate-90">
                    <circle cx="100" cy="100" r="{{ $radius }}" fill="none" stroke="#e2e8f0" stroke-width="24" />
                    <circle
                        cx="100" cy="100" r="{{ $radius }}" fill="none"
                        stroke="#f59e0b" stroke-width="24" stroke-linecap="round"
                        stroke-dasharray="{{ $dashSelesai }} {{ $circumference }}"
                    />
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <span class="text-2xl font-bold text-slate-800">{{ $persenSelesai }}%</span>
                    <span class="text-xs text-slate-400">{{ $soSelesai }}/{{ $totalIngredient }} selesai</span>
                </div>
            </div>

            <div class="flex items-center gap-4 mt-4 text-xs text-slate-500">
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Selesai
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-slate-200"></span> Belum SO
                </span>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Export ke Spreadsheet — satu-satunya fitur interaktif di Dashboard.
    // Membaca tabel #tabel-dashboard-so lalu mengunduhnya sebagai CSV
    // (bisa langsung dibuka di Excel/Google Sheets).
    function exportDashboardTable() {
        const table = document.getElementById('tabel-dashboard-so');
        const rows = Array.from(table.querySelectorAll('tr'));

        const csv = rows.map(row =>
            Array.from(row.querySelectorAll('th, td'))
                .map(cell => `"${cell.innerText.trim().replace(/"/g, '""')}"`)
                .join(',')
        ).join('\n');

        const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
        const url  = URL.createObjectURL(blob);
        const tanggal = '{{ $tanggalOperasional->format('Y-m-d') }}';

        const link = document.createElement('a');
        link.href = url;
        link.download = `SO_TuaiJaya_${tanggal}.csv`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
    }
</script>
@endpush