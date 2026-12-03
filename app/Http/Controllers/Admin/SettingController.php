<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::orderBy('id')->get()->groupBy('group');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $allSettings = Setting::all();

        foreach ($allSettings as $setting) {
            $key = $setting->key;

            if ($setting->type === 'image') {
                if ($request->hasFile("files.$key")) {
                    $file = $request->file("files.$key");
                    $path = $file->store('settings', 'public');
                    $setting->value = 'storage/' . $path;
                    $setting->save();
                } elseif ($request->has("settings.$key")) {
                    $setting->value = $request->input("settings.$key");
                    $setting->save();
                }
            } else {
                if ($request->has("settings.$key")) {
                    $setting->value = $request->input("settings.$key");
                    $setting->save();
                }
            }
        }

        Setting::clearCache();

        return redirect()->route('admin.settings.index')
            ->with('success', 'Website settings updated successfully!');
    }
}
