@extends('layouts.admin')

@section('title', 'Keuangan')
@section('page-title', 'Manajemen Keuangan')

@section('content')
<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm p-6 border border-gray-100 dark:border-gray-800">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center">
                <i class="fas fa-wallet text-primary text-xl"></i>
            </div>
        </div>
        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ format_currency($ringkasan['saldo']) }}</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400">Total Saldo</p>
    </div>

    <div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm p-6 border border-gray-100 dark:border-gray-800">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-green-100 dark:bg-green-900/20 rounded-lg flex items-center justify-center">
                <i class="fas fa-arrow-down text-green-600 dark:text-green-400 text-xl"></i>
            </div>
        </div>
        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ format_currency($ringkasan['total_pemasukan']) }}</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400">Total Pemasukan</p>
    </div>

    <div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm p-6 border border-gray-100 dark:border-gray-800">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-red-100 dark:bg-red-900/20 rounded-lg flex items-center justify-center">
                <i class="fas fa-arrow-up text-red-600 dark:text-red-400 text-xl"></i>
            </div>
        </div>
        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ format_currency($ringkasan['total_pengeluaran']) }}</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400">Total Pengeluaran</p>
    </div>

    <div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm p-6 border border-gray-100 dark:border-gray-800">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/20 rounded-lg flex items-center justify-center">
                <i class="fas fa-chart-line text-blue-600 dark:text-blue-400 text-xl"></i>
            </div>
        </div>
        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ format_currency($ringkasan_bulanan['saldo']) }}</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400">Saldo Bulan {{ now()->format('F Y') }}</p>
    </div>
</div>

<!-- Filter & Add Button -->
<div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 mb-8">
    <div class="p-6 border-b border-gray-100 dark:border-gray-800 flex justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Transaksi Keuangan</h3>
        <a href="{{ route('admin.keuangan.create') }}"
           class="bg-primary text-black px-4 py-2 rounded-lg font-semibold hover:bg-primary/90 transition inline-flex items-center">
            <i class="fas fa-plus mr-2"></i>
            Tambah Transaksi
        </a>
    </div>

    <div class="p-6">
        <!-- Filter Form -->
        <form action="{{ route('admin.keuangan.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tipe</label>
                <select name="tipe" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                    <option value="">Semua</option>
                    <option value="pemasukan" {{ request('tipe') == 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                    <option value="pengeluaran" {{ request('tipe') == 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Bulan</label>
                <select name="bulan" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                    <option value="">Semua</option>
                    @foreach(range(1, 12) as $m)
                        <option value="{{ $m }}" {{ request('bulan') == $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tahun</label>
                <select name="tahun" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                    <option value="">Semua</option>
                    @foreach(range(now()->year, 2020) as $y)
                        <option value="{{ $y }}" {{ request('tahun') == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end">
                <button type="submit" class="bg-primary text-black px-6 py-2 rounded-lg font-semibold hover:bg-primary/90">
                    <i class="fas fa-filter mr-2"></i>Filter
                </button>
            </div>
        </form>

        <!-- Transactions Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-800">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Tipe</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Kategori</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Deskripsi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Jumlah</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Input Oleh</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Bukti</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($keuangans as $keuangan)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                            {{ $keuangan->tanggal->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs rounded-full {{ $keuangan->tipe == 'pemasukan' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ ucfirst($keuangan->tipe) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">
                            {{ $keuangan->kategori }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400 max-w-xs">
                            {{ $keuangan->deskripsi }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium {{ $keuangan->tipe == 'pemasukan' ? 'text-green-600' : 'text-red-600' }}">
                            {{ format_currency($keuangan->jumlah) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">
                            {{ $keuangan->user->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            @if($keuangan->bukti)
                                <a href="{{ asset($keuangan->bukti) }}" target="_blank" class="text-primary hover:underline">
                                    <i class="fas fa-file-image"></i> Lihat
                                </a>
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('admin.keuangan.edit', $keuangan->id) }}"
                                   class="text-blue-600 hover:text-blue-900 dark:text-blue-400">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.keuangan.destroy', $keuangan->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 dark:text-red-400">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                            <i class="fas fa-coins text-4xl mb-3"></i>
                            <p>Belum ada transaksi keuangan</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $keuangans->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
