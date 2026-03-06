@extends('layouts.app')

@section('title', 'Program Kerja ORETA')

@section('meta_description', 'Lihat berbagai program kerja ORETA untuk pengembangan pemuda dan kemasyarakatan.')

@section('content')
<!-- Page Header -->
<section class="relative bg-gradient-to-r from-primary to-accent py-20">
    <div class="absolute inset-0 bg-black/20"></div>
    <div class="container-custom relative z-10 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4" data-aos="fade-up">Program Kerja</h1>
        <p class="text-xl text-white/90 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
            Berbagai program unggulan untuk pengembangan pemuda dan kemasyarakatan
        </p>
    </div>
</section>

<!-- Program Section -->
<section class="py-20 bg-white dark:bg-[#0F0F0F] transition-colors duration-300">
    <div class="container-custom">
        <!-- Filter Section -->
        <div class="mb-12" data-aos="fade-up">
            <div class="flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('program.index') }}"
                   class="px-4 py-2 rounded-full text-sm font-medium transition {{ !request('status') ? 'bg-primary text-black' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-primary/80' }}">
                    Semua ({{ $kategori['semua'] ?? $programs->total() }})
                </a>
                <a href="{{ route('program.index', ['status' => 'berlangsung']) }}"
                   class="px-4 py-2 rounded-full text-sm font-medium transition {{ request('status') == 'berlangsung' ? 'bg-primary text-black' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-primary/80' }}">
                    Berlangsung ({{ $kategori['berlangsung'] ?? 0 }})
                </a>
                <a href="{{ route('program.index', ['status' => 'akan_datang']) }}"
                   class="px-4 py-2 rounded-full text-sm font-medium transition {{ request('status') == 'akan_datang' ? 'bg-primary text-black' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-primary/80' }}">
                    Akan Datang ({{ $kategori['akan_datang'] ?? 0 }})
                </a>
                <a href="{{ route('program.index', ['status' => 'selesai']) }}"
                   class="px-4 py-2 rounded-full text-sm font-medium transition {{ request('status') == 'selesai' ? 'bg-primary text-black' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-primary/80' }}">
                    Selesai ({{ $kategori['selesai'] ?? 0 }})
                </a>
            </div>
        </div>

        <!-- Program Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($programs as $program)
            <div class="card group overflow-hidden" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">
                <div class="relative h-48 overflow-hidden">
                    @if($program->gambar)
                        <img src="{{ asset($program->gambar) }}"
                             alt="{{ $program->nama }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-primary to-accent flex items-center justify-center">
                            <i class="fas {{ $program->icon ?? 'fa-calendar-alt' }} text-5xl text-white"></i>
                        </div>
                    @endif

                    <!-- Status Badge -->
                    @php
                        $statusColors = [
                            'berlangsung' => 'bg-green-500',
                            'akan_datang' => 'bg-blue-500',
                            'selesai' => 'bg-gray-500'
                        ];
                    @endphp
                    <span class="absolute top-3 right-3 {{ $statusColors[$program->status] }} text-white text-xs px-2 py-1 rounded-full">
                        {{ ucfirst($program->status_label) }}
                    </span>
                </div>

                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">{{ $program->nama }}</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm line-clamp-3">{{ $program->deskripsi }}</p>

                    @if($program->tanggal_mulai)
                    <div class="mt-4 flex items-center text-sm text-gray-500 dark:text-gray-400">
                        <i class="far fa-calendar-alt mr-2 text-primary"></i>
                        {{ $program->tanggal_mulai->format('d M Y') }}
                        @if($program->tanggal_selesai)
                            - {{ $program->tanggal_selesai->format('d M Y') }}
                        @endif
                    </div>
                    @endif

                    <div class="mt-4 flex items-center justify-between">
                        <a href="{{ route('program.show', $program->slug) }}"
                           class="text-primary hover:text-primary/80 font-semibold text-sm transition inline-flex items-center group/link">
                            Selengkapnya
                            <i class="fas fa-arrow-right ml-2 group-hover/link:translate-x-1 transition-transform"></i>
                        </a>

                        @if($program->status == 'berlangsung')
                            <span class="text-xs text-green-600 dark:text-green-400">
                                <i class="fas fa-play-circle mr-1"></i> Aktif
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-12">
                <i class="fas fa-folder-open text-5xl text-gray-300 dark:text-gray-700 mb-4"></i>
                <p class="text-gray-500 dark:text-gray-400">Belum ada program yang tersedia.</p>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-12">
            {{ $programs->links() }}
        </div>
    </div>
</section>
@endsection
