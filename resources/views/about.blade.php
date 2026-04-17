<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Pamoja Events</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/scrollreveal"></script>
</head>

<body class="bg-slate-50 dark:bg-[#0a0a0a] text-slate-900 dark:text-white transition-colors duration-500">

<!-- NAV -->
<nav class="fixed top-0 w-full z-50 backdrop-blur-lg bg-white/60 dark:bg-black/60 border-b border-slate-200/50 dark:border-white/10">
    <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
        
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-tr from-indigo-600 to-purple-500 rounded-xl flex items-center justify-center shadow-lg">
                <span class="text-white font-bold">
                    <a href="/" class="text-lg">P</a>
                </span>
            </div>
            <span class="text-xl font-bold">Pamoja<span class="text-indigo-600">Events</span></span>
        </div>

        <div class="flex items-center gap-4">
            <button onclick="toggleDark()" class="p-2 rounded-lg hover:bg-slate-200 dark:hover:bg-white/10">🌙</button>
            <a href="/" class="hover:text-indigo-600">Home</a>
        </div>
    </div>
</nav>


<!-- HERO -->
<section class="pt-32 pb-20 text-center">
    <div class="max-w-4xl mx-auto px-6" id="hero">

        <h1 class="text-5xl lg:text-6xl font-extrabold mb-6">
            About 
            <span class="bg-gradient-to-r from-indigo-600 to-purple-500 text-transparent bg-clip-text">
                Pamoja Events
            </span>
        </h1>

        <p class="text-lg text-slate-600 dark:text-slate-400">
            We believe experiences are better when shared. Pamoja Events connects people through meaningful gatherings and unforgettable moments.
        </p>
    </div>
</section>


<!-- MISSION / VISION -->
<section class="py-20">
    <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-12">

        <div id="mission" class="p-8 rounded-2xl bg-white dark:bg-slate-900 shadow-lg">
            <h2 class="text-2xl font-bold mb-4">🎯 Our Mission</h2>
            <p class="text-slate-600 dark:text-slate-400">
                To empower communities by making it easy to discover, create, and share events that bring people together.
            </p>
        </div>

        <div id="vision" class="p-8 rounded-2xl bg-white dark:bg-slate-900 shadow-lg">
            <h2 class="text-2xl font-bold mb-4">🌍 Our Vision</h2>
            <p class="text-slate-600 dark:text-slate-400">
                A world where every moment can become a shared experience, and every community thrives through connection.
            </p>
        </div>

    </div>
</section>


<!-- FEATURES -->
<section class="py-20 bg-white dark:bg-[#0f0f0f]">
    <div class="max-w-6xl mx-auto px-6 text-center">

        <h2 class="text-4xl font-bold mb-12">What We Offer</h2>

        <div class="grid md:grid-cols-3 gap-8">

            <div class="p-6 rounded-2xl bg-slate-50 dark:bg-slate-900 hover:scale-105 transition shadow">
                <h3 class="text-xl font-semibold mb-3">🎉 Discover Events</h3>
                <p class="text-slate-600 dark:text-slate-400">
                    Explore events happening near you in real time.
                </p>
            </div>

            <div class="p-6 rounded-2xl bg-slate-50 dark:bg-slate-900 hover:scale-105 transition shadow">
                <h3 class="text-xl font-semibold mb-3">🛠 Easy Hosting</h3>
                <p class="text-slate-600 dark:text-slate-400">
                    Create and manage events effortlessly.
                </p>
            </div>

            <div class="p-6 rounded-2xl bg-slate-50 dark:bg-slate-900 hover:scale-105 transition shadow">
                <h3 class="text-xl font-semibold mb-3">🤝 Community Building</h3>
                <p class="text-slate-600 dark:text-slate-400">
                    Connect people with shared interests and passions.
                </p>
            </div>

        </div>
    </div>
</section>


<!-- TEAM -->
<section class="py-20">
    <div class="max-w-6xl mx-auto px-6 text-center">

        <h2 class="text-4xl font-bold mb-12">Meet Our Team</h2>

        <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-8">

            <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 shadow hover:scale-105 transition">
                <img src="https://i.pravatar.cc/150?img=1" class="w-24 h-24 rounded-full mx-auto mb-4">
                <h3 class="font-semibold text-lg">John Doe</h3>
                <p class="text-sm text-slate-500">Founder</p>
            </div>

            <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 shadow hover:scale-105 transition">
                <img src="https://i.pravatar.cc/150?img=2" class="w-24 h-24 rounded-full mx-auto mb-4">
                <h3 class="font-semibold text-lg">Jane Smith</h3>
                <p class="text-sm text-slate-500">Designer</p>
            </div>

            <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 shadow hover:scale-105 transition">
                <img src="https://i.pravatar.cc/150?img=3" class="w-24 h-24 rounded-full mx-auto mb-4">
                <h3 class="font-semibold text-lg">Mike Lee</h3>
                <p class="text-sm text-slate-500">Developer</p>
            </div>

        </div>
    </div>
</section>


<!-- CTA -->
<section class="py-20 text-center bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
    <h2 class="text-4xl font-bold mb-6">Join the Experience</h2>
    <p class="mb-8">Be part of something bigger. Start exploring or hosting events today.</p>
    <a href="/register" class="px-8 py-4 bg-white text-black font-bold rounded-2xl hover:scale-105 transition">
        Get Started
    </a>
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

    ScrollReveal().reveal('#hero', { distance: '40px', duration: 1000, origin: 'bottom' });
    ScrollReveal().reveal('#mission', { distance: '40px', duration: 1000, origin: 'left' });
    ScrollReveal().reveal('#vision', { distance: '40px', duration: 1000, origin: 'right' });
</script>

</body>
</html>