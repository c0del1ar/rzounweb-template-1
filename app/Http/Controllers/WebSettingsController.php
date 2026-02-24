<?php

namespace App\Http\Controllers;

use App\Models\WebSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WebSettingsController extends Controller
{
    public function websetting(Request $request)
    {
        if ($request->isMethod('post')) {
            // Validasi data
            $validatedData = $request->validate([
                'site_title' => 'required|string|max:20',
                'site_description' => 'nullable|string|max:255',
                'site_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:324',
                'site_keywords' => 'nullable|string|max:255',
                'site_author' => 'nullable|string|max:255',
                'site_landing_img' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'contact_name' => 'required|string|max:255',
                'contact_email' => 'nullable|email',
                'support_email' => 'nullable|email',
                'address' => 'nullable|string|max:255',
                'phone' => 'nullable|string|max:255',
                'telegram' => 'required|string|max:255',
                'telegram_channel' => 'nullable|string|max:255',
                'telegram_group' => 'nullable|string|max:255',
            ]);
    
            // Ambil data konfigurasi dari DB dan buat jadi array key => value
            $websettings = WebSettings::all()->keyBy('key');
    
            // Field yang ingin di-skip dari proses update
    
            // Loop dan update value
            foreach ($validatedData as $key => $value) {
                try {
                    // Jika file image diupload
                    if (in_array($key, ['site_logo', 'site_landing_img']) && $request->hasFile($key)) {
                        $path = $request->file($key)->store('img/icon', 'public');
            
                        if (isset($websettings[$key]) && Storage::disk('public')->exists($websettings[$key]->value)) {
                            Storage::disk('public')->delete($websettings[$key]->value);
                        }
            
                        $value = $request->getSchemeAndHttpHost() . '/storage/' . $path;
                    }
            
                    if (isset($websettings[$key])) {
                        // Update jika ada
                        $websettings[$key]->update(['value' => $value]);
                    } else {
                        // Buat jika belum ada
                        WebSettings::create([
                            'key' => $key,
                            'value' => $value
                        ]);
                    }
            
                } catch (\Exception $e) {
                    return redirect()->back()->with('error', 'Error updating web settings: ' . $e->getMessage());
                }
            }
            
    
            return redirect()->back()->with('success', 'Web settings updated successfully');
        }
    
        return view('admin.websetting', [
            'websettings' => WebSettings::all()->keyBy('key'),
        ]);
    }
    
}
