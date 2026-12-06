@extends('layouts.app')

@section('title', 'Masuk - SIPINJAM')

@section('content')
<div class="max-w-md mx-auto mt-6 bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-8">
    <h1 class="text-xl font-bold text-slate-900">Masuk ke SIPINJAM</h1>
    <p class="text-sm text-slate-500 mt-1 mb-6">Gunakan akun kampus Anda untuk mengajukan atau mengelola peminjaman.</p>

    @if ($errors->any())
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700 space-y-1">
            @foreach ($errors->all() as $err)
                <div>{{ $err }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
            <input id="password" type="password" name="password" required
                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
        </div>

        <label class="inline-flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600">
            <span>Ingat saya</span>
        </label>

        <button type="submit"
                class="w-full rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm py-2.5 transition">
            Masuk
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:underline">Daftar di sini</a>
    </p>
</div>
@endsection
