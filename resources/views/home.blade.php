<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" x-data="themeHandler()" :class="darkMode ? 'dark' : ''">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartTransport Pro</title>
    <meta name="description" content="Fast, safe, futuristic bus booking from Colombo to Galle">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 font-sans">

<!-- Header / Navbar -->
<header class="sticky top-0 z-50 bg-white dark:bg-gray-800 shadow-md">
    <div class="container mx-auto flex justify-between items-center py-4 px-6">
        <a href="/" class="text-2xl font-bold text-indigo-600">SmartTransport Pro</a>
        <nav class="space-x-4">
            <a href="#about" class="hover:text-indigo-500">About</a>
            <a href="#reviews" class="hover:text-indigo-500">Reviews</a>
            <a href="#support" class="hover:text-indigo-500">Support</a>
            <a href="{{ route('login') }}" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-500">Login</a>
            <a href="{{ route('register') }}" class="px-4 py-2 border border-indigo-600 text-indigo-600 rounded hover:bg-indigo-600 hover:text-white">Register</a>
        </nav>
        <button @click="toggleDarkMode()" class="ml-4 p-2 rounded hover:bg-gray-200 dark:hover:bg-gray-700">
            <span x-text="darkMode ? '🌙' : '☀️'"></span>
        </button>
    </div>
</header>

<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-indigo-500 to-purple-600 text-white h-screen flex items-center">
    <div class="container mx-auto text-center px-6">
        <h1 class="text-5xl md:text-6xl font-extrabold mb-4 animate-fade-in">Travel from Colombo to Galle in Style</h1>
        <p class="text-lg md:text-2xl mb-8 animate-fade-in delay-200">Safe, fast, futuristic public transport booking for everyone.</p>
        <a href="{{ route('register') }}" class="px-8 py-4 bg-white text-indigo-600 font-bold rounded shadow hover:bg-gray-100">Book Your Seat</a>
    </div>
    <div class="absolute bottom-0 w-full">
        <img src="{{ asset('images/bus-hero.png') }}" alt="Futuristic bus" class="w-full animate-bounce">
    </div>
</section>

<!-- About Section -->
<section id="about" class="py-20 bg-gray-100 dark:bg-gray-800">
    <div class="container mx-auto px-6 text-center">
        <h2 class="text-4xl font-bold mb-6">Why Choose Us?</h2>
        <p class="max-w-2xl mx-auto mb-10">Our buses are modern, comfortable, and equipped with Wi-Fi, AC, and safety features. From small to large buses, we make your journey enjoyable.</p>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="p-6 bg-white dark:bg-gray-700 rounded shadow hover:scale-105 transition-transform">
                <h3 class="text-xl font-bold mb-2">Fast Booking</h3>
                <p>Book your seats in seconds with our advanced system.</p>
            </div>
            <div class="p-6 bg-white dark:bg-gray-700 rounded shadow hover:scale-105 transition-transform">
                <h3 class="text-xl font-bold mb-2">24/7 Support</h3>
                <p>Reach us anytime via email or WhatsApp for assistance.</p>
            </div>
            <div class="p-6 bg-white dark:bg-gray-700 rounded shadow hover:scale-105 transition-transform">
                <h3 class="text-xl font-bold mb-2">Comfort & Safety</h3>
                <p>Modern buses with spacious seating and top-notch safety features.</p>
            </div>
        </div>
    </div>
</section>

<!-- Reviews Section -->
<section id="reviews" class="py-20">
    <div class="container mx-auto px-6 text-center">
        <h2 class="text-4xl font-bold mb-12">Customer Reviews</h2>
        <div class="grid md:grid-cols-3 gap-8">
            @foreach($reviews as $review)
            <div class="p-6 bg-white dark:bg-gray-700 rounded shadow">
                <p class="mb-2">"{{ $review->comment }}"</p>
                <div class="flex justify-center">
                    @for ($i=0; $i<$review->rating; $i++)
                        <span class="text-yellow-400">★</span>
                    @endfor
                    @for ($i=$review->rating; $i<5; $i++)
                        <span class="text-gray-400">★</span>
                    @endfor
                </div>
                <p class="mt-2 font-semibold">- {{ $review->user_name }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Support / Contact Section -->
<section id="support" class="py-20 bg-gray-100 dark:bg-gray-800">
    <div class="container mx-auto px-6 max-w-3xl">
        <h2 class="text-4xl font-bold text-center mb-8">Need Support?</h2>
        <form method="POST" action="{{ route('support.send') }}" class="bg-white dark:bg-gray-700 p-8 rounded shadow space-y-4">
            @csrf
            <input type="text" name="name" placeholder="Your Name" required class="w-full px-4 py-2 rounded border dark:border-gray-600">
            <input type="email" name="email" placeholder="Your Email" required class="w-full px-4 py-2 rounded border dark:border-gray-600">
            <textarea name="message" placeholder="Your Message" rows="5" required class="w-full px-4 py-2 rounded border dark:border-gray-600"></textarea>
            <button type="submit" class="w-full py-3 bg-indigo-600 text-white font-bold rounded hover:bg-indigo-500">Send Message</button>
        </form>
    </div>
</section>

<!-- WhatsApp Floating Button -->
<a href="https://wa.me/1234567890" target="_blank" class="fixed bottom-8 right-8 bg-green-500 p-4 rounded-full shadow-lg hover:scale-110 transition-transform animate-pulse" aria-label="Chat with us on WhatsApp">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M. . ."/></svg>
</a>

<!-- Footer -->
<footer class="py-6 bg-gray-800 text-gray-200 text-center">
    &copy; {{ date('Y') }} SmartTransport Pro. All Rights Reserved.
</footer>

<!-- Alpine.js for Dark Mode -->
<script>
function themeHandler() {
    return {
        darkMode: localStorage.getItem('darkMode') === 'true' ? true : false,
        toggleDarkMode() {
            this.darkMode = !this.darkMode;
            localStorage.setItem('darkMode', this.darkMode);
        }
    }
}
</script>

<!-- Animations -->
<style>
@keyframes fade-in { 0%{opacity:0; transform:translateY(20px);} 100%{opacity:1; transform:translateY(0);} }
.animate-fade-in { animation: fade-in 1s ease forwards; }
.animate-fade-in.delay-200 { animation-delay: 0.2s; }
.animate-bounce { animation: bounce 2s infinite; }
</style>
</body>
</html>
