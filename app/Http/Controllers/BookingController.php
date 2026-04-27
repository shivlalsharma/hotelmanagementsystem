<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Cancellation;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingConfirmation;

class BookingController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $today = Carbon::today();

        $bookings = $user->bookings()->with('room.roomType')->latest()->get();

        $categorized = [
            'upcoming' => $bookings->where('check_in', '>', $today)->where('status', 'confirmed'),
            'staying' => $bookings->where('check_in', '<=', $today)->where('check_out', '>=', $today)->where('status', 'confirmed'),
            'past' => $bookings->where('check_out', '<', $today)->where('status', 'confirmed'),
            'cancelled' => $bookings->where('status', 'cancelled'),
        ];

        return view('dashboard', compact('categorized'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
        ]);

        $roomTypeId = $request->room_type_id;
        $checkIn = $request->check_in;
        $checkOut = $request->check_out;

        // Dynamic Availability Calculation
        $availableRoom = Room::where('room_type_id', $roomTypeId)
            ->where('status', 'available')
            ->whereDoesntHave('bookings', function ($query) use ($checkIn, $checkOut) {
                $query->where(function ($q) use ($checkIn, $checkOut) {
                    $q->where('check_in', '<', $checkOut)
                      ->where('check_out', '>', $checkIn);
                })->where('status', '!=', 'cancelled');
            })
            ->first();

        if (!$availableRoom) {
            return back()->withErrors(['availability' => 'No rooms available for the selected dates.']);
        }

        $roomType = RoomType::find($roomTypeId);
        $days = Carbon::parse($checkIn)->diffInDays(Carbon::parse($checkOut));
        $totalPrice = $days * $roomType->price_per_night;

        $booking = Booking::create([
            'user_id' => auth()->id(),
            'room_id' => $availableRoom->id,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'total_price' => $totalPrice,
            'status' => 'confirmed',
            'payment_status' => 'paid', // Simulating successful payment
        ]);

        // Send Confirmation Email
        Mail::to(auth()->user())->send(new BookingConfirmation($booking));

        return redirect()->route('dashboard')->with('success', 'Booking confirmed successfully!');
    }

    public function cancel(Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        if ($booking->status === 'cancelled') {
            return back()->withErrors(['cancel' => 'Booking is already cancelled.']);
        }

        $now = Carbon::now();
        $checkIn = Carbon::parse($booking->check_in);
        $hoursUntilCheckIn = $now->diffInHours($checkIn, false);

        $refundAmount = 0;
        $fee = 0;

        if ($hoursUntilCheckIn < 12) {
            $refundAmount = 0;
        } elseif ($hoursUntilCheckIn >= 12 && $hoursUntilCheckIn <= 24) {
            $refundAmount = $booking->total_price * 0.5;
        } else {
            $refundAmount = $booking->total_price;
            // Apply $5 fee if long term (more than 3 days)
            $days = Carbon::parse($booking->check_in)->diffInDays(Carbon::parse($booking->check_out));
            if ($days > 3) {
                $fee = 5;
                $refundAmount -= $fee;
            }
        }

        DB::transaction(function () use ($booking, $refundAmount) {
            $booking->update(['status' => 'cancelled', 'payment_status' => 'refunded']);
            
            Cancellation::create([
                'booking_id' => $booking->id,
                'refund_amount' => $refundAmount,
                'reason' => 'User cancelled booking',
                'cancelled_at' => now(),
            ]);
        });

        return back()->with('success', 'Booking cancelled. Refund amount: $' . number_format($refundAmount, 2));
    }
}
