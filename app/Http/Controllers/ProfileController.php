<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;
USE Illuminate\Support\Facades\Log;
use App\Models\Activity;

class ProfileController extends Controller
{
    /**
     * Show the profile page
     */
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        $activities = $user->activities()->latest()->limit(10)->get();

        return view('profile.index', compact('user', 'activities'));
    }

    /**
     * Show the edit profile form
     */
    public function edit()
    {
        /** @var User $user */
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    /**
     * Update the profile
     */
    public function update(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'bio' => ['nullable', 'string', 'max:500'],
        ]);

        $user->update($validated);

        // Log activity
        $this->logActivity('Memperbarui profil', 'info');

        return redirect()->route('admin.profile.index')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Update profile photo
     */
    public function updatePhoto(Request $request)
    {
        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ]);

        /** @var User $user */
        $user = Auth::user();

        // Delete old photo
        if ($user->photo && Storage::disk('public')->exists($user->photo)) {
            Storage::disk('public')->delete($user->photo);
        }

        // Upload new photo
        $path = $request->file('photo')->store('profile-photos', 'public');

        $user->update(['photo' => $path]);

        // Log activity
        $this->logActivity('Mengubah foto profil', 'info');

        return back()->with('success', 'Foto profil berhasil diperbarui.');
    }

    /**
     * Remove profile photo
     */
    public function removePhoto()
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->photo && Storage::disk('public')->exists($user->photo)) {
            Storage::disk('public')->delete($user->photo);
        }

        $user->update(['photo' => null]);

        // Log activity
        $this->logActivity('Menghapus foto profil', 'warning');

        return back()->with('success', 'Foto profil berhasil dihapus.');
    }

    /**
     * Show change password form
     */
    public function showChangePasswordForm()
    {
        return view('profile.change-password');
    }

    /**
     * Change password
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'new_password' => ['required', 'string', Password::min(8)->mixedCase()->numbers()->symbols(), 'confirmed'],
        ]);

        /** @var User $user */
        $user = Auth::user();

        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        // Log activity
        $this->logActivity('Mengubah password', 'warning');

        return redirect()->route('admin.profile.index')
            ->with('success', 'Password berhasil diubah.');
    }

    /**
     * Show account settings
     */
    public function settings()
    {
        /** @var User $user */
        $user = Auth::user();
        return view('admin.profile.settings', compact('user'));
    }

    /**
     * Update notification settings
     */
    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'email_notifications' => ['nullable', 'boolean'],
            'marketing_emails' => ['nullable', 'boolean'],
        ]);

        /** @var User $user */
        $user = Auth::user();

        // Example: using meta data (you need to implement this)
        // $user->updateMeta('settings', $validated);

        // Log activity
        $this->logActivity('Memperbarui pengaturan', 'info');

        return back()->with('success', 'Pengaturan berhasil diperbarui.');
    }

    /**
     * Delete account
     */
    public function destroy(Request $request)
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        /** @var User $user */
        $user = Auth::user();

        // Logout
        Auth::logout();

        // Delete user (soft delete recommended)
        $user->delete();

        // Invalidate session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Akun Anda telah dihapus.');
    }

    /**
     * Show activity log
     */
    public function activities()
    {
        /** @var User $user */
        $user = Auth::user();

        $activities = $user
            ->activities()
            ->latest()
            ->paginate(20);

        return view('admin.profile.activities', compact('activities'));
    }

    /**
     * Log user activity
     */
    private function logActivity($description, $type = 'info')
    {
        Activity::create([
            'user_id' => Auth::id(),
            'description' => $description,
            'type' => $type,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
