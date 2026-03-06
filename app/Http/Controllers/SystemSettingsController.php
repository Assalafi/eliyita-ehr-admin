<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SystemSettingsController extends Controller
{
    public function index()
    {
        $settings = SystemSetting::allGrouped();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'settings' => 'required|array',
        ]);

        foreach ($request->input('settings', []) as $key => $value) {
            $setting = SystemSetting::where('key', $key)->first();
            if ($setting) {
                $setting->update(['value' => $value]);
            }
        }

        // Handle file uploads (logo, favicon, og_image)
        $ehrStoragePath = base_path('../eliyita-ehr/storage/app/public');

        foreach (['logo', 'favicon', 'og_image'] as $imageKey) {
            if ($request->hasFile($imageKey)) {
                $file = $request->file($imageKey);
                $path = $file->store('settings', 'public');

                $setting = SystemSetting::where('key', $imageKey)->first();
                if ($setting) {
                    // Delete old file from both apps if exists
                    if ($setting->value && Storage::disk('public')->exists($setting->value)) {
                        Storage::disk('public')->delete($setting->value);
                    }
                    $oldEhrFile = $ehrStoragePath . '/' . ($setting->value ?? '');
                    if ($setting->value && file_exists($oldEhrFile)) {
                        @unlink($oldEhrFile);
                    }

                    $setting->update(['value' => $path]);
                }

                // Sync file to EHR app storage so both apps can serve it
                if (is_dir($ehrStoragePath)) {
                    $ehrSettingsDir = $ehrStoragePath . '/settings';
                    if (!is_dir($ehrSettingsDir)) {
                        mkdir($ehrSettingsDir, 0755, true);
                    }
                    $source = Storage::disk('public')->path($path);
                    $destination = $ehrStoragePath . '/' . $path;
                    if (file_exists($source)) {
                        copy($source, $destination);
                    }
                }
            }
        }

        SystemSetting::clearCache();

        return redirect()->route('system-settings.index')->with('success', 'Settings updated successfully.');
    }
}
