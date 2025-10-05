<?php

namespace App\Http\Controllers\Admin\Topics;

use App\Http\Controllers\Controller;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class UpdateTopicController extends Controller
{
    /**
     * Update the specified topic in storage.
     */
    public function update(Request $request, Topic $topic)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:topics,name,' . $topic->id,
            'slug' => 'nullable|string|max:255|unique:topics,slug,' . $topic->id,
            'description' => 'nullable|string',
            'feature_image' => 'nullable|string',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
        ]);

        // Generate slug from name if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);

            // Ensure slug is unique
            $originalSlug = $validated['slug'];
            $counter = 1;
            while (Topic::where('slug', $validated['slug'])->where('id', '!=', $topic->id)->exists()) {
                $validated['slug'] = $originalSlug . '-' . $counter;
                $counter++;
            }
        }

        // Handle base64 image upload
        if (!empty($validated['feature_image']) && str_starts_with($validated['feature_image'], 'data:image/')) {
            // Delete old image if exists
            if ($topic->feature_image && Storage::disk('public')->exists($topic->feature_image)) {
                Storage::disk('public')->delete($topic->feature_image);
            }

            $imagePath = $this->storeBase64Image($validated['feature_image'], 'topics');
            $validated['feature_image'] = $imagePath;
        } else {
            // If no new image provided, keep the existing image
            unset($validated['feature_image']);
        }

        $topic->update($validated);

        return redirect()->route('admin.topics.index')
            ->with('success', 'Chủ đề đã được cập nhật thành công.');
    }

    /**
     * Store base64 image to storage
     */
    private function storeBase64Image($base64Image, $folder = 'topics')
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
