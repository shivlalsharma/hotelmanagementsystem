<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Admin Command Center') }}
            </h2>
            <div class="flex space-x-4">
                <a href="{{ route('admin.bookings') }}" class="text-xs font-bold uppercase tracking-widest text-stone-500 hover:text-stone-900 transition">Bookings</a>
                <a href="{{ route('admin.rooms') }}" class="text-xs font-bold uppercase tracking-widest text-stone-500 hover:text-stone-900 transition">Rooms</a>
                <a href="{{ route('admin.users') }}" class="text-xs font-bold uppercase tracking-widest text-stone-500 hover:text-stone-900 transition">Users</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-stone-100">
                    <p class="text-xs font-bold text-stone-400 uppercase tracking-widest mb-2">Total Revenue</p>
                    <p class="text-3xl font-bold text-stone-900">${{ number_format($stats['total_revenue'], 2) }}</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-stone-100">
                    <p class="text-xs font-bold text-stone-400 uppercase tracking-widest mb-2">Total Bookings</p>
                    <p class="text-3xl font-bold text-stone-900">{{ $stats['total_bookings'] }}</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-stone-100">
                    <p class="text-xs font-bold text-stone-400 uppercase tracking-widest mb-2">Active Guests</p>
                    <p class="text-3xl font-bold text-amber-600">{{ $stats['active_guests'] }}</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-stone-100">
                    <p class="text-xs font-bold text-stone-400 uppercase tracking-widest mb-2">Cancellations</p>
                    <p class="text-3xl font-bold text-red-600">{{ $stats['cancellations'] }}</p>
                </div>
            </div>

            <!-- Recent Bookings -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-stone-100">
                <div class="p-8">
                    <h3 class="text-lg font-bold mb-6">Recent Bookings</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-xs font-bold uppercase text-stone-400 border-b">
                                    <th class="pb-4">Guest</th>
                                    <th class="pb-4">Room Type</th>
                                    <th class="pb-4">Stay</th>
                                    <th class="pb-4">Amount</th>
                                    <th class="pb-4">Status</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm">
                                @foreach($stats['recent_bookings'] as $booking)
                                <tr class="border-b last:border-0">
                                    <td class="py-4">
                                        <p class="font-bold text-stone-900">{{ $booking->user->name }}</p>
                                        <p class="text-[10px] text-stone-400">{{ $booking->user->email }}</p>
                                    </td>
                                    <td class="py-4">{{ $booking->room->roomType->name }}</td>
                                    <td class="py-4">{{ \Carbon\Carbon::parse($booking->check_in)->format('M d') }} - {{ \Carbon\Carbon::parse($booking->check_out)->format('M d') }}</td>
                                    <td class="py-4 font-bold">${{ number_format($booking->total_price, 2) }}</td>
                                    <td class="py-4">
                                        <span class="px-2 py-1 rounded-full text-[10px] font-bold uppercase {{ $booking->status == 'confirmed' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                            {{ $booking->status }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
