<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pamoja Events | Experience Together</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Animations -->
    <script src="https://unpkg.com/scrollreveal"></script>

</head>

<body class="bg-slate-50 dark:bg-[#0a0a0a] text-slate-900 dark:text-white transition-colors duration-500">

<!-- NAVBAR -->
<nav class="fixed top-0 w-full z-50 backdrop-blur-lg bg-white/60 dark:bg-black/60 border-b border-slate-200/50 dark:border-white/10">
    <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">

        <!-- Logo -->
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-tr from-indigo-600 to-purple-500 rounded-xl flex items-center justify-center shadow-lg">
                <span class="text-white font-bold text-lg">P</span>
            </div>
            <span class="text-xl font-bold">Pamoja<span class="text-indigo-600">Events</span></span>
        </div>

        <!-- Nav Links -->
        <div class="hidden md:flex items-center gap-8">
            <a href="#" class="hover:text-indigo-600 transition">Explore</a>
            <a href="#" class="hover:text-indigo-600 transition">Categories</a>
            <a href="{{ route('about') }}" class="hover:text-indigo-600 transition">About</a>
        </div>

        <!-- Actions -->
        <div class="flex items-center gap-4">
            <button onclick="toggleDark()" class="p-2 rounded-lg hover:bg-slate-200 dark:hover:bg-white/10 transition">
                🌙
            </button>

            <a href="{{ route('login') }}" class="hidden sm:block font-medium hover:text-indigo-600">Login</a>

            <a href="{{ route('register') }}" class="px-5 py-2.5 bg-indigo-600 text-white rounded-full font-semibold hover:scale-105 transition-transform shadow-lg">
                Get Started
            </a>
        </div>
    </div>
</nav>


<!-- HERO -->
<main class="pt-32 pb-20 lg:pt-44 lg:pb-32">

    <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16 items-center">

        <!-- TEXT -->
        <div class="text-center lg:text-left" id="hero-text">

            <span class="inline-block px-4 py-1.5 mb-6 text-sm font-semibold text-indigo-600 bg-indigo-100 dark:bg-indigo-500/10 rounded-full">
                Experience Events Differently
            </span>

            <h1 class="text-5xl lg:text-7xl font-extrabold leading-tight mb-6">
                Discover & Create
                <span class="bg-gradient-to-r from-indigo-600 to-purple-500 text-transparent bg-clip-text">
                    Memorable
                </span>
                Events
            </h1>

            <p class="text-lg text-slate-600 dark:text-slate-400 mb-10 max-w-xl mx-auto lg:mx-0">
                Connect with your community through concerts, meetups, workshops and unforgettable experiences.
            </p>

            <!-- CTA -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                <a href="#"
                   class="px-8 py-4 bg-indigo-600 text-white rounded-2xl font-bold shadow-xl hover:bg-indigo-700 hover:scale-105 transition-all">
                    Explore Events
                </a>

                <a href="{{ route('register') }}"
                   class="px-8 py-4 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl font-bold hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                    Host an Event
                </a>
            </div>

        </div>

        <!-- IMAGE -->
        <div class="relative group" id="hero-image">

            <div class="absolute -inset-6 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-[2rem] blur-3xl opacity-20 group-hover:opacity-30 transition"></div>

            <div class="relative rounded-[2rem] overflow-hidden shadow-2xl border-8 border-white dark:border-slate-900">
                <img src="{{ asset('events1.avif') }}"
                     class="w-full aspect-[4/5] object-cover transition-transform duration-700 group-hover:scale-110">
            </div>
        </div>
    </div>
</main>


<!-- FEATURE SECTION -->
<section class="py-20 bg-white dark:bg-[#0f0f0f]">
    <div class="max-w-6xl mx-auto px-6 text-center">

        <h2 class="text-4xl font-bold mb-12">Why Choose Pamoja?</h2>

        <div class="grid md:grid-cols-3 gap-8">

            <div class="p-6 rounded-2xl bg-slate-50 dark:bg-slate-900 hover:scale-105 transition shadow">
                <h3 class="text-xl font-semibold mb-3">Discover Events</h3>
                <p class="text-slate-600 dark:text-slate-400">Find events near you easily.</p>
            </div>

            <div class="p-6 rounded-2xl bg-slate-50 dark:bg-slate-900 hover:scale-105 transition shadow">
                <h3 class="text-xl font-semibold mb-3">Host Easily</h3>
                <p class="text-slate-600 dark:text-slate-400">Create and manage events seamlessly.</p>
            </div>

            <div class="p-6 rounded-2xl bg-slate-50 dark:bg-slate-900 hover:scale-105 transition shadow">
                <h3 class="text-xl font-semibold mb-3">Connect People</h3>
                <p class="text-slate-600 dark:text-slate-400">Build communities through experiences.</p>
            </div>

        </div>
    </div>
</section>


<!-- FOOTER -->
<footer class="py-10 text-center text-slate-500 text-sm">
    © 2026 Pamoja Events. All rights reserved.
</footer>


<!-- SCRIPTS -->
<script>
    function toggleDark() {
        document.documentElement.classList.toggle('dark');
    }

    ScrollReveal().reveal('#hero-text', {
        distance: '50px',
        duration: 1000,
        origin: 'left',
        opacity: 0
    });

    ScrollReveal().reveal('#hero-image', {
        distance: '50px',
        duration: 1000,
        origin: 'right',
        opacity: 0
    });
</script>

</body>
</html>