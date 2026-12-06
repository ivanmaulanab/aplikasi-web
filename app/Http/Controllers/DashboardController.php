<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $baseQuery = $user->isAdmin() ? Booking::query() : $user->bookings();

        $total = (clone $baseQuery)->count();
        $pending = (clone $baseQuery)->where('status', Booking::STATUS_PENDING)->count();
        $approved = (clone $baseQuery)->where('status', Booking::STATUS_APPROVED)->count();
        $rejected = (clone $baseQuery)->where('status', Booking::STATUS_REJECTED)->count();
        $cancelled = (clone $baseQuery)->where('status', Booking::STATUS_CANCELLED)->count();

        $totalRooms = Room::count();
        $availableRooms = Room::where('is_available', true)->count();

        $recentBookings = (clone $baseQuery)
            ->with(['room', 'user'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'user',
            'total',
            'pending',
            'approved',
            'rejected',
            'cancelled',
            'totalRooms',
            'availableRooms',
            'recentBookings',
        ));
    }
}
