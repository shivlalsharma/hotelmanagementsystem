@extends('layouts.public')

@section('title', 'Contact Us - Hotel Luxury')

@section('content')
<section class="pt-32 pb-24 bg-stone-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h1 class="text-4xl font-bold mb-4">Get In Touch</h1>
            <p class="text-stone-500">We are here to assist you with your reservations and inquiries.</p>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <div class="lg:col-span-1 space-y-8">
                <div class="bg-white p-8 rounded-3xl shadow-sm">
                    <h3 class="font-bold mb-4 uppercase text-xs tracking-widest text-amber-600">Address</h3>
                    <p class="text-sm text-stone-600">123 Luxury Avenue, Paradise City, PC 12345</p>
                </div>
                <div class="bg-white p-8 rounded-3xl shadow-sm">
                    <h3 class="font-bold mb-4 uppercase text-xs tracking-widest text-amber-600">Email</h3>
                    <p class="text-sm text-stone-600">hello@hotelluxury.com</p>
                </div>
                <div class="bg-white p-8 rounded-3xl shadow-sm">
                    <h3 class="font-bold mb-4 uppercase text-xs tracking-widest text-amber-600">Phone</h3>
                    <p class="text-sm text-stone-600">+1 (234) 567-890</p>
                </div>
            </div>
            
            <div class="lg:col-span-2">
                <form class="bg-white p-12 rounded-3xl shadow-xl space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-stone-400 mb-2">Name</label>
                            <input type="text" class="w-full bg-stone-50 border-none rounded-xl py-4 px-6 text-sm" placeholder="John Doe">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-stone-400 mb-2">Email</label>
                            <input type="email" class="w-full bg-stone-50 border-none rounded-xl py-4 px-6 text-sm" placeholder="john@example.com">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-stone-400 mb-2">Message</label>
                        <textarea class="w-full bg-stone-50 border-none rounded-xl py-4 px-6 text-sm" rows="6" placeholder="How can we help?"></textarea>
                    </div>
                    <button class="w-full py-5 bg-stone-900 text-white rounded-full font-bold text-sm hover:bg-amber-600 transition">SEND MESSAGE</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
