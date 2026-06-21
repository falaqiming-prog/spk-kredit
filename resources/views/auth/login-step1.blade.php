@extends('layouts.app')

@section('title', 'Masuk - Langkah 1')

@section('content')
    <h2>Masuk</h2>

    @if (session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.step1.submit') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Nomor Telepon</label>
            <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="Masukkan nomor telepon Anda">
        </div>

        <button type="submit" class="btn" style="margin-top: 30px;">Berikutnya</button>
    </form>

    <div class="text-small">
        Belum punya akun? <a href="{{ route('register') }}">Buat Akun</a>
    </div>
@endsection
