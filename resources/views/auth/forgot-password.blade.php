@extends('layouts.app')
@section('title', 'Lupa Kata Sandi')

@section('content')
<div class="center-content" style="max-width: 400px; margin: 50px auto;">
    <h2 style="margin-bottom: 30px;">Lupa Kata Sandi</h2>

    @if ($errors->any())
        <div class="alert alert-error" style="text-align: left;">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('forgot.password.submit') }}" method="POST">
        @csrf
        <div class="form-group" style="text-align: left;">
            <label>Masukkan Nomor Telepon Anda</label>
            <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="Contoh: 08123456789">
        </div>
        <button type="submit" class="btn" style="margin-top: 30px;">Kirim Kode OTP</button>
    </form>
    
    <div class="text-small" style="margin-top: 20px;">
        <a href="{{ route('welcome') }}">Kembali ke halaman masuk</a>
    </div>
</div>
@endsection
