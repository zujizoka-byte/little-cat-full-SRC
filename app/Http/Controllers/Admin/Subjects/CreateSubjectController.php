<?php

namespace App\Http\Controllers\Admin\Subjects;

use App\Http\Controllers\Controller;
use Inertia\Inertia;

class CreateSubjectController extends Controller
{
    /**
     * Show the form for creating a new subject.
     */
    public function create()
    {
        return Inertia::render('Admin/Subjects/Create');
    }
}
