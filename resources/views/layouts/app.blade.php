<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', "Van's Personal Space")</title>
    <link rel="icon" type="image/png" href="{{ asset('images/sitelogo.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #ffffff;
            color: #1a1a1a;
        }
        .nav-link {
            transition: all 0.3s ease;
        }
        .nav-link:hover {
            color: #b89eff;
            border-bottom: 2px solid #9d7ae8;
        }
        .hero-text {
            animation: fadeInText 0.8s ease-out 0.8s both;
        }
        .hero-image {
            animation: slideFadeRight 1s ease-out;
        }
        @keyframes slideFadeRight {
            from {
                opacity: 0;
                transform: translateX(-100px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        @keyframes fadeInText {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        .scroll-fade-in {
            opacity: 0;
        }
        .scroll-fade-in.visible {
            animation: fadeInUp 0.8s ease-out forwards;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .scroll-card-item {
            opacity: 0;
        }
        .scroll-card-item.visible {
            animation: fadeInUp 0.8s ease-out forwards;
        }
        .scroll-card-item:nth-child(1).visible {
            animation-delay: 0.1s;
        }
        .scroll-card-item:nth-child(2).visible {
            animation-delay: 0.2s;
        }

        .portfolio-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background-color: #f9fafb;
            border-color: #e5e7eb;
        }
        .portfolio-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.15);
            border-color: #6366f1;
        }
        .social-icon {
            transition: all 0.3s ease;
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background-color: rgba(99, 102, 241, 0.1);
            border: 1px solid #6366f1;
        }
        .social-icon:hover {
            background-color: #6366f1;
            color: white;
            transform: translateY(-3px);
        }
        .social-icon svg {
            width: 20px;
            height: 20px;
            color: #6366f1;
        }
        .social-icon:hover svg {
            color: white;
        }
    </style>
</head>
<body class="bg-white">
    <!-- Navigation Header -->
    <nav class="fixed w-full bg-gradient-to-r from-purple-950/95 to-purple-900/95 border-b border-purple-700/50 z-50 backdrop-blur-sm">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo/Brand -->
                <a href="/" class="flex items-center gap-2">
                    <span class="font-bold text-2xl"><span class="text-purple-400">Van's</span> <span class="text-purple-300">Space</span></span>
                </a>

                <!-- Navigation Links -->
                <div class="hidden md:flex gap-8">
                    <a href="/" class="nav-link text-purple-300 hover:text-purple-200">Home</a>
                    <a href="/about" class="nav-link text-purple-300 hover:text-purple-200">About</a>
                    <a href="/#portfolio" class="nav-link text-purple-300 hover:text-purple-200">Portfolio</a>
                    <a href="/#contact" class="nav-link text-purple-300 hover:text-purple-200">Contact</a>
                </div>

                <!-- Mobile Menu Button -->
                <button class="md:hidden text-purple-300" onclick="toggleMenu()">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-16">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-purple-950 to-purple-900 text-purple-100 mt-20 border-t border-purple-700/50">
        <!-- CTA Section -->
        <div class="bg-gradient-to-r from-purple-900 via-purple-800 to-purple-900 py-20 border-b border-purple-700/50">
            <div class="max-w-4xl mx-auto text-center px-4">
                <h2 class="text-5xl font-bold mb-6 text-purple-200">Let's Connect</h2>
                <p class="text-xl text-purple-300/80 mb-8">
                    Interested in collaboration or just want to chat? Feel free to reach out.
                </p>
                <a href="mailto:your-email@example.com" class="inline-block px-8 py-3 bg-purple-600 hover:bg-purple-500 text-white rounded-lg transition font-semibold">
                    Send me an Email
                </a>
            </div>
        </div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <!-- Main Footer Grid -->
            <div class="flex flex-col md:flex-row gap-12 mb-12 justify-between">
                <!-- Location -->
                <div class="text-center flex-1 min-w-0">
                    <h4 class="text-lg font-semibold mb-4 text-purple-200">Location</h4>
                    <p class="text-purple-300/70">Central Jakarta</p>
                    <p class="text-purple-300/70">Indonesia</p>
                </div>

                <!-- Availability -->
                <div class="text-center flex-1 min-w-0">
                    <h4 class="text-lg font-semibold mb-4 text-purple-200">Availability</h4>
                    <p class="text-purple-300/70">Monday—Friday</p>
                    <p class="text-purple-300/70">9am-5pm</p>
                </div>
            </div>

            <!-- Social Media Section -->
            <div class="border-t border-purple-700/30 pt-12">
                <h4 class="text-lg font-semibold mb-6 text-purple-200 text-center">My Socials</h4>
                <div class="flex gap-4 justify-center flex-wrap">
                    <!-- LinkedIn -->
                    <a href="https://www.linkedin.com/in/ivana-gabriela-manurung" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center transition opacity-80 hover:opacity-100" title="LinkedIn">
                        <img src="{{ asset('images/linkedin.svg') }}" alt="LinkedIn" class="w-8 h-8">
                    </a>

                    <!-- Behance -->
                    <a href="https://www.behance.net/vanmanroe" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center transition opacity-80 hover:opacity-100" title="Behance">
                        <img src="{{ asset('images/behance.svg') }}" alt="Behance" class="w-8 h-8">
                    </a>

                    <!-- Gmail -->
                    <a href="mailto:ivanagabrielamanr@gmail.com" class="inline-flex items-center justify-center transition opacity-80 hover:opacity-100" title="Gmail">
                        <img src="{{ asset('images/gmail.svg') }}" alt="Gmail" class="w-8 h-8">
                    </a>

                    <!-- WhatsApp -->
                    <a href="https://wa.me/+6281296932033" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center transition opacity-80 hover:opacity-100" title="WhatsApp">
                        <img src="{{ asset('images/whatsapp.svg') }}" alt="WhatsApp" class="w-8 h-8">
                    </a>

                    <!-- Discord -->
                    <a href="https://discordapp.com/users/577617693629349918" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center transition opacity-80 hover:opacity-100" title="Discord">
                        <img src="{{ asset('images/discord.svg') }}" alt="Discord" class="w-8 h-8">
                    </a>

                    <!-- GitHub -->
                    <a href="https://github.com/dev-2jz" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center transition opacity-80 hover:opacity-100" title="GitHub">
                        <img src="{{ asset('images/github.svg') }}" alt="GitHub" class="w-8 h-8">
                    </a>

                    <!-- WordPress -->
                    <a href="https://vanmanroespersonalspace.wordpress.com" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center transition opacity-80 hover:opacity-100" title="WordPress">
                        <img src="{{ asset('images/wordpress.svg') }}" alt="WordPress" class="w-8 h-8">
                    </a>
                </div>
            </div>

            <!-- Copyright -->
            <div class="border-t border-purple-700/50 mt-12 pt-8 text-center text-purple-400/60">
                <p>&copy; 2026 Van's Personal Space. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        function toggleMenu() {
            // Mobile menu toggle functionality
            console.log('Menu toggled');
        }

        // Scroll animations with Intersection Observer
        document.addEventListener('DOMContentLoaded', function() {
            const scrollElements = document.querySelectorAll('.scroll-fade-in, .scroll-card-item');

            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, observerOptions);

            scrollElements.forEach(el => observer.observe(el));
        });
    </script>
</body>
</html>
