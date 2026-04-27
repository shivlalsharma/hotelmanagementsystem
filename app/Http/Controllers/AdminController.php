<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Cancellation;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'total_bookings' => Booking::count(),
            'total_revenue' => Booking::where('payment_status', 'paid')->sum('total_price'),
            'cancellations' => Cancellation::count(),
            'active_guests' => Booking::where('check_in', '<=', now())->where('check_out', '>=', now())->where('status', 'confirmed')->count(),
            'recent_bookings' => Booking::with('user', 'room.roomType')->latest()->take(5)->get(),
        ];
        
        return view('admin.dashboard', compact('stats'));
    }

    public function rooms()
    {
        $rooms = Room::with('roomType')->get();
        $roomTypes = RoomType::all();
        return view('admin.rooms', compact('rooms', 'roomTypes'));
    }

    public function users()
    {
        $users = \App\Models\User::withCount('bookings')->latest()->get();
        return view('admin.users', compact('users'));
    }

    public function bookings()
    {
        $bookings = Booking::with('user', 'room.roomType')->latest()->paginate(20);
        return view('admin.bookings', compact('bookings'));
    }

    public function storeRoom(Request $request)
    {
        $request->validate([
            'room_number' => 'required|unique:rooms,room_number',
            'room_type_id' => 'required|exists:room_types,id',
            'status' => 'required|in:available,booked,maintenance',
        ]);

        Room::create($request->all());

        return back()->with('success', 'Room added successfully.');
    }

    public function deleteRoom(Room $room)
    {
        $room->delete();
        return back()->with('success', 'Room deleted successfully.');
    }
}
