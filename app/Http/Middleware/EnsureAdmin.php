<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Crypt;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('is_admin')) {
            // Try to restore from a remember cookie
            $token = Cookie::get('remember_admin');
            if ($token) {
                try {
                    $username = Crypt::decryptString($token);
                    $dbAdmin = \App\Models\Admin::where('username', $username)->first();
                    if ($dbAdmin) {
                        session(['is_admin' => true, 'admin_name' => $dbAdmin->username]);
                        if (!empty($dbAdmin->photo)) {
                            session(['admin_photo' => asset('storage/' . $dbAdmin->photo)]);
                        }
                        return $next($request);
                    }
                } catch (\Exception $e) {
                    // invalid token: fall through to redirect
                }
            }

            return redirect()->route('login');
        }

        return $next($request);
    }
}
