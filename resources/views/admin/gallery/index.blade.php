@extends('layouts.admin')

@section('title', 'Galeri')
@section('page-title', 'Galeri')

@section('content')
<div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm border border-gray-100 dark:border-gray-800">
    <div class="p-6 border-b border-gray-100 dark:border-gray-800 flex justify-between items-center">
        <div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Daftar Galeri</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Kelola foto-foto kegiatan ORETA</p>
        </div>
        <a href="{{ route('admin.galeri.create') }}"
           class="bg-primary text-black px-4 py-2 rounded-lg font-semibold hover:bg-primary/90 transition inline-flex items-center">
            <i class="fas fa-plus mr-2"></i>
            Tambah Foto
        </a>
    </div>

    <div class="p-6">
        @if(session('success'))
        <div class="mb-4 bg-green-100 dark:bg-green-900/20 border border-green-400 dark:border-green-800 text-green-700 dark:text-green-300 px-4 py-3 rounded relative">
            {{ session('success') }}
        </div>
        @endif

        <!-- Grid View -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @forelse($galleries as $gallery)
            <div class="group relative bg-gray-100 dark:bg-gray-800 rounded-lg overflow-hidden">
                <img src="{{ asset($gallery->gambar) }}"
                     alt="{{ $gallery->judul }}"
                     class="w-full h-48 object-cover group-hover:scale-110 transition duration-300">

                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition flex flex-col justify-end p-4">
                    <h4 class="text-white font-semibold text-sm">{{ $gallery->judul }}</h4>
                    <p class="text-white/80 text-xs">{{ $gallery->kategori }}</p>

                    <div class="flex items-center space-x-2 mt-2">
                        <a href="{{ route('admin.galeri.edit', $gallery->id) }}"
                           class="bg-blue-500 text-white p-1 rounded hover:bg-blue-600 transition">
                            <i class="fas fa-edit text-xs"></i>
                        </a>
                        <form action="{{ route('admin.galeri.destroy', $gallery->id) }}"
                              method="POST"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white p-1 rounded hover:bg-red-600 transition">
                                <i class="fas fa-trash text-xs"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Status Badge -->
                @if(!$gallery->is_active)
                <span class="absolute top-2 left-2 bg-red-500 text-white text-xs px-2 py-1 rounded-full">
                    Nonaktif
                </span>
                @endif
            </div>
            @empty
            <div class="col-span-4 text-center py-12">
                <i class="fas fa-images text-5xl text-gray-300 dark:text-gray-700 mb-4"></i>
                <p class="text-gray-500 dark:text-gray-400">Belum ada foto dalam galeri</p>
                <a href="{{ route('admin.galeri.create') }}" class="text-primary hover:underline mt-2 inline-block">
                    Tambah foto sekarang
                </a>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $galleries->links() }}
        </div>
    </div>
</div>
@endsection
