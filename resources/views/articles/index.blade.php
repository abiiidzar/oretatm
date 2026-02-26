@extends('layouts.app')

@section('title', 'Berita & Artikel ORETA')

@section('meta_description', 'Baca berita terbaru, artikel, dan informasi seputar kegiatan ORETA.')

@section('content')
<!-- Page Header -->
<section class="relative bg-gradient-to-r from-primary to-accent py-20">
    <div class="absolute inset-0 bg-black/20"></div>
    <div class="container-custom relative z-10 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4" data-aos="fade-up">Berita & Artikel</h1>
        <p class="text-xl text-white/90 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
            Informasi terbaru seputar kegiatan dan perkembangan ORETA
        </p>
    </div>
</section>

<!-- Articles Section -->
<section class="py-20 bg-white dark:bg-[#0F0F0F] transition-colors duration-300">
    <div class="container-custom">
        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <!-- Search & Filter -->
                <div class="mb-8" data-aos="fade-up">
                    <form action="{{ route('articles.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
                        <div class="flex-1">
                            <input type="text"
                                   name="search"
                                   value="{{ request('search') }}"
                                   placeholder="Cari artikel..."
                                   class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>
                        <button type="submit"
                                class="bg-primary text-black px-6 py-3 rounded-lg font-semibold hover:bg-primary/90 transition inline-flex items-center justify-center">
                            <i class="fas fa-search mr-2"></i>
                            Cari
                        </button>
                    </form>
                </div>

                <!-- Articles Grid -->
                <div class="space-y-6">
                    @forelse($artikels as $artikel)
                    <article class="card overflow-hidden group" data-aos="fade-up">
                        <div class="flex flex-col md:flex-row">
                            @if($artikel->gambar)
                            <div class="md:w-1/3 h-48 md:h-auto overflow-hidden">
                                <img src="{{ asset($artikel->gambar) }}"
                                     alt="{{ $artikel->judul }}"
                                     class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            </div>
                            @endif

                            <div class="flex-1 p-6">
                                <div class="flex items-center text-sm text-gray-500 dark:text-gray-400 mb-3">
                                    <span class="bg-primary/10 text-primary px-3 py-1 rounded-full text-xs font-medium">
                                        {{ $artikel->kategori }}
                                    </span>
                                    <span class="mx-3">•</span>
                                    <span>
                                        <i class="far fa-calendar-alt mr-1"></i>
                                        {{ $artikel->published_at ? $artikel->published_at->format('d M Y') : $artikel->created_at->format('d M Y') }}
                                    </span>
                                    <span class="mx-3">•</span>
                                    <span>
                                        <i class="far fa-eye mr-1"></i>
                                        {{ $artikel->views }}x dibaca
                                    </span>
                                </div>

                                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-3 group-hover:text-primary transition">
                                    <a href="{{ route('articles.show', $artikel->slug) }}">
                                        {{ $artikel->judul }}
                                    </a>
                                </h2>

                                <p class="text-gray-600 dark:text-gray-400 mb-4 line-clamp-3">
                                    {{ Str::limit(strip_tags($artikel->konten), 200) }}
                                </p>

                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-8 h-8 bg-primary/10 rounded-full flex items-center justify-center">
                                            <i class="fas fa-user text-primary text-sm"></i>
                                        </div>
                                        <span class="text-sm text-gray-600 dark:text-gray-400">
                                            {{ $artikel->user->name }}
                                        </span>
                                    </div>

                                    <a href="{{ route('articles.show', $artikel->slug) }}"
                                       class="text-primary hover:text-primary/80 font-semibold text-sm inline-flex items-center group/link">
                                        Baca Selengkapnya
                                        <i class="fas fa-arrow-right ml-2 group-hover/link:translate-x-1 transition-transform"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                    @empty
                    <div class="text-center py-12">
                        <i class="fas fa-newspaper text-5xl text-gray-300 dark:text-gray-700 mb-4"></i>
                        <p class="text-gray-500 dark:text-gray-400">Belum ada artikel yang tersedia.</p>
                    </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $artikels->withQueryString()->links() }}
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <div class="sticky top-24 space-y-6">
                    <!-- Kategori -->
                    <div class="card p-6" data-aos="fade-left">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Kategori</h3>
                        <ul class="space-y-2">
                            <li>
                                <a href="{{ route('articles.index') }}"
                                   class="flex items-center justify-between text-gray-600 dark:text-gray-400 hover:text-primary transition">
                                    <span>Semua</span>
                                    <span class="bg-gray-100 dark:bg-gray-800 px-2 py-1 rounded-full text-xs">
                                        {{ $artikels->total() }}
                                    </span>
                                </a>
                            </li>
                            @foreach($kategoris as $kategori)
                            <li>
                                <a href="{{ route('articles.index', ['kategori' => $kategori]) }}"
                                   class="flex items-center justify-between text-gray-600 dark:text-gray-400 hover:text-primary transition {{ request('kategori') == $kategori ? 'text-primary font-medium' : '' }}">
                                    <span>{{ $kategori }}</span>
                                    <span class="bg-gray-100 dark:bg-gray-800 px-2 py-1 rounded-full text-xs">
                                        {{ \App\Models\Artikel::where('kategori', $kategori)->count() }}
                                    </span>
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Artikel Populer -->
                    @if(isset($populer) && $populer->count() > 0)
                    <div class="card p-6" data-aos="fade-left" data-aos-delay="100">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Artikel Populer</h3>
                        <div class="space-y-4">
                            @foreach($populer as $item)
                            <div class="flex items-start space-x-3">
                                <div class="w-16 h-16 rounded-lg overflow-hidden flex-shrink-0">
                                    @if($item->gambar)
                                        <img src="{{ asset($item->gambar) }}" alt="{{ $item->judul }}" class="w-full h-full object-cover">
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
                                        <i class="far fa-eye mr-1"></i> {{ $item->views }}x dibaca
                                    </p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Call to Action -->
                    <div class="bg-primary p-6 rounded-xl text-center" data-aos="fade-left" data-aos-delay="200">
                        <i class="fas fa-newspaper text-3xl text-black mb-3"></i>
                        <h4 class="text-lg font-bold text-black mb-2">Ingin Berkontribusi?</h4>
                        <p class="text-black/80 text-sm mb-4">
                            Kirimkan artikel atau berita tentang kegiatan pemuda di Tanah Nyaring.
                        </p>
                        <a href="{{ route('member.register') }}"
                           class="inline-block bg-black text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gray-900 transition">
                            Hubungi Kami
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
