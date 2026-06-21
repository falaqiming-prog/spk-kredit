@extends('layouts.app')

@section('title', 'Buat Akun')

@section('content')
    <h2>Buat Akun</h2>

    @if ($errors->any())
        <div class="alert alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('register.submit') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Nomor Telepon</label>
            <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="Contoh: 08123456789">
        </div>
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Masukkan nama Anda">
        </div>
        <div class="form-group">
            <label>Kata Sandi</label>
            <input type="password" name="password" required placeholder="Minimal 6 karakter">
        </div>
        <div class="form-group">
            <label>Konfirmasi Kata Sandi</label>
            <input type="password" name="password_confirmation" required placeholder="Ulangi kata sandi">
        </div>

        <button type="submit" class="btn" style="margin-top: 30px;">Daftar Sekarang</button>
    </form>

    <div class="text-small">
        Sudah punya akun? <a href="{{ route('login.step1') }}">Masuk disini</a>
    </div>
@endsection
