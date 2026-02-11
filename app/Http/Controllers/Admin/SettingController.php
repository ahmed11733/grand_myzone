<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactUs;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function show($type)
    {
        $this->authorize('viewAny', Setting::class);

        return view('admin.settings.index', compact('type'));
    }

    public function update(Request $request, $type)
    {
        $this->authorize('update', Setting::class);

        $setting = Setting::where('key', $type)->first();

        $setting->update([
            'value' => $request->edit_value_ar,
        ]);

        $setting->translation()->update([
            'value'     => $request->edit_value_en,
            'language'  => 'en'
        ]);

        return back()->with('success', __('The action ran successfully!'));
    }

    public function setContactUs(Request $request)
    {
        $request->validate([
            'name'      => ['required', 'string', 'max:190'],
            'email'     => ['required', 'email', 'max:190'],
            'phone'     => ['nullable', 'string', 'max:190'],
            'message'   => ['required', 'string', 'max:500'],
        ]);

        ContactUs::create($request->all());

        return back()->with('success', __('تم ارسال الرسالة بنجاح!'));
    }

    public function storyControl()
    {
        $this->authorize('viewAny', Setting::class);

        $setting = Setting::where('key', 'story_enabled')->first();
        
        // Create setting if it doesn't exist
        if (!$setting) {
            $setting = Setting::create([
                'key' => 'story_enabled',
                'value' => '0'
            ]);
        }

        return view('admin.settings.story_control', compact('setting'));
    }

    public function toggleStoryStatus(Request $request)
    {
        $this->authorize('update', Setting::class);

        $setting = Setting::where('key', 'story_enabled')->first();
        $status = $request->status == 'true' ? 1 : 0;

        if (!$setting) {
         Setting::create([
                'key' => 'story_enabled',
                'value' => $status
            ]);
        } else {
            $setting->update([
                'value' => $status
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => __('The action ran successfully!')
        ]);
    }
}
