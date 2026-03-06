@extends('layouts.app')

@section('title', $program->nama . ' - Program ORETA')

@section('meta_description', Str::limit($program->deskripsi, 160))

@section('content')
<!-- Page Header -->
<section class="relative h-96 overflow-hidden">
    @if($program->gambar)
        <img src="{{ asset($program->gambar) }}"
             alt="{{ $program->nama }}"
             class="w-full h-full object-cover">
    @else
        <div class="w-full h-full bg-gradient-to-r from-primary to-accent"></div>
    @endif
    <div class="absolute inset-0 bg-black/50"></div>

    <div class="absolute inset-0 flex items-center">
        <div class="container-custom text-white">
            <div class="max-w-3xl" data-aos="fade-up">
                <div class="flex items-center space-x-2 text-sm mb-4">
                    <a href="{{ route('program.index') }}" class="hover:text-primary transition">Program</a>
                    <i class="fas fa-chevron-right text-xs"></i>
                    <span>{{ $program->nama }}</span>
                </div>
                <h1 class="text-4xl md:text-5xl font-bold mb-4">{{ $program->nama }}</h1>
                <div class="flex items-center space-x-4 text-sm">
                    @if($program->tanggal_mulai)
                    <span>
                        <i class="far fa-calendar-alt mr-2"></i>
                        {{ $program->tanggal_mulai->format('d M Y') }}
                        @if($program->tanggal_selesai)
                            - {{ $program->tanggal_selesai->format('d M Y') }}
                        @endif
                    </span>
                    @endif

                    @php
                        $statusColors = [
                            'berlangsung' => 'bg-green-500',
                            'akan_datang' => 'bg-blue-500',
                            'selesai' => 'bg-gray-500'
                        ];
                    @endphp
                    <span class="{{ $statusColors[$program->status] }} px-3 py-1 rounded-full text-xs">
                        {{ ucfirst($program->status_label) }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Program Content -->
<section class="py-20 bg-white dark:bg-[#0F0F0F] transition-colors duration-300">
    <div class="container-custom">
        <div class="grid lg:grid-cols-3 gap-12">
            <!-- Main Content -->
            <div class="lg:col-span-2" data-aos="fade-right">
                <div class="prose prose-lg max-w-none dark:prose-invert">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Deskripsi Program</h2>
                    <div class="text-gray-600 dark:text-gray-400 leading-relaxed">
                        {!! nl2br(e($program->deskripsi)) !!}
                    </div>
                </div>

                @if($program->status == 'berlangsung')
                <div class="mt-8 p-6 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-xl">
                    <div class="flex items-start space-x-4">
                        <i class="fas fa-info-circle text-green-600 dark:text-green-400 text-2xl"></i>
                        <div>
                            <h3 class="font-semibold text-green-800 dark:text-green-300 mb-2">Informasi Program</h3>
                            <p class="text-green-700 dark:text-green-400 text-sm">
                                Program ini sedang berlangsung. Silakan hubungi kami untuk informasi lebih lanjut atau pendaftaran.
                            </p>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1" data-aos="fade-left">
                <div class="sticky top-24 space-y-6">
                    <!-- Info Card -->
                    <div class="card p-6">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Informasi Program</h3>

                        <div class="space-y-4">
                            @if($program->icon)
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center">
                                    <i class="fas {{ $program->icon }} text-primary"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Ikon Program</p>
                                    <p class="font-medium text-gray-900 dark:text-white">{{ $program->icon }}</p>
                                </div>
                            </div>
                            @endif

                            @if($program->tanggal_mulai)
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-calendar-alt text-primary"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Tanggal Mulai</p>
                                    <p class="font-medium text-gray-900 dark:text-white">{{ $program->tanggal_mulai->format('d M Y') }}</p>
                                </div>
                            </div>
                            @endif

                            @if($program->tanggal_selesai)
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-calendar-check text-primary"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Tanggal Selesai</p>
                                    <p class="font-medium text-gray-900 dark:text-white">{{ $program->tanggal_selesai->format('d M Y') }}</p>
                                </div>
                            </div>
                            @endif

                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-tag text-primary"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Status</p>
                                    <p class="font-medium">
                                        <span class="{{ $statusColors[$program->status] }} text-white px-3 py-1 rounded-full text-xs">
                                            {{ ucfirst($program->status_label) }}
                                        </span>

                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 pt-6 border-t dark:border-gray-700">
                            <a href="{{ route('member.register') }}"
                               class="btn-primary w-full text-center block">
                                Daftar Program
                                <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Share Card -->
                    <div class="card p-6">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Bagikan Program</h3>
                        <div class="flex space-x-3">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
                               target="_blank"
                               class="w-10 h-10 bg-blue-600 text-white rounded-lg flex items-center justify-center hover:bg-blue-700 transition">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($program->nama) }}"
                               target="_blank"
                               class="w-10 h-10 bg-blue-400 text-white rounded-lg flex items-center justify-center hover:bg-blue-500 transition">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="https://wa.me/?text={{ urlencode($program->nama . ' - ' . request()->url()) }}"
                               target="_blank"
                               class="w-10 h-10 bg-green-500 text-white rounded-lg flex items-center justify-center hover:bg-green-600 transition">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                            <a href="https://t.me/share/url?url={{ urlencode(request()->url()) }}&text={{ urlencode($program->nama) }}"
                               target="_blank"
                               class="w-10 h-10 bg-blue-500 text-white rounded-lg flex items-center justify-center hover:bg-blue-600 transition">
                                <i class="fab fa-telegram-plane"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Program Lainnya -->
@if(isset($programLain) && $programLain->count() > 0)
<section class="py-20 bg-gray-50 dark:bg-[#1C1C1C] transition-colors duration-300">
    <div class="container-custom">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white mb-8 text-center" data-aos="fade-up">
            Program Lainnya
        </h2>

        <div class="grid md:grid-cols-3 gap-6">
            @foreach($programLain as $item)
            <div class="card group overflow-hidden" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">
                <div class="relative h-40 overflow-hidden">
                    @if($item->gambar)
                        <img src="{{ asset($item->gambar) }}" alt="{{ $item->nama }}" class="w-full h-full object-cover group-hover:scale-110 transition">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-primary to-accent flex items-center justify-center">
                            <i class="fas {{ $item->icon ?? 'fa-calendar-alt' }} text-3xl text-white"></i>
                        </div>
                    @endif
                </div>
                <div class="p-4">
                    <h3 class="font-bold text-gray-900 dark:text-white mb-2 line-clamp-1">{{ $item->nama }}</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm line-clamp-2">{{ $item->deskripsi }}</p>
                    <a href="{{ route('program.show', $item->slug) }}" class="inline-block mt-3 text-primary text-sm hover:underline">
                        Selengkapnya <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
