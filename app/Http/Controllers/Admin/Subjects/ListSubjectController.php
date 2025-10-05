<?php

namespace App\Http\Controllers\Admin\Subjects;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ListSubjectController extends Controller
{
    /**
     * Display a listing of subjects with pagination and filters.
     */
    public function index(Request $request)
    {
        $query = Subject::withCount('questions');

        // Search by name or slug
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        // Draft filter
        if ($request->filled('is_draft')) {
            $isDraft = filter_var($request->get('is_draft'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if (!is_null($isDraft)) {
                $query->where('is_draft', $isDraft);
            }
        }

        $query->orderBy('updated_at', 'desc');

        $subjects = $query->paginate(15)->withQueryString();

        return Inertia::render('Admin/Subjects/ListSubject', [
            'subjects' => $subjects,
            'filters' => $request->only(['search', 'is_draft'])
        ]);
    }

    /**
     * Bulk delete subjects
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'exists:subjects,id'
        ]);

        $deletedCount = Subject::whereIn('id', $request->ids)->delete();

        return redirect()->route('admin.subjects.index')
            ->with('success', "Đã xóa {$deletedCount} môn học thành công.");
    }

    /**
     * Duplicate a subject
     */
    public function duplicate(Subject $subject)
    {
        $newSubject = $subject->replicate();
        $newSubject->name = $subject->name . ' (Bản sao)';
        $newSubject->slug = $subject->slug . '-copy';
        $newSubject->is_draft = true;
        $newSubject->save();

        return redirect()->route('admin.subjects.index')
            ->with('success', 'Môn học đã được sao chép thành công.');
    }
}
