<?php

namespace App\Http\Controllers\Admin\Books;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class CreateBookController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Admin/Books/CreateBook');
    }
}
