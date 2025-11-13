<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Services\ActivityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminController extends Controller
{

    public function profile()
    {
        $user = auth()->user();
        return view('admin.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        
        // Base validation rules
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ];
        
        // Password validation rules (only if user wants to change password)
        // Only require password fields if new password is provided
        if ($request->filled('password')) {
            $rules['current_password'] = 'required|string';
            $rules['password'] = ['required', 'confirmed', Password::defaults()];
        }
        
        $request->validate($rules);
        
        // Verify current password only if user is attempting to change password
        if ($request->filled('password')) {
            if (!$request->filled('current_password') || !Hash::check($request->current_password, $user->password)) {
                return redirect()->back()
                    ->withErrors(['current_password' => 'The current password is incorrect.'])
                    ->withInput();
            }
        }

        // Store original email for logging
        $oldEmail = $user->email;
        
        // Prepare update data
        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
        ];
        
        // Update password if provided
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        // Log the profile update
        $logMessage = "Updated profile information";
        if ($request->filled('password')) {
            $logMessage .= " and changed password";
        }
        if ($request->email !== $oldEmail) {
            $logMessage .= " and changed email from " . $oldEmail . " to " . $request->email;
        }
        ActivityService::log('profile_update', $logMessage);

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }

    public function settings()
    {
        $settings = \App\Models\Setting::pluck('value', 'key')->toArray();
        return view('admin.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $settings = $request->except('_token', '_method');
        
        foreach ($settings as $key => $value) {
            // Convert null values to empty strings to satisfy NOT NULL constraint
            $value = $value ?? '';
            
            \App\Models\Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        // Log the settings update
        ActivityService::logSettingsUpdate("Updated application settings");

        return redirect()->back()->with('success', 'Settings updated successfully!');
    }

    public function systemInfo()
    {
        $systemInfo = [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'database' => config('database.default'),
            'app_environment' => config('app.env'),
            'app_debug' => config('app.debug'),
            'timezone' => config('app.timezone'),
            'cache_driver' => config('cache.default'),
            'session_driver' => config('session.driver'),
            'queue_driver' => config('queue.default'),
        ];

        return view('admin.system-info', compact('systemInfo'));
    }

    public function activityLog()
    {
        $activities = Activity::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.activity-log', compact('activities'));
    }
}
