@extends('layouts.app')

@section('title', 'Pendaftaran Anggota ORETA')

@section('meta_description', 'Daftar menjadi anggota ORETA dan bergabung dalam kegiatan positif untuk pemuda Tanah Nyaring.')

@section('content')
<!-- Page Header -->
<section class="relative bg-gradient-to-r from-primary to-accent py-20">
    <div class="absolute inset-0 bg-black/20"></div>
    <div class="container-custom relative z-10 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4" data-aos="fade-up">Pendaftaran Anggota</h1>
        <p class="text-xl text-white/90 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
            Bergabunglah bersama ORETA dan berkontribusi untuk kemajuan pemuda Tanah Nyaring
        </p>
    </div>
</section>

<!-- Registration Form -->
<section class="py-20 bg-white dark:bg-[#0F0F0F] transition-colors duration-300">
    <div class="container-custom">
        <div class="max-w-3xl mx-auto">
            <!-- Alert Messages -->
            @if(session('success'))
            <div class="mb-6 bg-green-100 dark:bg-green-900/20 border border-green-400 dark:border-green-800 text-green-700 dark:text-green-300 px-4 py-3 rounded relative" role="alert" data-aos="fade-up">
                <strong class="font-bold">Berhasil!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
            @endif

            @if($errors->any())
            <div class="mb-6 bg-red-100 dark:bg-red-900/20 border border-red-400 dark:border-red-800 text-red-700 dark:text-red-300 px-4 py-3 rounded relative" role="alert" data-aos="fade-up">
                <strong class="font-bold">Oops!</strong>
                <span class="block sm:inline">Ada beberapa masalah dengan input Anda.</span>
            </div>
            @endif

            <!-- Info Card -->
            <div class="card p-6 mb-8" data-aos="fade-up">
                <div class="flex items-start space-x-4">
                    <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-info-circle text-primary text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Informasi Pendaftaran</h3>
                        <ul class="text-sm text-gray-600 dark:text-gray-400 space-y-1">
                            <li><i class="fas fa-check text-primary mr-2"></i>Pendaftaran gratis dan terbuka untuk pemuda-pemudi Tanah Nyaring</li>
                            <li><i class="fas fa-check text-primary mr-2"></i>Data akan diverifikasi oleh admin dalam 1x24 jam</li>
                            <li><i class="fas fa-check text-primary mr-2"></i>Pastikan data yang diisi benar dan valid</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <form action="{{ route('member.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" data-aos="fade-up" data-aos-delay="100">
                @csrf

                <!-- Nama Lengkap -->
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="nama"
                           id="nama"
                           value="{{ old('nama') }}"
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent @error('nama') border-red-500 @enderror"
                           placeholder="Masukkan nama lengkap Anda">
                    @error('nama')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email"
                           name="email"
                           id="email"
                           value="{{ old('email') }}"
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent @error('email') border-red-500 @enderror"
                           placeholder="contoh@email.com">
                    @error('email')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- No HP -->
                <div>
                    <label for="no_hp" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Nomor WhatsApp/HP <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="no_hp"
                           id="no_hp"
                           value="{{ old('no_hp') }}"
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent @error('no_hp') border-red-500 @enderror"
                           placeholder="081234567890">
                    @error('no_hp')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Alamat -->
                <div>
                    <label for="alamat" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Alamat Lengkap <span class="text-red-500">*</span>
                    </label>
                    <textarea name="alamat"
                              id="alamat"
                              rows="3"
                              class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent @error('alamat') border-red-500 @enderror"
                              placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
                    @error('alamat')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Lahir -->
                <div>
                    <label for="tanggal_lahir" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Tanggal Lahir <span class="text-red-500">*</span>
                    </label>
                    <input type="date"
                           name="tanggal_lahir"
                           id="tanggal_lahir"
                           value="{{ old('tanggal_lahir') }}"
                           max="{{ now()->subYears(13)->format('Y-m-d') }}"
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent @error('tanggal_lahir') border-red-500 @enderror">
                    @error('tanggal_lahir')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @else
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Minimal usia 13 tahun</p>
                    @enderror
                </div>

                <!-- Minat Bakat -->
                <div>
                    <label for="minat_bakat" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Minat / Bakat
                    </label>
                    <input type="text"
                           name="minat_bakat"
                           id="minat_bakat"
                           value="{{ old('minat_bakat') }}"
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent"
                           placeholder="Contoh: Olahraga, Seni, Jurnalistik, dll">
                </div>

                <!-- Foto -->
                <div>
                    <label for="foto" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Foto
                    </label>
                    <input type="file"
                           name="foto"
                           id="foto"
                           accept="image/jpeg,image/png,image/jpg"
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent @error('foto') border-red-500 @enderror">
                    @error('foto')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @else
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Format: JPG, PNG. Maksimal 2MB</p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="pt-4">
                    <button type="submit"
                            class="w-full bg-primary text-black px-6 py-4 rounded-lg font-semibold text-lg hover:bg-primary/90 transition transform hover:-translate-y-1 hover:shadow-xl inline-flex items-center justify-center group">
                        Daftar Sekarang
                        <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                    </button>
                </div>

                <!-- Note -->
                <p class="text-center text-sm text-gray-500 dark:text-gray-400">
                    Dengan mendaftar, Anda menyetujui <a href="#" class="text-primary hover:underline">Syarat & Ketentuan</a> yang berlaku.
                </p>
            </form>
        </div>
    </div>
</section>

<!-- Cek Status -->
<section class="py-12 bg-gray-50 dark:bg-[#1C1C1C] transition-colors duration-300">
    <div class="container-custom">
        <div class="max-w-3xl mx-auto text-center">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4" data-aos="fade-up">
                Sudah Mendaftar?
            </h2>
            <p class="text-gray-600 dark:text-gray-400 mb-6" data-aos="fade-up" data-aos-delay="100">
                Cek status pendaftaran Anda dengan memasukkan email yang digunakan saat mendaftar.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 max-w-md mx-auto" data-aos="fade-up" data-aos-delay="200">
                <input type="email"
                       id="cek_email"
                       placeholder="Masukkan email Anda"
                       class="flex-1 px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent">
                <button onclick="cekStatus()"
                        class="bg-primary text-black px-6 py-3 rounded-lg font-semibold hover:bg-primary/90 transition">
                    Cek Status
                </button>
            </div>

            <!-- Hasil Cek -->
            <div id="hasilCek" class="mt-6 hidden"></div>
        </div>
    </div>
</section>

@push('scripts')
<script>
function cekStatus() {
    const email = document.getElementById('cek_email').value;
    const hasilDiv = document.getElementById('hasilCek');

    if (!email) {
        alert('Masukkan email terlebih dahulu');
        return;
    }

    fetch(`/cek-status/${email}`)
        .then(response => response.json())
        .then(data => {
            hasilDiv.classList.remove('hidden');

            if (data.status === 'not_found') {
                hasilDiv.innerHTML = `
                    <div class="bg-yellow-100 dark:bg-yellow-900/20 border border-yellow-400 dark:border-yellow-800 text-yellow-700 dark:text-yellow-300 px-4 py-3 rounded">
                        Email tidak ditemukan. Pastikan Anda sudah mendaftar.
                    </div>
                `;
            } else {
                let statusColor = {
                    'pending': 'bg-yellow-100 text-yellow-800',
                    'disetujui': 'bg-green-100 text-green-800',
                    'ditolak': 'bg-red-100 text-red-800'
                };

                hasilDiv.innerHTML = `
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg">
                        <h3 class="font-bold text-gray-900 dark:text-white mb-3">Status Pendaftaran</h3>
                        <div class="space-y-2 text-left">
                            <p><span class="text-gray-600 dark:text-gray-400">Nama:</span> ${data.nama}</p>
                            <p><span class="text-gray-600 dark:text-gray-400">Email:</span> ${email}</p>
                            <p><span class="text-gray-600 dark:text-gray-400">Tanggal Daftar:</span> ${data.tanggal_daftar}</p>
                            <p><span class="text-gray-600 dark:text-gray-400">Status:</span>
                                <span class="inline-block px-3 py-1 rounded-full text-sm font-medium ${statusColor[data.status]}">
                                    ${data.status.charAt(0).toUpperCase() + data.status.slice(1)}
                                </span>
                            </p>
                        </div>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan. Silakan coba lagi.');
        });
}
</script>
@endpush
@endsection
