@extends('layouts.app')

@section('title', 'Daftar Akun - SIPINJAM')

@section('content')
<div class="max-w-lg mx-auto mt-4 bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-8">
    <h1 class="text-xl font-bold text-slate-900">Registrasi Akun SIPINJAM</h1>
    <p class="text-sm text-slate-500 mt-1 mb-6">Buat akun peminjam untuk mahasiswa, dosen, atau staf kampus.</p>

    @if ($errors->any())
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700 space-y-1">
            @foreach ($errors->all() as $err)
                <div>{{ $err }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <div>
            <label for="name" class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required
                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
            </div>

            <div>
                <label for="role" class="block text-sm font-semibold text-slate-700 mb-1">Peran Kampus</label>
                <select id="role" name="role"
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white focus:border-blue-500 focus:outline-none">
                    <option value="mahasiswa" @selected(old('role', 'mahasiswa') === 'mahasiswa')>Mahasiswa</option>
                    <option value="dosen" @selected(old('role') === 'dosen')>Dosen</option>
                    <option value="staf" @selected(old('role') === 'staf')>Staf Kampus</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="nim" class="block text-sm font-semibold text-slate-700 mb-1">NIM / NIP (Opsional)</label>
                <input id="nim" type="text" name="nim" value="{{ old('nim') }}"
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
            </div>

            <div>
                <label for="no_telp" class="block text-sm font-semibold text-slate-700 mb-1">No. Telepon (Opsional)</label>
                <input id="no_telp" type="text" name="no_telp" value="{{ old('no_telp') }}"
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
                <input id="password" type="password" name="password" required
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
            </div>
        </div>

        <button type="submit"
                class="w-full rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm py-2.5 transition">
            Daftar
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:underline">Masuk</a>
    </p>
</div>
@endsection
