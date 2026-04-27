@extends('layouts.public')

@section('title', 'Our Rooms & Suites - Luxury Hotel')
@section('meta_description', 'Browse our selection of luxury rooms and suites. Find the perfect accommodation for your stay.')

@section('content')
<!-- Header -->
<section class="pt-32 pb-20 bg-stone-900 text-white text-center">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl md:text-5xl font-bold mb-4 tracking-tight">Our Rooms & Suites</h1>
        <p class="text-stone-400 max-w-2xl mx-auto">Discover a world of refined elegance and unmatched comfort.</p>
    </div>
</section>

<!-- Filter/Search Bar (Optional but good for UX) -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 relative z-10">
    <div class="bg-white p-6 rounded-3xl shadow-xl flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center space-x-4">
            <span class="text-stone-400 text-xs font-bold uppercase tracking-widest">FILTER BY:</span>
            <select class="bg-stone-50 border-none rounded-xl text-sm font-medium focus:ring-amber-500">
                <option>All Types</option>
                <option>Deluxe</option>
                <option>Suites</option>
            </select>
        </div>
        <div class="text-stone-400 text-xs font-bold uppercase tracking-widest">
            SHOWING {{ $roomTypes->count() }} RESULTS
        </div>
    </div>
</div>

<!-- Rooms Grid -->
<section class="py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
            @foreach($roomTypes as $type)
            <div class="group bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl transition duration-500">
                <div class="relative h-72 overflow-hidden">
                    <img src="{{ $type->images[0] ?? '/images/rooms/deluxe.png' }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="{{ $type->name }}">
                    <div class="absolute top-4 left-4">
                        <span class="px-4 py-2 bg-stone-900 text-white text-[10px] font-bold rounded-full uppercase tracking-widest">
                            Available 🟢
                        </span>
                    </div>
                </div>
                <div class="p-8">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h2 class="text-2xl font-bold text-stone-900 mb-1">{{ $type->name }}</h2>
                            <p class="text-xs text-stone-400 font-medium uppercase tracking-widest">{{ $type->capacity }} GUESTS • 35m²</p>
                        </div>
                        <div class="text-right">
                            <span class="block text-2xl font-bold text-stone-900">${{ number_format($type->price_per_night) }}</span>
                            <span class="text-[10px] text-stone-400 font-bold uppercase">PER NIGHT</span>
                        </div>
                    </div>
                    
                    <p class="text-stone-500 text-sm mb-8 leading-relaxed line-clamp-3">
                        {{ $type->description }}
                    </p>
                    
                    <div class="flex items-center justify-between pt-6 border-t border-stone-100">
                        <div class="flex -space-x-2">
                            <!-- Amenities Icons or summary -->
                            @foreach(array_slice($type->amenities, 0, 3) as $amenity)
                                <div class="w-8 h-8 bg-stone-50 rounded-full border-2 border-white flex items-center justify-center text-[8px] font-bold text-stone-400" title="{{ $amenity }}">
                                    {{ substr($amenity, 0, 1) }}
                                </div>
                            @endforeach
                            @if(count($type->amenities) > 3)
                                <div class="w-8 h-8 bg-stone-50 rounded-full border-2 border-white flex items-center justify-center text-[8px] font-bold text-stone-400">
                                    +{{ count($type->amenities) - 3 }}
                                </div>
                            @endif
                        </div>
                        <a href="{{ route('rooms.show', $type->slug) }}" class="px-8 py-3 bg-stone-900 text-white text-xs font-bold rounded-full hover:bg-amber-600 transition uppercase tracking-widest">
                            Details
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
