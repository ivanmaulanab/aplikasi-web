@extends('layouts.app')

@section('title', 'Daftar Ruangan - SIPINJAM')

@section('content')
<div class="space-y-6">
    <div class="bg-white border border-slate-200 rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Daftar Ruangan Kampus</h1>
            <p class="text-sm text-slate-500 mt-1">Lihat kapasitas, fasilitas, dan jadwal ketersediaan ruang sebelum mengajukan peminjaman.</p>
        </div>

        @if (auth()->check() && auth()->user()->isAdmin())
            <a href="{{ route('rooms.create') }}"
               class="inline-flex items-center px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">
                + Tambah Ruangan
            </a>
        @endif
    </div>

    <form action="{{ route('rooms.index') }}" method="GET" class="bg-white border border-slate-200 rounded-2xl p-4 flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari nama ruang, lokasi, atau fasilitas..."
               class="flex-1 rounded-xl border border-slate-300 px-3 py-2 text-sm">
        <select name="status" class="rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
            <option value="">Semua Status</option>
            <option value="available" @selected(request('status') === 'available')>Tersedia</option>
            <option value="unavailable" @selected(request('status') === 'unavailable')>Tidak Tersedia</option>
        </select>
        <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold">
            Filter
        </button>
    </form>

    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3 font-semibold">Nama Ruangan</th>
                        <th class="px-6 py-3 font-semibold">Kapasitas</th>
                        <th class="px-6 py-3 font-semibold">Lokasi</th>
                        <th class="px-6 py-3 font-semibold">Fasilitas</th>
                        <th class="px-6 py-3 font-semibold">Status</th>
                        <th class="px-6 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($rooms as $room)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-4 font-semibold text-slate-900">
                                <a href="{{ route('rooms.show', $room) }}" class="hover:text-blue-600">
                                    {{ $room->name }}
                                </a>
                            </td>
                            <td class="px-6 py-4 text-slate-700">{{ $room->capacity }} Orang</td>
                            <td class="px-6 py-4 text-slate-600">{{ $room->location }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $room->facilities ?: '-' }}</td>
                            <td class="px-6 py-4">
                                <x-status-badge :status="$room->is_available ? 'available' : 'unavailable'" />
                            </td>
                            <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('rooms.show', $room) }}"
                                   class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                    Detail
                                </a>

                                @auth
                                    @if ($room->is_available)
                                        <a href="{{ route('bookings.create', ['room_id' => $room->id]) }}"
                                           class="inline-flex items-center px-3 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700">
                                            Ajukan
                                        </a>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}"
                                       class="inline-flex items-center px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 text-xs font-semibold hover:bg-blue-100">
                                        Masuk untuk Ajukan
                                    </a>
                                @endauth

                                @if (auth()->check() && auth()->user()->isAdmin())
                                    <a href="{{ route('rooms.edit', $room) }}"
                                       class="inline-flex items-center px-3 py-1.5 rounded-lg bg-amber-50 text-amber-800 text-xs font-semibold hover:bg-amber-100">
                                        Edit
                                    </a>
                                    <form action="{{ route('rooms.destroy', $room) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Hapus ruangan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center px-3 py-1.5 rounded-lg bg-red-50 text-red-700 text-xs font-semibold hover:bg-red-100">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">Belum ada data ruangan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
