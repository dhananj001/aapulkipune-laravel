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
        $textKeys = [
            'site_name', 'site_name__en',
            'site_tagline', 'site_tagline__en',
            'govt_badge_text', 'govt_badge_text__en',
            'address', 'address__en',
            'full_address', 'full_address__en',
            'phone_primary', 'phone_secondary', 'whatsapp_number',
            'hero_quote', 'hero_quote__en',
            'hero_info', 'hero_info__en',
            'hero_title_line1', 'hero_title_line1__en',
            'hero_title_line2', 'hero_title_line2__en',
            'hero_narrative', 'hero_narrative__en',
            'hero_stat_1_num', 'hero_stat_1_num__en', 'hero_stat_1_label', 'hero_stat_1_label__en',
            'hero_stat_2_num', 'hero_stat_2_num__en', 'hero_stat_2_label', 'hero_stat_2_label__en',
            'hero_stat_3_num', 'hero_stat_3_num__en', 'hero_stat_3_label', 'hero_stat_3_label__en',
            'hero_stat_4_num', 'hero_stat_4_num__en', 'hero_stat_4_label', 'hero_stat_4_label__en',
            'about_badge', 'about_title', 'about_p1', 'about_p2', 'about_p3',
            'about_highlight_title', 'about_highlight_text', 'about_quote',
            'donate_title', 'donate_desc', 'donate_note',
            'bank_name', 'bank_account_name', 'bank_branch', 'bank_account_number', 'bank_ifsc',
        ];

        $rules = array_fill_keys($textKeys, ['nullable', 'string', 'max:2000']);
        $rules['email'] = ['nullable', 'email', 'max:150'];
        $rules['facebook_url'] = ['nullable', 'url', 'max:255'];
        $rules['site_logo_file'] = ['nullable', 'image', 'max:2048'];
        $rules['footer_logo_file'] = ['nullable', 'image', 'max:2048'];
        $rules['hero_image_file'] = ['nullable', 'image', 'max:4096'];
        $rules['donate_qr_file'] = ['nullable', 'image', 'max:2048'];

        $validated = $request->validate($rules);

        $fileMap = [
            'site_logo_file' => 'site_logo',
            'footer_logo_file' => 'footer_logo',
            'hero_image_file' => 'hero_image',
            'donate_qr_file' => 'donate_qr_image',
        ];

        $data = array_intersect_key($validated, array_flip(array_merge($textKeys, ['email', 'facebook_url'])));

        foreach ($fileMap as $input => $settingKey) {
            if ($request->hasFile($input)) {
                $data[$settingKey] = $request->file($input)->store('uploads', 'public');
            }
        }

        SiteSetting::setMany($data, 'general');

        return redirect()->route('admin.settings.edit')->with('success', 'Site settings updated successfully.');
    }
}

