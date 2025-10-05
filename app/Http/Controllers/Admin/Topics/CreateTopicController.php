<?php

namespace App\Http\Controllers\Admin\Topics;

use App\Http\Controllers\Controller;
use Inertia\Inertia;

class CreateTopicController extends Controller
{
    /**
     * Show the form for creating a new topic.
     */
    public function create()
    {
        return Inertia::render('Admin/Topics/Create');
    }
}
