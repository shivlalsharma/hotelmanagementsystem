@extends('layouts.public')

@section('schema_data')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "Hotel",
  "name": "Hotel Luxury",
  "description": "Experience the pinnacle of luxury and comfort in the heart of the city.",
  "address": {
    "@@type": "PostalAddress",
    "streetAddress": "123 Luxury Avenue",
    "addressLocality": "Paradise City",
    "addressRegion": "PC",
    "postalCode": "12345",
    "addressCountry": "US"
  },
  "telephone": "+1-234-567-890",
  "starRating": {
    "@@type": "Rating",
    "ratingValue": "5"
  },
  "priceRange": "$$$"
}
</script>
@endsection

@section('content')
<!-- Hero Section -->
<section class="relative h-[90vh] overflow-hidden flex items-center">
    <!-- Video Background Placeholder -->
    <div class="absolute inset-0 z-0">
        <img src="/images/rooms/suite.png" class="w-full h-full object-cover" alt="Luxury Suite Background">
        <div class="absolute inset-0 bg-black/40"></div>
    </div>
    
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
        <h1 class="text-5xl md:text-7xl font-bold mb-6 tracking-tight animate-fade-in-up">
            Elevate Your <span class="text-amber-500">Stay</span>
        </h1>
        <p class="text-lg md:text-xl mb-12 text-stone-200 max-w-2xl mx-auto">
            Experience the fusion of modern luxury and timeless elegance in our curated selection of premium suites.
        </p>
        
        <!-- Booking Form Bar -->
        <div class="max-w-4xl mx-auto glass p-2 rounded-2xl md:rounded-full shadow-2xl">
            <form action="{{ route('rooms.index') }}" method="GET" class="flex flex-col md:flex-row items-center gap-2">
                <div class="w-full md:w-1/3 px-6 py-3 text-left">
                    <label class="block text-[10px] uppercase font-bold text-stone-500 mb-1">Check-in</label>
                    <input type="date" name="check_in" class="w-full border-none bg-transparent p-0 text-stone-900 focus:ring-0 text-sm font-medium" required>
                </div>
                <div class="w-full md:w-1/3 px-6 py-3 text-left md:border-l border-stone-200">
                    <label class="block text-[10px] uppercase font-bold text-stone-500 mb-1">Check-out</label>
                    <input type="date" name="check_out" class="w-full border-none bg-transparent p-0 text-stone-900 focus:ring-0 text-sm font-medium" required>
                </div>
                <div class="w-full md:w-1/4 px-6 py-3 text-left md:border-l border-stone-200">
                    <label class="block text-[10px] uppercase font-bold text-stone-500 mb-1">Guests</label>
                    <select name="guests" class="w-full border-none bg-transparent p-0 text-stone-900 focus:ring-0 text-sm font-medium">
                        <option value="1">1 Adult</option>
                        <option value="2" selected>2 Adults</option>
                        <option value="3">3 Adults</option>
                        <option value="4">4 Adults</option>
                    </select>
                </div>
                <button type="submit" class="w-full md:w-auto px-10 py-4 bg-stone-900 text-white rounded-full font-bold text-sm hover:bg-amber-600 transition shadow-lg">
                    CHECK AVAILABILITY
                </button>
            </form>
        </div>
    </div>
</section>

<!-- Highlights Section -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
            <div class="text-center p-8 rounded-3xl hover:bg-stone-50 transition duration-500">
                <div class="w-16 h-16 bg-stone-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                </div>
                <h3 class="text-xl font-bold mb-4">Premium Quality</h3>
                <p class="text-stone-500 text-sm leading-relaxed">Top-tier comfort with the finest linens and state-of-the-art room technology.</p>
            </div>
            <div class="text-center p-8 rounded-3xl hover:bg-stone-50 transition duration-500">
                <div class="w-16 h-16 bg-stone-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-xl font-bold mb-4">Prime Location</h3>
                <p class="text-stone-500 text-sm leading-relaxed">Situated in the vibrant heart of the city, just steps away from major landmarks.</p>
            </div>
            <div class="text-center p-8 rounded-3xl hover:bg-stone-50 transition duration-500">
                <div class="w-16 h-16 bg-stone-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <h3 class="text-xl font-bold mb-4">Secure & Private</h3>
                <p class="text-stone-500 text-sm leading-relaxed">Your safety and privacy are our highest priorities with 24/7 discrete security.</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Rooms -->
<section class="py-24 bg-stone-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-12">
            <div>
                <h2 class="text-3xl font-bold mb-4">Our Featured Suites</h2>
                <p class="text-stone-500 text-sm">Experience the best we have to offer.</p>
            </div>
            <a href="{{ route('rooms.index') }}" class="text-stone-900 font-bold text-sm border-b-2 border-amber-600 pb-1">VIEW ALL ROOMS</a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($roomTypes as $type)
            <div class="group bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl transition duration-500">
                <div class="relative h-64 overflow-hidden">
                    <img src="{{ $type->images[0] ?? '/images/rooms/deluxe.png' }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="{{ $type->name }}">
                    <div class="absolute top-4 left-4">
                        <span class="px-4 py-2 bg-white/90 glass text-[10px] font-bold rounded-full uppercase tracking-widest">FROM ${{ number_format($type->price_per_night) }}/NIGHT</span>
                    </div>
                </div>
                <div class="p-8">
                    <h3 class="text-xl font-bold mb-3">{{ $type->name }}</h3>
                    <p class="text-stone-500 text-sm mb-6 line-clamp-2">{{ $type->description }}</p>
                    <div class="flex items-center justify-between">
                        <div class="flex space-x-4 text-stone-400">
                            <span class="flex items-center text-xs"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg> {{ $type->capacity }} Guests</span>
                            <span class="flex items-center text-xs"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg> 35m²</span>
                        </div>
                        <a href="{{ route('rooms.show', $type->slug) }}" class="w-10 h-10 bg-stone-100 rounded-full flex items-center justify-center hover:bg-stone-900 hover:text-white transition group-hover:bg-amber-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-24 bg-stone-900 text-white text-center relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-full h-full bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-amber-600 via-transparent to-transparent"></div>
    </div>
    <div class="relative z-10 max-w-4xl mx-auto px-4">
        <h2 class="text-4xl font-bold mb-8 tracking-tight">Ready for an Unforgettable Experience?</h2>
        <p class="text-stone-400 mb-12 max-w-2xl mx-auto">Book your stay today and enjoy exclusive benefits, flexible cancellations, and the best price guarantee.</p>
        <a href="{{ route('rooms.index') }}" class="inline-block px-12 py-5 bg-amber-600 text-white font-bold rounded-full hover:bg-amber-700 transition shadow-xl shadow-amber-900/20">BOOK YOUR SUITE NOW</a>
    </div>
</section>
@endsection
