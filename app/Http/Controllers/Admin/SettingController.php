<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::orderBy('id')->get();

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $items = SiteSetting::all()->keyBy('key');
        $rules = [];

        foreach ($items as $key => $setting) {
            $rules[$setting->type === 'image' ? "images.$key" : "settings.$key"] = $setting->type === 'image'
                ? ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048']
                : ['nullable', 'string'];
        }

        $request->validate($rules);

        foreach ($items as $key => $setting) {
            if ($setting->type === 'image') {
                if ($request->hasFile("images.$key")) {
                    $newPath = $request->file("images.$key")->store('site', config('filesystems.uploads_disk', 'public'));
                    Media::delete($setting->value);
                    $setting->update(['value' => $newPath]);
                }
            } elseif ($request->exists("settings.$key")) {
                $setting->update(['value' => $request->input("settings.$key")]);
            }
        }

        return redirect()->route('admin.settings.index')->with('success', 'Pengaturan situs diperbarui.');
    }
}
