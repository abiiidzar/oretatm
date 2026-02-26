@extends('layouts.admin')

@section('title', 'Laporan Keuangan')
@section('page-title', 'Laporan Keuangan Bulanan')

@section('content')
<div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm border border-gray-100 dark:border-gray-800">
    <div class="p-6 border-b border-gray-100 dark:border-gray-800">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                Laporan Keuangan {{ \Carbon\Carbon::create()->month($bulan)->format('F') }} {{ $tahun }}
            </h3>
            <button onclick="window.print()"
                    class="bg-primary text-black px-4 py-2 rounded-lg font-semibold hover:bg-primary/90 transition inline-flex items-center">
                <i class="fas fa-print mr-2"></i>
                Cetak Laporan
            </button>
        </div>
    </div>

    <div class="p-6" id="report-content">
        <!-- Header Laporan -->
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">ORETA</h2>
            <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mt-2">Laporan Keuangan Bulanan</h3>
            <p class="text-gray-600 dark:text-gray-400 mt-1">
                {{ \Carbon\Carbon::create()->month($bulan)->format('F') }} {{ $tahun }}
            </p>
        </div>

        <!-- Summary -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <div class="bg-green-50 dark:bg-green-900/20 p-4 rounded-lg">
                <p class="text-sm text-green-600 dark:text-green-400">Total Pemasukan</p>
                <p class="text-2xl font-bold text-green-700 dark:text-green-300">{{ format_currency($ringkasan['pemasukan']) }}</p>
            </div>
            <div class="bg-red-50 dark:bg-red-900/20 p-4 rounded-lg">
                <p class="text-sm text-red-600 dark:text-red-400">Total Pengeluaran</p>
                <p class="text-2xl font-bold text-red-700 dark:text-red-300">{{ format_currency($ringkasan['pengeluaran']) }}</p>
            </div>
            <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg">
                <p class="text-sm text-blue-600 dark:text-blue-400">Saldo Bulan Ini</p>
                <p class="text-2xl font-bold text-blue-700 dark:text-blue-300">{{ format_currency($ringkasan['saldo']) }}</p>
            </div>
        </div>

        <!-- Detail Pemasukan -->
        <div class="mb-8">
            <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Detail Pemasukan</h4>
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-800">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Tanggal</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Kategori</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Deskripsi</th>
                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 dark:text-gray-400">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($pemasukan as $item)
                    <tr>
                        <td class="px-4 py-2 text-sm">{{ $item->tanggal->format('d/m/Y') }}</td>
                        <td class="px-4 py-2 text-sm">{{ $item->kategori }}</td>
                        <td class="px-4 py-2 text-sm">{{ $item->deskripsi }}</td>
                        <td class="px-4 py-2 text-sm text-right text-green-600">{{ format_currency($item->jumlah) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-4 py-4 text-center text-gray-500">Tidak ada data pemasukan</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-gray-50 dark:bg-gray-800 font-semibold">
                    <tr>
                        <td colspan="3" class="px-4 py-2 text-right">Total Pemasukan</td>
                        <td class="px-4 py-2 text-right text-green-600">{{ format_currency($ringkasan['pemasukan']) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Detail Pengeluaran -->
        <div>
            <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Detail Pengeluaran</h4>
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-800">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Tanggal</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Kategori</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Deskripsi</th>
                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 dark:text-gray-400">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($pengeluaran as $item)
                    <tr>
                        <td class="px-4 py-2 text-sm">{{ $item->tanggal->format('d/m/Y') }}</td>
                        <td class="px-4 py-2 text-sm">{{ $item->kategori }}</td>
                        <td class="px-4 py-2 text-sm">{{ $item->deskripsi }}</td>
                        <td class="px-4 py-2 text-sm text-right text-red-600">{{ format_currency($item->jumlah) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-4 py-4 text-center text-gray-500">Tidak ada data pengeluaran</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-gray-50 dark:bg-gray-800 font-semibold">
                    <tr>
                        <td colspan="3" class="px-4 py-2 text-right">Total Pengeluaran</td>
                        <td class="px-4 py-2 text-right text-red-600">{{ format_currency($ringkasan['pengeluaran']) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Footer -->
        <div class="mt-8 pt-4 border-t border-gray-200 dark:border-gray-700 text-center text-sm text-gray-500 dark:text-gray-400">
            <p>Dicetak pada: {{ now()->format('d F Y H:i') }}</p>
            <p class="mt-1">Laporan ini adalah ringkasan keuangan ORETA untuk periode {{ \Carbon\Carbon::create()->month($bulan)->format('F') }} {{ $tahun }}</p>
        </div>
    </div>
</div>

<style media="print">
    body * {
        visibility: hidden;
    }
    #report-content, #report-content * {
        visibility: visible;
    }
    #report-content {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        background: white;
        color: black;
        padding: 20px;
    }
    .bg-green-50, .bg-red-50, .bg-blue-50 {
        background-color: #f9fafb !important;
    }
    .dark\:bg-green-900\/20, .dark\:bg-red-900\/20, .dark\:bg-blue-900\/20 {
        background-color: #f9fafb !important;
    }
</style>
@endsection
