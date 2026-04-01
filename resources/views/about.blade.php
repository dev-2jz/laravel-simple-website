@extends('layouts.app')

@section('title', "About Me - Van's Personal Space")

@section('content')
    <!-- About Hero -->
    <section class="pt-32 pb-40 bg-white px-4 border-b border-gray-200">
        <div class="max-w-lg mx-auto w-full text-center">
            <h1 class="text-5xl md:text-6xl font-bold text-gray-900 mb-32 text-left">[About Me]</h1>

            <!-- Main Tagline -->
            <p class="text-3xl md:text-4xl font-bold text-indigo-600 leading-tight mb-20 text-right">
                I build things—<br>
                sometimes structured,<br>
                sometimes not.<br>
                This is where they<br>
                meet.
            </p>
        </div>
    </section>

    <!-- Who I Am Section -->
    <section class="py-40 bg-gray-50 px-4 border-t border-gray-200">
        <div class="max-w-lg mx-auto">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-12 text-left italic">Who I Am</h2>

            <!-- Profile Image -->
            <div class="flex justify-center items-center mb-12">
                <div class="w-56 h-56 rounded-full overflow-hidden border-2 border-gray-300 shadow-lg">
                    <img src="{{ asset('images/aboutprofile.jpg') }}" alt="Profile Picture" class="w-full h-full object-cover">
                </div>
            </div>

            <!-- Bio Text -->
            <p class="text-lg md:text-xl text-gray-700 leading-relaxed text-right mb-8">
                I'm Van, an Informatics graduate based in Jakarta, Indonesia. I'm drawn to both structure and creativity—somewhere between logic and expression.
            </p>
        </div>
    </section>

    <!-- What I Do Section -->
    <section class="py-40 bg-white px-4 border-t border-gray-200">
        <div class="max-w-lg mx-auto">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-12 text-right italic">What I do</h2>

            <div class="space-y-6 text-lg md:text-xl text-gray-700 leading-relaxed">
                <p class="text-left">
                    I'm comfortable moving between technical thinking and creative execution—whether it's developing concepts, analyzing strategies, or simply building something from scratch.
                </p>
                <p class="text-left">
                    I've worked on branding projects, social media content strategies, and explored ideas that sit between business and creativity.
                </p>
            </div>
        </div>
    </section>

    <!-- How I Think Section -->
    <section class="py-40 bg-gray-50 px-4 border-t border-gray-200">
        <div class="max-w-lg mx-auto">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-12 text-right italic">How I Think</h2>

            <div class="space-y-6 text-lg md:text-xl text-gray-700 leading-relaxed">
                <p class="text-left">
                    I approach things with curiosity and structure.
                </p>
                <p class="text-left">
                    I like understanding how something works, then figuring out how it can be better—or different.
                </p>
                <p class="text-left">
                    I don't mind unfinished ideas.<br>
                    Sometimes they're the most honest ones. Amazing things always start small.
                </p>
            </div>
        </div>
    </section>

    <!-- Experience Section -->
    <section class="py-40 bg-white px-4 border-t border-gray-200">
        <div class="max-w-lg mx-auto">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-12 text-left italic">Experience</h2>

            <div class="space-y-6 text-lg md:text-xl text-gray-700 leading-relaxed">
                <p class="text-left">
                    I've worked across:
                </p>
                <ul class="space-y-3 pl-6 text-left">
                    <li>– social media content development</li>
                    <li>– business research and development strategy</li>
                </ul>
                <p class="text-left">
                    Most recently, I contributed to company branding and business strategy development in a digital printing and booth contracting company.
                </p>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section class="py-40 bg-gray-50 px-4 border-t border-gray-200">
        <div class="max-w-lg mx-auto">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-12 text-right italic">Skills</h2>

            <div class="space-y-6 text-lg md:text-xl text-gray-700 leading-relaxed">
                <p class="text-left">
                    — Programming: HTML, CSS, JavaScript, Java, Python, Kotlin, Dart
                </p>
                <p class="text-left">
                    — Creative Tools: Adobe Suite, Canva, CapCut, Figma
                </p>
                <p class="text-left">
                    — Analysis: Research, strategy, and problem-solving
                </p>
                <p class="text-left">
                    — Language: English (C1 Advanced)
                </p>
            </div>
        </div>
    </section>

    <!-- Currently Section -->
    <section class="py-40 bg-white px-4 border-t border-gray-200">
        <div class="max-w-lg mx-auto">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-12 text-left italic">Currently</h2>

            <div class="space-y-6 text-lg md:text-xl text-gray-700 leading-relaxed">
                <p class="text-left">— building ideas</p>
                <p class="text-left">— exploring creative direction</p>
                <p class="text-left">— learning how to stay consistent</p>
                <p class="text-left">— looking for full-time work opportunities</p>
            </div>
        </div>
    </section>

    <!-- About This Space Section -->
    <section class="py-40 bg-gray-50 px-4 border-t border-gray-200">
        <div class="max-w-lg mx-auto">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-12 text-left italic">About This Space</h2>

            <p class="text-lg md:text-xl text-gray-700 leading-relaxed text-left">
                This space is my personal archive.<br>
                A place for my work, thoughts, and experiments.
            </p>
        </div>
    </section>

    <!-- Quote Section -->
    <section class="py-40 bg-indigo-50 px-4 border-t border-gray-200">
        <div class="max-w-lg mx-auto text-left">
            <p class="text-2xl md:text-3xl font-semibold text-gray-900 italic leading-relaxed mb-6">
                "He who has a why to live can bear almost any how."
            </p>
            <p class="text-lg md:text-xl text-indigo-600 text-right">
                — Friedrich Nietzsche
            </p>
        </div>
    </section>
@endsection
