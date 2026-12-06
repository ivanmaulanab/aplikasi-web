@extends('layouts.app')

@section('title', 'Detail Ruangan - SIPINJAM')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <a href="{{ route('rooms.index') }}" class="text-sm font-semibold text-blue-600 hover:underline">&larr; Kembali ke Daftar Ruangan</a>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
        @if ($imageUrl)
            <img src="{{ $imageUrl }}" alt="Foto {{ $room->name }}" class="w-full h-64 object-cover border-b border-slate-200">
        @endif

        <div class="p-6 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">{{ $room->name }}</h1>
                    <p class="text-sm text-slate-500 mt-1">{{ $room->location }}</p>
                </div>
                <x-status-badge :status="$room->is_available ? 'available' : 'unavailable'" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-slate-50 rounded-xl p-4 text-sm">
                <div>
                    <p class="text-slate-500 text-xs font-semibold uppercase">Kapasitas</p>
                    <p class="font-semibold text-slate-900 mt-1">{{ $room->capacity }} orang</p>
                </div>
                <div>
                    <p class="text-slate-500 text-xs font-semibold uppercase">Fasilitas</p>
                    <p class="font-semibold text-slate-900 mt-1">{{ $room->facilities ?: '-' }}</p>
                </div>
                @if ($room->description)
                    <div class="sm:col-span-2">
                        <p class="text-slate-500 text-xs font-semibold uppercase">Deskripsi</p>
                        <p class="text-slate-700 mt-1">{{ $room->description }}</p>
                    </div>
                @endif
            </div>

            <div class="flex flex-wrap gap-3">
                @auth
                    @if ($room->is_available)
                        <a href="{{ route('bookings.create', ['room_id' => $room->id]) }}"
                           class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">
                            Ajukan Peminjaman Ruang Ini
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}"
                       class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">
                        Masuk untuk Mengajukan Peminjaman
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-base font-bold text-slate-900">Jadwal Terpakai / Menunggu Persetujuan</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3 font-semibold">Tanggal</th>
                        <th class="px-6 py-3 font-semibold">Waktu</th>
                        <th class="px-6 py-3 font-semibold">Kegiatan</th>
                        <th class="px-6 py-3 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($upcomingBookings as $booking)
                        <tr>
                            <td class="px-6 py-3 text-slate-700">{{ $booking->booking_date?->format('d/m/Y') }}</td>
                            <td class="px-6 py-3 text-slate-700">{{ $booking->start_time }} - {{ $booking->end_time }}</td>
                            <td class="px-6 py-3 font-medium text-slate-900">{{ $booking->activity_name }}</td>
                            <td class="px-6 py-3"><x-status-badge :status="$booking->status" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-6 text-center text-slate-500">Belum ada jadwal peminjaman aktif pada ruangan ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
