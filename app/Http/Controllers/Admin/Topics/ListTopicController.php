<?php

namespace App\Http\Controllers\Admin\Topics;

use App\Http\Controllers\Controller;
use App\Models\Topic;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ListTopicController extends Controller
{
    /**
     * Display a listing of topics with pagination and filters.
     */
    public function index(Request $request)
    {
        $query = Topic::query();

        // Search by name or slug
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $query->orderBy('updated_at', 'desc');

        $topics = $query->paginate(15)->withQueryString();

        return Inertia::render('Admin/Topics/ListTopic', [
            'topics' => $topics,
            'filters' => $request->only(['search'])
        ]);
    }

    /**
     * Bulk delete topics
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'exists:topics,id'
        ]);

        $deletedCount = Topic::whereIn('id', $request->ids)->delete();

        return redirect()->route('admin.topics.index')
            ->with('success', "Đã xóa {$deletedCount} chủ đề thành công.");
    }

    /**
     * Duplicate a topic
     */
    public function duplicate(Topic $topic)
    {
        $newTopic = $topic->replicate();
        $newTopic->name = $topic->name . ' (Bản sao)';
        $newTopic->slug = $topic->slug . '-copy';
        $newTopic->save();

        return redirect()->route('admin.topics.index')
            ->with('success', 'Chủ đề đã được sao chép thành công.');
    }
}
