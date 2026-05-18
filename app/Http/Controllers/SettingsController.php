<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function edit()
    {
        return view('settings.edit', [
            'appName' => Setting::get('app_name', config('app.name')),
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'app_name' => ['required', 'string', 'max:80'],
        ]);

        Setting::set('app_name', $request->input('app_name'));

        return redirect()->route('settings.edit')->with('success', 'Settings saved.');
    }
}
