<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function showLogin($key = null)
    {
        // magic key hanya aktif di production
        // if (app()->environment('production')) {
        //     $magicKey = env('MAGIC_LOGIN_KEY');

        //     if (
        //         !hash_equals(
        //             $magicKey,
        //             $key ?? session('magic_login_key')
        //         )
        //     ) {
        //         abort(404); // stealth
        //     }

        //     // simpan biar gak kirim terus
        //     session(['magic_login_key' => $magicKey]);
        // }

        if (session('admin_logged_in')) {
            return redirect()->route('admin.setting.setting_page');
        }

        // return view('landing.auth.login', [
        //     'key' => $key,
        // ]);
        return view('admin.auth.login');
    }


    public function login(Request $request, $key = null)
    {
        // if (app()->environment('production')) {
        //     if (
        //         !hash_equals(
        //             env('MAGIC_LOGIN_KEY'),
        //             $key ?? session('magic_login_key')
        //         )
        //     ) {
        //         abort(404);
        //     }
        // }

        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Email atau password salah');
        }

        $request->session()->regenerate();

        Auth::login($user);

        session([
            'admin_logged_in' => true,
            'admin_id' => $user->id,
            'admin_name' => $user->name,
        ]);

        return redirect()->route('admin.dashboard_page');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route(
            'admin.show_login',
            // app()->environment('production') ? env('MAGIC_LOGIN_KEY') : null
        );
    }
}
