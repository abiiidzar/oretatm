@extends('layouts.admin')

@section('title', 'Edit Transaksi')
@section('page-title', 'Edit Transaksi Keuangan')

@section('content')
<div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm border border-gray-100 dark:border-gray-800">
    <div class="p-6 border-b border-gray-100 dark:border-gray-800">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Form Edit Transaksi</h3>
    </div>

    <form action="{{ route('admin.keuangan.update', $keuangan->id) }}" method="POST" enctype="multipart/form-data" class="p-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Tipe -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Tipe Transaksi <span class="text-red-500">*</span>
                </label>
                <div class="flex space-x-4">
                    <label class="flex items-center">
                        <input type="radio" name="tipe" value="pemasukan" {{ old('tipe', $keuangan->tipe) == 'pemasukan' ? 'checked' : '' }} class="text-primary focus:ring-primary">
                        <span class="ml-2 text-gray-700 dark:text-gray-300">Pemasukan</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="tipe" value="pengeluaran" {{ old('tipe', $keuangan->tipe) == 'pengeluaran' ? 'checked' : '' }} class="text-primary focus:ring-primary">
                        <span class="ml-2 text-gray-700 dark:text-gray-300">Pengeluaran</span>
                    </label>
                </div>
                @error('tipe')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Tanggal <span class="text-red-500">*</span>
                </label>
                <input type="date"
                       name="tanggal"
                       value="{{ old('tanggal', $keuangan->tanggal->format('Y-m-d')) }}"
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent @error('tanggal') border-red-500 @enderror">
                @error('tanggal')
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
                    <option value="">Pilih Kategori</option>
                    <optgroup label="Pemasukan">
                        @foreach($kategoris['pemasukan'] as $kategori)
                            <option value="{{ $kategori }}" {{ old('kategori', $keuangan->kategori) == $kategori ? 'selected' : '' }}>{{ $kategori }}</option>
                        @endforeach
                    </optgroup>
                    <optgroup label="Pengeluaran">
                        @foreach($kategoris['pengeluaran'] as $kategori)
                            <option value="{{ $kategori }}" {{ old('kategori', $keuangan->kategori) == $kategori ? 'selected' : '' }}>{{ $kategori }}</option>
                        @endforeach
                    </optgroup>
                </select>
                @error('kategori')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Jumlah -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Jumlah <span class="text-red-500">*</span>
                </label>
                <input type="number"
                       name="jumlah"
                       value="{{ old('jumlah', $keuangan->jumlah) }}"
                       min="0"
                       step="1000"
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent @error('jumlah') border-red-500 @enderror"
                       placeholder="Masukkan jumlah">
                @error('jumlah')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Deskripsi <span class="text-red-500">*</span>
                </label>
                <textarea name="deskripsi"
                          rows="4"
                          class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent @error('deskripsi') border-red-500 @enderror"
                          placeholder="Masukkan deskripsi transaksi">{{ old('deskripsi', $keuangan->deskripsi) }}</textarea>
                @error('deskripsi')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Bukti -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Bukti Transaksi
                </label>

                @if($keuangan->bukti)
                <div class="mb-3">
                    <img src="{{ asset($keuangan->bukti) }}" alt="Bukti Transaksi" class="w-32 h-32 object-cover rounded-lg">
                </div>
                @endif

                <input type="file"
                       name="bukti"
                       accept="image/jpeg,image/png,image/jpg"
                       class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent @error('bukti') border-red-500 @enderror">
                @error('bukti')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @else
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Format: JPG, PNG. Maksimal 2MB. Kosongkan jika tidak ingin mengubah bukti.</p>
                @enderror
            </div>
        </div>

        <div class="flex justify-end space-x-3 mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('admin.keuangan.index') }}"
               class="px-6 py-2 border border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                Batal
            </a>
            <button type="submit"
                    class="px-6 py-2 bg-primary text-black rounded-lg font-semibold hover:bg-primary/90 transition">
                Update Transaksi
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.querySelectorAll('input[name="tipe"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const select = document.querySelector('select[name="kategori"]');
        const options = select.querySelectorAll('option');

        options.forEach(opt => {
            if (this.value === 'pemasukan' && opt.parentElement.label === 'Pemasukan') {
                opt.style.display = '';
            } else if (this.value === 'pengeluaran' && opt.parentElement.label === 'Pengeluaran') {
                opt.style.display = '';
            } else if (opt.value) {
                opt.style.display = 'none';
            }
        });
    });
});

// Trigger on page load
document.addEventListener('DOMContentLoaded', function() {
    const selectedTipe = document.querySelector('input[name="tipe"]:checked');
    if (selectedTipe) {
        selectedTipe.dispatchEvent(new Event('change'));
    }
});
</script>
@endpush
@endsection
