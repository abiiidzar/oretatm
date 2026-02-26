@extends('layouts.app')

@section('title', 'Event & Kegiatan ORETA')

@section('meta_description', 'Lihat jadwal event dan kegiatan ORETA yang akan datang.')

@section('content')
<!-- Page Header -->
<section class="relative bg-gradient-to-r from-primary to-accent py-20">
    <div class="absolute inset-0 bg-black/20"></div>
    <div class="container-custom relative z-10 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4" data-aos="fade-up">Event & Kegiatan</h1>
        <p class="text-xl text-white/90 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
            Jadwal dan informasi seputar event dan kegiatan ORETA
        </p>
    </div>
</section>

<!-- Events Section -->
<section class="py-20 bg-white dark:bg-[#0F0F0F] transition-colors duration-300">
    <div class="container-custom">
        <!-- Filter Status -->
        <div class="mb-12 flex flex-wrap items-center justify-center gap-3" data-aos="fade-up">
            <a href="{{ route('events.index') }}"
               class="px-4 py-2 rounded-full text-sm font-medium transition {{ !request('status') ? 'bg-primary text-black' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-primary/80' }}">
                Semua ({{ $counts['akan_datang'] + $counts['berlangsung'] + $counts['selesai'] }})
            </a>
            <a href="{{ route('events.index', ['status' => 'akan_datang']) }}"
               class="px-4 py-2 rounded-full text-sm font-medium transition {{ request('status') == 'akan_datang' ? 'bg-primary text-black' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-primary/80' }}">
                Akan Datang ({{ $counts['akan_datang'] }})
            </a>
            <a href="{{ route('events.index', ['status' => 'berlangsung']) }}"
               class="px-4 py-2 rounded-full text-sm font-medium transition {{ request('status') == 'berlangsung' ? 'bg-primary text-black' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-primary/80' }}">
                Berlangsung ({{ $counts['berlangsung'] }})
            </a>
            <a href="{{ route('events.index', ['status' => 'selesai']) }}"
               class="px-4 py-2 rounded-full text-sm font-medium transition {{ request('status') == 'selesai' ? 'bg-primary text-black' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-primary/80' }}">
                Selesai ({{ $counts['selesai'] }})
            </a>
        </div>

        <!-- Events Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($events as $event)
            <div class="card group overflow-hidden" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">
                <div class="relative h-48 overflow-hidden">
                    @if($event->gambar)
                        <img src="{{ asset($event->gambar) }}"
                             alt="{{ $event->nama }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-primary to-accent flex items-center justify-center">
                            <i class="fas fa-calendar-alt text-5xl text-white"></i>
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
                    <span class="absolute top-3 right-3 {{ $statusColors[$event->status] }} text-white text-xs px-2 py-1 rounded-full">
                        {{ ucfirst($event->status) }}
                    </span>
                </div>

                <div class="p-6">
                    <div class="flex items-center text-sm text-gray-500 dark:text-gray-400 mb-3">
                        <i class="far fa-calendar-alt mr-2 text-primary"></i>
                        {{ $event->tanggal_mulai->format('d M Y') }}
                        @if($event->tanggal_mulai->format('d M Y') != $event->tanggal_selesai->format('d M Y'))
                            - {{ $event->tanggal_selesai->format('d M Y') }}
                        @endif
                    </div>

                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">{{ $event->nama }}</h3>

                    <div class="flex items-center text-sm text-gray-500 dark:text-gray-400 mb-3">
                        <i class="fas fa-map-marker-alt mr-2 text-primary"></i>
                        {{ $event->lokasi }}
                    </div>

                    <p class="text-gray-600 dark:text-gray-400 text-sm line-clamp-2 mb-4">
                        {{ $event->deskripsi }}
                    </p>

                    @if($event->status == 'akan_datang')
                    <div class="mb-4 p-3 bg-primary/10 rounded-lg">
                        <p class="text-sm text-primary font-semibold">
                            <i class="far fa-clock mr-1"></i>
                            Dimulai dalam: {{ $event->countdown }}
                        </p>
                    </div>
                    @endif

                    <a href="{{ route('events.show', $event->slug) }}"
                       class="inline-block w-full text-center bg-primary/10 text-primary px-4 py-2 rounded-lg font-semibold hover:bg-primary hover:text-black transition">
                        Lihat Detail
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-12">
                <i class="fas fa-calendar-times text-5xl text-gray-300 dark:text-gray-700 mb-4"></i>
                <p class="text-gray-500 dark:text-gray-400">Belum ada event yang tersedia.</p>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-12">
            {{ $events->withQueryString()->links() }}
        </div>
    </div>
</section>
@endsection
