@extends('layouts.admin')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Profile Card -->
    <div class="lg:col-span-1">
        <div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden">
            <!-- Cover Photo -->
            <div class="h-32 bg-gradient-to-r from-primary to-accent"></div>

            <!-- Profile Photo -->
            <div class="relative px-6 pb-6">
                <div class="flex justify-center">
                    <div class="relative -mt-16">
                        <div class="w-24 h-24 rounded-full border-4 border-white dark:border-gray-800 overflow-hidden bg-gray-200 dark:bg-gray-700">
                            @if(auth()->user()->photo)
                                <img src="{{ auth()->user()->photo_url }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-primary/10 text-primary text-3xl font-bold">
                                    {{ auth()->user()->initials }}
                                </div>
                            @endif
                        </div>

                        <!-- Edit Photo Button -->
                        <button onclick="openPhotoModal()"
                                class="absolute bottom-0 right-0 bg-primary text-black p-2 rounded-full hover:bg-primary/90 transition shadow-lg">
                            <i class="fas fa-camera text-sm"></i>
                        </button>
                    </div>
                </div>

                <!-- User Info -->
                <div class="text-center mt-4">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">{{ auth()->user()->name }}</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ auth()->user()->email }}</p>

                    @if(auth()->user()->phone)
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                            <i class="fas fa-phone mr-1"></i> {{ auth()->user()->phone }}
                        </p>
                    @endif
                    @if(auth()->user()->bio)
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">

                            <i class="fa-solid fa-eject"></i> {{ auth()->user()->bio }}
                        </p>
                    @endif

                    <div class="mt-3">
                        <span class="inline-block px-3 py-1 bg-primary/10 text-primary text-xs rounded-full">
                            {{ auth()->user()->roles->first()->name ?? 'User' }}
                        </span>
                    </div>

                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-3">
                        Member since {{ auth()->user()->created_at->format('d F Y') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm border border-gray-100 dark:border-gray-800 p-6 mt-6">
            <h3 class="font-semibold text-gray-900 dark:text-white mb-4">Quick Actions</h3>
            <div class="space-y-2">
                <a href="{{ route('admin.profile.edit') }}"
                   class="flex items-center p-3 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 rounded-lg transition">
                    <i class="fas fa-user-edit w-6 text-primary"></i>
                    <span class="ml-3 text-sm">Edit Profil</span>
                </a>
                <a href="{{ route('admin.profile.change-password') }}"
                   class="flex items-center p-3 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 rounded-lg transition">
                    <i class="fas fa-key w-6 text-primary"></i>
                    <span class="ml-3 text-sm">Ganti Password</span>
                </a>
                <a href="{{ route('admin.profile.settings') }}"
                   class="flex items-center p-3 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 rounded-lg transition">
                    <i class="fas fa-cog w-6 text-primary"></i>
                    <span class="ml-3 text-sm">Pengaturan</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="lg:col-span-2">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm p-4 border border-gray-100 dark:border-gray-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Artikel</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ auth()->user()->articles()->count() }}</p>
                    </div>
                    <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-newspaper text-blue-600 dark:text-blue-400"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm p-4 border border-gray-100 dark:border-gray-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Galeri</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ auth()->user()->galleries()->count() }}</p>
                    </div>
                    <div class="w-10 h-10 bg-green-100 dark:bg-green-900/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-images text-green-600 dark:text-green-400"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm p-4 border border-gray-100 dark:border-gray-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Keuangan</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ auth()->user()->finances()->count() }}</p>
                    </div>
                    <div class="w-10 h-10 bg-yellow-100 dark:bg-yellow-900/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-coins text-yellow-600 dark:text-yellow-400"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm border border-gray-100 dark:border-gray-800">
            <div class="p-6 border-b border-gray-100 dark:border-gray-800 flex justify-between items-center">
                <h3 class="font-semibold text-gray-900 dark:text-white">Aktivitas Terbaru</h3>
                <a href="{{ route('admin.profile.activities') }}" class="text-sm text-primary hover:underline">Lihat Semua</a>
            </div>

            <div class="p-6">
                @if(isset($activities) && $activities->count() > 0)
                    <div class="space-y-4">
                        @foreach($activities as $activity)
                        <div class="flex items-start space-x-3">
                            <div class="flex-shrink-0">
                                @if($activity->type == 'info')
                                    <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900/20 rounded-full flex items-center justify-center">
                                        <i class="fas fa-info-circle text-blue-600 dark:text-blue-400 text-sm"></i>
                                    </div>
                                @elseif($activity->type == 'warning')
                                    <div class="w-8 h-8 bg-yellow-100 dark:bg-yellow-900/20 rounded-full flex items-center justify-center">
                                        <i class="fas fa-exclamation-triangle text-yellow-600 dark:text-yellow-400 text-sm"></i>
                                    </div>
                                @else
                                    <div class="w-8 h-8 bg-red-100 dark:bg-red-900/20 rounded-full flex items-center justify-center">
                                        <i class="fas fa-times-circle text-red-600 dark:text-red-400 text-sm"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm text-gray-900 dark:text-white">{{ $activity->description }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $activity->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-history text-4xl text-gray-300 dark:text-gray-700 mb-3"></i>
                        <p class="text-gray-500 dark:text-gray-400">Belum ada aktivitas</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal Ganti Foto -->
<div id="photoModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-xl max-w-md w-full mx-4">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Ganti Foto Profil</h3>
        </div>

        <form action="{{ route('admin.profile.photo.update') }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Pilih Foto
                </label>
                <input type="file"
                       name="photo"
                       accept="image/jpeg,image/png,image/jpg"
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent"
                       required>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Format: JPG, PNG. Maksimal 2MB</p>
            </div>

            <div class="flex justify-end space-x-3">
                <button type="button"
                        onclick="closePhotoModal()"
                        class="px-4 py-2 border border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 bg-primary text-black rounded-lg font-semibold hover:bg-primary/90">
                    Upload
                </button>
            </div>
        </form>

        @if(auth()->user()->photo)
        <div class="p-6 pt-0 border-t border-gray-200 dark:border-gray-700 mt-4">
            <form action="{{ route('admin.profile.photo.remove') }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit"
                        onclick="return confirm('Apakah Anda yakin ingin menghapus foto profil?')"
                        class="text-red-600 hover:text-red-900 dark:text-red-400 text-sm">
                    <i class="fas fa-trash mr-1"></i>
                    Hapus foto profil
                </button>
            </form>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
function openPhotoModal() {
    document.getElementById('photoModal').classList.remove('hidden');
    document.getElementById('photoModal').classList.add('flex');
}

function closePhotoModal() {
    document.getElementById('photoModal').classList.add('hidden');
    document.getElementById('photoModal').classList.remove('flex');
}
</script>
@endpush
@endsection
