@extends('layouts.app')

@section('title', 'ORETA - Organisasi Remaja Tanah Nyaring')
@section('meta_description', 'Website resmi Organisasi Remaja Tanah Nyaring (ORETA) - Mewujudkan pemuda yang beriman, kreatif, dan peduli sosial.')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-white to-gray-50 dark:from-[#0F0F0F] dark:to-[#1C1C1C] overflow-hidden transition-colors duration-300 min-h-screen flex items-center">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-5">
        <div class="absolute top-0 -left-4 w-72 h-72 bg-primary rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob"></div>
        <div class="absolute top-0 -right-4 w-72 h-72 bg-accent rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-8 left-20 w-72 h-72 bg-primary rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-4000"></div>
    </div>

    <div class="container-custom relative z-10 py-20 md:py-28">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <!-- Left Content -->
            <div data-aos="fade-up" data-aos-duration="1000">
                <div class="inline-block px-4 py-2 bg-primary/10 rounded-full text-primary font-semibold text-sm mb-6">
                    #PemudaBerkarya
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 dark:text-white leading-tight">
                    <span class="relative">
                        ORETA
                        <span class="absolute -top-2 -right-4 w-8 h-8 bg-primary rounded-full opacity-20"></span>
                    </span>
                    <br>Organisasi Remaja
                    <span class="text-primary">Tanah Nyaring</span>
                </h1>
                <p class="mt-6 text-lg text-gray-600 dark:text-gray-400 leading-relaxed max-w-xl">
                    Mewujudkan pemuda yang beriman, kreatif, dan peduli sosial melalui berbagai program pengembangan diri dan kegiatan kemasyarakatan.
                </p>

                <!-- CTA Buttons -->
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('program.index') }}"
                       class="btn-primary group">
                        Lihat Program
                        <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    <a href="{{ route('about') }}"
                       class="btn-secondary group">
                        Tentang Kami
                        <i class="fas fa-info-circle ml-2"></i>
                    </a>
                </div>

                <!-- Stats -->
                <div class="mt-12 grid grid-cols-3 gap-8">
                    <div>
                        <div class="text-3xl font-bold text-gray-900 dark:text-white counter" data-target="{{ $totalstrukturOrganisasi }}">{{ $totalstrukturOrganisasi }}</div>
                        <div class="text-sm text-gray-600 dark:text-gray-400">Anggota Aktif</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold text-gray-900 dark:text-white counter" data-target="{{ $totalKegiatan }}">0</div>
                        <div class="text-sm text-gray-600 dark:text-gray-400">Kegiatan</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold text-gray-900 dark:text-white counter" data-target="{{ $programAktif }}">0</div>
                        <div class="text-sm text-gray-600 dark:text-gray-400">Program Aktif</div>
                    </div>
                </div>
            </div>

            <!-- Right Content - Hero Image/Illustration -->
            <div class="relative" data-aos="fade-left" data-aos-delay="200">
                <div class="relative z-0">
                    <img src="{{ asset('img/oreta.png') }}"
                         alt="ORETA Illustration"
                         class="w-full max-w-lg mx-auto rounded-sm 10px" style="border-radius: 10px;"
                         onerror="this.src='https://placehold.co/600x400/FFD600/000000?text=ORETA'">
                </div>

                <!-- Floating Cards -->
                <div class="absolute top-20 -left-10 bg-white dark:bg-[#1C1C1C] p-4 rounded-xl shadow-xl hidden lg:block animate-float">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-primary/20 rounded-lg flex items-center justify-center">
                            <i class="fas fa-users text-primary"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">{{$totalstrukturOrganisasi}}+ Anggota</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Aktif berkegiatan</p>
                        </div>
                    </div>
                </div>

                <div class="absolute bottom-20 -right-10 bg-white dark:bg-[#1C1C1C] p-4 rounded-xl shadow-xl hidden lg:block animate-float animation-delay-2000">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-primary/20 rounded-lg flex items-center justify-center">
                            <i class="fas fa-calendar-check text-primary"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">12 Program</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Telah berjalan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tentang Singkat Section -->
<section class="py-20 bg-white dark:bg-[#0F0F0F] transition-colors duration-300">
    <div class="container-custom">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-primary font-semibold text-sm uppercase tracking-wider">Tentang Kami</span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mt-2">Mengenal Lebih Dekat ORETA</h2>
            <div class="w-24 h-1 bg-primary mx-auto mt-4"></div>
        </div>

        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <!-- Left Column -->
            <div data-aos="fade-right">
                <div class="relative">
                    <img src="{{ asset('img/oreta.png') }}"
                         alt="Tentang ORETA"
                         class="rounded-2xl shadow-xl"
                         onerror="this.src='https://placehold.co/600x400/1C1C1C/FFFFFF?text=ORETA+Activities'">
                    <div class="absolute -bottom-6 -right-6 bg-primary p-6 rounded-2xl shadow-xl hidden md:block">
                        <p class="text-4xl font-bold text-black">5+</p>
                        <p class="text-black/80">Tahun Berdiri</p>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div data-aos="fade-left">
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Siapa Kami?</h3>
                <p class="text-gray-600 dark:text-gray-400 leading-relaxed mb-6">
                    ORETA (Organisasi Remaja Tanah Nyaring) adalah wadah pengembangan pemuda-pemudi Jorong Tanah Nyaring yang berfokus pada pembinaan keimanan, pengembangan bakat, kepedulian sosial, pelestarian budaya, dan partisipasi pembangunan.
                </p>

                <!-- Visi -->
                <div class="bg-gray-50 dark:bg-[#1C1C1C] p-6 rounded-xl border-l-4 border-primary mb-6">
                    <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-2 flex items-center">
                        <i class="fas fa-bullseye text-primary mr-2"></i>
                        Visi
                    </h4>
                    <p class="text-gray-600 dark:text-gray-400 italic">
                        "Mewujudkan pemuda-pemudi Tanah Nyaring yang beriman, berakhlak mulia, kreatif, peduli sosial, dan aktif dalam pembangunan jorong"
                    </p>
                </div>

                <!-- Misi Preview -->
                <div class="grid grid-cols-2 gap-3">
                    <div class="flex items-start space-x-2">
                        <i class="fas fa-check-circle text-primary mt-1"></i>
                        <span class="text-sm text-gray-600 dark:text-gray-400">Pembinaan Keimanan</span>
                    </div>
                    <div class="flex items-start space-x-2">
                        <i class="fas fa-check-circle text-primary mt-1"></i>
                        <span class="text-sm text-gray-600 dark:text-gray-400">Pengembangan Bakat</span>
                    </div>
                    <div class="flex items-start space-x-2">
                        <i class="fas fa-check-circle text-primary mt-1"></i>
                        <span class="text-sm text-gray-600 dark:text-gray-400">Kepedulian Sosial</span>
                    </div>
                    <div class="flex items-start space-x-2">
                        <i class="fas fa-check-circle text-primary mt-1"></i>
                        <span class="text-sm text-gray-600 dark:text-gray-400">Pelestarian Budaya</span>
                    </div>
                </div>

                <a href="{{ route('about') }}" class="inline-flex items-center text-primary font-semibold mt-6 hover:underline group">
                    Baca Selengkapnya
                    <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Program Unggulan -->
<section class="py-20 bg-gray-50 dark:bg-[#1C1C1C] transition-colors duration-300">
    <div class="container-custom">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-primary font-semibold text-sm uppercase tracking-wider">Program</span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mt-2">Program Unggulan Kami</h2>
            <p class="mt-4 text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                Berbagai kegiatan rutin yang kami selenggarakan untuk pengembangan pemuda
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($programs as $program)
            <div class="group relative bg-white dark:bg-[#0F0F0F] rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-2"
                 data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">

                <!-- Image -->
                <div class="relative h-48 overflow-hidden">
                    @if($program->gambar)
                        <img src="{{ asset($program->gambar) }}"
                             alt="{{ $program->nama }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-primary to-accent flex items-center justify-center">
                            <i class="fas {{ $program->icon ?? 'fa-calendar-alt' }} text-5xl text-white"></i>
                        </div>
                    @endif

                    <!-- Status Badge -->
                    <div class="absolute top-4 right-4">
                        <span class="px-3 py-1 text-xs font-semibold rounded-full
                            @if($program->status == 'berlangsung') bg-green-500 text-white
                            @elseif($program->status == 'akan_datang') bg-primary text-black
                            @else bg-gray-500 text-white
                            @endif">
                            {{ ucfirst($program->status) }}
                        </span>
                    </div>
                </div>

                <!-- Content -->
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2 line-clamp-2">
                        {{ $program->nama }}
                    </h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-3 mb-4">
                        {{ $program->deskripsi }}
                    </p>

                    <a href="{{ route('program.show', $program->slug) }}"
                       class="inline-flex items-center text-primary font-semibold text-sm group-hover:underline">
                        Selengkapnya
                        <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-4 text-center py-12">
                <i class="fas fa-folder-open text-5xl text-gray-400 mb-4"></i>
                <p class="text-gray-600 dark:text-gray-400">Belum ada program</p>
            </div>
            @endforelse
        </div>

        <div class="text-center mt-12" data-aos="fade-up">
            <a href="{{ route('program.index') }}"
               class="inline-flex items-center bg-primary text-black px-6 py-3 rounded-lg font-semibold hover:bg-primary/90 transition">
                Lihat Semua Program
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Statistik dengan Counter -->
<section class="py-20 bg-primary relative overflow-hidden">
    <!-- Pattern -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-64 h-64 bg-white rounded-full -translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 right-0 w-64 h-64 bg-white rounded-full translate-x-1/2 translate-y-1/2"></div>
    </div>

    <div class="container-custom relative z-10">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                <div class="text-4xl md:text-5xl font-bold text-black mb-2 counter" data-target="{{ $totalstrukturOrganisasi }}">{{ $totalstrukturOrganisasi }}</div>
                <div class="text-black/70 font-semibold">Anggota Aktif</div>
                <p class="text-black/60 text-sm mt-2">Pemuda-pemudi berdedikasi</p>
            </div>

            <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                <div class="text-4xl md:text-5xl font-bold text-black mb-2 counter" data-target="{{ $totalKegiatan }}">0</div>
                <div class="text-black/70 font-semibold">Kegiatan</div>
                <p class="text-black/60 text-sm mt-2">Telah terselenggara</p>
            </div>

            <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                <div class="text-4xl md:text-5xl font-bold text-black mb-2 counter" data-target="{{ $programAktif }}">0</div>
                <div class="text-black/70 font-semibold">Program Aktif</div>
                <p class="text-black/60 text-sm mt-2">Sedang berjalan</p>
            </div>

            <div class="text-center" data-aos="fade-up" data-aos-delay="400">
                <div class="text-4xl md:text-5xl font-bold text-black mb-2 counter" data-target="{{ $tahunBerdiri }}">0</div>
                <div class="text-black/70 font-semibold">Tahun Berdiri</div>
                <p class="text-black/60 text-sm mt-2">Pengalaman organisasi</p>
            </div>
        </div>
    </div>
</section>

<!-- Berita Terbaru -->
<section class="py-20 bg-white dark:bg-[#0F0F0F] transition-colors duration-300">
    <div class="container-custom">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-primary font-semibold text-sm uppercase tracking-wider">Berita</span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mt-2">Berita & Artikel Terbaru</h2>
            <p class="mt-4 text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                Update informasi seputar kegiatan dan perkembangan ORETA
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            @forelse($artikels as $artikel)
            <article class="bg-gray-50 dark:bg-[#1C1C1C] rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-2"
                     data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">

                <!-- Image -->
                <div class="relative h-48 overflow-hidden">
                    @if($artikel->gambar)
                        <img src="{{ asset($artikel->gambar) }}"
                             alt="{{ $artikel->judul }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-primary to-accent flex items-center justify-center">
                            <i class="fas fa-newspaper text-4xl text-white"></i>
                        </div>
                    @endif

                    <!-- Category -->
                    <div class="absolute top-4 left-4">
                        <span class="px-3 py-1 bg-primary text-black text-xs font-semibold rounded-full">
                            {{ $artikel->kategori }}
                        </span>
                    </div>
                </div>

                <!-- Content -->
                <div class="p-6">
                    <div class="flex items-center text-sm text-gray-500 dark:text-gray-400 mb-3">
                        <i class="far fa-calendar mr-2"></i>
                        {{ $artikel->published_at ? $artikel->published_at->format('d M Y') : $artikel->created_at->format('d M Y') }}
                        <i class="far fa-eye ml-4 mr-2"></i>
                        {{ $artikel->views }}x dilihat
                    </div>

                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2 line-clamp-2">
                        <a href="{{ route('articles.show', $artikel->slug) }}" class="hover:text-primary transition">
                            {{ $artikel->judul }}
                        </a>
                    </h3>

                    <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-3 mb-4">
                        {{ Str::limit(strip_tags($artikel->konten), 100) }}
                    </p>

                    <a href="{{ route('articles.show', $artikel->slug) }}"
                       class="inline-flex items-center text-primary font-semibold text-sm hover:underline">
                        Baca Selengkapnya
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </article>
            @empty
            <div class="col-span-3 text-center py-12">
                <i class="fas fa-newspaper text-5xl text-gray-400 mb-4"></i>
                <p class="text-gray-600 dark:text-gray-400">Belum ada artikel</p>
            </div>
            @endforelse
        </div>

        <div class="text-center mt-12" data-aos="fade-up">
            <a href="{{ route('articles.index') }}"
               class="inline-flex items-center bg-primary text-black px-6 py-3 rounded-lg font-semibold hover:bg-primary/90 transition">
                Lihat Semua Berita
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Event Mendatang -->
@if($events->count() > 0)
<section class="py-20 bg-gray-50 dark:bg-[#1C1C1C] transition-colors duration-300">
    <div class="container-custom">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-primary font-semibold text-sm uppercase tracking-wider">Event</span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mt-2">Event Mendatang</h2>
            <p class="mt-4 text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                Jangan lewatkan kegiatan seru yang akan datang
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            @foreach($events as $event)
            <div class="bg-white dark:bg-[#0F0F0F] rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-2"
                 data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">

                <!-- Date Badge -->
                <div class="relative h-40 bg-gradient-to-r from-primary to-accent p-6">
                    <div class="absolute top-4 right-4 bg-white/20 backdrop-blur-sm rounded-lg p-2 text-center">
                        <span class="block text-2xl font-bold text-white">{{ $event->tanggal_mulai->format('d') }}</span>
                        <span class="block text-sm text-white">{{ $event->tanggal_mulai->format('M') }}</span>
                    </div>
                    <h3 class="text-xl font-bold text-white mt-8">{{ $event->nama }}</h3>
                </div>

                <div class="p-6">
                    <div class="space-y-3 mb-4">
                        <div class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                            <i class="far fa-clock text-primary w-5"></i>
                            <span>{{ $event->tanggal_mulai->format('H:i') }} - {{ $event->tanggal_selesai->format('H:i') }} WIB</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                            <i class="fas fa-map-marker-alt text-primary w-5"></i>
                            <span>{{ $event->lokasi }}</span>
                        </div>
                    </div>

                    <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-2 mb-4">
                        {{ $event->deskripsi }}
                    </p>

                    <!-- Countdown -->
                    @if($event->status == 'akan_datang')
                    <div class="bg-primary/10 rounded-lg p-3 mb-4">
                        <div class="text-xs text-primary font-semibold mb-1">Countdown:</div>
                        <div class="grid grid-cols-4 gap-2 text-center">
                            <div class="bg-primary text-black rounded p-1">
                                <span class="block text-sm font-bold event-countdown" data-event="{{ $event->id }}" data-date="{{ $event->tanggal_mulai }}">0</span>
                                <span class="text-[10px]">Hari</span>
                            </div>
                            <div class="bg-primary text-black rounded p-1">
                                <span class="block text-sm font-bold event-countdown-jam" data-event="{{ $event->id }}">0</span>
                                <span class="text-[10px]">Jam</span>
                            </div>
                            <div class="bg-primary text-black rounded p-1">
                                <span class="block text-sm font-bold event-countdown-menit" data-event="{{ $event->id }}">0</span>
                                <span class="text-[10px]">Menit</span>
                            </div>
                            <div class="bg-primary text-black rounded p-1">
                                <span class="block text-sm font-bold event-countdown-detik" data-event="{{ $event->id }}">0</span>
                                <span class="text-[10px]">Detik</span>
                            </div>
                        </div>
                    </div>
                    @endif

                    <a href="{{ route('events.show', $event->slug) }}"
                       class="inline-flex items-center text-primary font-semibold text-sm hover:underline">
                        Detail Event
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Galeri Preview -->
<section class="py-20 bg-white dark:bg-[#0F0F0F] transition-colors duration-300">
    <div class="container-custom">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-primary font-semibold text-sm uppercase tracking-wider">Galeri</span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mt-2">Dokumentasi Kegiatan</h2>
            <p class="mt-4 text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                Momen-momen berharga dalam setiap kegiatan ORETA
            </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @forelse($galeri as $foto)
            <a href="{{ asset($foto->gambar) }}"
               class="group relative block aspect-square rounded-xl overflow-hidden cursor-pointer"
               data-fancybox="gallery"
               data-caption="{{ $foto->judul }}"
               data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">
                <img src="{{ asset($foto->gambar) }}"
                     alt="{{ $foto->judul }}"
                     class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition">
                    <div class="absolute bottom-2 left-2 right-2">
                        <p class="text-white text-xs font-semibold truncate">{{ $foto->judul }}</p>
                    </div>
                </div>
            </a>
            @empty
            <div class="col-span-6 text-center py-12">
                <i class="fas fa-images text-5xl text-gray-400 mb-4"></i>
                <p class="text-gray-600 dark:text-gray-400">Belum ada foto</p>
            </div>
            @endforelse
        </div>

        <div class="text-center mt-12" data-aos="fade-up">
            <a href="{{ route('gallery.index') }}"
               class="inline-flex items-center bg-primary text-black px-6 py-3 rounded-lg font-semibold hover:bg-primary/90 transition">
                Lihat Semua Galeri
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- CTA Daftar Anggota -->
<section class="py-20 bg-gradient-to-r from-primary to-accent relative overflow-hidden">
    <!-- Pattern -->
    <div class="absolute inset-0">
        <div class="absolute top-0 left-0 w-96 h-96 bg-white rounded-full opacity-10 -translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full opacity-10 translate-x-1/2 translate-y-1/2"></div>
    </div>

    <div class="container-custom relative z-10">
        <div class="max-w-3xl mx-auto text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-black mb-4" data-aos="fade-up">
                Bergabung Bersama ORETA
            </h2>
            <p class="text-xl text-black/80 mb-8" data-aos="fade-up" data-aos-delay="100">
                Jadilah bagian dari perubahan untuk Tanah Nyaring yang lebih baik. Mari berkontribusi dan kembangkan potensimu bersama kami!
            </p>

            <div class="flex flex-wrap justify-center gap-4" data-aos="fade-up" data-aos-delay="200">
                <a href="{{ route('member.register') }}"
                   class="bg-black text-white px-8 py-4 rounded-lg font-semibold text-lg hover:bg-gray-900 transition transform hover:-translate-y-1 hover:shadow-xl inline-flex items-center">
                    <i class="fas fa-user-plus mr-2"></i>
                    Daftar Sekarang
                </a>
                <a href="{{ route('about') }}"
                   class="bg-white/20 backdrop-blur-sm text-black px-8 py-4 rounded-lg font-semibold text-lg hover:bg-white/30 transition transform hover:-translate-y-1 inline-flex items-center">
                    <i class="fas fa-info-circle mr-2"></i>
                    Pelajari Dulu
                </a>
            </div>

            <!-- Benefits -->
            <div class="grid grid-cols-3 gap-4 mt-12">
                <div class="text-center">
                    <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-2">
                        <i class="fas fa-certificate text-black"></i>
                    </div>
                    <p class="text-sm font-semibold text-black">Sertifikat Kegiatan</p>
                </div>
                <div class="text-center">
                    <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-2">
                        <i class="fas fa-users text-black"></i>
                    </div>
                    <p class="text-sm font-semibold text-black">Relasi Luas</p>
                </div>
                <div class="text-center">
                    <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-2">
                        <i class="fas fa-chart-line text-black"></i>
                    </div>
                    <p class="text-sm font-semibold text-black">Pengembangan Diri</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css"/>
<style>
    @keyframes blob {
        0% { transform: translate(0px, 0px) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
        100% { transform: translate(0px, 0px) scale(1); }
    }
    .animate-blob {
        animation: blob 7s infinite;
    }
    .animation-delay-2000 {
        animation-delay: 2s;
    }
    .animation-delay-4000 {
        animation-delay: 4s;
    }
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
        100% { transform: translateY(0px); }
    }
    .animate-float {
        animation: float 3s ease-in-out infinite;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
<script>
    // Initialize Fancybox
    Fancybox.bind('[data-fancybox="gallery"]', {
        Thumbs: false,
        Toolbar: {
            display: {
                left: [],
                middle: [],
                right: ['close'],
            },
        },
    });

    // Counter Animation
    document.addEventListener('DOMContentLoaded', function() {
        const counters = document.querySelectorAll('.counter');
        const speed = 200;

        const animateCounter = (counter) => {
            const target = parseInt(counter.getAttribute('data-target'));
            const count = parseInt(counter.innerText);
            const increment = target / speed;

            if (count < target) {
                counter.innerText = Math.ceil(count + increment);
                setTimeout(() => animateCounter(counter), 10);
            } else {
                counter.innerText = target;
            }
        };

        // Intersection Observer
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counters = entry.target.querySelectorAll('.counter');
                    counters.forEach(counter => {
                        counter.innerText = '0';
                        animateCounter(counter);
                    });
                    observer.unobserve(entry.target);
                }
            });
        });

        const statSection = document.querySelector('.bg-primary');
        if (statSection) {
            observer.observe(statSection);
        }
    });

    // Event Countdown
    function updateCountdowns() {
        document.querySelectorAll('.event-countdown').forEach(el => {
            const eventDate = new Date(el.dataset.date).getTime();
            const now = new Date().getTime();
            const distance = eventDate - now;

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            el.innerText = days;
            el.closest('.grid').querySelector('.event-countdown-jam').innerText = hours;
            el.closest('.grid').querySelector('.event-countdown-menit').innerText = minutes;
            el.closest('.grid').querySelector('.event-countdown-detik').innerText = seconds;
        });
    }

    setInterval(updateCountdowns, 1000);
</script>
@endpush
