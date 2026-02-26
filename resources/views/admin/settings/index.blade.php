@extends('layouts.admin')

@section('title', 'Pengaturan')
@section('page-title', 'Pengaturan Website')

@section('content')
<!-- Alert Messages -->
@if($errors->any())
<div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
    <h4 class="font-semibold text-red-800 dark:text-red-400 mb-2">Terjadi Kesalahan:</h4>
    <ul class="list-disc list-inside text-red-700 dark:text-red-300">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@if(session('success'))
<div class="mb-6 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
    <p class="text-green-800 dark:text-green-400">✓ {{ session('success') }}</p>
</div>
@endif

@if(session('error'))
<div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
    <p class="text-red-800 dark:text-red-400">✗ {{ session('error') }}</p>
</div>
@endif

<div class="space-y-6">
    <!-- General Settings -->
    <div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm border border-gray-100 dark:border-gray-800">
        <div class="p-6 border-b border-gray-100 dark:border-gray-800">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Pengaturan Umum</h3>
        </div>

        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nama Situs -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Nama Situs <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="site_name"
                           value="{{ old('site_name', $settings['site_name'] ?? 'ORETA') }}"
                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Email
                    </label>
                    <input type="email"
                           name="email"
                           value="{{ old('email', $settings['email'] ?? '') }}"
                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>

                <!-- Phone -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Telepon
                    </label>
                    <input type="text"
                           name="phone"
                           value="{{ old('phone', $settings['phone'] ?? '') }}"
                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>

                <!-- WhatsApp -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        WhatsApp (dengan kode negara, tanpa +)
                    </label>
                    <input type="text"
                           name="whatsapp"
                           value="{{ old('whatsapp', $settings['whatsapp'] ?? '') }}"
                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent"
                           placeholder="6281234567890">
                </div>

                <!-- Alamat -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Alamat
                    </label>
                    <textarea name="address"
                              rows="3"
                              class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent">{{ old('address', $settings['address'] ?? '') }}</textarea>
                </div>

                <!-- Deskripsi -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Deskripsi Situs
                    </label>
                    <textarea name="site_description"
                              rows="4"
                              class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent">{{ old('site_description', $settings['site_description'] ?? '') }}</textarea>
                </div>
            </div>

            <div class="flex justify-end mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                <button type="submit" class="px-6 py-2 bg-primary text-black rounded-lg font-semibold hover:bg-primary/90">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>

    <!-- Logo & Favicon -->
    <div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm border border-gray-100 dark:border-gray-800">
        <div class="p-6 border-b border-gray-100 dark:border-gray-800">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Logo & Favicon</h3>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Logo -->
            <div>
                <form action="{{ route('admin.settings.updateLogo') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Logo Website
                    </label>

                    @if(isset($settings['site_logo']) && $settings['site_logo'])
                    <div class="mb-3">
                        <img src="{{ asset($settings['site_logo']) }}" alt="Logo" class="h-20 w-auto">
                    </div>
                    @endif

                    <input type="file"
                           name="logo"
                           accept="image/jpeg,image/png,image/jpg"
                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent">
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Format: JPG, PNG. Maksimal 2MB</p>

                    <button type="submit" class="mt-3 bg-primary text-black px-4 py-2 rounded-lg hover:bg-primary/90">
                        Upload Logo
                    </button>
                </form>
            </div>

            <!-- Favicon -->
            <div>
                <form action="{{ route('admin.settings.favicon') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Favicon
                    </label>

                    @if(isset($settings['site_favicon']) && $settings['site_favicon'])
                    <div class="mb-3">
                        <img src="{{ asset($settings['site_favicon']) }}" alt="Favicon" class="w-10 h-10">
                    </div>
                    @endif

                    <input type="file"
                           name="favicon"
                           accept=".ico,image/png"
                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent">
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Format: ICO, PNG. Maksimal 1MB</p>

                    <button type="submit" class="mt-3 bg-primary text-black px-4 py-2 rounded-lg hover:bg-primary/90">
                        Upload Favicon
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Social Media -->
    <div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm border border-gray-100 dark:border-gray-800">
        <div class="p-6 border-b border-gray-100 dark:border-gray-800">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Media Sosial</h3>
        </div>

        <form action="{{ route('admin.settings.update') }}" method="POST" class="p-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Instagram -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Instagram
                    </label>
                    <input type="url"
                           name="instagram"
                           value="{{ old('instagram', $settings['instagram'] ?? '') }}"
                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent"
                           placeholder="https://instagram.com/username">
                </div>

                <!-- TikTok -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        TikTok
                    </label>
                    <input type="url"
                           name="tiktok"
                           value="{{ old('tiktok', $settings['tiktok'] ?? '') }}"
                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent"
                           placeholder="https://tiktok.com/@username">
                    </div>
                <!-- Facebook -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Facebook
                    </label>
                    <input type="url"
                           name="facebook"
                           value="{{ old('facebook', $settings['facebook'] ?? '') }}"
                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent"
                           placeholder="https://facebook.com/username">
                </div>

                <!-- YouTube -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        YouTube
                    </label>
                    <input type="url"
                           name="youtube"
                           value="{{ old('youtube', $settings['youtube'] ?? '') }}"
                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent"
                           placeholder="https://youtube.com/@channel">
                </div>

                <!-- Twitter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Twitter
                    </label>
                    <input type="url"
                           name="twitter"
                           value="{{ old('twitter', $settings['twitter'] ?? '') }}"
                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent"
                           placeholder="https://twitter.com/username">
                </div>
            </div>

            <div class="flex justify-end mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                <button type="submit" class="px-6 py-2 bg-primary text-black rounded-lg font-semibold hover:bg-primary/90">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>

    <!-- SEO Settings -->
    <div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm border border-gray-100 dark:border-gray-800">
        <div class="p-6 border-b border-gray-100 dark:border-gray-800">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Pengaturan SEO</h3>
        </div>

        <form action="{{ route('admin.settings.update') }}" method="POST" class="p-6">
            @csrf

            <div class="grid grid-cols-1 gap-6">
                <!-- Meta Keywords -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Meta Keywords
                    </label>
                    <input type="text"
                           name="site_keywords"
                           value="{{ old('site_keywords', $settings['site_keywords'] ?? '') }}"
                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent"
                           placeholder="ORETA, organisasi remaja, tanah nyaring, pemuda">
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Pisahkan dengan koma</p>
                </div>

                <!-- Meta Author -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Meta Author
                    </label>
                    <input type="text"
                           name="meta_author"
                           value="{{ old('meta_author', $settings['meta_author'] ?? 'ORETA') }}"
                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent">
                </div>

                <!-- Google Analytics -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Google Analytics ID
                    </label>
                    <input type="text"
                           name="google_analytics"
                           value="{{ old('google_analytics', $settings['google_analytics'] ?? '') }}"
                           class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent"
                           placeholder="UA-XXXXX-Y atau G-XXXXXXX">
                </div>
            </div>

            <div class="flex justify-end mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                <button type="submit" class="px-6 py-2 bg-primary text-black rounded-lg font-semibold hover:bg-primary/90">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>

    <!-- Backup Database -->
    <div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm border border-gray-100 dark:border-gray-800">
        <div class="p-6 border-b border-gray-100 dark:border-gray-800">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Backup Database</h3>
        </div>

        <div class="p-6">
            <p class="text-gray-600 dark:text-gray-400 mb-4">
                Backup database akan mendownload file SQL yang berisi seluruh data website.
                Lakukan backup secara berkala untuk menjaga keamanan data.
            </p>

            <form action="{{ route('admin.settings.backup') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="px-6 py-2 bg-primary text-black rounded-lg font-semibold hover:bg-primary/90">
                    Download Backup Database
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
