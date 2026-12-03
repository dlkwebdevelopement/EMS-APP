<?php
// app/Http/Controllers/Admin/SettingController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
<<<<<<< HEAD
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
=======
>>>>>>> e634e45e0abb75ec7702a424fcd4cd7b81fb8853

class SettingController extends Controller
{
    public function index()
    {
<<<<<<< HEAD
        $admin = Auth::guard('admin')->user();
        $appInfo = [
            'name' => config('app.name', 'DLK EMS'),
            'env' => config('app.env'),
            'timezone' => config('app.timezone'),
            'mail_mailer' => config('mail.default'),
            'mail_from_address' => config('mail.from.address'),
            'mail_from_name' => config('mail.from.name'),
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
        ];

        return view('admin.settings.index', compact('admin', 'appInfo'));
    }

    public function updateGeneral(Request $request)
    {
        $request->validate([
            'app_name' => 'required|string|max:100',
            'timezone' => 'required|string|max:60',
        ]);

        session([
            'ems_settings.app_name' => $request->app_name,
            'ems_settings.timezone' => $request->timezone,
        ]);

        return redirect()->route('admin.settings.index')->with('success', 'General settings updated successfully.');
    }

    public function updateMail(Request $request)
    {
        $request->validate([
            'mail_from_name' => 'required|string|max:100',
            'mail_from_address' => 'required|email|max:150',
        ]);

        session([
            'ems_settings.mail_from_name' => $request->mail_from_name,
            'ems_settings.mail_from_address' => $request->mail_from_address,
        ]);

        return redirect()->route('admin.settings.index')->with('success', 'Notification & mail preferences saved.');
    }

    public function backupDatabase()
    {
        Artisan::call('cache:clear');
        return redirect()->route('admin.settings.index')->with('success', 'Application cache cleared successfully.');
    }

    public function restoreDatabase()
    {
        return redirect()->route('admin.settings.index')->with('info', 'System restore is managed by the server administrator.');
=======
        return view('admin.settings.index');
>>>>>>> e634e45e0abb75ec7702a424fcd4cd7b81fb8853
    }
}
