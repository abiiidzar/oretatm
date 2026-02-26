@extends('layouts.app')

@section('title', $artikel->judul . ' - ORETA')

@section('meta_description', Str::limit(strip_tags($artikel->konten), 160))

@section('content')
<!-- Article Header -->
<section class="relative h-96 overflow-hidden">
    @if($artikel->gambar)
        <img src="{{ asset($artikel->gambar) }}"
             alt="{{ $artikel->judul }}"
             class="w-full h-full object-cover">
    @else
        <div class="w-full h-full bg-gradient-to-r from-primary to-accent"></div>
    @endif
    <div class="absolute inset-0 bg-black/50"></div>

    <div class="absolute inset-0 flex items-end">
        <div class="container-custom text-white pb-16">
            <div data-aos="fade-up">
                <div class="flex items-center space-x-2 text-sm mb-4">
                    <a href="{{ route('articles.index') }}" class="hover:text-primary transition">Berita</a>
                    <i class="fas fa-chevron-right text-xs"></i>
                    <a href="{{ route('articles.index', ['kategori' => $artikel->kategori]) }}" class="hover:text-primary transition">
                        {{ $artikel->kategori }}
                    </a>
                </div>
                <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold mb-4 max-w-4xl">{{ $artikel->judul }}</h1>
                <div class="flex flex-wrap items-center gap-4 text-sm">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-primary/20 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-user text-primary"></i>
                        </div>
                        <div>
                            <p class="font-medium">{{ $artikel->user->name }}</p>
                            <p class="text-xs text-gray-300">Penulis</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span>
                            <i class="far fa-calendar-alt mr-2"></i>
                            {{ $artikel->published_at ? $artikel->published_at->format('d M Y') : $artikel->created_at->format('d M Y') }}
                        </span>
                        <span>
                            <i class="far fa-clock mr-2"></i>
                            {{ $artikel->created_at->diffForHumans() }}
                        </span>
                        <span>
                            <i class="far fa-eye mr-2"></i>
                            {{ $artikel->views }}x dibaca
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Article Content -->
<section class="py-20 bg-white dark:bg-[#0F0F0F] transition-colors duration-300">
    <div class="container-custom">
        <div class="grid lg:grid-cols-3 gap-12">
            <!-- Main Content -->
            <div class="lg:col-span-2" data-aos="fade-right">
                <article class="prose prose-lg max-w-none dark:prose-invert">
                    {!! $artikel->konten !!}
                </article>

                <!-- Tags & Share -->
                <div class="mt-12 pt-8 border-t dark:border-gray-800">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center space-x-2">
                            <span class="text-gray-600 dark:text-gray-400">Bagikan:</span>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
                               target="_blank"
                               class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center hover:bg-blue-700 transition">
                                <i class="fab fa-facebook-f text-sm"></i>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($artikel->judul) }}"
                               target="_blank"
                               class="w-8 h-8 bg-blue-400 text-white rounded-full flex items-center justify-center hover:bg-blue-500 transition">
                                <i class="fab fa-twitter text-sm"></i>
                            </a>
                            <a href="https://wa.me/?text={{ urlencode($artikel->judul . ' - ' . request()->url()) }}"
                               target="_blank"
                               class="w-8 h-8 bg-green-500 text-white rounded-full flex items-center justify-center hover:bg-green-600 transition">
                                <i class="fab fa-whatsapp text-sm"></i>
                            </a>
                        </div>

                        <div class="flex items-center space-x-2">
                            <span class="text-gray-600 dark:text-gray-400">Kategori:</span>
                            <a href="{{ route('articles.index', ['kategori' => $artikel->kategori]) }}"
                               class="bg-primary/10 text-primary px-3 py-1 rounded-full text-sm font-medium hover:bg-primary hover:text-black transition">
                                {{ $artikel->kategori }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <div class="sticky top-24 space-y-6">
                    <!-- Author Card -->
                    <div class="card p-6 text-center" data-aos="fade-left">
                        <div class="w-20 h-20 mx-auto mb-4 bg-primary/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-primary text-3xl"></i>
                        </div>
                        <h3 class="font-bold text-gray-900 dark:text-white">{{ $artikel->user->name }}</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">Penulis</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            Bergabung sejak {{ $artikel->user->created_at->format('M Y') }}
                        </p>
                    </div>

                    <!-- Artikel Terkait -->
                    @if(isset($artikelLain) && $artikelLain->count() > 0)
                    <div class="card p-6" data-aos="fade-left" data-aos-delay="100">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Artikel Terkait</h3>
                        <div class="space-y-4">
                            @foreach($artikelLain as $item)
                            <div class="flex items-start space-x-3 group">
                                <div class="w-16 h-16 rounded-lg overflow-hidden flex-shrink-0">
                                    @if($item->gambar)
                                        <img src="{{ asset($item->gambar) }}" alt="{{ $item->judul }}" class="w-full h-full object-cover group-hover:scale-110 transition">
                                    @else
                                        <div class="w-full h-full bg-primary/10 flex items-center justify-center">
                                            <i class="fas fa-newspaper text-primary"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-900 dark:text-white text-sm line-clamp-2">
                                        <a href="{{ route('articles.show', $item->slug) }}" class="hover:text-primary transition">
                                            {{ $item->judul }}
                                        </a>
                                    </h4>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                        {{ $item->created_at->format('d M Y') }}
                                    </p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
