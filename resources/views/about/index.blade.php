@extends('layouts.app')

@section('title', 'Tentang ORETA - Organisasi Remaja Tanah Nyaring')

@section('meta_description', 'Pelajari lebih lanjut tentang sejarah, visi, misi, dan struktur organisasi ORETA.')

@section('content')
<!-- Page Header -->
<section class="relative bg-gradient-to-r from-primary to-accent py-20">
    <div class="absolute inset-0 bg-black/20"></div>
    <div class="container-custom relative z-10 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4" data-aos="fade-up">Tentang ORETA</h1>
        <p class="text-xl text-white/90 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
            Mengenal lebih dekat Organisasi Remaja Tanah Nyaring
        </p>
    </div>
</section>

<!-- Sejarah Section -->
<section class="py-20 bg-white dark:bg-[#0F0F0F] transition-colors duration-300">
    <div class="container-custom">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div data-aos="fade-right">
                <div class="relative">
                    <img src="{{ asset('img/oretateam.png') }}"
                         alt="Sejarah ORETA"
                         class="rounded-2xl shadow-xl"
                         onerror="this.src='https://placehold.co/600x400/FFD600/000000?text=Sejarah+ORETA'">

                    <!-- Year Badge -->
                    <div class="absolute -bottom-6 -right-6 w-32 h-32 bg-primary rounded-2xl flex flex-col items-center justify-center shadow-xl">
                        <span class="text-3xl font-bold text-black">2020</span>
                        <span class="text-sm text-black/70">Berdiri</span>
                    </div>
                </div>
            </div>

            <div data-aos="fade-left">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-6">Sejarah ORETA</h2>
                <div class="space-y-4 text-gray-600 dark:text-gray-400 leading-relaxed">
                    <p>{{ $sejarah }}</p>
                    <p>ORETA didirikan pada tahun 2020 oleh sekelompok pemuda-pemudi Jorong Tanah Nyaring yang memiliki kepedulian terhadap pengembangan potensi remaja dan pembangunan jorong. Berawal dari kegiatan keagamaan rutin yang diadakan di musholla setempat, organisasi ini berkembang menjadi wadah berbagai kegiatan positif bagi remaja.</p>
                    <p>Seiring berjalannya waktu, ORETA terus berkembang dan kini telah memiliki berbagai program kerja yang berfokus pada pembinaan keimanan, pengembangan bakat, kepedulian sosial, pelestarian budaya, dan partisipasi pembangunan.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Visi Misi Section -->
<section class="py-20 bg-gray-50 dark:bg-[#1C1C1C] transition-colors duration-300">
    <div class="container-custom">
        <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
            <h2 class="section-title">Visi & Misi</h2>
            <p class="section-subtitle">
                Landasan dan tujuan utama berdirinya ORETA
            </p>
        </div>

        <div class="grid lg:grid-cols-2 gap-8">
            <!-- Visi Card -->
            <div class="card p-8" data-aos="fade-right">
                <div class="w-16 h-16 bg-primary/10 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-bullseye text-primary text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Visi</h3>
                <p class="text-gray-600 dark:text-gray-400 text-lg leading-relaxed italic">
                    "Mewujudkan pemuda-pemudi Tanah Nyaring yang beriman, berakhlak mulia, kreatif, peduli sosial, dan aktif dalam pembangunan jorong"
                </p>
            </div>

            <!-- Misi Card -->
            <div class="card p-8" data-aos="fade-left">
                <div class="w-16 h-16 bg-primary/10 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-list-check text-primary text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Misi</h3>
                <ul class="space-y-3">
                    @foreach($tujuan as $index => $item)
                    <li class="flex items-start space-x-3">
                        <span class="w-6 h-6 bg-primary/10 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                            <span class="text-primary text-sm font-bold">{{ $index + 1 }}</span>
                        </span>
                        <span class="text-gray-600 dark:text-gray-400">{{ $item }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Tujuan Organisasi -->
<section class="py-20 bg-white dark:bg-[#0F0F0F] transition-colors duration-300">
    <div class="container-custom">
        <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
            <h2 class="section-title">Tujuan Organisasi</h2>
            <p class="section-subtitle">
                Apa yang ingin kami capai melalui ORETA
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <div class="card p-6 text-center" data-aos="fade-up" data-aos-delay="100">
                <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-comments text-primary text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Menampung Aspirasi</h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm">
                    Menampung dan menyalurkan aspirasi pemuda-pemudi Tanah Nyaring
                </p>
            </div>

            <div class="card p-6 text-center" data-aos="fade-up" data-aos-delay="200">
                <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-lightbulb text-primary text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Mengembangkan Potensi</h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm">
                    Mengembangkan potensi dan kreativitas remaja melalui berbagai kegiatan
                </p>
            </div>

            <div class="card p-6 text-center" data-aos="fade-up" data-aos-delay="300">
                <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-hand-holding-heart text-primary text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Menjaga Kebersamaan</h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm">
                    Menjaga nilai keagamaan dan kebersamaan antar anggota
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Struktur Organisasi -->
<section class="py-20 bg-gray-50 dark:bg-[#1C1C1C] transition-colors duration-300">
    <div class="container-custom">
        <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
            <h2 class="section-title">Struktur Organisasi</h2>
            <p class="section-subtitle">
                Susunan kepengurusan ORETA periode 2024-2025
            </p>
        </div>

        @if($struktur->count() > 0)
        <!-- Pelindung -->
        @php $pelindung = $struktur->where('jabatan', 'Pelindung (Wali Jorong)')->first(); @endphp
        @if($pelindung)
        <div class="mb-8" data-aos="fade-up">
            <div class="card p-6 max-w-md mx-auto text-center">
                <div class="w-24 h-24 mx-auto mb-4 rounded-full overflow-hidden bg-gray-200 dark:bg-gray-700">
                    @if($pelindung->foto)
                        <img src="{{ asset($pelindung->foto) }}" alt="{{ $pelindung->nama }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-primary/10 flex items-center justify-center">
                            <i class="fas fa-shield-alt text-3xl text-primary"></i>
                        </div>
                    @endif
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ $pelindung->nama }}</h3>
                <p class="text-primary font-semibold">{{ $pelindung->jabatan }}</p>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ $pelindung->deskripsi }}</p>
            </div>
        </div>
        @endif

        <!-- Dewan Penasehat -->
        <div class="mb-12" data-aos="fade-up">
            <h3 class="text-2xl font-bold text-center text-gray-900 dark:text-white mb-6">Dewan Penasehat</h3>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($struktur->where('jabatan', 'Penasehat') as $item)
                <div class="card p-4 text-center hover:shadow-lg transition-shadow">
                    <div class="w-20 h-20 mx-auto mb-3 rounded-full overflow-hidden bg-gray-200 dark:bg-gray-700">
                        @if($item->foto)
                            <img src="{{ asset($item->foto) }}" alt="{{ $item->nama }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-primary/10 flex items-center justify-center">
                                <i class="fas fa-user-tie text-2xl text-primary"></i>
                            </div>
                        @endif
                    </div>
                    <h4 class="font-bold text-gray-900 dark:text-white">{{ $item->nama }}</h4>
                    <p class="text-sm text-primary">{{ $item->jabatan }}</p>
                    <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">{{ $item->deskripsi }}</p>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Ketua, Wakil Ketua, Sekretaris, Bendahara -->
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            @php $inti = $struktur->whereIn('jabatan', ['Ketua', 'Wakil Ketua', 'Sekretaris', 'Bendahara']); @endphp
            @foreach($inti as $item)
            <div class="card p-6 text-center" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                <div class="w-24 h-24 mx-auto mb-3 rounded-full overflow-hidden bg-gray-200 dark:bg-gray-700">
                    @if($item->foto)
                        <img src="{{ asset($item->foto) }}" alt="{{ $item->nama }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-primary/10 flex items-center justify-center">
                            <i class="fas fa-user text-3xl text-primary"></i>
                        </div>
                    @endif
                </div>
                <h4 class="font-bold text-gray-900 dark:text-white text-lg">{{ $item->nama }}</h4>
                <p class="text-primary font-semibold">{{ $item->jabatan }}</p>
            </div>
            @endforeach
        </div>

        <!-- Koordinator dan Anggota per Bidang -->
        <div class="space-y-8 mb-12">
            <!-- Seksi Acara -->
            @php $acara = $struktur->where('jabatan', 'like', '%Acara%'); @endphp
            @if($acara->count() > 0)
            <div class="card p-6" data-aos="fade-up">
                <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                    <i class="fas fa-calendar-alt text-primary mr-2"></i>Seksi Acara
                </h4>
                @foreach($acara as $item)
                <div class="flex items-center {{ !$loop->last ? 'mb-3' : '' }}">
                    <span class="w-24 text-sm font-semibold text-gray-700 dark:text-gray-300">
                        {{ $loop->first ? 'Koordinator' : 'Anggota' }}:
                    </span>
                    <span class="text-gray-600 dark:text-gray-400">{{ $item->nama }}</span>
                </div>
                @endforeach
            </div>
            @endif

            <!-- Seksi Humas -->
            @php $humas = $struktur->where('jabatan', 'like', '%Humas%'); @endphp
            @if($humas->count() > 0)
            <div class="card p-6" data-aos="fade-up">
                <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                    <i class="fas fa-bullhorn text-primary mr-2"></i>Seksi Humas
                </h4>
                @foreach($humas as $item)
                <div class="flex items-center {{ !$loop->last ? 'mb-2' : '' }}">
                    <span class="w-24 text-sm font-semibold text-gray-700 dark:text-gray-300">
                        {{ str_contains($item->jabatan, 'Koordinator') ? 'Koordinator' : 'Anggota' }}:
                    </span>
                    <span class="text-gray-600 dark:text-gray-400">{{ $item->nama }}</span>
                </div>
                @endforeach
            </div>
            @endif

            <!-- Seksi Drum Band -->
            @php $drumBand = $struktur->where('jabatan', 'like', '%Drum Band%'); @endphp
            @if($drumBand->count() > 0)
            <div class="card p-6" data-aos="fade-up">
                <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                    <i class="fas fa-music text-primary mr-2"></i>Penanggung Jawab Drum Band
                </h4>
                @foreach($drumBand as $item)
                <div class="flex items-center {{ !$loop->last ? 'mb-2' : '' }}">
                    <span class="w-24 text-sm font-semibold text-gray-700 dark:text-gray-300">
                        {{ $loop->first ? 'Koordinator' : 'Anggota' }}:
                    </span>
                    <span class="text-gray-600 dark:text-gray-400">{{ $item->nama }}</span>
                </div>
                @endforeach
            </div>
            @endif

            <!-- Seksi Perlengkapan -->
            @php $perlengkapan = $struktur->where('jabatan', 'like', '%Perlengkapan%'); @endphp
            @if($perlengkapan->count() > 0)
            <div class="card p-6" data-aos="fade-up">
                <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                    <i class="fas fa-tools text-primary mr-2"></i>Seksi Perlengkapan
                </h4>
                @foreach($perlengkapan as $item)
                <div class="flex items-center {{ !$loop->last ? 'mb-2' : '' }}">
                    <span class="w-24 text-sm font-semibold text-gray-700 dark:text-gray-300">
                        {{ str_contains($item->jabatan, 'Koordinator') ? 'Koordinator' : 'Anggota' }}:
                    </span>
                    <span class="text-gray-600 dark:text-gray-400">{{ $item->nama }}</span>
                </div>
                @endforeach
            </div>
            @endif

            <!-- Seksi Dokumentasi -->
            @php $dokumentasi = $struktur->where('jabatan', 'like', '%Dokumentasi%'); @endphp
            @if($dokumentasi->count() > 0)
            <div class="card p-6" data-aos="fade-up">
                <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                    <i class="fas fa-camera text-primary mr-2"></i>Seksi Dokumentasi
                </h4>
                @foreach($dokumentasi as $item)
                <div class="flex items-center {{ !$loop->last ? 'mb-2' : '' }}">
                    <span class="w-24 text-sm font-semibold text-gray-700 dark:text-gray-300">
                        {{ $loop->first ? 'Koordinator' : 'Anggota' }}:
                    </span>
                    <span class="text-gray-600 dark:text-gray-400">{{ $item->nama }}</span>
                </div>
                @endforeach
            </div>
            @endif

            <!-- Tim Khusus (Konsumsi, Dekorasi, Keamanan) -->
            <div class="grid md:grid-cols-3 gap-6" data-aos="fade-up">
                <!-- Konsumsi -->
                @php $konsumsi = $struktur->where('jabatan', 'Seksi Konsumsi')->first(); @endphp
                @if($konsumsi)
                <div class="card p-4 text-center">
                    <i class="fas fa-utensils text-3xl text-primary mb-2"></i>
                    <h5 class="font-semibold text-gray-900 dark:text-white">Seksi Konsumsi</h5>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $konsumsi->nama }}</p>
                </div>
                @endif

                <!-- Dekorasi -->
                @php $dekorasi = $struktur->where('jabatan', 'Seksi Dekorasi')->first(); @endphp
                @if($dekorasi)
                <div class="card p-4 text-center">
                    <i class="fas fa-paint-roller text-3xl text-primary mb-2"></i>
                    <h5 class="font-semibold text-gray-900 dark:text-white">Seksi Dekorasi</h5>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $dekorasi->nama }}</p>
                </div>
                @endif

                <!-- Keamanan -->
                @php $keamanan = $struktur->where('jabatan', 'Seksi Keamanan')->first(); @endphp
                @if($keamanan)
                <div class="card p-4 text-center">
                    <i class="fas fa-shield-alt text-3xl text-primary mb-2"></i>
                    <h5 class="font-semibold text-gray-900 dark:text-white">Seksi Keamanan</h5>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $keamanan->nama }}</p>
                </div>
                @endif
            </div>

            <!-- Seksi Dana -->
            <div class="grid md:grid-cols-3 gap-6 mt-6" data-aos="fade-up">
                <!-- Dana Aur Kuning -->
                @php $danaAur = $struktur->where('jabatan', 'like', '%Dana Aur Kuning%'); @endphp
                @if($danaAur->count() > 0)
                <div class="card p-4">
                    <h5 class="font-semibold text-gray-900 dark:text-white mb-2 text-center">
                        <i class="fas fa-coins text-primary mr-1"></i>Dana Aur Kuning
                    </h5>
                    @foreach($danaAur as $item)
                    <p class="text-sm text-gray-600 dark:text-gray-400 {{ !$loop->last ? 'mb-1' : '' }}">
                        {{ $loop->first ? '• Koordinator: ' : '• ' }}{{ $item->nama }}
                    </p>
                    @endforeach
                </div>
                @endif

                <!-- Dana Sumbangan Kampung -->
                @php $danaKampung = $struktur->where('jabatan', 'like', '%Dana Sumbangan Kampung%'); @endphp
                @if($danaKampung->count() > 0)
                <div class="card p-4">
                    <h5 class="font-semibold text-gray-900 dark:text-white mb-2 text-center">
                        <i class="fas fa-hand-holding-heart text-primary mr-1"></i>Dana Sumbangan Kampung
                    </h5>
                    @foreach($danaKampung as $item)
                    <p class="text-sm text-gray-600 dark:text-gray-400 {{ !$loop->last ? 'mb-1' : '' }}">
                        {{ $loop->first ? '• Koordinator: ' : '• ' }}{{ $item->nama }}
                    </p>
                    @endforeach
                </div>
                @endif

                <!-- Dana Rantau -->
                @php $danaRantau = $struktur->where('jabatan', 'like', '%Dana Rantau%'); @endphp
                @if($danaRantau->count() > 0)
                <div class="card p-4">
                    <h5 class="font-semibold text-gray-900 dark:text-white mb-2 text-center">
                        <i class="fas fa-plane text-primary mr-1"></i>Dana Rantau
                    </h5>
                    @foreach($danaRantau as $item)
                    <p class="text-sm text-gray-600 dark:text-gray-400 {{ !$loop->last ? 'mb-1' : '' }}">
                        {{ $loop->first ? '• Koordinator: ' : '• ' }}{{ $item->nama }}
                    </p>
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        <!-- Total Anggota -->
        <div class="mt-8 text-center" data-aos="fade-up">
            <div class="card p-6 inline-block">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">
                    <i class="fas fa-users text-primary mr-2"></i>
                    Total Pengurus
                </h3>
                <p class="text-3xl font-bold text-primary">
                    {{ $struktur->count() }}+ Pemuda-pemudi Jorong Tanah Nyariang
                </p>
            </div>
        </div>
    @else
        <div class="text-center py-12">
            <p class="text-gray-600 dark:text-gray-400">Data struktur organisasi tidak tersedia.</p>
        </div>
    @endif
        </div>
</section>

<!-- Call to Action -->
<section class="py-16 bg-primary">
    <div class="container-custom text-center">
        <h3 class="text-2xl md:text-3xl font-bold text-black mb-4" data-aos="fade-up">
            Ingin Bergabung?
        </h3>
        <p class="text-black/80 mb-6 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
        </p>
            Jadilah bagian dari keluarga besar ORETA dan berkontribusi untuk kemajuan pemuda Tanah Nyaring.
        <div data-aos="fade-up" data-aos-delay="200">
            <a href="{{ route('member.register') }}"
               class="inline-block bg-black text-white px-8 py-3 rounded-lg font-semibold hover:bg-gray-900 transition transform hover:-translate-y-1">
                Daftar Sekarang
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</section>
@endsection
