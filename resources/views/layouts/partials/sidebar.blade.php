<aside class="fixed left-0 top-0 h-full bg-white dark:bg-[#1C1C1C] border-r border-gray-200 dark:border-gray-800 transition-all duration-300 z-50"
       :class="{ 'w-64': sidebarOpen, 'w-20': !sidebarOpen }">

    <!-- Logo -->
    <div class="h-16 flex items-center justify-center border-b border-gray-200 dark:border-gray-800">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2 ">
            @if(setting('site_logo'))
                <img src="{{ asset('storage/' . setting('site_logo')) }}"alt="{{ setting('site_name') }}" class="h-8 w-auto rounded-full object-cover">

                <span x-show="sidebarOpen" class="text-xl font-bold text-gray-900 dark:text-white">
                    {{ setting('site_name', 'ORETA') }}<span class="text-primary">.</span>
                </span>
                <span x-show="!sidebarOpen" class="text-2xl font-bold text-primary">
                    O
                </span>
            @endif
        </a>
    </div>

    <!-- Menu Items -->
    <div class="py-6 px-3 h-full overflow-y-auto">
        <ul class="space-y-2">
            <!-- Dashboard -->
            <li>
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center space-x-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-primary text-black' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                    <i class="fas fa-tachometer-alt w-5"></i>
                    <span x-show="sidebarOpen" class="text-sm font-medium">Dashboard</span>
                </a>
            </li>

            <!-- Struktur Organisasi -->
            <li>
                <a href="{{ route('admin.struktur.index') }}"
                   class="flex items-center space-x-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.struktur.*') ? 'bg-primary text-black' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                    <i class="fas fa-sitemap w-5"></i>
                    <span x-show="sidebarOpen" class="text-sm font-medium">Struktur Organisasi</span>
                </a>
            </li>

            <!-- Program Kerja -->
            <li>
                <a href="{{ route('admin.program.index') }}"
                   class="flex items-center space-x-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.program.*') ? 'bg-primary text-black' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                    <i class="fas fa-calendar-alt w-5"></i>
                    <span x-show="sidebarOpen" class="text-sm font-medium">Program Kerja</span>
                </a>
            </li>

            <!-- Artikel/Berita -->
            <li>
                <a href="{{ route('admin.artikel.index') }}"
                   class="flex items-center space-x-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.artikel.*') ? 'bg-primary text-black' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                    <i class="fas fa-newspaper w-5"></i>
                    <span x-show="sidebarOpen" class="text-sm font-medium">Artikel & Berita</span>
                </a>
            </li>

            <!-- Galeri -->
            <li>
                <a href="{{ route('admin.galeri.index') }}"
                   class="flex items-center space-x-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.galeri.*') ? 'bg-primary text-black' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                    <i class="fas fa-images w-5"></i>
                    <span x-show="sidebarOpen" class="text-sm font-medium">Galeri</span>
                </a>
            </li>

            <!-- Event -->
            <li>
                <a href="{{ route('admin.event.index') }}"
                   class="flex items-center space-x-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.event.*') ? 'bg-primary text-black' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                    <i class="fas fa-calendar-check w-5"></i>
                    <span x-show="sidebarOpen" class="text-sm font-medium">Event</span>
                </a>
            </li>

            <!-- Anggota -->
            <li>
                <a href="{{ route('admin.anggota.index') }}"
                   class="flex items-center space-x-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.anggota.*') ? 'bg-primary text-black' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                    <i class="fas fa-users w-5"></i>
                    <span x-show="sidebarOpen" class="text-sm font-medium">Anggota</span>
                    @php $pendingCount = \App\Models\Anggota::pending()->count(); @endphp
                    @if($pendingCount > 0)
                        <span class="ml-auto bg-red-500 text-white text-xs px-2 py-1 rounded-full">{{ $pendingCount }}</span>
                    @endif
                </a>
            </li>

            <!-- Keuangan -->
            <li>
                <a href="{{ route('admin.keuangan.index') }}"
                   class="flex items-center space-x-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.keuangan.*') ? 'bg-primary text-black' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                    <i class="fas fa-coins w-5"></i>
                    <span x-show="sidebarOpen" class="text-sm font-medium">Keuangan</span>
                </a>
            </li>

            <!-- Divider -->
            <li class="pt-4 mt-4 border-t border-gray-200 dark:border-gray-800">
                <span x-show="sidebarOpen" class="px-4 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Lainnya</span>
            </li>

            <!-- Settings -->
            <li>
                <a href="{{ route('admin.settings.index') }}"
                   class="flex items-center space-x-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.settings.*') ? 'bg-primary text-black' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                    <i class="fas fa-cog w-5"></i>
                    <span x-show="sidebarOpen" class="text-sm font-medium">Pengaturan</span>
                </a>
            </li>

            <!-- Backup -->
            <li>
                <a href="{{ route('admin.settings.backup') }}"
                   class="flex items-center space-x-3 px-4 py-3 rounded-lg transition text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800">
                    <i class="fas fa-database w-5"></i>
                    <span x-show="sidebarOpen" class="text-sm font-medium">Backup Database</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- User Info (collapsed) -->
    <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-gray-200 dark:border-gray-800">
        <div x-show="sidebarOpen" class="flex items-center space-x-3">
            <div class="w-10 h-10 rounded-full bg-primary/20 flex items-center justify-center text-primary">

                @if(auth()->user()->photo)
                    <img src="{{ auth()->user()->photo_url }}" alt="{{ auth()->user()->name }}" class="w-full h-full rounded-full object-cover">
                @endif
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-gray-900 dark:text-white truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ Auth::user()->email }}</p>
            </div>
        </div>
        <div x-show="!sidebarOpen" class="flex justify-center">
            <div class="w-10 h-10 rounded-full bg-primary/20 flex items-center justify-center text-primary">
                <i class="fas fa-user"></i>
            </div>
        </div>
    </div>
</aside>
