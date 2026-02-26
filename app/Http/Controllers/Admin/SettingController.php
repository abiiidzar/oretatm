<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'site_name' => $request->has('site_name') ? 'required|string|max:255' : 'nullable|string|max:255',
            'site_description' => 'nullable|string',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'instagram' => 'nullable|string|max:255',
            'facebook' => 'nullable|string|max:255',
            'youtube' => 'nullable|string|max:255',
            'whatsapp' => 'nullable|string|max:20',
            'tiktok' => 'nullable|string|max:255',
            'twitter' => 'nullable|string|max:255',
            'site_keywords' => 'nullable|string',
            'founded_year' => 'nullable|integer',
            'total_members' => 'nullable|integer',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'meta_author' => 'nullable|string|max:255',
            'google_analytics' => 'nullable|string|max:255',
            'primary_color' => 'nullable|string|max:7',
            'secondary_color' => 'nullable|string|max:7',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Exclude CSRF token dan method override
            $excluded = ['_token', '_method', 'logo', 'favicon'];
            $data = $request->except($excluded);

            Log::info('Settings update:', $data);

            // Save each setting to database
            foreach ($data as $key => $value) {
                if ($value !== null && $value !== '') {
                    $saved = \App\Models\Setting::set($key, $value);
                    Log::info("Saved $key: " . ($saved ? 'OK' : 'FAIL'));
                }
            }

            return redirect()->route('admin.settings.index')
                ->with('success', 'Pengaturan berhasil diperbarui.');
        } catch (\Exception $e) {
            Log::error('Settings error: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Gagal menyimpan pengaturan: ' . $e->getMessage())
                ->withInput();
        }
    }
    

    public function updateLogo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'logo' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            if ($request->hasFile('logo')) {
                // Delete old logo dari storage
                $oldLogo = Setting::get('site_logo');
                if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                    Storage::disk('public')->delete($oldLogo);
                }

                // Upload file baru ke storage/app/public/uploads
                $path = $request->file('logo')->store('uploads', 'public');

                // Save ke database dengan key 'site_logo'
                Setting::set('site_logo', $path, 'image');

                return redirect()->route('admin.settings.index')
                    ->with('success', 'Logo berhasil diperbarui.');
            }
        } catch (\Exception $e) {
            Log::error('Logo upload error: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Gagal upload logo: ' . $e->getMessage());
        }
    }

    public function favicon(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'favicon' => 'required|image|mimes:ico,png|max:1024'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            if ($request->hasFile('favicon')) {
                // Delete old favicon dari storage
                $oldFavicon = Setting::get('site_favicon');
                if ($oldFavicon && Storage::disk('public')->exists($oldFavicon)) {
                    Storage::disk('public')->delete($oldFavicon);
                }

                // Upload file baru ke storage/app/public/uploads
                $path = $request->file('favicon')->store('uploads', 'public');

                // Save ke database dengan key 'site_favicon'
                Setting::set('site_favicon', $path, 'image');

                return redirect()->route('admin.settings.index')
                    ->with('success', 'Favicon berhasil diperbarui.');
            }
        } catch (\Exception $e) {
            Log::error('Favicon upload error: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Gagal upload favicon: ' . $e->getMessage());
        }
    }

    public function backup()
    {
        try {
            $filename = "backup_" . date('Y-m-d_H-i-s') . ".sql";
            $backupDir = storage_path("app/backup");
            $filepath = $backupDir . DIRECTORY_SEPARATOR . $filename;

            // Buat folder backup jika belum ada
            if (!is_dir($backupDir)) {
                mkdir($backupDir, 0755, true);
            }

            // Get database connection info
            $host = env('DB_HOST', 'localhost');
            $username = env('DB_USERNAME');
            $password = env('DB_PASSWORD');
            $database = env('DB_DATABASE');

            // Method 1: Try using mysqldump command (untuk Linux/Mac)
            if (stripos(PHP_OS_FAMILY, 'Linux') !== false || stripos(PHP_OS_FAMILY, 'Darwin') !== false) {
                $command = sprintf(
                    'mysqldump -h%s -u%s -p%s %s > %s 2>&1',
                    escapeshellarg($host),
                    escapeshellarg($username),
                    escapeshellarg($password),
                    escapeshellarg($database),
                    escapeshellarg($filepath)
                );

                exec($command, $output, $returnCode);

                if ($returnCode === 0 && file_exists($filepath) && filesize($filepath) > 0) {
                    return response()->download($filepath)->deleteFileAfterSend(true);
                }
            }

            // Method 2: Use PHP-based backup (works on all platforms)
            $connection = \Illuminate\Support\Facades\DB::connection()->getPdo();
            $tables = $connection->query("SHOW TABLES")->fetchAll(\PDO::FETCH_COLUMN);

            $sql = "-- Database Backup: " . date('Y-m-d H:i:s') . "\n";
            $sql .= "-- Database: " . $database . "\n\n";

            foreach ($tables as $table) {
                // Get CREATE TABLE statement
                $createTable = $connection->query("SHOW CREATE TABLE `$table`")->fetch(\PDO::FETCH_ASSOC);
                $sql .= $createTable['Create Table'] . ";\n\n";

                // Get table data
                $rows = $connection->query("SELECT * FROM `$table`")->fetchAll(\PDO::FETCH_ASSOC);

                if (!empty($rows)) {
                    $columns = array_keys($rows[0]);
                    $columnString = implode('`, `', $columns);

                    foreach ($rows as $row) {
                        $values = array_values($row);
                        $valueString = implode("', '", array_map(function($v) {
                            return $v === null ? 'NULL' : str_replace("'", "''", $v);
                        }, $values));

                        $sql .= "INSERT INTO `$table` (`$columnString`) VALUES ('$valueString');\n";
                    }
                    $sql .= "\n";
                }
            }

            // Simpan ke file
            file_put_contents($filepath, $sql);

            if (!file_exists($filepath) || filesize($filepath) === 0) {
                return redirect()->route('admin.settings.index')
                    ->with('error', 'Gagal membuat file backup database.');
            }

            return response()->download($filepath)->deleteFileAfterSend(true);

        } catch (\Exception $e) {
            return redirect()->route('admin.settings.index')
                ->with('error', 'Gagal melakukan backup: ' . $e->getMessage());
        }
    }
}
