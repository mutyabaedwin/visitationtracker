<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Crypt;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
            'photo' => 'nullable|image|max:5120',
            'camera_capture' => 'nullable|string',
            'remember' => 'nullable',
        ]);

        // Check built-in config admin first
        if ($request->username === config('app.admin_user') && $request->password === config('app.admin_pass')) {
            session(['is_admin' => true]);
            session(['admin_name' => $request->username]);

            // First check if a persisted default admin photo exists
            $defaultPhotoFile = storage_path('app/admin_default_photo.txt');
            if (file_exists($defaultPhotoFile)) {
                $stored = trim(file_get_contents($defaultPhotoFile));
                if (!empty($stored)) {
                        // use a relative storage path so the current host/port is used by the browser
                        session(['admin_photo' => '/storage/' . $stored]);
                    }
            }

            // allow uploaded file photo at login to override
                if ($request->hasFile('photo')) {
                $path = $request->file('photo')->store('admins', 'public');
                session(['admin_photo' => '/storage/' . $path]);
                // persist for future logins
                file_put_contents($defaultPhotoFile, $path);
            }

            // allow camera capture (base64) at login
            if ($request->filled('camera_capture')) {
                $imageData = $request->input('camera_capture');
                if (strpos($imageData, ',') !== false) {
                    $imageData = explode(',', $imageData)[1];
                }
                $imageBinary = base64_decode($imageData);
                if ($imageBinary !== false) {
                    $filename = 'admins/' . uniqid() . '.jpg';
                    \Illuminate\Support\Facades\Storage::disk('public')->put($filename, $imageBinary);
                    session(['admin_photo' => '/storage/' . $filename]);
                    file_put_contents($defaultPhotoFile, $filename);
                }
            }

            $resp = redirect()->intended(route('residents.create'));
            if ($request->filled('remember')) {
                Cookie::queue(cookie('remember_admin', Crypt::encryptString($request->username), 60 * 24 * 30));
            }
            return $resp;
        }

        // Check DB admins first
        $dbAdmin = Admin::where('username', $request->username)->first();
        if ($dbAdmin && Hash::check($request->password, $dbAdmin->password)) {
            session(['is_admin' => true]);
            session(['admin_name' => $dbAdmin->username]);
            if (!empty($dbAdmin->photo)) {
                session(['admin_photo' => '/storage/' . $dbAdmin->photo]);
            }
            if ($request->hasFile('photo')) {
                $path = $request->file('photo')->store('admins', 'public');
                session(['admin_photo' => '/storage/' . $path]);
            }
            $resp = redirect()->intended(route('residents.create'));
            if ($request->filled('remember')) {
                Cookie::queue(cookie('remember_admin', Crypt::encryptString($dbAdmin->username), 60 * 24 * 30));
            }
            return $resp;
        }

        // Fall back to custom admins stored in storage/app/admins.json for compatibility
        $adminsPath = storage_path('app/admins.json');
        if (file_exists($adminsPath)) {
            $admins = json_decode(file_get_contents($adminsPath), true) ?? [];
            foreach ($admins as $a) {
                if ($a['username'] === $request->username && password_verify($request->password, $a['password'])) {
                    session(['is_admin' => true]);
                    session(['admin_name' => $a['username']]);
                    if (!empty($a['photo'])) {
                        session(['admin_photo' => '/storage/' . $a['photo']]);
                    }
                    // allow uploaded photo at login to override
                    if ($request->hasFile('photo')) {
                        $path = $request->file('photo')->store('admins', 'public');
                        session(['admin_photo' => asset('storage/' . $path)]);
                    }
                    $resp = redirect()->intended(route('residents.create'));
                    if ($request->filled('remember')) {
                        Cookie::queue(cookie('remember_admin', Crypt::encryptString($a['username']), 60 * 24 * 30));
                    }
                    return $resp;
                }
            }
        }

        return back()->withErrors(['Invalid credentials']);
    }

    public function logout()
    {
        session()->forget('is_admin');
        session()->forget('admin_photo');
        session()->forget('admin_name');
        // also remove remember cookie
        \Illuminate\Support\Facades\Cookie::queue(\Illuminate\Support\Facades\Cookie::forget('remember_admin'));
        return redirect()->route('login');
    }

    // show forgot password form
    public function showForgot()
    {
        return view('auth.forgot');
    }

    // handle forgot password (simple informational flow)
    public function sendForgot(Request $request)
    {
        $request->validate([
            'identity' => 'required|string'
        ]);

        $identity = $request->input('identity');
        $admin = Admin::where('username', $identity)->orWhere('email', $identity)->first();

        // For now we don't send a real reset email. Show a generic message to avoid leaking existence.
        return redirect()->route('login')->with('success', 'If an account exists for that identity, password reset instructions have been sent.');
    }
}
