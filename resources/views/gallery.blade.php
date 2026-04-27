@extends('layouts.public')

@section('title', 'Gallery - Hotel Luxury')

@section('content')
<section class="pt-32 pb-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h1 class="text-4xl font-bold mb-4">Our Gallery</h1>
            <p class="text-stone-500">A visual journey through our luxury spaces.</p>
        </div>
        
        <div class="columns-1 md:columns-2 lg:columns-3 gap-8 space-y-8">
            <div class="break-inside-avoid rounded-3xl overflow-hidden shadow-lg">
                <img src="/images/rooms/deluxe.png" class="w-full h-auto hover:scale-110 transition duration-700" alt="Gallery 1">
            </div>
            <div class="break-inside-avoid rounded-3xl overflow-hidden shadow-lg">
                <img src="/images/rooms/suite.png" class="w-full h-auto hover:scale-110 transition duration-700" alt="Gallery 2">
            </div>
            <!-- More gallery placeholders -->
            <div class="break-inside-avoid rounded-3xl overflow-hidden shadow-lg bg-stone-200 aspect-video flex items-center justify-center font-bold text-stone-400">Pool Area</div>
            <div class="break-inside-avoid rounded-3xl overflow-hidden shadow-lg bg-stone-200 aspect-square flex items-center justify-center font-bold text-stone-400">Dining Hall</div>
            <div class="break-inside-avoid rounded-3xl overflow-hidden shadow-lg bg-stone-200 aspect-video flex items-center justify-center font-bold text-stone-400">Lobby</div>
        </div>
    </div>
</section>
@endsection
