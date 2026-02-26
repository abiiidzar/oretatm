@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Anggota -->
    <div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm p-6 border border-gray-100 dark:border-gray-800" data-aos="fade-up" data-aos-delay="100">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/20 rounded-lg flex items-center justify-center">
                <i class="fas fa-users text-blue-600 dark:text-blue-400 text-xl"></i>
            </div>
            @if($anggotaPending > 0)
            <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full">{{ $anggotaPending }} Pending</span>
            @endif
        </div>
        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalAnggota }}</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400">Total Anggota</p>
        <div class="mt-3 flex items-center text-xs">
            <span class="text-green-600 dark:text-green-400 mr-2">
                <i class="fas fa-arrow-up"></i> {{ \App\Models\Anggota::whereMonth('created_at', now()->month)->count() }}
            </span>
            <span class="text-gray-500 dark:text-gray-400">anggota baru bulan ini</span>
        </div>
    </div>

    <!-- Total Artikel -->
    <div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm p-6 border border-gray-100 dark:border-gray-800" data-aos="fade-up" data-aos-delay="200">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-green-100 dark:bg-green-900/20 rounded-lg flex items-center justify-center">
                <i class="fas fa-newspaper text-green-600 dark:text-green-400 text-xl"></i>
            </div>
            <span class="bg-green-500 text-white text-xs px-2 py-1 rounded-full">{{ $artikelPublished }} Published</span>
        </div>
        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalArtikel }}</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400">Total Artikel</p>
    </div>

    <!-- Total Program -->
    <div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm p-6 border border-gray-100 dark:border-gray-800" data-aos="fade-up" data-aos-delay="300">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-yellow-100 dark:bg-yellow-900/20 rounded-lg flex items-center justify-center">
                <i class="fas fa-calendar-alt text-yellow-600 dark:text-yellow-400 text-xl"></i>
            </div>
            <span class="bg-green-500 text-white text-xs px-2 py-1 rounded-full">{{ $programAktif }} Aktif</span>
        </div>
        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalProgram }}</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400">Total Program</p>
    </div>

    <!-- Total Event -->
    <div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm p-6 border border-gray-100 dark:border-gray-800" data-aos="fade-up" data-aos-delay="400">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900/20 rounded-lg flex items-center justify-center">
                <i class="fas fa-calendar-check text-purple-600 dark:text-purple-400 text-xl"></i>
            </div>
            <span class="bg-blue-500 text-white text-xs px-2 py-1 rounded-full">{{ $eventMendatang }} Mendatang</span>
        </div>
        <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalEvent }}</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400">Total Event</p>
    </div>
</div>

<!-- Keuangan Summary -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Total Kas -->
    <div class="bg-gradient-to-br from-primary to-accent rounded-xl shadow-lg p-6 text-black" data-aos="fade-up" data-aos-delay="100">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold">Total Kas</h3>
            <i class="fas fa-wallet text-2xl"></i>
        </div>
        <p class="text-3xl font-bold mb-2">{{ format_currency($saldo) }}</p>
        <p class="text-sm opacity-80">Saldo akhir saat ini</p>
    </div>

    <!-- Pemasukan Bulan Ini -->
    <div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm p-6 border border-gray-100 dark:border-gray-800" data-aos="fade-up" data-aos-delay="200">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Pemasukan Bulan Ini</h3>
            <div class="w-10 h-10 bg-green-100 dark:bg-green-900/20 rounded-lg flex items-center justify-center">
                <i class="fas fa-arrow-down text-green-600 dark:text-green-400"></i>
            </div>
        </div>
        <p class="text-2xl font-bold text-gray-900 dark:text-white mb-2">{{ format_currency($pemasukanBulanIni) }}</p>
        <p class="text-xs text-gray-500 dark:text-gray-400">{{ now()->format('F Y') }}</p>
    </div>

    <!-- Pengeluaran Bulan Ini -->
    <div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm p-6 border border-gray-100 dark:border-gray-800" data-aos="fade-up" data-aos-delay="300">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Pengeluaran Bulan Ini</h3>
            <div class="w-10 h-10 bg-red-100 dark:bg-red-900/20 rounded-lg flex items-center justify-center">
                <i class="fas fa-arrow-up text-red-600 dark:text-red-400"></i>
            </div>
        </div>
        <p class="text-2xl font-bold text-gray-900 dark:text-white mb-2">{{ format_currency($pengeluaranBulanIni) }}</p>
        <p class="text-xs text-gray-500 dark:text-gray-400">{{ now()->format('F Y') }}</p>
    </div>
</div>

<!-- Charts -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Grafik Anggota -->
    <div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm p-6 border border-gray-100 dark:border-gray-800" data-aos="fade-up">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Pertumbuhan Anggota {{ now()->year }}</h3>
        <canvas id="anggotaChart" height="200"></canvas>
    </div>

    <!-- Grafik Keuangan -->
    <div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm p-6 border border-gray-100 dark:border-gray-800" data-aos="fade-up" data-aos-delay="100">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Grafik Keuangan {{ now()->year }}</h3>
        <canvas id="keuanganChart" height="200"></canvas>
    </div>
</div>

<!-- Recent Activities -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Anggota Terbaru -->
    <div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm p-6 border border-gray-100 dark:border-gray-800" data-aos="fade-up">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Anggota Terbaru</h3>
            <a href="{{ route('admin.anggota.index') }}" class="text-sm text-primary hover:underline">Lihat Semua</a>
        </div>
        <div class="space-y-4">
            @forelse($aktivitasTerbaru['anggota'] as $anggota)
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center">
                        @if($anggota->foto)
                            <img src="{{ asset($anggota->foto) }}" alt="{{ $anggota->nama }}" class="w-full h-full object-cover rounded-full">
                        @else
                            <i class="fas fa-user text-primary"></i>
                        @endif
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white">{{ $anggota->nama }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $anggota->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                <span class="text-xs px-2 py-1 rounded-full
                    @if($anggota->status == 'pending') bg-yellow-100 text-yellow-800
                    @elseif($anggota->status == 'disetujui') bg-green-100 text-green-800
                    @else bg-red-100 text-red-800 @endif">
                    {{ ucfirst($anggota->status) }}
                </span>
            </div>
            @empty
            <p class="text-center text-gray-500 dark:text-gray-400 py-4">Belum ada anggota</p>
            @endforelse
        </div>
    </div>

    <!-- Artikel Terbaru -->
    <div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm p-6 border border-gray-100 dark:border-gray-800" data-aos="fade-up" data-aos-delay="100">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Artikel Terbaru</h3>
            <a href="{{ route('admin.artikel.index') }}" class="text-sm text-primary hover:underline">Lihat Semua</a>
        </div>
        <div class="space-y-4">
            @forelse($aktivitasTerbaru['artikel'] as $artikel)
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center">
                        @if($artikel->gambar)
                            <img src="{{ asset($artikel->gambar) }}" alt="{{ $artikel->judul }}" class="w-full h-full object-cover rounded-lg">
                        @else
                            <i class="fas fa-newspaper text-primary"></i>
                        @endif
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white line-clamp-1">{{ $artikel->judul }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Oleh {{ $artikel->user->name }}</p>
                    </div>
                </div>
                <span class="text-xs px-2 py-1 rounded-full {{ $artikel->is_published ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                    {{ $artikel->is_published ? 'Published' : 'Draft' }}
                </span>
            </div>
            @empty
            <p class="text-center text-gray-500 dark:text-gray-400 py-4">Belum ada artikel</p>
            @endforelse
        </div>
    </div>

    <!-- Pesan Terbaru -->
    <div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm p-6 border border-gray-100 dark:border-gray-800" data-aos="fade-up" data-aos-delay="200">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Pesan Masuk</h3>
            <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full">{{ $pesanUnread }} Baru</span>
        </div>
        <div class="space-y-4">
            @forelse($aktivitasTerbaru['pesan'] as $pesan)
            <div class="flex items-start space-x-3">
                <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-user text-primary"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-gray-900 dark:text-white">{{ $pesan->nama }}</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-1">{{ $pesan->pesan }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $pesan->created_at->diffForHumans() }}</p>
                </div>
                @if(!$pesan->is_read)
                <span class="w-2 h-2 bg-primary rounded-full"></span>
                @endif
            </div>
            @empty
            <p class="text-center text-gray-500 dark:text-gray-400 py-4">Tidak ada pesan</p>
            @endforelse
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Chart Anggota
    const anggotaCtx = document.getElementById('anggotaChart').getContext('2d');
    new Chart(anggotaCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartData['bulan']) !!},
            datasets: [{
                label: 'Anggota Baru',
                data: {!! json_encode($chartData['anggota']) !!},
                borderColor: '#FFD600',
                backgroundColor: 'rgba(255, 214, 0, 0.1)',
                tension: 0.4,
                fill: true
            }]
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
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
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

    // Chart Keuangan
    const keuanganCtx = document.getElementById('keuanganChart').getContext('2d');
    new Chart(keuanganCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartData['bulan']) !!},
            datasets: [
                {
                    label: 'Pemasukan',
                    data: {!! json_encode($chartData['pemasukan']) !!},
                    backgroundColor: '#10B981',
                    borderRadius: 6
                },
                {
                    label: 'Pengeluaran',
                    data: {!! json_encode($chartData['pengeluaran']) !!},
                    backgroundColor: '#EF4444',
                    borderRadius: 6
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
                    beginAtZero: true,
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
});
</script>
@endpush
@endsection
