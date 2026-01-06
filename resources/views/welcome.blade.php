@extends('layouts.app')

@section('title', 'Oxygen - Modern Web Solutions')

@section('meta-description', 'Oxygen provides modern web solutions that help your business grow and succeed in the digital age.')

@section('meta-keywords', 'web development, digital solutions, oxygen, modern web, business growth')

@section('content')
    <!-- Hero Section -->
    <section class="hero-bg text-white py-20 md:py-32 animate-on-scroll" style="animation-delay: 0.2s;">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">Modern Web Solutions for Your Business</h1>
            <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto">We create innovative digital experiences that drive your business forward in the digital age.</p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="/contact" class="bg-white text-blue-600 px-8 py-4 rounded-lg font-semibold hover:bg-gray-100 transition-colors duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    Get Started
                </a>
                <a href="/services" class="border-2 border-white text-white px-8 py-4 rounded-lg font-semibold hover:bg-white/10 transition-colors duration-200">
                    Learn More
                </a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-16 bg-white animate-on-scroll" style="animation-delay: 0.4s;">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Why Choose Oxygen?</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">We offer comprehensive solutions tailored to your business needs with a focus on quality and innovation.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="feature-card bg-white p-8 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 border border-gray-100">
                    <div class="w-16 h-16 bg-blue-100 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-rocket text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Fast Development</h3>
                    <p class="text-gray-600">Our team delivers high-quality projects quickly without compromising on quality.</p>
                </div>

                <!-- Feature 2 -->
                <div class="feature-card bg-white p-8 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 border border-gray-100">
                    <div class="w-16 h-16 bg-green-100 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-mobile-alt text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Responsive Design</h3>
                    <p class="text-gray-600">We create websites that look great on any device, from desktop to mobile.</p>
                </div>

                <!-- Feature 3 -->
                <div class="feature-card bg-white p-8 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 border border-gray-100">
                    <div class="w-16 h-16 bg-purple-100 rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-chart-line text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Data-Driven</h3>
                    <p class="text-gray-600">Our solutions are built on data and analytics to ensure maximum effectiveness.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="py-16 bg-gray-50 animate-on-scroll" style="animation-delay: 0.6s;">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center gap-12">
                <div class="md:w-1/2">
                    <img src="https://image.pollinations.ai/prompt/modern%20business%20team%20collaboration%20office%20workplace%20professional%20teamwork%201200x800" alt="Our Team" class="rounded-xl shadow-lg w-full h-auto">
                </div>
                <div class="md:w-1/2">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">About Oxygen</h2>
                    <p class="text-lg text-gray-600 mb-6">Oxygen is a digital agency specializing in creating modern web solutions that help businesses grow and succeed in the digital age. With a team of experienced professionals, we deliver innovative and effective solutions tailored to your unique needs.</p>
                    <p class="text-lg text-gray-600 mb-8">Our mission is to empower businesses with cutting-edge digital tools and strategies that drive growth, improve efficiency, and enhance customer experiences.</p>
                    <a href="/about" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors duration-200 shadow-md hover:shadow-lg">
                        Learn More About Us
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-16 bg-white animate-on-scroll" style="animation-delay: 0.8s;">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Our Services</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">We offer a comprehensive range of services to help your business thrive in the digital world.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Service 1 -->
                <div class="service-card bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 border border-gray-100">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-code text-blue-600 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Web Development</h3>
                    <p class="text-gray-600 text-sm">Custom web development solutions tailored to your business needs.</p>
                </div>

                <!-- Service 2 -->
                <div class="service-card bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 border border-gray-100">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-bullhorn text-green-600 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Digital Marketing</h3>
                    <p class="text-gray-600 text-sm">Comprehensive digital marketing strategies to grow your business.</p>
                </div>

                <!-- Service 3 -->
                <div class="service-card bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 border border-gray-100">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-paint-brush text-purple-600 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">UI/UX Design</h3>
                    <p class="text-gray-600 text-sm">Beautiful and intuitive user interfaces designed for optimal user experience.</p>
                </div>

                <!-- Service 4 -->
                <div class="service-card bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 border border-gray-100">
                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mb-4">
                        <i class="fas fa-search text-red-600 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">SEO Optimization</h3>
                    <p class="text-gray-600 text-sm">Improve your search engine rankings with our expert SEO services.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-16 bg-gray-900 text-white animate-on-scroll" style="animation-delay: 1s;">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">What Our Clients Say</h2>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto">Hear from businesses that have transformed with our digital solutions.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Testimonial 1 -->
                <div class="testimonial-card bg-gray-800 p-8 rounded-xl border border-gray-700">
                    <div class="flex items-center mb-6">
                        <img src="https://image.pollinations.ai/prompt/professional%20business%20woman%20headshot%20400x400" alt="Client" class="w-16 h-16 rounded-full mr-4">
                        <div>
                            <h4 class="font-semibold">Sarah Johnson</h4>
                            <p class="text-gray-400 text-sm">CEO, TechCorp</p>
                        </div>
                    </div>
                    <p class="text-gray-300 italic mb-6">"Oxygen transformed our online presence. Their team delivered a stunning website that has significantly increased our customer engagement."</p>
                    <div class="flex text-yellow-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="testimonial-card bg-gray-800 p-8 rounded-xl border border-gray-700">
                    <div class="flex items-center mb-6">
                        <img src="https://image.pollinations.ai/prompt/professional%20business%20man%20headshot%20400x400" alt="Client" class="w-16 h-16 rounded-full mr-4">
                        <div>
                            <h4 class="font-semibold">Michael Chen</h4>
                            <p class="text-gray-400 text-sm">Founder, RetailX</p>
                        </div>
                    </div>
                    <p class="text-gray-300 italic mb-6">"The digital marketing strategies from Oxygen have been a game-changer for our business. Our online sales have increased dramatically."</p>
                    <div class="flex text-yellow-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="testimonial-card bg-gray-800 p-8 rounded-xl border border-gray-700">
                    <div class="flex items-center mb-6">
                        <img src="https://image.pollinations.ai/prompt/professional%20business%20woman%20headshot%20400x400" alt="Client" class="w-16 h-16 rounded-full mr-4">
                        <div>
                            <h4 class="font-semibold">Emily Rodriguez</h4>
                            <p class="text-gray-400 text-sm">Marketing Director, HealthPlus</p>
                        </div>
                    </div>
                    <p class="text-gray-300 italic mb-6">"Oxygen's SEO expertise has helped us rank higher on search engines. Their team is knowledgeable and always available to help."</p>
                    <div class="flex text-yellow-400">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-blue-600 text-white animate-on-scroll" style="animation-delay: 1.2s;">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-6">Ready to Grow Your Business?</h2>
            <p class="text-xl mb-8 max-w-3xl mx-auto">Let's create something amazing together. Contact us today to get started on your digital transformation journey.</p>
            <a href="/contact" class="inline-block bg-white text-blue-600 px-8 py-4 rounded-lg font-semibold hover:bg-gray-100 transition-colors duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                Get in Touch
            </a>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Add animation classes to elements
            $('.animate-on-scroll').addClass('opacity-0');

            // Initialize animations
            function initAnimations() {
                $('.animate-on-scroll').each(function() {
                    var elementTop = $(this).offset().top;
                    var viewportBottom = $(window).scrollTop() + $(window).height();

                    if (elementTop < viewportBottom - 50) {
                        $(this).addClass('animate');
                    }
                });
            }

            // Run on page load
            initAnimations();

            // Run on scroll
            $(window).scroll(function() {
                initAnimations();
            });
        });
    </script>
@endpush