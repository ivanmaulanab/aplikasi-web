@extends('layouts.app')

@section('title', 'Tambah Ruangan - SIPINJAM')

@section('content')
<div class="max-w-2xl mx-auto bg-white border border-slate-200 rounded-2xl p-6 sm:p-8">
    <h1 class="text-xl font-bold text-slate-900 mb-6">Tambah Ruangan</h1>

    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('rooms.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-semibold text-slate-700 mb-1">Nama Ruangan</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required
                   placeholder="Contoh: Ruang Kelas A"
                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="capacity" class="block text-sm font-semibold text-slate-700 mb-1">Kapasitas</label>
                <input type="number" id="capacity" name="capacity" value="{{ old('capacity') }}" min="1" required
                       placeholder="Contoh: 50"
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>

            <div>
                <label for="location" class="block text-sm font-semibold text-slate-700 mb-1">Lokasi</label>
                <input type="text" id="location" name="location" value="{{ old('location') }}" required
                       placeholder="Contoh: Gedung Teknik Lt. 3"
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label for="facilities" class="block text-sm font-semibold text-slate-700 mb-1">Fasilitas</label>
            <textarea id="facilities" name="facilities" rows="2" placeholder="Contoh: Proyektor, AC, WiFi"
                      class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('facilities') }}</textarea>
        </div>

        <div>
            <label for="description" class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi (Opsional)</label>
            <textarea id="description" name="description" rows="2"
                      class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('description') }}</textarea>
        </div>

        <div>
            <label for="image" class="block text-sm font-semibold text-slate-700 mb-1">Foto Ruangan (Opsional, JPG/PNG/WEBP maks. 2 MB)</label>
            <input type="file" id="image" name="image" accept="image/png,image/jpeg,image/webp"
                   class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700">
        </div>

        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_available" value="1" @checked(old('is_available', true)) class="rounded border-slate-300 text-blue-600">
            <span>Ruangan tersedia untuk dipinjam</span>
        </label>

        <div class="pt-2 flex gap-3">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold">
                Simpan Ruangan
            </button>
            <a href="{{ route('rooms.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
