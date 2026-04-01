@extends('layouts.app')

@section('title', "Home - Van's Personal Space")

@section('content')
    <!-- Hero Section -->
    <section class="relative w-full h-screen bg-black flex items-center justify-center overflow-hidden">
        <!-- Full Width Background Image -->
        <div class="absolute inset-0 w-full h-full hero-image">
            <img src="/images/hero.png" alt="Hero Banner" class="w-full h-full object-cover opacity-80">
            <div class="absolute inset-0 bg-black/40"></div>
        </div>

        <!-- Text Content Overlay -->
        <div class="relative z-10 max-w-4xl mx-auto text-center px-4 hero-text">
            <h1 class="text-6xl md:text-7xl font-bold text-white mb-6 leading-tight drop-shadow-lg">
                Welcome to Van's <span class="text-purple-300">Personal Space</span>
            </h1>
            <p class="text-xl md:text-2xl text-purple-100 mb-8 drop-shadow-lg">
                A minimalist collection of thoughts, projects, and creative explorations.
            </p>
            <div class="flex gap-4 justify-center flex-wrap">
                <a href="/about" class="px-8 py-3 bg-purple-500 hover:bg-purple-600 text-white rounded-lg transition font-semibold shadow-lg">
                    About Me
                </a>
                <a href="#portfolio" class="px-8 py-3 bg-transparent text-white border-2 border-purple-400 hover:bg-purple-500/20 rounded-lg transition font-semibold shadow-lg">
                    View Portfolio
                </a>
            </div>
        </div>
    </section>

    <!-- Featured Projects Section -->
    <section id="portfolio" class="py-20 bg-white px-4 border-t border-gray-200">
        <div class="max-w-6xl mx-auto">
            <div class="mb-16 scroll-fade-in">
                <h2 class="text-5xl font-bold text-gray-900 mb-4">Featured Work</h2>
                <p class="text-gray-700 text-lg">A selection of projects and creative work.</p>
            </div>

            <!-- Portfolio Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Portfolio Item 1 -->
                <div class="portfolio-card scroll-card-item bg-gray-50 rounded-lg overflow-hidden border border-gray-300">
                    <div class="h-48 bg-purple-100 flex items-center justify-center">
                        <span class="text-purple-600 text-4xl">🎨</span>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Project One</h3>
                        <p class="text-gray-700 mb-4">A brief description of your project and what you learned from it.</p>
                        <a href="#" class="text-purple-600 font-semibold hover:text-purple-700 transition">Learn More →</a>
                    </div>
                </div>

                <!-- Portfolio Item 2 -->
                <div class="portfolio-card scroll-card-item bg-gray-50 rounded-lg overflow-hidden border border-gray-300">
                    <div class="h-48 bg-purple-100 flex items-center justify-center">
                        <span class="text-purple-600 text-4xl">💻</span>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Project Two</h3>
                        <p class="text-gray-700 mb-4">A brief description of your project and what you learned from it.</p>
                        <a href="#" class="text-purple-600 font-semibold hover:text-purple-700 transition">Learn More →</a>
                    </div>
                </div>

                <!-- Portfolio Item 3 -->
                <div class="portfolio-card scroll-card-item bg-gray-50 rounded-lg overflow-hidden border border-gray-300">
                    <div class="h-48 bg-purple-100 flex items-center justify-center">
                        <span class="text-purple-600 text-4xl">🚀</span>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Project Three</h3>
                        <p class="text-gray-700 mb-4">A brief description of your project and what you learned from it.</p>
                        <a href="#" class="text-purple-600 font-semibold hover:text-purple-700 transition">Learn More →</a>
                    </div>
                </div>
            </div>

            <div class="text-center mt-12">
                <a href="#portfolio" class="text-purple-600 hover:text-purple-700 transition text-lg font-semibold">
                    View All Projects →
                </a>
            </div>
        </div>
    </section>
@endsection
