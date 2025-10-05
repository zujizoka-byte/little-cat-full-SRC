<?php

namespace App\Http\Controllers\Admin\Topics;

use App\Http\Controllers\Controller;
use App\Models\Topic;
use Inertia\Inertia;

class EditTopicController extends Controller
{
    /**
     * Show the form for editing the specified topic.
     */
    public function edit(Topic $topic)
    {
        return Inertia::render('Admin/Topics/Edit', [
            'topic' => $topic,
        ]);
    }
}
