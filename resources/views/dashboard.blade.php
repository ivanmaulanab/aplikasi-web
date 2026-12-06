@extends('layouts.app')

@section('title', 'Dashboard - SIPINJAM')

@section('content')
<div class="space-y-6">
    <div class="bg-white border border-slate-200 rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                {{ $user->isAdmin() ? 'Dashboard Pengelola Fasilitas' : 'Dashboard Peminjam' }}
            </h1>
            <p class="text-sm text-slate-600 mt-1">
                Halo, <span class="font-semibold text-slate-900">{{ $user->name }}</span>
                ({{ $user->roleLabel() }})
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('bookings.create') }}"
               class="inline-flex items-center px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">
                + Ajukan Peminjaman
            </a>
            @if ($user->isAdmin())
                <a href="{{ route('rooms.create') }}"
                   class="inline-flex items-center px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition">
                    + Tambah Ruangan
                </a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Pengajuan</p>
            <p class="text-3xl font-bold text-slate-900 mt-2">{{ $total }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-amber-600">Menunggu</p>
            <p class="text-3xl font-bold text-amber-700 mt-2">{{ $pending }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-emerald-600">Disetujui</p>
            <p class="text-3xl font-bold text-emerald-700 mt-2">{{ $approved }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-blue-600">Ruang Tersedia</p>
            <p class="text-3xl font-bold text-blue-700 mt-2">{{ $availableRooms }} / {{ $totalRooms }}</p>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-base font-bold text-slate-900">Pengajuan Terbaru</h2>
            <a href="{{ route('bookings.index') }}" class="text-sm font-semibold text-blue-600 hover:underline">Lihat Semua</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3 font-semibold">Kegiatan</th>
                        <th class="px-6 py-3 font-semibold">Ruangan</th>
                        <th class="px-6 py-3 font-semibold">Tanggal</th>
                        <th class="px-6 py-3 font-semibold">Waktu</th>
                        <th class="px-6 py-3 font-semibold">Status</th>
                        <th class="px-6 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($recentBookings as $booking)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-3 font-medium text-slate-900">{{ $booking->activity_name }}</td>
                            <td class="px-6 py-3 text-slate-600">{{ $booking->room->name ?? '-' }}</td>
                            <td class="px-6 py-3 text-slate-600">{{ $booking->booking_date?->format('d/m/Y') }}</td>
                            <td class="px-6 py-3 text-slate-600">{{ $booking->start_time }} - {{ $booking->end_time }}</td>
                            <td class="px-6 py-3"><x-status-badge :status="$booking->status" /></td>
                            <td class="px-6 py-3 text-right">
                                <a href="{{ route('bookings.show', $booking) }}" class="text-blue-600 font-semibold hover:underline">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">Belum ada pengajuan peminjaman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
