@extends('layouts.app')
@section('title', 'Verifikasi OTP')

@section('content')
<div class="center-content" style="max-width: 400px; margin: 50px auto;">
    <h2 style="margin-bottom: 30px;">Verifikasi OTP</h2>

    @if (session('success'))
        <div class="alert" style="text-align: left; background-color: #2e7d32; color: #fff;">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error" style="text-align: left;">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('otp.verify.submit') }}" method="POST">
        @csrf
        <div style="font-size: 14px; color:#aaa; margin-bottom: 20px;">
            Kode 6-digit telah dikirimkan ke nomor <strong>{{ session('reset_phone') }}</strong>
        </div>
        <div class="form-group" style="text-align: left;">
            <input type="text" name="otp" required placeholder="Masukkan 6 digit OTP" maxlength="6" style="text-align: center; font-size: 24px; letter-spacing: 5px;">
        </div>
        <button type="submit" class="btn" style="margin-top: 30px;">Verifikasi</button>
    </form>
    
    <div class="text-small" style="margin-top: 20px;">
        <a href="{{ route('forgot.password') }}">Salah nomor? Kembali</a>
    </div>
</div>
@endsection
