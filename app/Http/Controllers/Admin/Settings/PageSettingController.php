<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Inertia\Inertia;

class PageSettingController extends Controller
{
    /**
     * Display the settings page
     */
    public function index()
    {
        // Get all settings grouped by group
        $settings = Setting::orderBy('group')->orderBy('key')->get();

        // Group settings by their group
        $groupedSettings = $settings->groupBy('group');

        // Get all unique groups
        $groups = $settings->pluck('group')->unique()->values();

        return Inertia::render('Admin/Settings/Index', [
            'settings' => $groupedSettings,
            'groups' => $groups,
        ]);
    }
}
