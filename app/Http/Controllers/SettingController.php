<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::allAsArray();
        return view('setting.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'store_name' => 'required|string|max:255',
            'store_address' => 'nullable|string',
            'receipt_footer' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Update text settings
        Setting::set('store_name', $validated['store_name']);
        Setting::set('store_address', $validated['store_address'] ?? '');
        Setting::set('receipt_footer', $validated['receipt_footer'] ?? '');

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            $oldLogo = Setting::get('logo_path');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }

            // Store new logo
            $logoPath = $request->file('logo')->store('logos', 'public');
            Setting::set('logo_path', $logoPath);
        }

        ActivityLog::log('update_settings', null, 'Settings updated');

        return redirect()->route('setting.index')
            ->with('success', 'Pengaturan berhasil diperbarui');
    }
}
