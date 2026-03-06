<nav class="bg-white/95 dark:bg-[#1C1C1C]/95 backdrop-blur-sm sticky top-0 z-50 border-b border-gray-200 dark:border-gray-800 transition-colors duration-300"
     x-data="{ mobileMenu: false, scrolled: false }"
     x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 50 })"
     :class="{ 'shadow-lg': scrolled }">
    <div class="container-custom">
        <div class="flex justify-between items-center h-16 md:h-20">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    @if(setting('site_logo'))

                        <img src="{{ asset('storage/' . setting('site_logo')) }}"alt="{{ setting('site_name') }}" class="h-10 w-auto rounded-full object-cover">
                        <span class="text-2xl font-bold text-gray-900 dark:text-white">
                            {{ setting('site_name', 'ORETA') }}<span class="text-primary">.</span>
                        </span>
                    @endif
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-8">
                <x-nav-link href="{{ route('home') }}" :active="request()->routeIs('home')">
                    Home
                </x-nav-link>
                <x-nav-link href="{{ route('about') }}" :active="request()->routeIs('about')">
                    Tentang
                </x-nav-link>
                <x-nav-link href="{{ route('program.index') }}" :active="request()->routeIs('program.*')">
                    Program
                </x-nav-link>
                <x-nav-link href="{{ route('articles.index') }}" :active="request()->routeIs('articles.*')">
                    Berita
                </x-nav-link>
                <x-nav-link href="{{ route('gallery.index') }}" :active="request()->routeIs('gallery.*')">
                    Galeri
                </x-nav-link>
                {{-- <x-nav-link href="{{ route('events.index') }}" :active="request()->routeIs('events.*')">
                    Event
                </x-nav-link> --}}
                <x-nav-link href="{{ route('finance.index') }}" :active="request()->routeIs('finance.*')">
                    Keuangan
                </x-nav-link>
            </div>

            <!-- Right Menu -->
            <div class="flex items-center space-x-4">
                <!-- Dark Mode Toggle -->
                <button @click="toggleDarkMode()"
                        class="p-2 rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-primary hover:text-black transition"
                        aria-label="Toggle dark mode">
                    <i x-show="!darkMode" class="fas fa-moon"></i>
                    <i x-show="darkMode" class="fas fa-sun"></i>
                </button>

                <!-- Register Button -->
                <a href="{{ route('login') }}"
                   class="hidden md:inline-block bg-primary text-black px-4 py-2 rounded-lg font-semibold hover:bg-primary/90 transition transform hover:-translate-y-0.5">
                    Login Admin
                </a>

                <!-- Mobile Menu Button -->
                <button @click="mobileMenu = !mobileMenu"
                        class="md:hidden p-2 rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300"
                        aria-label="Toggle mobile menu">
                    <i x-show="!mobileMenu" class="fas fa-bars"></i>
                    <i x-show="mobileMenu" class="fas fa-times"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="mobileMenu"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="md:hidden bg-white dark:bg-[#1C1C1C] border-t dark:border-gray-800"
         @click.away="mobileMenu = false">
        <div class="container-custom py-4 space-y-2">
            <x-nav-link href="{{ route('home') }}" :active="request()->routeIs('home')" mobile>
                Home
            </x-nav-link>
            <x-nav-link href="{{ route('about') }}" :active="request()->routeIs('about')" mobile>
                Tentang
            </x-nav-link>
            <x-nav-link href="{{ route('program.index') }}" :active="request()->routeIs('program.*')" mobile>
                Program
            </x-nav-link>
            <x-nav-link href="{{ route('articles.index') }}" :active="request()->routeIs('articles.*')" mobile>
                Berita
            </x-nav-link>
            <x-nav-link href="{{ route('gallery.index') }}" :active="request()->routeIs('gallery.*')" mobile>
                Galeri
            </x-nav-link>
            {{-- <x-nav-link href="{{ route('events.index') }}" :active="request()->routeIs('events.*')" mobile>
                Event
            </x-nav-link> --}}
            <x-nav-link href="{{ route('finance.index') }}" :active="request()->routeIs('finance.*')" mobile>
                Keuangan
            </x-nav-link>

            <div class="pt-4 mt-4 border-t dark:border-gray-800">
                <a href="{{ route('member.register') }}"
                   class="block w-full bg-primary text-black text-center px-4 py-3 rounded-lg font-semibold hover:bg-primary/90 transition">
                    Daftar Anggota
                </a>
            </div>
        </div>
    </div>
</nav>
