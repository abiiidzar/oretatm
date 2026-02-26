@extends('layouts.admin')

@section('title', 'Event')
@section('page-title', 'Event & Kegiatan')

@section('content')
<div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm border border-gray-100 dark:border-gray-800">
    <div class="p-6 border-b border-gray-100 dark:border-gray-800 flex justify-between items-center">
        <div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Daftar Event</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Kelola event dan kegiatan ORETA</p>
        </div>
        <a href="{{ route('admin.event.create') }}"
           class="bg-primary text-black px-4 py-2 rounded-lg font-semibold hover:bg-primary/90 transition inline-flex items-center">
            <i class="fas fa-plus mr-2"></i>
            Tambah Event
        </a>
    </div>

    <div class="p-6">
        @if(session('success'))
        <div class="mb-4 bg-green-100 dark:bg-green-900/20 border border-green-400 dark:border-green-800 text-green-700 dark:text-green-300 px-4 py-3 rounded relative">
            {{ session('success') }}
        </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($events as $event)
            <div class="bg-gray-50 dark:bg-gray-800 rounded-xl overflow-hidden">
                <div class="relative h-40">
                    @if($event->gambar)
                        <img src="{{ asset($event->gambar) }}" alt="{{ $event->nama }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-primary to-accent flex items-center justify-center">
                            <i class="fas fa-calendar-alt text-3xl text-white"></i>
                        </div>
                    @endif

                    @php
                        $statusColors = [
                            'berlangsung' => 'bg-green-500',
                            'akan_datang' => 'bg-blue-500',
                            'selesai' => 'bg-gray-500'
                        ];
                    @endphp
                    <span class="absolute top-2 right-2 {{ $statusColors[$event->status] }} text-white text-xs px-2 py-1 rounded-full">
                        {{ ucfirst($event->status) }}
                    </span>
                </div>

                <div class="p-4">
                    <h4 class="font-semibold text-gray-900 dark:text-white mb-2">{{ $event->nama }}</h4>

                    <div class="space-y-1 text-sm text-gray-600 dark:text-gray-400 mb-3">
                        <p><i class="far fa-calendar-alt mr-2"></i> {{ $event->tanggal_mulai->format('d M Y H:i') }}</p>
                        <p><i class="fas fa-map-marker-alt mr-2"></i> {{ $event->lokasi }}</p>
                    </div>

                    <div class="flex items-center justify-between mt-3">
                        <span class="text-xs px-2 py-1 rounded-full {{ $event->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $event->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>

                        <div class="flex items-center space-x-2">
                            <a href="{{ route('admin.event.edit', $event->id) }}"
                               class="text-blue-600 hover:text-blue-900 dark:text-blue-400">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.event.destroy', $event->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus event ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 dark:text-red-400">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-12">
                <i class="fas fa-calendar-times text-5xl text-gray-300 dark:text-gray-700 mb-4"></i>
                <p class="text-gray-500 dark:text-gray-400">Belum ada event</p>
                <a href="{{ route('admin.event.create') }}" class="text-primary hover:underline mt-2 inline-block">
                    Tambah event sekarang
                </a>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $events->links() }}
        </div>
    </div>
</div>
@endsection
