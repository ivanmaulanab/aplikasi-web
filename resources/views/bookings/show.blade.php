@extends('layouts.app')

@section('title', 'Detail Peminjaman - SIPINJAM')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <a href="{{ route('bookings.index') }}" class="text-sm font-semibold text-blue-600 hover:underline">&larr; Kembali ke Daftar Pengajuan</a>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3 pb-4 border-b border-slate-200">
            <div>
                <h1 class="text-xl font-bold text-slate-900">{{ $booking->activity_name }}</h1>
                <p class="text-sm text-slate-500 mt-1">
                    Pemohon: {{ $booking->user?->name ?? $booking->borrower_name ?? '-' }}
                </p>
            </div>
            <x-status-badge :status="$booking->status" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-slate-50 rounded-xl p-4 text-sm">
            <div>
                <p class="text-xs font-semibold uppercase text-slate-500">Ruangan</p>
                <p class="font-semibold text-slate-900 mt-1">{{ $booking->room->name ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase text-slate-500">Tanggal Peminjaman</p>
                <p class="font-semibold text-slate-900 mt-1">{{ $booking->booking_date?->format('d/m/Y') }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase text-slate-500">Waktu</p>
                <p class="font-semibold text-slate-900 mt-1">{{ $booking->start_time }} - {{ $booking->end_time }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase text-slate-500">Jumlah Peserta</p>
                <p class="font-semibold text-slate-900 mt-1">{{ $booking->participants }} orang</p>
            </div>
            <div class="sm:col-span-2">
                <p class="text-xs font-semibold uppercase text-slate-500">Keperluan / Catatan</p>
                <p class="text-slate-800 mt-1">{{ $booking->notes ?: '-' }}</p>
            </div>

            @if ($booking->supporting_document_path)
                <div class="sm:col-span-2">
                    <p class="text-xs font-semibold uppercase text-slate-500">Dokumen Pendukung</p>
                    <a href="{{ route('bookings.document', $booking) }}"
                       class="inline-flex items-center mt-1 text-blue-600 font-semibold hover:underline">
                        Unduh {{ $booking->supporting_document_name ?: 'Dokumen Pendukung' }}
                    </a>
                </div>
            @endif

            @if ($booking->rejection_reason)
                <div class="sm:col-span-2 rounded-xl border border-red-200 bg-red-50 p-3">
                    <p class="text-xs font-semibold uppercase text-red-700">Alasan Penolakan</p>
                    <p class="text-sm text-red-800 mt-1">{{ $booking->rejection_reason }}</p>
                </div>
            @endif
        </div>

        @can('review', $booking)
            @if ($booking->status === 'pending')
                <div class="border-t border-slate-200 pt-4 space-y-3">
                    <h2 class="text-sm font-bold text-slate-900">Tinjauan Pengelola</h2>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <form action="{{ route('bookings.approve', $booking) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
                                Setujui Pengajuan
                            </button>
                        </form>

                        <form action="{{ route('bookings.reject', $booking) }}" method="POST" class="flex-1 flex gap-2">
                            @csrf
                            @method('PATCH')
                            <input type="text" name="rejection_reason" placeholder="Alasan penolakan (opsional)"
                                   class="flex-1 rounded-xl border border-slate-300 px-3 py-2 text-sm">
                            <button type="submit"
                                    class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold">
                                Tolak
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        @endcan

        <div class="flex flex-wrap gap-3 pt-2">
            @can('update', $booking)
                <a href="{{ route('bookings.edit', $booking) }}"
                   class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold">
                    Edit Pengajuan
                </a>
            @endcan

            @can('cancel', $booking)
                <form action="{{ route('bookings.cancel', $booking) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="px-4 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-800 text-sm font-semibold">
                        Batalkan Pengajuan
                    </button>
                </form>
            @endcan
        </div>
    </div>
</div>
@endsection
