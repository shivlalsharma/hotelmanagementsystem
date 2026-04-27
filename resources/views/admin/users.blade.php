<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('User Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-xs font-bold uppercase text-stone-400 border-b">
                                <th class="pb-4">Name</th>
                                <th class="pb-4">Email</th>
                                <th class="pb-4">Bookings</th>
                                <th class="pb-4">Joined</th>
                                <th class="pb-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            @foreach($users as $user)
                            <tr class="border-b last:border-0">
                                <td class="py-4 font-bold">{{ $user->name }}</td>
                                <td class="py-4 text-stone-500">{{ $user->email }}</td>
                                <td class="py-4">
                                    <span class="bg-stone-100 px-2 py-1 rounded text-[10px] font-bold">{{ $user->bookings_count }} Bookings</span>
                                </td>
                                <td class="py-4 text-stone-400">{{ $user->created_at->format('M d, Y') }}</td>
                                <td class="py-4 text-right">
                                    <button class="text-stone-400 hover:text-stone-900 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>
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
