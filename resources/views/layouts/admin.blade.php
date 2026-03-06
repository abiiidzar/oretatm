<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{
        sidebarOpen: true,
        darkMode: localStorage.getItem('darkMode') === 'true',
        toggleSidebar() {
          this.sidebarOpen = !this.sidebarOpen;
        },
        toggleDarkMode() {
          this.darkMode = !this.darkMode;
          localStorage.setItem('darkMode', this.darkMode);
          if (this.darkMode) {
            document.documentElement.classList.add('dark');
          } else {
            document.documentElement.classList.remove('dark');
          }
        }
      }"
      x-init="
        if (darkMode) {
          document.documentElement.classList.add('dark');
        } else {
          document.documentElement.classList.remove('dark');
        }
      "
      :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard Admin') - {{ config('app.name') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- Styles -->
    @vite(['resources/css/app.css'])

    @stack('styles')
</head>
<body class="font-sans antialiased bg-gray-100 dark:bg-[#0F0F0F] overflow-hidden">

    <div class="flex h-screen">
        <!-- Sidebar -->
        @include('layouts.partials.sidebar')

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden"
             :class="{ 'ml-64': sidebarOpen, 'ml-20': !sidebarOpen }"
             style="transition: margin-left 0.3s ease;">

            <!-- Header -->
            @include('layouts.partials.header')

            <!-- Page Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 dark:bg-[#0F0F0F] p-6">
                <!-- Page Title -->
                @hasSection('page-title')
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">@yield('page-title')</h1>
                    @hasSection('breadcrumb')
                        <div class="text-sm breadcrumbs text-gray-600 dark:text-gray-400 mt-1">
                            @yield('breadcrumb')
                        </div>
                    @endif
                </div>
                @endif

                <!-- Alert Messages -->
                @if(session('success'))
                    <div class="mb-4 bg-green-100 dark:bg-green-900/20 border border-green-400 dark:border-green-800 text-green-700 dark:text-green-300 px-4 py-3 rounded relative" role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 bg-red-100 dark:bg-red-900/20 border border-red-400 dark:border-red-800 text-red-700 dark:text-red-300 px-4 py-3 rounded relative" role="alert">
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                @endif

                <!-- Main Content -->
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="bg-white dark:bg-[#1C1C1C] border-t dark:border-gray-800 py-4 px-6">
                <div class="text-sm text-gray-600 dark:text-gray-400 text-center">
                    &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                </div>
            </footer>
        </div>
    </div>

    <!-- Scripts -->
    @vite(['resources/js/app.js'])

    <!-- Alpine JS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script src="https://balkan.app/js/OrgChart.js"></script>

    @stack('scripts')
</body>
</html>
