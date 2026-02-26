<footer class="bg-white dark:bg-[#1C1C1C] border-t border-gray-200 dark:border-gray-800 transition-colors duration-300">
    <!-- Main Footer -->
    <div class="container-custom py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- About -->
            <div class="space-y-4" data-aos="fade-up">
                <div class="flex items-center space-x-2">
                    @if(setting('site_logo'))
                        <img src="{{ asset('storage/' . setting('site_logo')) }}" alt="{{ setting('site_name') }}" class="h-8 w-auto rounded-full object-cover" >

                        <span class="text-2xl font-bold text-gray-900 dark:text-white">
                            {{ setting('site_name', 'ORETA') }}<span class="text-primary">.</span>
                        </span>
                    @endif
                </div>
                <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed">
                    {{ setting('site_description', 'Organisasi Remaja Tanah Nyaring - Mewujudkan pemuda yang beriman, kreatif, dan peduli sosial.') }}
                </p>

                <!-- Social Media -->
                <div class="flex space-x-3 pt-2">
                    @if(setting('facebook'))
                    <a href="{{ setting('facebook') }}" target="_blank"
                       class="w-10 h-10 bg-gray-100 dark:bg-gray-800 rounded-lg flex items-center justify-center text-gray-600 dark:text-gray-400 hover:bg-primary hover:text-black transition">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    @endif

                    @if(setting('instagram'))
                    <a href="{{ setting('instagram') }}" target="_blank"
                       class="w-10 h-10 bg-gray-100 dark:bg-gray-800 rounded-lg flex items-center justify-center text-gray-600 dark:text-gray-400 hover:bg-primary hover:text-black transition">
                        <i class="fab fa-instagram"></i>
                    </a>
                    @endif
                    @if(setting('tiktok'))
                    <a href="{{ setting('tiktok') }}" target="_blank"
                       class="w-10 h-10 bg-gray-100 dark:bg-gray-800 rounded-lg flex items-center justify-center text-gray-600 dark:text-gray-400 hover:bg-primary hover:text-black transition">
                        <i class="fab fa-tiktok"></i>
                    </a>
                    @endif
                    @if(setting('youtube'))
                    <a href="{{ setting('youtube') }}" target="_blank"
                       class="w-10 h-10 bg-gray-100 dark:bg-gray-800 rounded-lg flex items-center justify-center text-gray-600 dark:text-gray-400 hover:bg-primary hover:text-black transition">
                        <i class="fab fa-youtube"></i>
                    </a>
                    @endif


                </div>
            </div>

            <!-- Quick Links -->
            <div class="space-y-4" data-aos="fade-up" data-aos-delay="100">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Quick Links</h3>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('about') }}" class="text-gray-600 dark:text-gray-400 hover:text-primary dark:hover:text-primary transition flex items-center">
                            <i class="fas fa-chevron-right text-xs mr-2"></i>
                            Tentang Kami
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('program.index') }}" class="text-gray-600 dark:text-gray-400 hover:text-primary dark:hover:text-primary transition flex items-center">
                            <i class="fas fa-chevron-right text-xs mr-2"></i>
                            Program Kerja
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('articles.index') }}" class="text-gray-600 dark:text-gray-400 hover:text-primary dark:hover:text-primary transition flex items-center">
                            <i class="fas fa-chevron-right text-xs mr-2"></i>
                            Berita & Artikel
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('gallery.index') }}" class="text-gray-600 dark:text-gray-400 hover:text-primary dark:hover:text-primary transition flex items-center">
                            <i class="fas fa-chevron-right text-xs mr-2"></i>
                            Galeri Kegiatan
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('member.register') }}" class="text-gray-600 dark:text-gray-400 hover:text-primary dark:hover:text-primary transition flex items-center">
                            <i class="fas fa-chevron-right text-xs mr-2"></i>
                            Daftar Anggota
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="space-y-4" data-aos="fade-up" data-aos-delay="200">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Kontak</h3>
                <ul class="space-y-3">
                    @if(setting('address'))
                    <li class="flex items-start space-x-3">
                        <i class="fas fa-map-marker-alt text-primary mt-1"></i>
                        <span class="text-gray-600 dark:text-gray-400 text-sm">{{ setting('address') }}</span>
                    </li>
                    @endif

                    @if(setting('phone'))
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-phone text-primary"></i>
                        <span class="text-gray-600 dark:text-gray-400">{{ setting('phone') }}</span>
                    </li>
                    @endif

                    @if(setting('email'))
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-envelope text-primary"></i>
                        <a href="mailto:{{ setting('email') }}" class="text-gray-600 dark:text-gray-400 hover:text-primary transition">
                            {{ setting('email') }}
                        </a>
                    </li>
                    @endif

                    @if(setting('whatsapp'))
                    <li class="flex items-center space-x-3">
                        <i class="fab fa-whatsapp text-primary"></i>
                        <a href="https://wa.me/{{ setting('whatsapp') }}" target="_blank" class="text-gray-600 dark:text-gray-400 hover:text-primary transition">
                            {{ setting('whatsapp') }}
                        </a>
                    </li>
                    @endif
                </ul>
            </div>

            <!-- Newsletter/Additional -->
            <div class="space-y-4" data-aos="fade-up" data-aos-delay="300">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Jam Kerja</h3>
                <div class="space-y-2 text-gray-600 dark:text-gray-400 text-sm">
                    <p>Senin - Jumat: 09:00 - 17:00</p>
                    <p>Sabtu: 09:00 - 15:00</p>
                    <p>Minggu: Tutup</p>
                </div>

                <div class="pt-4">
                    <a href="{{ route('member.register') }}"
                       class="inline-block bg-primary text-black px-4 py-2 rounded-lg font-semibold hover:bg-primary/90 transition transform hover:-translate-y-1">
                        Gabung Sekarang
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Footer -->
    <div class="border-t border-gray-200 dark:border-gray-800 py-6">
        <div class="container-custom">
            <div class="flex flex-col md:flex-row justify-between items-center text-sm text-gray-600 dark:text-gray-400">
                <div>
                    &copy; {{ date('Y') }} {{ setting('site_name', 'ORETA') }}. All rights reserved.
                </div>
                <div class="flex space-x-4 mt-4 md:mt-0">
                    <a href="#" class="hover:text-primary transition">Kebijakan Privasi</a>
                    <a href="#" class="hover:text-primary transition">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </div>
</footer>
