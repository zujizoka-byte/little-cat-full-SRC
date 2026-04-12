<?php

namespace App\Http\Controllers;

use App\Models\Narration;
use Illuminate\Http\Request;

class NarrationController extends Controller
{
    /**
     * Update narration with narration_path after S3 upload
     */
    public function update(Request $request, Narration $narration)
    {
        $validated = $request->validate([
            'narration_path' => ['required', 'string', 'url'],
        ]);

        $narration->update($validated);

        return response()->json([
            'success' => true,
            'narration' => $narration,
        ], 200);
    }
}
