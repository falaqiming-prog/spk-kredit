<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showWelcome()
    {
        if (Auth::check()) {
            return Auth::user()->role === 'admin' ? redirect()->route('admin.dashboard') : redirect()->route('nasabah.dashboard');
        }
        $user = null;
        if (Session::has('login_phone')) {
            $user = User::where('phone', Session::get('login_phone'))->first();
        }
        return view('welcome', compact('user'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'phone' => 'required|unique:users',
            'name' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->phone . '@nasabah.spk',
            'password' => Hash::make($request->password),
            'role' => 'nasabah'
        ]);

        return redirect()->route('welcome')->with('modal', 'login_step1')->with('success', 'Akun berhasil dibuat. Silakan masuk.');
    }

    public function processLoginStep1(Request $request)
    {
        $request->validate(['phone' => 'required']);
        
        $user = User::where('phone', $request->phone)->first();
        if (!$user) {
            return back()->with('modal', 'login_step1')->withErrors(['phone' => 'Nomor telepon tidak ditemukan.'])->withInput();
        }

        Session::put('login_phone', $user->phone);
        return redirect()->route('welcome')->with('modal', 'login_step2');
    }

    public function processLoginStep2(Request $request)
    {
        $request->validate(['password' => 'required']);
        $phone = Session::get('login_phone');

        if (Auth::attempt(['phone' => $phone, 'password' => $request->password])) {
            Session::forget('login_phone');
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('nasabah.dashboard');
        }

        return back()->with('modal', 'login_step2')->withErrors(['password' => 'Kata sandi yang Anda masukkan salah.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
