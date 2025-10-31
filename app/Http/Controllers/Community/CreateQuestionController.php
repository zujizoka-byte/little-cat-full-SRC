<?php

namespace App\Http\Controllers\Community;

use App\Http\Controllers\Controller;
use Inertia\Inertia;

class CreateQuestionController extends Controller
{
    public function create()
    {
        return Inertia::render('Community/Questions/Create');
    }
}
