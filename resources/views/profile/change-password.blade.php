@extends('layouts.admin')

@section('title', 'Ganti Password')
@section('page-title', 'Ganti Password')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm border border-gray-100 dark:border-gray-800">
        <div class="p-6 border-b border-gray-100 dark:border-gray-800">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Ganti Password</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Pastikan password baru Anda kuat dan aman</p>
        </div>

        <form action="{{ route('admin.profile.password.change') }}" method="POST" class="p-6">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <!-- Current Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Password Saat Ini <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="password"
                               name="current_password"
                               id="current_password"
                               class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent @error('current_password') border-red-500 @enderror"
                               required>
                        <button type="button"
                                onclick="togglePassword('current_password')"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700 dark:text-gray-400">
                            <i class="far fa-eye" id="toggle_current_password"></i>
                        </button>
                    </div>
                    @error('current_password')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- New Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Password Baru <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="password"
                               name="new_password"
                               id="new_password"
                               class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent @error('new_password') border-red-500 @enderror"
                               required>
                        <button type="button"
                                onclick="togglePassword('new_password')"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700 dark:text-gray-400">
                            <i class="far fa-eye" id="toggle_new_password"></i>
                        </button>
                    </div>

                    <!-- Password Strength Meter -->
                    <div class="mt-2">
                        <div class="flex space-x-1 h-1">
                            <div id="strength-1" class="flex-1 bg-gray-200 dark:bg-gray-700 rounded"></div>
                            <div id="strength-2" class="flex-1 bg-gray-200 dark:bg-gray-700 rounded"></div>
                            <div id="strength-3" class="flex-1 bg-gray-200 dark:bg-gray-700 rounded"></div>
                        </div>
                        <p id="strength-text" class="text-xs mt-1 text-gray-500 dark:text-gray-400"></p>
                    </div>

                    <ul class="mt-2 text-xs text-gray-500 dark:text-gray-400 space-y-1">
                        <li id="rule-length" class="text-red-500"><i class="fas fa-times mr-1"></i> Minimal 8 karakter</li>
                        <li id="rule-mixed" class="text-red-500"><i class="fas fa-times mr-1"></i> Huruf besar dan kecil</li>
                        <li id="rule-number" class="text-red-500"><i class="fas fa-times mr-1"></i> Minimal 1 angka</li>
                        <li id="rule-symbol" class="text-red-500"><i class="fas fa-times mr-1"></i> Minimal 1 simbol</li>
                    </ul>

                    @error('new_password')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Konfirmasi Password Baru <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="password"
                               name="new_password_confirmation"
                               id="new_password_confirmation"
                               class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent"
                               required>
                        <button type="button"
                                onclick="togglePassword('new_password_confirmation')"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700 dark:text-gray-400">
                            <i class="far fa-eye" id="toggle_new_password_confirmation"></i>
                        </button>
                    </div>
                    <p id="match-message" class="mt-1 text-sm hidden"></p>
                </div>

                <!-- Info -->
                <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-info-circle text-blue-600 dark:text-blue-400 mt-0.5"></i>
                        <div class="text-sm text-blue-800 dark:text-blue-300">
                            <p class="font-medium mb-1">Tips keamanan password:</p>
                            <ul class="list-disc list-inside space-y-1">
                                <li>Gunakan kombinasi huruf besar, huruf kecil, angka, dan simbol</li>
                                <li>Jangan gunakan password yang sama dengan akun lain</li>
                                <li>Ganti password secara berkala</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-3 mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                <a href="{{ route('admin.profile.index') }}"
                   class="px-6 py-2 border border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                    Batal
                </a>
                <button type="submit"
                        id="submitBtn"
                        class="px-6 py-2 bg-primary text-black rounded-lg font-semibold hover:bg-primary/90 transition">
                    Ganti Password
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
// Toggle password visibility
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const icon = document.getElementById(`toggle_${fieldId}`);

    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Password strength checker
const passwordInput = document.getElementById('new_password');
const confirmInput = document.getElementById('new_password_confirmation');
const matchMessage = document.getElementById('match-message');

const rules = {
    length: (pass) => pass.length >= 8,
    mixed: (pass) => /[a-z]/.test(pass) && /[A-Z]/.test(pass),
    number: (pass) => /\d/.test(pass),
    symbol: (pass) => /[!@#$%^&*(),.?":{}|<>]/.test(pass)
};

passwordInput.addEventListener('input', function() {
    const pass = this.value;

    // Check each rule
    let strength = 0;
    for (let [rule, check] of Object.entries(rules)) {
        const element = document.getElementById(`rule-${rule}`);
        if (check(pass)) {
            element.classList.remove('text-red-500');
            element.classList.add('text-green-500');
            element.innerHTML = '<i class="fas fa-check mr-1"></i> ' + element.textContent.replace('✓', '');
            strength++;
        } else {
            element.classList.remove('text-green-500');
            element.classList.add('text-red-500');
            element.innerHTML = '<i class="fas fa-times mr-1"></i> ' + element.textContent.replace('✗', '');
        }
    }

    // Update strength meter
    const strengthBars = ['strength-1', 'strength-2', 'strength-3'];
    const strengthText = document.getElementById('strength-text');

    strengthBars.forEach((bar, index) => {
        const element = document.getElementById(bar);
        if (index < strength) {
            if (strength <= 2) {
                element.style.backgroundColor = '#ef4444'; // red
            } else if (strength <= 3) {
                element.style.backgroundColor = '#f59e0b'; // orange
            } else {
                element.style.backgroundColor = '#10b981'; // green
            }
        } else {
            element.style.backgroundColor = '#e5e7eb'; // gray
        }
    });

    // Update strength text
    if (strength === 0) strengthText.textContent = 'Sangat lemah';
    else if (strength === 1) strengthText.textContent = 'Lemah';
    else if (strength === 2) strengthText.textContent = 'Sedang';
    else if (strength === 3) strengthText.textContent = 'Kuat';
    else strengthText.textContent = 'Sangat kuat';

    // Check password match
    checkPasswordMatch();
});

confirmInput.addEventListener('input', checkPasswordMatch);

function checkPasswordMatch() {
    const pass = passwordInput.value;
    const confirm = confirmInput.value;

    if (confirm.length > 0) {
        if (pass === confirm) {
            matchMessage.textContent = 'Password cocok';
            matchMessage.classList.remove('text-red-500', 'hidden');
            matchMessage.classList.add('text-green-500');
        } else {
            matchMessage.textContent = 'Password tidak cocok';
            matchMessage.classList.remove('text-green-500', 'hidden');
            matchMessage.classList.add('text-red-500');
        }
    } else {
        matchMessage.classList.add('hidden');
    }
}
</script>
@endpush
@endsection
