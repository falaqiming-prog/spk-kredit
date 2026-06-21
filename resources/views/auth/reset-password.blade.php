@extends('layouts.app')
@section('title', 'Reset Kata Sandi')

@section('content')
<div class="center-content" style="max-width: 400px; margin: 50px auto;">
    <h2 style="margin-bottom: 30px;">Ubah Kata Sandi</h2>

    @if ($errors->any())
        <div class="alert alert-error" style="text-align: left;">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('password.reset.submit') }}" method="POST">
        @csrf
        <div class="form-group" style="text-align: left;">
            <label>Kata Sandi Baru</label>
            <input type="password" name="password" required placeholder="Minimal 6 karakter" autofocus>
        </div>
        <div class="form-group" style="text-align: left; margin-bottom: 30px;">
            <label>Konfirmasi Kata Sandi Baru</label>
            <input type="password" name="password_confirmation" required placeholder="Ulangi kata sandi">
        </div>
        <button type="submit" class="btn" style="margin-top: 30px;">Simpan Kata Sandi</button>
    </form>
</div>
@endsection
