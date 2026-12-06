<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Services\FileStorageService;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function __construct(private readonly FileStorageService $storage)
    {
    }

    public function index(Request $request)
    {
        $query = Room::query()->latest();

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('facilities', 'like', "%{$search}%");
            });
        }

        if ($request->query('status') === 'available') {
            $query->where('is_available', true);
        } elseif ($request->query('status') === 'unavailable') {
            $query->where('is_available', false);
        }

        $rooms = $query->get();

        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('rooms.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateRoom($request);
        $validated['is_available'] = $request->boolean('is_available');

        if ($request->hasFile('image')) {
            $validated['image_path'] = $this->storage->storePublic($request->file('image'), 'rooms');
        }

        unset($validated['image']);
        Room::create($validated);

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Ruangan berhasil ditambahkan.');
    }

    public function show(Room $room)
    {
        $upcomingBookings = $room->bookings()
            ->whereDate('booking_date', '>=', now()->toDateString())
            ->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_APPROVED])
            ->orderBy('booking_date')
            ->orderBy('start_time')
            ->take(10)
            ->get();

        $imageUrl = $this->storage->publicUrl($room->image_path);

        return view('rooms.show', compact('room', 'upcomingBookings', 'imageUrl'));
    }

    public function edit(Room $room)
    {
        $imageUrl = $this->storage->publicUrl($room->image_path);

        return view('rooms.edit', compact('room', 'imageUrl'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $this->validateRoom($request);
        $validated['is_available'] = $request->boolean('is_available');

        if ($request->hasFile('image')) {
            $this->storage->deletePublic($room->image_path);
            $validated['image_path'] = $this->storage->storePublic($request->file('image'), 'rooms');
        }

        unset($validated['image']);
        $room->update($validated);

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Ruangan berhasil diperbarui.');
    }

    public function destroy(Room $room)
    {
        $this->storage->deletePublic($room->image_path);
        $room->delete();

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Ruangan berhasil dihapus.');
    }

    private function validateRoom(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1', 'max:10000'],
            'location' => ['required', 'string', 'max:255'],
            'facilities' => ['nullable', 'string', 'max:2000'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
