<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manage Rooms') }}
            </h2>
            <button class="px-6 py-2 bg-stone-900 text-white text-xs font-bold rounded-full uppercase">Add Room</button>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-stone-100">
                <div class="p-8">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-xs font-bold uppercase text-stone-400 border-b">
                                <th class="pb-4">Room Number</th>
                                <th class="pb-4">Type</th>
                                <th class="pb-4">Status</th>
                                <th class="pb-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            @foreach($rooms as $room)
                            <tr class="border-b last:border-0">
                                <td class="py-4 font-bold">{{ $room->room_number }}</td>
                                <td class="py-4">{{ $room->roomType->name }}</td>
                                <td class="py-4">
                                    <span class="px-2 py-1 rounded-full text-[10px] font-bold uppercase {{ $room->status == 'available' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                                        {{ $room->status }}
                                    </span>
                                </td>
                                <td class="py-4 text-right">
                                    <button class="text-stone-400 hover:text-stone-900 mr-4 font-bold text-xs uppercase">Edit</button>
                                    <button class="text-red-400 hover:text-red-700 font-bold text-xs uppercase">Delete</button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
