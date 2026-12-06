@extends('layouts.app')

@section('title', 'Profil Saya - SIPINJAM')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white border border-slate-200 rounded-2xl p-6">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4 pb-6 border-b border-slate-200">
            @if ($avatarUrl)
                <img src="{{ $avatarUrl }}" alt="Foto Profil {{ $user->name }}"
                     class="w-16 h-16 rounded-2xl object-cover border border-slate-200">
            @else
                <div class="w-16 h-16 rounded-2xl bg-blue-100 text-blue-700 font-bold text-xl flex items-center justify-center">
                    {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                </div>
            @endif

            <div>
                <h1 class="text-xl font-bold text-slate-900">{{ $user->name }}</h1>
                <p class="text-sm text-slate-500">{{ $user->email }} &middot; {{ $user->roleLabel() }}</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700 space-y-1">
                @foreach ($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-4">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>

                <div>
                    <label for="nim" class="block text-sm font-semibold text-slate-700 mb-1">NIM / NIP</label>
                    <input id="nim" type="text" name="nim" value="{{ old('nim', $user->nim) }}"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>

                <div>
                    <label for="no_telp" class="block text-sm font-semibold text-slate-700 mb-1">No. Telepon</label>
                    <input id="no_telp" type="text" name="no_telp" value="{{ old('no_telp', $user->no_telp) }}"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>

                <div>
                    <label for="prodi" class="block text-sm font-semibold text-slate-700 mb-1">Program Studi / Unit</label>
                    <input id="prodi" type="text" name="prodi" value="{{ old('prodi', $user->prodi) }}"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>

                <div>
                    <label for="fakultas" class="block text-sm font-semibold text-slate-700 mb-1">Fakultas</label>
                    <input id="fakultas" type="text" name="fakultas" value="{{ old('fakultas', $user->fakultas) }}"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div>
                <label for="avatar" class="block text-sm font-semibold text-slate-700 mb-1">Foto Profil (JPG/PNG/WEBP, maks. 2 MB)</label>
                <input id="avatar" type="file" name="avatar" accept="image/png,image/jpeg,image/webp"
                       class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            </div>

            <div class="pt-2">
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">
                    Simpan Perubahan Profil
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-6">
        <h2 class="text-base font-bold text-slate-900 mb-4">Ubah Password</h2>
        <form action="{{ route('profile.password') }}" method="POST" class="space-y-4 max-w-md">
            @csrf
            @method('PUT')
            <div>
                <label for="current_password" class="block text-sm font-semibold text-slate-700 mb-1">Password Saat Ini</label>
                <input id="current_password" type="password" name="current_password" required
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label for="new_password" class="block text-sm font-semibold text-slate-700 mb-1">Password Baru</label>
                <input id="new_password" type="password" name="password" required
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label for="new_password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1">Konfirmasi Password Baru</label>
                <input id="new_password_confirmation" type="password" name="password_confirmation" required
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition">
                Perbarui Password
            </button>
        </form>
    </div>
</div>
@endsection
