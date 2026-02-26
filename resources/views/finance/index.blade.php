@extends('layouts.app')

@section('title', 'Transparansi Keuangan ORETA')

@section('meta_description', 'Lihat laporan keuangan ORETA secara transparan untuk pemasukan dan pengeluaran.')

@section('content')
<!-- Page Header -->
<section class="relative bg-gradient-to-r from-primary to-accent py-20">
    <div class="absolute inset-0 bg-black/20"></div>
    <div class="container-custom relative z-10 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4" data-aos="fade-up">Transparansi Keuangan</h1>
        <p class="text-xl text-white/90 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
            Laporan keuangan ORETA secara terbuka dan transparan untuk anggota dan masyarakat
        </p>
    </div>
</section>

<!-- Finance Summary -->
<section class="py-12 bg-white dark:bg-[#0F0F0F] transition-colors duration-300">
    <div class="container-custom">
        <!-- Summary Cards -->
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <!-- Total Saldo -->
            <div class="card p-6" data-aos="fade-up" data-aos-delay="100">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center">
                        <i class="fas fa-wallet text-primary text-xl"></i>
                    </div>
                    <span class="text-xs text-gray-500 dark:text-gray-400">Total Kas</span>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ format_currency($saldoTotal) }}</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">Saldo saat ini</p>
            </div>

            <!-- Total Pemasukan -->
            <div class="card p-6" data-aos="fade-up" data-aos-delay="200">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-green-100 dark:bg-green-900/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-arrow-down text-green-600 dark:text-green-400 text-xl"></i>
                    </div>
                    <span class="text-xs text-gray-500 dark:text-gray-400">Total Pemasukan</span>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ format_currency($ringkasan['pemasukan'] ?? 0) }}</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">Bulan {{ \Carbon\Carbon::create()->month($bulan)->format('F') }} {{ $tahun }}</p>
            </div>

            <!-- Total Pengeluaran -->
            <div class="card p-6" data-aos="fade-up" data-aos-delay="300">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-red-100 dark:bg-red-900/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-arrow-up text-red-600 dark:text-red-400 text-xl"></i>
                    </div>
                    <span class="text-xs text-gray-500 dark:text-gray-400">Total Pengeluaran</span>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ format_currency($ringkasan['pengeluaran'] ?? 0) }}</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">Bulan {{ \Carbon\Carbon::create()->month($bulan)->format('F') }} {{ $tahun }}</p>
            </div>

            <!-- Saldo Bulan Ini -->
            <div class="card p-6" data-aos="fade-up" data-aos-delay="400">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-chart-line text-blue-600 dark:text-blue-400 text-xl"></i>
                    </div>
                    <span class="text-xs text-gray-500 dark:text-gray-400">Saldo Bulan Ini</span>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ format_currency($ringkasan['saldo'] ?? 0) }}</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">Pemasukan - Pengeluaran</p>
            </div>
        </div>

        <!-- Filter Bulan/Tahun -->
        <div class="mb-8" data-aos="fade-up">
            <form action="{{ route('finance.index') }}" method="GET" class="flex flex-wrap gap-4 items-end justify-center">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Bulan</label>
                    <select name="bulan" class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                        @foreach(range(1, 12) as $m)
                            <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tahun</label>
                    <select name="tahun" class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white">
                        @foreach(range(now()->year, 2020) as $y)
                            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="bg-primary text-black px-6 py-2 rounded-lg font-semibold hover:bg-primary/90 transition">
                    <i class="fas fa-filter mr-2"></i>Filter
                </button>
            </form>
        </div>

        <!-- Chart -->
        @if(isset($chartData))
        <div class="card p-6 mb-8" data-aos="fade-up">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Grafik Keuangan {{ $tahun }}</h3>
            <canvas id="financeChart" width="400" height="200"></canvas>
        </div>
        @endif

        <!-- Tabel Pemasukan -->
        <div class="mb-8" data-aos="fade-up">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                <i class="fas fa-arrow-down text-green-600 mr-2"></i>
                Pemasukan
            </h3>

            <div class="card overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-800">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Kategori</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Deskripsi</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-800">
                        @forelse($pemasukan as $item)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                {{ $item->tanggal->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                {{ $item->kategori }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">
                                {{ $item->deskripsi }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-medium text-green-600 dark:text-green-400">
                                {{ format_currency($item->jumlah) }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                <i class="fas fa-arrow-down text-3xl mb-2"></i>
                                <p>Belum ada data pemasukan</p>
                            </td>
                        </tr>
                        @endforelse

                        @if($pemasukan->count() > 0)
                        <tr class="bg-gray-50 dark:bg-gray-800 font-semibold">
                            <td colspan="3" class="px-6 py-4 text-right text-gray-900 dark:text-white">Total Pemasukan</td>
                            <td class="px-6 py-4 text-right text-green-600 dark:text-green-400">
                                {{ format_currency($pemasukan->sum('jumlah')) }}
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tabel Pengeluaran -->
        <div data-aos="fade-up">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center">
                <i class="fas fa-arrow-up text-red-600 mr-2"></i>
                Pengeluaran
            </h3>

            <div class="card overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-800">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Kategori</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Deskripsi</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-800">
                        @forelse($pengeluaran as $item)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                {{ $item->tanggal->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                {{ $item->kategori }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">
                                {{ $item->deskripsi }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-medium text-red-600 dark:text-red-400">
                                {{ format_currency($item->jumlah) }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                <i class="fas fa-arrow-up text-3xl mb-2"></i>
                                <p>Belum ada data pengeluaran</p>
                            </td>
                        </tr>
                        @endforelse

                        @if($pengeluaran->count() > 0)
                        <tr class="bg-gray-50 dark:bg-gray-800 font-semibold">
                            <td colspan="3" class="px-6 py-4 text-right text-gray-900 dark:text-white">Total Pengeluaran</td>
                            <td class="px-6 py-4 text-right text-red-600 dark:text-red-400">
                                {{ format_currency($pengeluaran->sum('jumlah')) }}
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Disclaimer -->
        <div class="mt-8 p-4 bg-gray-50 dark:bg-gray-800 rounded-lg text-center text-sm text-gray-600 dark:text-gray-400" data-aos="fade-up">
            <i class="fas fa-info-circle text-primary mr-2"></i>
            Data keuangan diperbarui secara berkala. Untuk informasi lebih lanjut, silakan hubungi bendahara ORETA.
        </div>
    </div>
</section>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    @if(isset($chartData))
    const ctx = document.getElementById('financeChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartData['bulan']) !!},
            datasets: [
                {
                    label: 'Pemasukan',
                    data: {!! json_encode($chartData['pemasukan']) !!},
                    borderColor: '#10B981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4
                },
                {
                    label: 'Pengeluaran',
                    data: {!! json_encode($chartData['pengeluaran']) !!},
                    borderColor: '#EF4444',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    labels: {
                        color: document.documentElement.classList.contains('dark') ? '#fff' : '#000'
                    }
                }
            },
            scales: {
                y: {
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        },
                        color: document.documentElement.classList.contains('dark') ? '#fff' : '#000'
                    },
                    grid: {
                        color: document.documentElement.classList.contains('dark') ? 'rgba(255,255,255,0.1)' : 'rgba(0,0,0,0.1)'
                    }
                },
                x: {
                    ticks: {
                        color: document.documentElement.classList.contains('dark') ? '#fff' : '#000'
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
    @endif
});
</script>
@endpush
@endsection
