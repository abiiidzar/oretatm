@extends('layouts.admin')

@section('title', 'Tambah Foto')
@section('page-title', 'Tambah Foto Galeri')

@section('content')
<div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm border border-gray-100 dark:border-gray-800">
    <div class="p-6 border-b border-gray-100 dark:border-gray-800">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Form Tambah Foto</h3>
    </div>

    <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Judul -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Judul Foto <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       name="judul"
                       value="{{ old('judul') }}"
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent @error('judul') border-red-500 @enderror"
                       placeholder="Masukkan judul foto">
                @error('judul')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Kategori -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Kategori <span class="text-red-500">*</span>
                </label>
                <select name="kategori"
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent">
                    <option value="Kegiatan" {{ old('kategori') == 'Kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                    <option value="Acara" {{ old('kategori') == 'Acara' ? 'selected' : '' }}>Acara</option>
                    <option value="Dokumentasi" {{ old('kategori') == 'Dokumentasi' ? 'selected' : '' }}>Dokumentasi</option>
                    <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
                @error('kategori')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Gambar -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    File Foto <span class="text-red-500">*</span>
                </label>
                <input type="file"
                       name="gambar[]"
                       accept="image/jpeg,image/png,image/jpg"
                       multiple
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent @error('gambar') border-red-500 @enderror"
                       required>
                @error('gambar')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @else
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Format: JPG, PNG. Maksimal 2MB</p>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Deskripsi
                </label>
                <textarea name="deskripsi"
                          rows="4"
                          class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent"
                          placeholder="Masukkan deskripsi foto (opsional)">{{ old('deskripsi') }}</textarea>
            </div>

            <!-- Status Aktif -->
            <div>
                <label class="flex items-center space-x-2">
                    <input type="checkbox"
                           name="is_active"
                           value="1"
                           {{ old('is_active', true) ? 'checked' : '' }}
                           class="rounded border-gray-300 text-primary focus:ring-primary">
                    <span class="text-sm text-gray-700 dark:text-gray-300">Tampilkan di galeri</span>
                </label>
            </div>
        </div>

        <div class="flex justify-end space-x-3 mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('admin.galeri.index') }}"
               class="px-6 py-2 border border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                Batal
            </a>
            <button type="submit"
                    class="px-6 py-2 bg-primary text-black rounded-lg font-semibold hover:bg-primary/90 transition">
                Upload Foto
            </button>
        </div>
    </form>
</div>
@endsection
