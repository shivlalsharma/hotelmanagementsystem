<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Luxury Hotel - Premium Booking Experience')</title>
    <meta name="description" content="@yield('meta_description', 'High-performance hotel booking system with dynamic availability and luxury amenities.')">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'Luxury Hotel')">
    <meta property="og:description" content="@yield('meta_description', 'High-performance hotel booking system.')">
    <meta property="og:image" content="@yield('og_image', asset('images/logo.png'))">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @yield('schema_data')
    
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.2); }
        .hero-gradient { background: linear-gradient(to bottom, rgba(0,0,0,0.5), rgba(0,0,0,0.2)); }
    </style>
</head>
<body class="antialiased bg-stone-50 text-stone-900">
    <!-- Navbar -->
    <nav class="sticky top-0 z-50 glass border-b border-stone-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-2xl font-bold tracking-tighter text-stone-900 uppercase">
                        Hotel<span class="text-amber-600">Luxury</span>
                    </a>
                </div>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-sm font-medium hover:text-amber-600 transition">HOME</a>
                    <a href="{{ route('rooms.index') }}" class="text-sm font-medium hover:text-amber-600 transition">ROOMS</a>
                    <a href="{{ route('about') }}" class="text-sm font-medium hover:text-amber-600 transition">ABOUT</a>
                    <a href="{{ route('gallery') }}" class="text-sm font-medium hover:text-amber-600 transition">GALLERY</a>
                    <a href="{{ route('contact') }}" class="text-sm font-medium hover:text-amber-600 transition">CONTACT</a>
                    
                    @auth
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="text-sm font-bold text-amber-600 hover:text-amber-700 transition">ADMIN</a>
                        @endif
                        <a href="{{ route('dashboard') }}" class="px-5 py-2.5 bg-stone-900 text-white text-xs font-bold rounded-full hover:bg-amber-600 transition uppercase">DASHBOARD</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium hover:text-amber-600 transition">LOGIN</a>
                        <a href="{{ route('register') }}" class="px-5 py-2.5 bg-stone-900 text-white text-xs font-bold rounded-full hover:bg-amber-600 transition uppercase">BOOK NOW</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-stone-900 text-stone-300 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                <div class="col-span-1 md:col-span-2">
                    <a href="#" class="text-2xl font-bold text-white mb-6 block uppercase">HOTEL LUXURY</a>
                    <p class="text-sm leading-relaxed max-w-sm mb-8">
                        Experience the pinnacle of luxury and comfort in the heart of the city. Our hotel offers world-class amenities and personalized services for an unforgettable stay.
                    </p>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-6 uppercase text-sm">Quick Links</h4>
                    <ul class="space-y-4 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-amber-600">Home</a></li>
                        <li><a href="{{ route('rooms.index') }}" class="hover:text-amber-600">Rooms</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-amber-600">About Us</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-amber-600">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-6 uppercase text-sm">Contact Us</h4>
                    <ul class="space-y-4 text-sm">
                        <li>123 Luxury Avenue, Paradise City</li>
                        <li>+1 (234) 567-890</li>
                        <li>reservations@hotelluxury.com</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-stone-800 mt-16 pt-8 flex justify-between items-center text-xs">
                <p>&copy; {{ date('Y') }} Hotel Luxury. All rights reserved.</p>
                <div class="flex space-x-6">
                    <a href="{{ route('faq') }}" class="hover:text-white">Privacy Policy</a>
                    <a href="{{ route('faq') }}" class="hover:text-white">Terms & Conditions</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
