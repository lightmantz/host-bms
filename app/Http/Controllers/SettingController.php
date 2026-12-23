<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->groupBy('group');
        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $groups = ['business', 'financial', 'email', 'subscription', 'general'];
        $allowed = Setting::pluck('key')->toArray();

        foreach ($request->except('_token') as $key => $value) {
            if (in_array($key, $allowed)) {
                Setting::set($key, is_array($value) ? json_encode($value) : $value);
            }
        }

        return back()->with('success', 'Settings saved.');
    }
}