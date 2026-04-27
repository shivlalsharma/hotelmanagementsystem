<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-6">Your Bookings</h3>
                    
                    @if(session('success'))
                        <div class="mb-8 text-green-600 text-sm font-bold bg-green-50 p-4 rounded-xl border border-green-100">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Categorized Sections -->
                    <div class="space-y-12">
                        <!-- Currently Staying -->
                        <section>
                            <h4 class="text-xs font-bold uppercase tracking-widest text-amber-600 mb-4 flex items-center">
                                <span class="w-2 h-2 bg-amber-600 rounded-full mr-2 animate-pulse"></span>
                                Currently Staying
                            </h4>
                            <div class="bg-stone-50 rounded-3xl p-1 border border-stone-100">
                                @if($categorized['staying']->count() > 0)
                                    @include('partials.booking-table', ['bookings' => $categorized['staying'], 'showCancel' => false])
                                @else
                                    <div class="px-6 py-12 text-center text-stone-400 italic text-xs font-medium">
                                        You are not currently staying in any room.
                                    </div>
                                @endif
                            </div>
                        </section>

                        <!-- Upcoming Holidays -->
                        <section>
                            <h4 class="text-xs font-bold uppercase tracking-widest text-stone-400 mb-4">Upcoming Holidays</h4>
                            <div class="bg-white rounded-3xl p-1 border border-stone-100 shadow-sm">
                                @include('partials.booking-table', ['bookings' => $categorized['upcoming'], 'showCancel' => true])
                            </div>
                        </section>

                        <!-- Past Holidays -->
                        <section>
                            <h4 class="text-xs font-bold uppercase tracking-widest text-stone-400 mb-4">Departed Holidays</h4>
                            <div class="bg-white rounded-3xl p-1 border border-stone-100 shadow-sm opacity-75">
                                @include('partials.booking-table', ['bookings' => $categorized['past'], 'showCancel' => false])
                            </div>
                        </section>

                        <!-- Cancellation History -->
                        <section>
                            <h4 class="text-xs font-bold uppercase tracking-widest text-red-400 mb-4">Cancellation History</h4>
                            <div class="bg-white rounded-3xl p-1 border border-stone-100 shadow-sm opacity-75">
                                @include('partials.booking-table', ['bookings' => $categorized['cancelled'], 'showCancel' => false])
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
