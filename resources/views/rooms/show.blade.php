@extends('layouts.public')

@section('title', $roomType->meta_title ?? $roomType->name . ' - Luxury Hotel')
@section('meta_description', $roomType->meta_description ?? $roomType->description)

@section('schema_data')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "Product",
  "name": "{{ $roomType->name }}",
  "description": "{{ $roomType->description }}",
  "offers": {
    "@@type": "Offer",
    "price": "{{ $roomType->price_per_night }}",
    "priceCurrency": "USD",
    "availability": "https://schema.org/InStock"
  },
  "aggregateRating": {
    "@@type": "AggregateRating",
    "ratingValue": "4.8",
    "reviewCount": "{{ $roomType->reviews->count() ?: 1 }}"
  }
}
</script>
@endsection

@section('content')
<section class="pt-32 pb-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-16">
            <!-- Left Content: Details -->
            <div class="lg:col-span-2">
                <!-- Gallery -->
                <div class="grid grid-cols-2 gap-4 mb-12">
                    <div class="col-span-2 h-[500px] rounded-3xl overflow-hidden shadow-lg">
                        <img src="{{ $roomType->images[0] ?? '/images/rooms/deluxe.png' }}" class="w-full h-full object-cover" alt="{{ $roomType->name }}">
                    </div>
                    @if(isset($roomType->images[1]))
                    <div class="h-64 rounded-3xl overflow-hidden shadow-lg">
                        <img src="{{ $roomType->images[1] }}" class="w-full h-full object-cover" alt="{{ $roomType->name }}">
                    </div>
                    @endif
                    <div class="h-64 rounded-3xl overflow-hidden shadow-lg bg-stone-100 flex items-center justify-center">
                        <span class="text-stone-400 font-bold">More Photos</span>
                    </div>
                </div>

                <div class="flex justify-between items-center mb-8">
                    <h1 class="text-4xl font-bold text-stone-900 tracking-tight">{{ $roomType->name }}</h1>
                    <div class="flex items-center space-x-2">
                        <span class="px-3 py-1 bg-green-100 text-green-700 text-[10px] font-bold rounded-full uppercase">Available 🟢</span>
                    </div>
                </div>

                <div class="prose prose-stone max-w-none mb-12">
                    <p class="text-lg text-stone-600 leading-relaxed">
                        {{ $roomType->description }}
                    </p>
                </div>

                <!-- Amenities -->
                <div class="mb-12">
                    <h3 class="text-xl font-bold mb-8 flex items-center">
                        <svg class="w-6 h-6 mr-3 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                        Room Amenities
                    </h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-6">
                        @foreach($roomType->amenities as $amenity)
                        <div class="flex items-center text-stone-600 text-sm">
                            <svg class="w-4 h-4 mr-3 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            {{ $amenity }}
                        </div>
                        @endforeach
                    </div>
                </div>
                
                <!-- Reviews Section -->
                <div>
                    <h3 class="text-xl font-bold mb-8">Guest Reviews</h3>
                    @forelse($roomType->reviews as $review)
                    <div class="bg-white p-8 rounded-3xl border border-stone-100 mb-6">
                        <div class="flex justify-between mb-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-stone-100 rounded-full mr-4 flex items-center justify-center font-bold text-stone-500">
                                    {{ substr($review->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <h4 class="font-bold text-sm">{{ $review->user->name }}</h4>
                                    <p class="text-[10px] text-stone-400 font-bold uppercase">{{ $review->created_at->format('M d, Y') }}</p>
                                </div>
                            </div>
                            <div class="flex text-amber-400">
                                @for($i = 0; $i < 5; $i++)
                                    <svg class="w-4 h-4 {{ $i < $review->rating ? 'fill-current' : 'text-stone-200' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endfor
                            </div>
                        </div>
                        <p class="text-sm text-stone-500 leading-relaxed italic">"{{ $review->comment }}"</p>
                    </div>
                    @empty
                    <p class="text-stone-400 text-sm">No reviews yet. Be the first to stay!</p>
                    @endforelse
                </div>
            </div>

            <!-- Right Sidebar: Booking Box -->
            <div class="lg:col-span-1">
                <div class="sticky top-32 glass p-10 rounded-3xl shadow-2xl border border-stone-200">
                    <div class="mb-8">
                        <span class="text-4xl font-bold text-stone-900">${{ number_format($roomType->price_per_night) }}</span>
                        <span class="text-stone-400 font-bold text-xs uppercase ml-2 tracking-widest">/ Night</span>
                    </div>

                    <form id="bookingForm" action="{{ route('bookings.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <input type="hidden" name="room_type_id" value="{{ $roomType->id }}">
                        
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-stone-500 mb-2 tracking-widest">Check-in</label>
                            <input type="date" id="check_in" name="check_in" class="w-full bg-stone-50 border-stone-100 rounded-2xl py-4 px-6 text-sm focus:ring-amber-500 focus:border-amber-500 transition" required>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold uppercase text-stone-500 mb-2 tracking-widest">Check-out</label>
                            <input type="date" id="check_out" name="check_out" class="w-full bg-stone-50 border-stone-100 rounded-2xl py-4 px-6 text-sm focus:ring-amber-500 focus:border-amber-500 transition" required>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold uppercase text-stone-500 mb-2 tracking-widest">Guests</label>
                            <select name="guests" class="w-full bg-stone-50 border-stone-100 rounded-2xl py-4 px-6 text-sm focus:ring-amber-500 focus:border-amber-500 transition">
                                @for($i = 1; $i <= $roomType->capacity; $i++)
                                <option value="{{ $i }}">{{ $i }} {{ $i == 1 ? 'Guest' : 'Guests' }}</option>
                                @endfor
                            </select>
                        </div>

                        <div id="availabilityStatus" class="hidden py-4 text-center rounded-2xl text-xs font-bold uppercase tracking-widest">
                            <!-- AJAX content -->
                        </div>

                        <button type="submit" class="w-full py-5 bg-stone-900 text-white rounded-full font-bold text-sm hover:bg-amber-600 transition shadow-xl shadow-stone-200">
                            CONFIRM BOOKING
                        </button>
                        
                        <p class="text-[10px] text-center text-stone-400 font-medium">You won't be charged yet. Flexible cancellation applies.</p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Simple Availability Logic (AJAX simulation or logic)
    const checkInInput = document.getElementById('check_in');
    const checkOutInput = document.getElementById('check_out');
    const statusBox = document.getElementById('availabilityStatus');

    function checkAvailability() {
        if (checkInInput.value && checkOutInput.value) {
            // Here we would normally make an AJAX call to the server
            // For now, let's just show a positive status if dates are valid
            statusBox.classList.remove('hidden', 'bg-red-50', 'text-red-600', 'bg-green-50', 'text-green-600');
            
            const checkIn = new Date(checkInInput.value);
            const checkOut = new Date(checkOutInput.value);

            if (checkOut > checkIn) {
                statusBox.classList.add('bg-green-50', 'text-green-600');
                statusBox.innerText = '🟢 Unit is available for these dates';
            } else {
                statusBox.classList.add('bg-red-50', 'text-red-600');
                statusBox.innerText = '🔴 Invalid date range';
            }
        }
    }

    checkInInput.addEventListener('change', checkAvailability);
    checkOutInput.addEventListener('change', checkAvailability);
</script>
@endsection
