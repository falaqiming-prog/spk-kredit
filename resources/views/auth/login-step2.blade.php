@extends('layouts.app')

@section('title', 'Masuk - Langkah 2')

@section('content')
    <div style="text-align: center; margin-bottom: 20px;">
        <div style="width: 60px; height: 60px; background-color: #333; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 24px; font-weight: bold; margin-bottom: 10px;">
            {{ substr($user->name, 0, 1) }}
        </div>
        <div style="font-size: 16px;">{{ $user->name }}</div>
        <div style="font-size: 13px; color: #888;">{{ $user->phone }}</div>
    </div>

    @if ($errors->any())
        <div class="alert alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.step2.submit') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Kata Sandi</label>
            <input type="password" name="password" required placeholder="Masukkan kata sandi akun" autofocus>
        </div>

        <button type="submit" class="btn" style="margin-top: 30px;">Masuk Sekarang</button>
    </form>
    
    <div class="text-small" style="margin-top: 20px;">
        <a href="{{ route('login.step1') }}">Bukan Anda? Ganti akun</a>
    </div>
@endsection
