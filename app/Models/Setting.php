<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class Setting extends Model
{
    use HasFactory;

    protected $table = 'settings';

    protected $fillable = ['key', 'value', 'type'];

    protected $casts = [
        'value' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static function get($key, $default = null)
    {
        try {
            $setting = self::where('key', $key)->first();
            return $setting ? $setting->value : $default;
        } catch (\Exception $e) {
            Log::error("Setting::get error for key '$key': " . $e->getMessage());
            return $default;
        }
    }

    public static function set($key, $value, $type = 'text')
    {
        try {
            $result = self::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'type' => $type]
            );
            Log::info("Setting saved: key=$key, value=$value");
            return $result;
        } catch (\Exception $e) {
            Log::error("Setting::set error for key '$key': " . $e->getMessage());
            throw $e;
        }
    }

    public static function getAllSettings()
    {
        try {
            return self::pluck('value', 'key')->toArray();
        } catch (\Exception $e) {
            Log::error("Setting::getAllSettings error: " . $e->getMessage());
            return [];
        }
    }
}

