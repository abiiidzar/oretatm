<header class="bg-white dark:bg-[#1C1C1C] border-b border-gray-200 dark:border-gray-800 py-4 px-6 transition-colors duration-300">
    <div class="flex items-center justify-between">
        <!-- Left: Toggle Sidebar & Page Title -->
        <div class="flex items-center space-x-4">
            <button @click="toggleSidebar()"
                    class="p-2 rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-primary hover:text-black transition"
                    aria-label="Toggle sidebar">
                <i class="fas fa-bars"></i>
            </button>

            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                @yield('page-title', 'Dashboard')
            </h2>
        </div>

        <!-- Right: User Menu & Notifications -->
        <div class="flex items-center space-x-4">
            <!-- Dark Mode Toggle -->
            <button href="#" @click="toggleDarkMode()"
                    class="p-2 rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-primary hover:text-black transition"
                    aria-label="Toggle dark mode">
                <i x-show="!darkMode" class="fas fa-moon"></i>
                <i x-show="darkMode" class="fas fa-sun"></i>
            </button>

            <!-- Notifications -->
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open"
                        class="p-2 rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-primary hover:text-black transition relative">
                    <i class="fas fa-bell"></i>
                    <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
                </button>

                <!-- Dropdown -->
                <div x-show="open"
                     @click.away="open = false"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     class="absolute right-0 mt-2 w-80 bg-white dark:bg-[#1C1C1C] rounded-lg shadow-lg border dark:border-gray-800 z-50">
                    <div class="p-4 border-b dark:border-gray-800">
                        <h3 class="font-semibold text-gray-900 dark:text-white">Notifikasi</h3>
                    </div>
                    <div class="max-h-96 overflow-y-auto">
                        <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-800 transition cursor-pointer border-b dark:border-gray-800">
                            <p class="text-sm text-gray-900 dark:text-white">Pendaftaran anggota baru</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">5 menit yang lalu</p>
                        </div>
                        <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-800 transition cursor-pointer border-b dark:border-gray-800">
                            <p class="text-sm text-gray-900 dark:text-white">Event akan datang</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">1 jam yang lalu</p>
                        </div>
                    </div>
                    <div class="p-3 text-center border-t dark:border-gray-800">
                        <a href="#" class="text-sm text-primary hover:underline">Lihat Semua</a>
                    </div>
                </div>
            </div>

            <!-- User Menu -->
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-primary/20 flex items-center justify-center text-primary">
                        @if(auth()->user()->photo)
                                <p><img src="{{ auth()->user()->photo_url }}" alt="{{ auth()->user()->name }}" class="w-10 h-10 rounded-full object-cover"></p>
                        @endif
                    </div>
                    <div class="hidden md:block text-left">

                        <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ Auth::user()->roles->first()->name ?? 'User' }}</p>
                    </div>
                    <i class="fas fa-chevron-down text-gray-500 dark:text-gray-400 text-sm"></i>
                </button>

                <!-- Dropdown -->
                <div x-show="open"
                     @click.away="open = false"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     class="absolute right-0 mt-2 w-48 bg-white dark:bg-[#1C1C1C] rounded-lg shadow-lg border dark:border-gray-800 z-50">
                    <a href="{{ route('admin.profile.index') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                        <i class="fas fa-user mr-2"></i> Profile
                    </a>
                    <a href="{{ route('admin.settings.index') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                        <i class="fas fa-cog mr-2"></i> Settings
                    </a>
                    <div class="border-t dark:border-gray-800 my-1"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Breadcrumb -->
    @hasSection('breadcrumb')
    <div class="mt-4 text-sm">
        @yield('breadcrumb')
    </div>
    @endif
</header>
