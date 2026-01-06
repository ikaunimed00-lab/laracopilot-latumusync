<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oxygen - Clean Energy Solutions</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                        },
                        secondary: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            300: '#cbd5e1',
                            400: '#94a3b8',
                            500: '#64748b',
                            600: '#475569',
                            700: '#334155',
                            800: '#1e293b',
                            900: '#0f172a',
                        },
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-up': 'slideUp 0.6s ease-out',
                        'bounce-gentle': 'bounceGentle 2s infinite'
                    },
                    backdropBlur: {
                        'xs': '2px'
                    }
                }
            }
        }
    </script>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        @keyframes bounceGentle {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }
    </style>
</head>
<body class="font-sans antialiased bg-white">
    <header class="fixed w-full z-50 bg-white/80 backdrop-blur-md border-b border-secondary-200/50 shadow-sm">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="/" class="text-2xl font-bold text-secondary-900">
                <span class="text-primary-600">Oxygen</span>
            </a>
            <nav class="hidden md:flex space-x-8">
                <a href="#home" class="text-secondary-700 hover:text-primary-600 transition-colors duration-200">Home</a>
                <a href="#about" class="text-secondary-700 hover:text-primary-600 transition-colors duration-200">About</a>
                <a href="#services" class="text-secondary-700 hover:text-primary-600 transition-colors duration-200">Services</a>
                <a href="#projects" class="text-secondary-700 hover:text-primary-600 transition-colors duration-200">Projects</a>
                <a href="#contact" class="text-secondary-700 hover:text-primary-600 transition-colors duration-200">Contact</a>
                <a href="/admin/login" class="text-secondary-700 hover:text-primary-600 transition-colors duration-200">Admin</a>
            </nav>
            <button class="md:hidden text-secondary-700 focus:outline-none" id="mobile-menu-button">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
        <div class="md:hidden hidden" id="mobile-menu">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="#home" class="block px-3 py-2 text-base font-medium text-secondary-700 hover:text-primary-600">Home</a>
                <a href="#about" class="block px-3 py-2 text-base font-medium text-secondary-700 hover:text-primary-600">About</a>
                <a href="#services" class="block px-3 py-2 text-base font-medium text-secondary-700 hover:text-primary-600">Services</a>
                <a href="#projects" class="block px-3 py-2 text-base font-medium text-secondary-700 hover:text-primary-600">Projects</a>
                <a href="#contact" class="block px-3 py-2 text-base font-medium text-secondary-700 hover:text-primary-600">Contact</a>
                <a href="/admin/login" class="block px-3 py-2 text-base font-medium text-secondary-700 hover:text-primary-600">Admin</a>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="bg-secondary-900 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-semibold mb-4">Oxygen</h3>
                    <p class="text-secondary-300">Providing clean energy solutions for a sustainable future.</p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="#home" class="text-secondary-300 hover:text-primary-400 transition-colors">Home</a></li>
                        <li><a href="#about" class="text-secondary-300 hover:text-primary-400 transition-colors">About Us</a></li>
                        <li><a href="#services" class="text-secondary-300 hover:text-primary-400 transition-colors">Services</a></li>
                        <li><a href="#projects" class="text-secondary-300 hover:text-primary-400 transition-colors">Projects</a></li>
                        <li><a href="#contact" class="text-secondary-300 hover:text-primary-400 transition-colors">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Services</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-secondary-300 hover:text-primary-400 transition-colors">Solar Energy</a></li>
                        <li><a href="#" class="text-secondary-300 hover:text-primary-400 transition-colors">Wind Power</a></li>
                        <li><a href="#" class="text-secondary-300 hover:text-primary-400 transition-colors">Energy Storage</a></li>
                        <li><a href="#" class="text-secondary-300 hover:text-primary-400 transition-colors">Consulting</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Contact Us</h4>
                    <p class="text-secondary-300 mb-2">123 Green Energy Street, Eco City</p>
                    <p class="text-secondary-300 mb-2">info@oxygen.com</p>
                    <p class="text-secondary-300">+1 (555) 123-4567</p>
                </div>
            </div>
            <div class="border-t border-secondary-800 mt-8 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-secondary-400 text-sm">© {{ date('Y') }} Oxygen. All rights reserved.</p>
                <p class="text-secondary-400 text-sm mt-4 md:mt-0">Made with ❤️ by LaraCopilot</p>
            </div>
        </div>
    </footer>

    <script>
        $(document).ready(function() {
            // Mobile menu toggle
            $('#mobile-menu-button').click(function() {
                $('#mobile-menu').toggleClass('hidden');
            });

            // Smooth scrolling for anchor links
            $('a[href^="#"]').on('click', function(e) {
                e.preventDefault();
                var target = this.hash;
                var $target = $(target);

                $('html, body').stop().animate({
                    'scrollTop': $target.offset().top - 80
                }, 900, 'swing', function() {
                    window.location.hash = target;
                });
            });

            // Animate elements on scroll
            function checkVisibility() {
                $('.animate-on-scroll').each(function() {
                    var elementTop = $(this).offset().top;
                    var viewportBottom = $(window).scrollTop() + $(window).height();

                    if (elementTop < viewportBottom - 100) {
                        $(this).addClass('animate');
                    }
                });
            }

            $(window).on('scroll', checkVisibility);
            checkVisibility();

            // Initialize animations
            $('.animate-on-scroll').addClass('opacity-0');
        });
    </script>
</body>
</html>