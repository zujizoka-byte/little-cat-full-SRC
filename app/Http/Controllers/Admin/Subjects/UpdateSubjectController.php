<?php

namespace App\Http\Controllers\Admin\Subjects;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UpdateSubjectController extends Controller
{
    /**
     * Update the specified subject in storage.
     */
    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:subjects,name,' . $subject->id,
            'slug' => 'nullable|string|max:255|unique:subjects,slug,' . $subject->id,
            'is_draft' => 'boolean',
        ]);

        // Generate slug from name if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);

            // Ensure slug is unique
            $originalSlug = $validated['slug'];
            $counter = 1;
            while (Subject::where('slug', $validated['slug'])->where('id', '!=', $subject->id)->exists()) {
                $validated['slug'] = $originalSlug . '-' . $counter;
                $counter++;
            }
        }

        $subject->update($validated);

        return redirect()->route('admin.subjects.index')
            ->with('success', 'Môn học đã được cập nhật thành công.');
    }
}
