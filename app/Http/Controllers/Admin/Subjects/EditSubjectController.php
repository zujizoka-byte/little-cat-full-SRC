<?php

namespace App\Http\Controllers\Admin\Subjects;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Inertia\Inertia;

class EditSubjectController extends Controller
{
    /**
     * Show the form for editing the specified subject.
     */
    public function edit(Subject $subject)
    {
        return Inertia::render('Admin/Subjects/Edit', [
            'subject' => $subject,
        ]);
    }
}
