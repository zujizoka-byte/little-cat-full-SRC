<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class BookController extends Controller
{
    public function index(): Response
    {
        // Redirect to /stories as books are now part of the stories section
        return redirect()->route('stories.index');
        
        return Inertia::render('Books/Index');
    }
}
