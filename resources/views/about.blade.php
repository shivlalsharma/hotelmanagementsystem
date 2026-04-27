@extends('layouts.public')

@section('title', 'About Us - Hotel Luxury')

@section('content')
<section class="pt-32 pb-24 bg-stone-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-5xl font-bold mb-6">Our Story</h1>
        <p class="text-stone-400 max-w-2xl mx-auto">Founded on the principles of hospitality and elegance, Hotel Luxury has been the preferred destination for discerning travelers for over a decade.</p>
    </div>
</section>

<section class="py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
            <div>
                <img src="/images/rooms/suite.png" class="rounded-3xl shadow-2xl" alt="About Us">
            </div>
            <div>
                <h2 class="text-3xl font-bold mb-8">A Legacy of Excellence</h2>
                <p class="text-stone-500 leading-relaxed mb-8">
                    Our mission is to provide an oasis of calm and luxury in the bustling city center. Every detail of our hotel, from the hand-picked art pieces to the custom-designed furniture, is intended to make your stay extraordinary.
                </p>
                <div class="grid grid-cols-2 gap-8">
                    <div>
                        <h4 class="text-4xl font-bold text-amber-600 mb-2">150+</h4>
                        <p class="text-xs font-bold uppercase text-stone-400">Luxury Rooms</p>
                    </div>
                    <div>
                        <h4 class="text-4xl font-bold text-amber-600 mb-2">15k</h4>
                        <p class="text-xs font-bold uppercase text-stone-400">Happy Guests</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
