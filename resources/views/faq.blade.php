@extends('layouts.public')

@section('title', 'FAQ - Hotel Luxury')

@section('content')
<section class="pt-32 pb-24 bg-stone-50">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h1 class="text-4xl font-bold mb-4">Frequently Asked Questions</h1>
            <p class="text-stone-500">Find answers to common questions about our services.</p>
        </div>
        
        <div class="space-y-6">
            <div class="bg-white p-8 rounded-3xl shadow-sm">
                <h3 class="font-bold mb-4">What is the check-in and check-out time?</h3>
                <p class="text-sm text-stone-600 leading-relaxed">Check-in is from 3:00 PM, and check-out is by 11:00 AM. Early check-in or late check-out can be requested but is subject to availability.</p>
            </div>
            <div class="bg-white p-8 rounded-3xl shadow-sm">
                <h3 class="font-bold mb-4">What is your cancellation policy?</h3>
                <p class="text-sm text-stone-600 leading-relaxed">We offer flexible cancellation. Full refunds are available for cancellations made more than 24 hours before check-in. Within 12-24 hours, a 50% refund is provided. No refunds within 12 hours.</p>
            </div>
            <div class="bg-white p-8 rounded-3xl shadow-sm">
                <h3 class="font-bold mb-4">Do you offer airport shuttle services?</h3>
                <p class="text-sm text-stone-600 leading-relaxed">Yes, we provide a private luxury shuttle service to and from the international airport. Please contact our concierge to arrange this.</p>
            </div>
        </div>
    </div>
</section>
@endsection
