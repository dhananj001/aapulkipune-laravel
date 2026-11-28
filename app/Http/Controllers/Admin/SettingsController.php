<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(): View
    {
        $settings = SiteSetting::getAllCached();
        return view('admin.settings', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->except(['_token', '_method', 'hero_image_file', 'donate_qr_file', 'site_logo_file', 'footer_logo_file']);

        if ($request->hasFile('site_logo_file')) {
            $request->validate(['site_logo_file' => ['image', 'max:2048']]);
            $data['site_logo'] = $request->file('site_logo_file')->store('uploads', 'public');
        }

        if ($request->hasFile('footer_logo_file')) {
            $request->validate(['footer_logo_file' => ['image', 'max:2048']]);
            $data['footer_logo'] = $request->file('footer_logo_file')->store('uploads', 'public');
        }

        if ($request->hasFile('hero_image_file')) {
            $request->validate(['hero_image_file' => ['image', 'max:4096']]);
            $data['hero_image'] = $request->file('hero_image_file')->store('uploads', 'public');
        }

        if ($request->hasFile('donate_qr_file')) {
            $request->validate(['donate_qr_file' => ['image', 'max:2048']]);
            $data['donate_qr_image'] = $request->file('donate_qr_file')->store('uploads', 'public');
        }

        SiteSetting::setMany($data, 'general');

        return redirect()->route('admin.settings.edit')->with('success', 'Site settings updated successfully.');
    }
}

