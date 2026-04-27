<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Global Booking Log') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-xs font-bold uppercase text-stone-400 border-b">
                                <th class="pb-4">Customer</th>
                                <th class="pb-4">Room</th>
                                <th class="pb-4">Stay</th>
                                <th class="pb-4">Status</th>
                                <th class="pb-4">Price</th>
                                <th class="pb-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            @foreach($bookings as $booking)
                            <tr class="border-b last:border-0 hover:bg-stone-50 transition">
                                <td class="py-6">
                                    <div class="font-bold">{{ $booking->user->name }}</div>
                                    <div class="text-[10px] text-stone-400 uppercase tracking-tighter">{{ $booking->user->email }}</div>
                                </td>
                                <td class="py-6">
                                    <div class="text-stone-900 font-medium">{{ $booking->room->roomType->name }}</div>
                                    <div class="text-[10px] text-stone-400 uppercase tracking-tighter">Room {{ $booking->room->room_number }}</div>
                                </td>
                                <td class="py-6">
                                    <div class="text-stone-600">
                                        {{ $booking->check_in }} - {{ $booking->check_out }}
                                    </div>
                                </td>
                                <td class="py-6">
                                    <span class="px-2 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest {{ $booking->status == 'confirmed' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $booking->status }}
                                    </span>
                                </td>
                                <td class="py-6 font-bold text-stone-900">${{ number_format($booking->total_price, 2) }}</td>
                                <td class="py-6 text-right">
                                    <a href="#" class="text-xs font-bold text-stone-400 hover:text-stone-900 uppercase">View Details</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-8">
                        {{ $bookings->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
