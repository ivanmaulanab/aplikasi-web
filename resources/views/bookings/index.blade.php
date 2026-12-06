@extends('layouts.app')

@section('title', 'Daftar Pengajuan Peminjaman - SIPINJAM')

@section('content')
<div class="space-y-6">
    <div class="bg-white border border-slate-200 rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Daftar Pengajuan Peminjaman</h1>
            <p class="text-sm text-slate-500 mt-1">Pantau status, lihat detail, atau kelola pengajuan peminjaman ruang.</p>
        </div>

        <a href="{{ route('bookings.create') }}"
           class="inline-flex items-center px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">
            + Input Peminjaman Baru
        </a>
    </div>

    <div class="flex flex-wrap gap-2">
        @foreach (['' => 'Semua', 'pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'cancelled' => 'Dibatalkan'] as $key => $label)
            <a href="{{ route('bookings.index', $key ? ['status' => $key] : []) }}"
               class="px-3 py-1.5 rounded-xl text-xs font-semibold border {{ request('status', '') === $key ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3 font-semibold">Kegiatan</th>
                        <th class="px-6 py-3 font-semibold">Ruang</th>
                        <th class="px-6 py-3 font-semibold">Pemohon</th>
                        <th class="px-6 py-3 font-semibold">Tanggal</th>
                        <th class="px-6 py-3 font-semibold">Waktu</th>
                        <th class="px-6 py-3 font-semibold">Status</th>
                        <th class="px-6 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($bookings as $booking)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-4 font-semibold text-slate-900">{{ $booking->activity_name }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $booking->room->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $booking->user?->name ?? $booking->borrower_name ?? '-' }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $booking->booking_date?->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $booking->start_time }} - {{ $booking->end_time }}</td>
                            <td class="px-6 py-4">
                                <x-status-badge :status="$booking->status" />
                            </td>
                            <td class="px-6 py-4 text-right space-x-1 whitespace-nowrap">
                                <a href="{{ route('bookings.show', $booking) }}"
                                   class="inline-flex items-center px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                    Detail
                                </a>

                                @can('review', $booking)
                                    @if ($booking->status === 'pending')
                                        <form action="{{ route('bookings.approve', $booking) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700">
                                                Setujui
                                            </button>
                                        </form>
                                        <form action="{{ route('bookings.reject', $booking) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-amber-600 text-white text-xs font-semibold hover:bg-amber-700">
                                                Tolak
                                            </button>
                                        </form>
                                    @endif
                                @endcan

                                @can('update', $booking)
                                    <a href="{{ route('bookings.edit', $booking) }}"
                                       class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-blue-50 text-blue-700 text-xs font-semibold hover:bg-blue-100">
                                        Edit
                                    </a>
                                @endcan

                                @can('cancel', $booking)
                                    <form action="{{ route('bookings.cancel', $booking) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold hover:bg-slate-200">
                                            Batalkan
                                        </button>
                                    </form>
                                @endcan

                                @can('delete', $booking)
                                    <form action="{{ route('bookings.destroy', $booking) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Hapus pengajuan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-red-50 text-red-700 text-xs font-semibold hover:bg-red-100">
                                            Hapus
                                        </button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-slate-500">Belum ada pengajuan peminjaman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
