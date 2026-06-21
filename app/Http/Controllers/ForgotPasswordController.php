<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Otp;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class ForgotPasswordController extends Controller
{
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|exists:users,phone'
        ], [
            'phone.exists' => 'Nomor telepon tidak terdaftar di sistem.'
        ]);

        $otpCode = rand(100000, 999999);
        
        // Hapus OTP lama untuk nomor ini
        Otp::where('phone', $request->phone)->delete();

        // Simpan OTP baru (expire dalam 5 menit)
        Otp::create([
            'phone' => $request->phone,
            'otp' => (string) $otpCode,
            'expires_at' => now()->addMinutes(5)
        ]);

        // Simulasi pengiriman SMS
        Log::info("SIMULASI SMS: Kode OTP untuk {$request->phone} adalah {$otpCode}");
        
        Session::put('reset_phone', $request->phone);
        
        // Karena tidak pakai SMS asli, OTP ditampilkan via flash alert sebagai simulasi cepat sesuai request user.
        return redirect()->route('otp.verify')->with('success', "Kode OTP telah dikirim ke nomor Anda. (SIMULASI SMS: Gunakan kode {$otpCode})");
    }

    public function showVerifyForm()
    {
        if (!Session::has('reset_phone')) {
            return redirect()->route('forgot.password');
        }
        return view('auth.verify-otp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required|digits:6']);
        $phone = Session::get('reset_phone');

        $otpRecord = Otp::where('phone', $phone)
                        ->where('otp', $request->otp)
                        ->where('expires_at', '>', now())
                        ->first();

        if (!$otpRecord) {
            return back()->withErrors(['otp' => 'Kode OTP salah atau sudah kadaluarsa.']);
        }

        Session::put('otp_verified', true);
        return redirect()->route('password.reset');
    }

    public function showResetForm()
    {
        if (!Session::has('otp_verified')) {
            return redirect()->route('forgot.password');
        }
        return view('auth.reset-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed'
        ]);

        $phone = Session::get('reset_phone');
        $user = User::where('phone', $phone)->first();
        
        if ($user) {
            $user->update([
                'password' => Hash::make($request->password)
            ]);
        }

        // Cleanup
        Otp::where('phone', $phone)->delete();
        Session::forget(['reset_phone', 'otp_verified']);

        return redirect()->route('welcome')->with('modal', 'login_step1')->with('success', 'Kata sandi berhasil diatur ulang. Silakan masuk dengan kata sandi baru Anda.');
    }
}
