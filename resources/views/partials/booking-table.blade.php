<div class="overflow-x-auto">
    <table class="w-full text-left">
        <thead>
            <tr class="text-[10px] font-bold uppercase text-stone-400 border-b border-stone-100">
                <th class="px-6 py-4">Room</th>
                <th class="px-6 py-4">Dates</th>
                <th class="px-6 py-4">Total</th>
                <th class="px-6 py-4">Status</th>
                @if($showCancel)
                <th class="px-6 py-4 text-right">Action</th>
                @endif
            </tr>
        </thead>
        <tbody class="text-sm">
            @forelse($bookings as $booking)
            <tr class="border-b border-stone-50 last:border-0 hover:bg-stone-50/50 transition">
                <td class="px-6 py-6">
                    <div class="font-bold text-stone-900">{{ $booking->room->roomType->name }}</div>
                    <div class="text-[10px] text-stone-400 uppercase tracking-tighter">Unit: {{ $booking->room->room_number }}</div>
                </td>
                <td class="px-6 py-6">
                    <div class="text-stone-600 font-medium">
                        {{ \Carbon\Carbon::parse($booking->check_in)->format('d M') }} - {{ \Carbon\Carbon::parse($booking->check_out)->format('d M, Y') }}
                    </div>
                    <div class="text-[10px] text-stone-400 font-bold uppercase">
                        {{ \Carbon\Carbon::parse($booking->check_in)->diffInDays(\Carbon\Carbon::parse($booking->check_out)) }} Nights
                    </div>
                </td>
                <td class="px-6 py-6 font-bold text-stone-900">${{ number_format($booking->total_price, 2) }}</td>
                <td class="px-6 py-6">
                    <span class="px-2.5 py-1 rounded-full text-[9px] font-bold uppercase tracking-widest {{ $booking->status == 'confirmed' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $booking->status }}
                    </span>
                </td>
                @if($showCancel)
                <td class="px-6 py-6 text-right">
                    @if($booking->status == 'confirmed')
                    <form action="{{ route('bookings.cancel', $booking->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this booking?')">
                        @csrf
                        <button type="submit" class="text-[10px] font-bold text-red-600 hover:text-red-800 uppercase tracking-widest">Cancel Booking</button>
                    </form>
                    @endif
                </td>
                @endif
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-12 text-center text-stone-400 italic text-xs">No records found for this category.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
