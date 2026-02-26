<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use App\Models\Activity;

/**
 * @property \Illuminate\Database\Eloquent\Collection $roles
 * @method bool hasRole(string|array $roles, string|null $guard = null)
 * @method bool hasAnyRole(string|array $roles, string|null $guard = null)
 * @method bool hasAllRoles(string|array $roles, string|null $guard = null)
 * @method $this assignRole(string|array|...$roles)
 * @method $this removeRole(string|array|...$roles)
 * @method $this syncRoles(string|array|...$roles)
 * @method bool hasPermissionTo(string|array $permissions, string|null $guard = null)
 * @method bool hasAnyPermission(string|array $permissions, string|null $guard = null)
 * @method bool hasAllPermissions(string|array $permissions, string|null $guard = null)
 * @method \Spatie\Permission\Contracts\Permission|null getPermissionViaRoles()
 * @method \Spatie\Permission\Contracts\Permission|null getDirectPermissions()
 * @method \Spatie\Permission\Contracts\Permission|null getAllPermissions()
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'photo',
        'phone',
        'bio',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Hapus method ini jika tidak diperlukan secara khusus
    // Karena akan override method dari trait
    // public function hasRole($role): bool
    // {
    //     return parent::hasRole($role);
    // }

    // Method ini akan konflik dengan method roles() dari trait HasRoles
    // Lebih baik hapus atau rename
    // public function roles()
    // {
    //     return $this->belongsToMany(Role::class, 'custom_pivot_table_name');
    // }
     public function hasAnyRoleCustom($roles): bool
    {
        if (is_string($roles)) {
            return $this->hasRole($roles);
        }

        foreach ($roles as $role) {
            if ($this->hasRole($role)) {
                return true;
            }
        }

        return false;
    }
    public function customRoles()
    {
        return $this->belongsToMany(Role::class, 'custom_pivot_table_name');
    }
    public function getPhotoUrlAttribute()
    {   if($this->photo) {
            return asset('storage/' . $this->photo);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=FFD600&background=0F0F0F';
    }

    public function getInitialsAttribute()
    {
        $names = explode(' ', $this->name);
        $initials = '';
        foreach ($names as $word) {
            $initials .= strtoupper(substr($word, 0, 1));
        }
        return substr($initials, 0, 2);
    }
    public function activities()
    {
        return $this->hasMany(Activity::class);
    }
    public function articles()
    {
        return $this->hasMany(Artikel::class);
    }
     public function galleries()
    {
        return $this->hasMany(Galeri::class);
    }
    public function finances()
    {
        return $this->hasMany(Keuangan::class);
    }
}
