<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Services\FileStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class BookingController extends Controller
{
    public function __construct(private readonly FileStorageService $storage)
    {
    }

    public function index(Request $request)
    {
        $query = Booking::with(['room', 'user', 'reviewer'])->latest();

        if (! $request->user()->isAdmin()) {
            $query->where('user_id', $request->user()->id);
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $bookings = $query->get();

        return view('bookings.index', compact('bookings'));
    }

    public function create(Request $request)
    {
        $rooms = Room::where('is_available', true)->orderBy('name')->get();
        $selectedRoomId = $request->integer('room_id');

        return view('bookings.create', compact('rooms', 'selectedRoomId'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateBooking($request);
        $room = Room::findOrFail($validated['room_id']);

        if (! $room->is_available) {
            return back()->withErrors([
                'room_id' => 'Ruangan yang dipilih sedang tidak tersedia untuk peminjaman.',
            ])->withInput();
        }

        if ($validated['participants'] > $room->capacity) {
            return back()->withErrors([
                'participants' => 'Jumlah peserta melebihi kapasitas ruangan ('.$room->capacity.' orang).',
            ])->withInput();
        }

        if ($this->hasScheduleConflict($validated)) {
            return back()->withErrors([
                'start_time' => 'Jadwal bertabrakan dengan pengajuan yang sudah ada.',
            ])->withInput();
        }

        if ($request->hasFile('supporting_document')) {
            $file = $request->file('supporting_document');
            $validated['supporting_document_path'] = $this->storage->storePrivate($file, 'bookings/documents');
            $validated['supporting_document_name'] = $file->getClientOriginalName();
        }

        unset($validated['supporting_document']);
        $validated['user_id'] = $request->user()->id;
        $validated['borrower_name'] = ($validated['borrower_name'] ?? null) ?: $request->user()->name;
        $validated['status'] = Booking::STATUS_PENDING;

        Booking::create($validated);

        return redirect()->route('bookings.index')->with('success', 'Pengajuan peminjaman berhasil disimpan.');
    }

    public function show(Booking $booking)
    {
        Gate::authorize('view', $booking);
        $booking->load(['room', 'user', 'reviewer']);

        return view('bookings.show', compact('booking'));
    }

    public function edit(Booking $booking)
    {
        Gate::authorize('update', $booking);

        $rooms = Room::orderBy('name')->get();

        return view('bookings.edit', compact('booking', 'rooms'));
    }

    public function update(Request $request, Booking $booking)
    {
        Gate::authorize('update', $booking);

        $validated = $this->validateBooking($request);
        $room = Room::findOrFail($validated['room_id']);

        if (! $room->is_available && $room->id !== $booking->room_id) {
            return back()->withErrors([
                'room_id' => 'Ruangan yang dipilih sedang tidak tersedia untuk peminjaman.',
            ])->withInput();
        }

        if ($validated['participants'] > $room->capacity) {
            return back()->withErrors([
                'participants' => 'Jumlah peserta melebihi kapasitas ruangan ('.$room->capacity.' orang).',
            ])->withInput();
        }

        if ($this->hasScheduleConflict($validated, $booking->id)) {
            return back()->withErrors([
                'start_time' => 'Jadwal bertabrakan dengan pengajuan yang sudah ada.',
            ])->withInput();
        }

        if ($request->hasFile('supporting_document')) {
            $this->storage->deletePrivate($booking->supporting_document_path);
            $file = $request->file('supporting_document');
            $validated['supporting_document_path'] = $this->storage->storePrivate($file, 'bookings/documents');
            $validated['supporting_document_name'] = $file->getClientOriginalName();
        }

        unset($validated['supporting_document']);
        $validated['borrower_name'] = ($validated['borrower_name'] ?? null) ?: $booking->borrower_name ?: $request->user()->name;

        $booking->update($validated);

        return redirect()->route('bookings.index')->with('success', 'Pengajuan berhasil diperbarui.');
    }

    public function cancel(Booking $booking)
    {
        Gate::authorize('cancel', $booking);

        $booking->update([
            'status' => Booking::STATUS_CANCELLED,
            'cancelled_at' => now(),
        ]);

        return back()->with('success', 'Pengajuan peminjaman berhasil dibatalkan.');
    }

    public function destroy(Booking $booking)
    {
        Gate::authorize('delete', $booking);

        $this->storage->deletePrivate($booking->supporting_document_path);
        $booking->delete();

        return redirect()->route('bookings.index')->with('success', 'Pengajuan berhasil dihapus.');
    }

    public function approve(Request $request, Booking $booking)
    {
        Gate::authorize('review', $booking);

        $approvedConflict = Booking::where('room_id', $booking->room_id)
            ->where('id', '!=', $booking->id)
            ->whereDate('booking_date', $booking->booking_date->toDateString())
            ->where('status', Booking::STATUS_APPROVED)
            ->where(function ($q) use ($booking) {
                $q->where('start_time', '<', $booking->end_time)
                    ->where('end_time', '>', $booking->start_time);
            })
            ->exists();

        if ($approvedConflict) {
            return back()->with('error', 'Tidak dapat menyetujui karena sudah ada jadwal lain yang disetujui pada waktu tersebut.');
        }

        $booking->update([
            'status' => Booking::STATUS_APPROVED,
            'rejection_reason' => null,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Pengajuan disetujui.');
    }

    public function reject(Request $request, Booking $booking)
    {
        Gate::authorize('review', $booking);

        $validated = $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $booking->update([
            'status' => Booking::STATUS_REJECTED,
            'rejection_reason' => $validated['rejection_reason'] ?? null,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Pengajuan ditolak.');
    }

    public function downloadDocument(Booking $booking)
    {
        Gate::authorize('view', $booking);
        abort_unless($booking->supporting_document_path, 404, 'Dokumen pendukung tidak tersedia.');

        return $this->storage->downloadPrivate(
            $booking->supporting_document_path,
            $booking->supporting_document_name,
        );
    }

    private function validateBooking(Request $request): array
    {
        return $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'borrower_name' => ['nullable', 'string', 'max:150'],
            'activity_name' => ['required', 'string', 'max:200'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
            'end_time' => ['required', 'regex:/^\d{2}:\d{2}(:\d{2})?$/', 'after:start_time'],
            'participants' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'supporting_document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
        ], [
            'booking_date.after_or_equal' => 'Tanggal peminjaman minimal hari ini.',
            'end_time.after' => 'Jam selesai harus lebih akhir daripada jam mulai.',
            'supporting_document.mimes' => 'Dokumen pendukung harus berformat PDF, JPG, atau PNG.',
            'supporting_document.max' => 'Ukuran dokumen pendukung maksimal 4 MB.',
        ]);
    }

    private function hasScheduleConflict(array $validated, ?int $ignoreBookingId = null): bool
    {
        return Booking::where('room_id', $validated['room_id'])
            ->when($ignoreBookingId !== null, fn ($q) => $q->where('id', '!=', $ignoreBookingId))
            ->whereDate('booking_date', $validated['booking_date'])
            ->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_APPROVED])
            ->where(function ($q) use ($validated) {
                $q->where('start_time', '<', $validated['end_time'])
                    ->where('end_time', '>', $validated['start_time']);
            })
            ->exists();
    }
}
