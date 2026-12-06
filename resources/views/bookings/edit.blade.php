@extends('layouts.app')

@section('title', 'Edit Pengajuan - SIPINJAM')

@section('content')
<div class="max-w-2xl mx-auto bg-white border border-slate-200 rounded-2xl p-6 sm:p-8">
    <h1 class="text-xl font-bold text-slate-900 mb-6">Edit Pengajuan Peminjaman</h1>

    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('bookings.update', $booking) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="room_id" class="block text-sm font-semibold text-slate-700 mb-1">Pilih Ruangan</label>
            <select id="room_id" name="room_id" required
                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                @foreach ($rooms as $room)
                    <option value="{{ $room->id }}" @selected((int) old('room_id', $booking->room_id) === $room->id)>
                        {{ $room->name }} - kapasitas {{ $room->capacity }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="activity_name" class="block text-sm font-semibold text-slate-700 mb-1">Nama Kegiatan</label>
            <input id="activity_name" type="text" name="activity_name"
                   value="{{ old('activity_name', $booking->activity_name) }}" required
                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="booking_date" class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Peminjaman</label>
                <input id="booking_date" type="date" name="booking_date"
                       value="{{ old('booking_date', $booking->booking_date?->format('Y-m-d')) }}" required
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>

            <div>
                <label for="start_time" class="block text-sm font-semibold text-slate-700 mb-1">Jam Mulai</label>
                <input id="start_time" type="time" name="start_time"
                       value="{{ old('start_time', $booking->start_time) }}" required
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>

            <div>
                <label for="end_time" class="block text-sm font-semibold text-slate-700 mb-1">Jam Selesai</label>
                <input id="end_time" type="time" name="end_time"
                       value="{{ old('end_time', $booking->end_time) }}" required
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label for="participants" class="block text-sm font-semibold text-slate-700 mb-1">Jumlah Peserta</label>
            <input id="participants" type="number" name="participants" min="1"
                   value="{{ old('participants', $booking->participants) }}" required
                   class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
        </div>

        <div>
            <label for="notes" class="block text-sm font-semibold text-slate-700 mb-1">Keperluan / Catatan</label>
            <textarea id="notes" name="notes" rows="3"
                      class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">{{ old('notes', $booking->notes) }}</textarea>
        </div>

        <div>
            <label for="supporting_document" class="block text-sm font-semibold text-slate-700 mb-1">
                Ganti Dokumen Pendukung (Opsional, PDF/JPG/PNG maks. 5 MB)
            </label>
            @if ($booking->supporting_document_name)
                <p class="text-xs text-slate-500 mb-1">File saat ini: {{ $booking->supporting_document_name }}</p>
            @endif
            <input type="file" id="supporting_document" name="supporting_document" accept=".pdf,image/png,image/jpeg"
                   class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700">
        </div>

        <div class="pt-2 flex gap-3">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold">
                Perbarui Pengajuan
            </button>
            <a href="{{ route('bookings.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
