@extends('layouts.app')

@section('title', 'Galeri Kegiatan ORETA')

@section('meta_description', 'Lihat dokumentasi foto berbagai kegiatan ORETA.')

@section('content')
<!-- Page Header -->
<section class="relative bg-gradient-to-r from-primary to-accent py-20">
    <div class="absolute inset-0 bg-black/20"></div>
    <div class="container-custom relative z-10 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4" data-aos="fade-up">Galeri Kegiatan</h1>
        <p class="text-xl text-white/90 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
            Dokumentasi momen-momen berharga dalam setiap kegiatan ORETA
        </p>
    </div>
</section>

<!-- Gallery Section -->
<section class="py-20 bg-white dark:bg-[#0F0F0F] transition-colors duration-300">
    <div class="container-custom">
        <!-- Filter Kategori -->
        <div class="mb-12 flex flex-wrap items-center justify-center gap-3" data-aos="fade-up">
            <a href="{{ route('gallery.index') }}"
               class="px-4 py-2 rounded-full text-sm font-medium transition {{ !request('kategori') ? 'bg-primary text-black' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-primary/80' }}">
                Semua
            </a>
            @foreach($kategoris as $kategori)
            <a href="{{ route('gallery.index', ['kategori' => $kategori]) }}"
               class="px-4 py-2 rounded-full text-sm font-medium transition {{ request('kategori') == $kategori ? 'bg-primary text-black' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-primary/80' }}">
                {{ $kategori }}
            </a>
            @endforeach
        </div>

        <!-- Gallery Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @forelse($galleries as $gallery)
            <div class="group relative overflow-hidden rounded-xl cursor-pointer"
                 data-aos="fade-up"
                 data-aos-delay="{{ $loop->iteration * 50 }}"
                 onclick="openModal('{{ asset($gallery->gambar) }}', '{{ $gallery->judul }}', '{{ $gallery->deskripsi }}', '{{ $gallery->kategori }}')">
                <img src="{{ asset($gallery->gambar) }}"
                     alt="{{ $gallery->judul }}"
                     class="w-full h-64 object-cover group-hover:scale-110 transition duration-500">

                <!-- Overlay -->
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition flex items-end p-4">
                    <div>
                        <h3 class="text-white font-semibold">{{ $gallery->judul }}</h3>
                        <p class="text-white/80 text-sm">{{ $gallery->kategori }}</p>
                    </div>
                </div>

                <!-- Category Badge -->
                <span class="absolute top-3 left-3 bg-primary text-black text-xs px-2 py-1 rounded-full">
                    {{ $gallery->kategori }}
                </span>

                <!-- Zoom Icon -->
                <div class="absolute top-3 right-3 w-8 h-8 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                    <i class="fas fa-search-plus text-white"></i>
                </div>
            </div>
            @empty
            <div class="col-span-4 text-center py-12">
                <i class="fas fa-images text-5xl text-gray-300 dark:text-gray-700 mb-4"></i>
                <p class="text-gray-500 dark:text-gray-400">Belum ada foto dalam galeri.</p>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-12">
            {{ $galleries->withQueryString()->links() }}
        </div>
    </div>
</section>

<!-- Modal untuk preview gambar -->
<div id="galleryModal"
     class="fixed inset-0 z-50 hidden"
     x-data="{ show: false }"
     x-show="show"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0">

    <!-- Backdrop -->
    <div class="absolute inset-0 bg-black/90" @click="show = false"></div>

    <!-- Modal Content -->
    <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="relative max-w-4xl w-full" @click.away="show = false">
            <!-- Close Button -->
            <button @click="show = false"
                    class="absolute -top-10 right-0 text-white hover:text-primary transition">
                <i class="fas fa-times text-2xl"></i>
            </button>

            <!-- Image -->
            <img id="modalImage" src="" alt="" class="w-full rounded-lg">

            <!-- Info -->
            <div class="mt-4 text-white">
                <h3 id="modalTitle" class="text-xl font-bold"></h3>
                <p id="modalDesc" class="text-gray-300 mt-2"></p>
                <p id="modalCategory" class="text-sm text-primary mt-1"></p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function openModal(image, title, desc, category) {
    document.getElementById('modalImage').src = image;
    document.getElementById('modalTitle').innerText = title;
    document.getElementById('modalDesc').innerText = desc || '';
    document.getElementById('modalCategory').innerHTML = '<i class="fas fa-tag mr-1"></i>' + category;

    const modal = document.getElementById('galleryModal');
    modal.classList.remove('hidden');
    modal.__x.$data.show = true;
}

// Close modal with ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modal = document.getElementById('galleryModal');
        if (modal && !modal.classList.contains('hidden')) {
            modal.__x.$data.show = false;
        }
    }
});
</script>
@endpush
@endsection
