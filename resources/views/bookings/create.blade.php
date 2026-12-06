@extends('layouts.app')

@section('title', 'Ajukan Peminjaman - SIPINJAM')

@section('content')
<div class="max-w-2xl mx-auto bg-white border border-slate-200 rounded-2xl p-6 sm:p-8">
    <h1 class="text-xl font-bold text-slate-900 mb-6">Tambah Peminjaman Ruangan</h1>

    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-semibold mb-1">Terjadi kesalahan:</p>
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('bookings.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div>
            <label for="room_id" class="block text-sm font-semibold text-slate-700 mb-1">Pilih Ruangan</label>
            <select name="room_id" id="room_id" required
                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">-- Pilih Ruangan --</option>
                @foreach ($rooms as $room)
                    <option value="{{ $room->id }}"
                            @selected((int) old('room_id', $selectedRoomId ?? 0) === $room->id)>
                        {{ $room->name }} - Kapasitas {{ $room->capacity }} orang ({{ $room->location }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="activity_name" class="block text-sm font-semibold text-slate-700 mb-1">Nama Kegiatan</label>
            <input type="text" id="activity_name" name="activity_name" value="{{ old('activity_name') }}"
                   placeholder="Contoh: Rapat Koordinasi Organisasi" required
                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="booking_date" class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Peminjaman</label>
                <input type="date" id="booking_date" name="booking_date"
                       value="{{ old('booking_date', now()->toDateString()) }}"
                       min="{{ now()->toDateString() }}" required
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>

            <div>
                <label for="start_time" class="block text-sm font-semibold text-slate-700 mb-1">Jam Mulai</label>
                <input type="time" id="start_time" name="start_time" value="{{ old('start_time') }}" required
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>

            <div>
                <label for="end_time" class="block text-sm font-semibold text-slate-700 mb-1">Jam Selesai</label>
                <input type="time" id="end_time" name="end_time" value="{{ old('end_time') }}" required
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label for="participants" class="block text-sm font-semibold text-slate-700 mb-1">Jumlah Peserta</label>
            <input type="number" id="participants" name="participants" value="{{ old('participants') }}"
                   min="1" placeholder="Contoh: 25" required
                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>

        <div>
            <label for="notes" class="block text-sm font-semibold text-slate-700 mb-1">Keperluan / Catatan</label>
            <textarea id="notes" name="notes" rows="3" placeholder="Jelaskan keperluan atau kebutuhan peralatan tambahan..."
                      class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('notes') }}</textarea>
        </div>

        <div>
            <label for="supporting_document" class="block text-sm font-semibold text-slate-700 mb-1">Surat Pendukung / Dokumen Persyaratan (Opsional, PDF/JPG/PNG maks. 5 MB)</label>
            <input type="file" id="supporting_document" name="supporting_document" accept=".pdf,image/png,image/jpeg"
                   class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700">
        </div>

        <div class="pt-2 flex gap-3">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold">
                Simpan Pengajuan
            </button>
            <a href="{{ route('bookings.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
