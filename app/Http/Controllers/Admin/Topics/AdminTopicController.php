<?php

namespace App\Http\Controllers\Admin\Topics;

use App\Http\Controllers\Controller;
use App\Models\Topic;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminTopicController extends Controller
{
    /**
     * Display the specified topic.
     */
    public function show(Topic $topic)
    {
        return Inertia::render('Admin/Topics/Show', [
            'topic' => $topic,
        ]);
    }

    /**
     * Remove the specified topic from storage.
     */
    public function destroy(Topic $topic)
    {
        $topic->delete();

        return redirect()->route('admin.topics.index')
            ->with('success', 'Chủ đề đã được xóa thành công.');
    }
}
