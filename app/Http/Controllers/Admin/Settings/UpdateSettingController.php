<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UpdateSettingController extends Controller
{
    /**
     * Update settings
     */
    public function update(Request $request)
    {
        // Get all settings from database
        $settings = Setting::all();

        foreach ($settings as $setting) {
            $key = $setting->key;
            $value = $request->input("settings.{$key}");

            // Handle different data types
            if ($setting->type === 'boolean') {
                $value = $value ? '1' : '0';
            } elseif ($setting->type === 'image') {
                // Handle base64 image upload
                if (!empty($value) && str_starts_with($value, 'data:image/')) {
                    // Delete old image if exists
                    if ($setting->value && Storage::disk('public')->exists($setting->value)) {
                        Storage::disk('public')->delete($setting->value);
                    }

                    // Store base64 image
                    $path = $this->storeBase64Image($value, 'settings');
                    $value = $path;
                }
                // If no new image provided, keep existing value
            } else {
                // For string, text, json types
                $value = $value ?? '';
            }

            // Update the setting
            $setting->update(['value' => $value]);
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Cài đặt đã được cập nhật thành công.');
    }

    /**
     * Store base64 image to storage
     */
    private function storeBase64Image($base64Image, $folder = 'settings')
    {
        // Extract image data from base64 string
        $imageData = explode(',', $base64Image);
        $imageExtension = explode('/', explode(';', $imageData[0])[0])[1];
        $imageContent = base64_decode($imageData[1]);

        // Generate unique filename
        $filename = uniqid() . '_' . time() . '.' . $imageExtension;
        $path = $folder . '/' . $filename;

        // Store the image
        Storage::disk('public')->put($path, $imageContent);

        return $path;
    }
}
