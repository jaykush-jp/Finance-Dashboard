<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Activitylog\Models\Activity;

class SettingsController extends Controller
{
    public function index(Request $request): View
    {
        return view('settings.index', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'currency' => ['nullable', 'string', 'max:8'],
            'timezone' => ['nullable', 'string', 'max:60'],
            'theme'    => ['nullable', 'in:light,dark'],
        ]);

        $request->user()->update($data);

        return back()->with('success', 'Settings saved.');
    }

    public function activity(Request $request): View
    {
        $logs = Activity::where('causer_id', $request->user()->id)
            ->where('causer_type', get_class($request->user()))
            ->latest()->paginate(30);

        return view('settings.activity', ['logs' => $logs]);
    }
}
