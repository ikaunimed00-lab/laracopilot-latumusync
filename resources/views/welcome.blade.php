@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section id="home" class="relative h-screen flex items-center bg-gradient-to-br from-primary-50 to-white overflow-hidden">
        <div class="container mx-auto px-4 flex flex-col md:flex-row items-center">
            <div class="md:w-1/2 mb-12 md:mb-0 animate-on-scroll" data-animation="slide-up">
                <h1 class="text-4xl md:text-5xl font-bold text-secondary-900 mb-6 leading-tight">
                    Powering the Future with <span class="text-primary-600">Clean Energy</span>
                </h1>
                <p class="text-lg text-secondary-600 mb-8">
                    Oxygen provides innovative clean energy solutions to help businesses and communities transition to a sustainable future.
                </p>
                <div class="flex space-x-4">
                    <a href="#contact" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg font-medium transition-colors duration-200">
                        Get Started
                    </a>
                    <a href="#services" class="border border-primary-600 hover:bg-primary-50 text-primary-600 px-6 py-3 rounded-lg font-medium transition-colors duration-200">
                        Learn More
                    </a>
                </div>
            </div>
            <div class="md:w-1/2 animate-on-scroll" data-animation="slide-up" data-delay="200">
                <div class="relative">
                    <img src="https://image.pollinations.ai/prompt/modern%20solar%20panel%20installation%20professional%20team%20working%20on%20clean%20energy%20project%20with%20modern%20equipment%20in%20sunny%20environment%20800x600" alt="Solar Panel Installation" class="rounded-xl shadow-2xl w-full h-auto">
                    <div class="absolute -bottom-6 -right-6 bg-white p-6 rounded-lg shadow-lg border border-secondary-200">
                        <div class="flex items-center">
                            <div class="bg-primary-100 p-2 rounded-full mr-3">
                                <svg class="h-6 w-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-secondary-800">100+</p>
                                <p class="text-sm text-secondary-500">Projects Completed</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="absolute bottom-0 left-0 w-full h-20 bg-gradient-to-t from-white to-transparent"></div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16 animate-on-scroll" data-animation="fade-in">
                <h2 class="text-3xl md:text-4xl font-bold text-secondary-900 mb-4">About Oxygen</h2>
                <p class="text-lg text-secondary-600 max-w-2xl mx-auto">
                    We are committed to providing clean energy solutions that power the future while protecting the environment.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-xl shadow-lg border border-secondary-100 hover:shadow-xl transition-shadow duration-300 animate-on-scroll" data-animation="slide-up">
                    <div class="bg-primary-100 p-4 rounded-full w-16 h-16 mb-6 flex items-center justify-center">
                        <svg class="h-8 w-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-secondary-900 mb-4">Our Mission</h3>
                    <p class="text-secondary-600">
                        To provide clean, renewable energy solutions that power communities and protect the environment for future generations.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-lg border border-secondary-100 hover:shadow-xl transition-shadow duration-300 animate-on-scroll" data-animation="slide-up" data-delay="200">
                    <div class="bg-primary-100 p-4 rounded-full w-16 h-16 mb-6 flex items-center justify-center">
                        <svg class="h-8 w-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-secondary-900 mb-4">Our Vision</h3>
                    <p class="text-secondary-600">
                        To be the leading provider of clean energy solutions, driving the transition to a sustainable energy future worldwide.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-lg border border-secondary-100 hover:shadow-xl transition-shadow duration-300 animate-on-scroll" data-animation="slide-up" data-delay="400">
                    <div class="bg-primary-100 p-4 rounded-full w-16 h-16 mb-6 flex items-center justify-center">
                        <svg class="h-8 w-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-secondary-900 mb-4">Our Values</h3>
                    <p class="text-secondary-600">
                        Integrity, innovation, sustainability, and community are at the core of everything we do.
                    </p>
                </div>
            </div>

            <div class="mt-16 flex flex-col md:flex-row items-center bg-gradient-to-r from-primary-50 to-primary-100 rounded-xl p-8 shadow-lg animate-on-scroll" data-animation="slide-up">
                <div class="md:w-1/2 mb-8 md:mb-0">
                    <img src="https://image.pollinations.ai/prompt/professional%20team%20working%20in%20modern%20clean%20energy%20office%20with%20solar%20panels%20and%20wind%20turbines%20in%20background%20800x600" alt="Our Team" class="rounded-lg shadow-md w-full h-auto">
                </div>
                <div class="md:w-1/2 md:pl-12">
                    <h3 class="text-2xl font-bold text-secondary-900 mb-4">Meet Our Team</h3>
                    <p class="text-secondary-600 mb-6">
                        Our team of experts brings years of experience in clean energy solutions, renewable energy technologies, and sustainable development.
                    </p>
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <h4 class="font-semibold text-secondary-800">25+</h4>
                            <p class="text-sm text-secondary-500">Experts</p>
                        </div>
                        <div>
                            <h4 class="font-semibold text-secondary-800">100+</h4>
                            <p class="text-sm text-secondary-500">Projects</p>
                        </div>
                        <div>
                            <h4 class="font-semibold text-secondary-800">50+</h4>
                            <p class="text-sm text-secondary-500">Clients</p>
                        </div>
                        <div>
                            <h4 class="font-semibold text-secondary-800">10+</h4>
                            <p class="text-sm text-secondary-500">Years Experience</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-20 bg-secondary-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16 animate-on-scroll" data-animation="fade-in">
                <h2 class="text-3xl md:text-4xl font-bold text-secondary-900 mb-4">Our Services</h2>
                <p class="text-lg text-secondary-600 max-w-2xl mx-auto">
                    We offer a comprehensive range of clean energy solutions to meet your needs.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-lg border border-secondary-100 hover:shadow-xl transition-shadow duration-300 animate-on-scroll" data-animation="slide-up">
                    <div class="bg-primary-100 p-4 rounded-full w-16 h-16 mb-6 flex items-center justify-center">
                        <svg class="h-8 w-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-secondary-900 mb-4">Solar Energy</h3>
                    <p class="text-secondary-600 mb-6">
                        We design and install high-efficiency solar panel systems tailored to your energy needs.
                    </p>
                    <a href="#contact" class="text-primary-600 font-medium hover:underline">Learn More</a>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-lg border border-secondary-100 hover:shadow-xl transition-shadow duration-300 animate-on-scroll" data-animation="slide-up" data-delay="200">
                    <div class="bg-primary-100 p-4 rounded-full w-16 h-16 mb-6 flex items-center justify-center">
                        <svg class="h-8 w-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-secondary-900 mb-4">Wind Power</h3>
                    <p class="text-secondary-600 mb-6">
                        Our wind turbine solutions provide reliable, renewable energy for your property.
                    </p>
                    <a href="#contact" class="text-primary-600 font-medium hover:underline">Learn More</a>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-lg border border-secondary-100 hover:shadow-xl transition-shadow duration-300 animate-on-scroll" data-animation="slide-up" data-delay="400">
                    <div class="bg-primary-100 p-4 rounded-full w-16 h-16 mb-6 flex items-center justify-center">
                        <svg class="h-8 w-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-secondary-900 mb-4">Energy Storage</h3>
                    <p class="text-secondary-600 mb-6">
                        We offer advanced battery storage solutions to optimize your energy usage.
                    </p>
                    <a href="#contact" class="text-primary-600 font-medium hover:underline">Learn More</a>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-lg border border-secondary-100 hover:shadow-xl transition-shadow duration-300 animate-on-scroll" data-animation="slide-up" data-delay="600">
                    <div class="bg-primary-100 p-4 rounded-full w-16 h-16 mb-6 flex items-center justify-center">
                        <svg class="h-8 w-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-secondary-900 mb-4">Consulting</h3>
                    <p class="text-secondary-600 mb-6">
                        Our expert consultants provide guidance on renewable energy solutions and sustainability.
                    </p>
                    <a href="#contact" class="text-primary-600 font-medium hover:underline">Learn More</a>
                </div>
            </div>

            <div class="mt-16 bg-gradient-to-r from-primary-600 to-primary-700 rounded-xl p-8 md:p-12 text-white shadow-lg animate-on-scroll" data-animation="slide-up">
                <div class="flex flex-col md:flex-row items-center">
                    <div class="md:w-2/3 mb-8 md:mb-0">
                        <h3 class="text-2xl font-bold mb-4">Ready to Power Your Future?</h3>
                        <p class="text-primary-100 mb-6">
                            Contact us today to discuss how we can provide clean energy solutions tailored to your needs.
                        </p>
                        <div class="flex space-x-4">
                            <a href="#contact" class="bg-white text-primary-600 px-6 py-3 rounded-lg font-medium hover:bg-secondary-50 transition-colors duration-200">
                                Get a Quote
                            </a>
                            <a href="#contact" class="border border-white text-white px-6 py-3 rounded-lg font-medium hover:bg-white/10 transition-colors duration-200">
                                Contact Us
                            </a>
                        </div>
                    </div>
                    <div class="md:w-1/3 flex justify-center">
                        <div class="relative">
                            <img src="https://image.pollinations.ai/prompt/modern%20solar%20panel%20array%20with%20wind%20turbines%20in%20background%20clean%20energy%20solution%20for%20business%20800x600" alt="Energy Solutions" class="rounded-lg shadow-xl w-full h-auto">
                            <div class="absolute -bottom-4 -right-4 bg-white p-4 rounded-lg shadow-lg">
                                <div class="flex items-center">
                                    <div class="bg-primary-600 p-2 rounded-full mr-3">
                                        <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-secondary-800">Eco-Friendly</p>
                                        <p class="text-sm text-secondary-500">Solutions</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects" class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16 animate-on-scroll" data-animation="fade-in">
                <h2 class="text-3xl md:text-4xl font-bold text-secondary-900 mb-4">Our Projects</h2>
                <p class="text-lg text-secondary-600 max-w-2xl mx-auto">
                    Explore some of our recent clean energy projects that are powering communities and businesses.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-white rounded-xl overflow-hidden shadow-lg border border-secondary-100 hover:shadow-xl transition-shadow duration-300 animate-on-scroll" data-animation="slide-up">
                    <div class="relative">
                        <img src="https://image.pollinations.ai/prompt/modern%20solar%20farm%20with%20solar%20panels%20in%20sunny%20field%20clean%20energy%20project%20800x600" alt="Solar Farm Project" class="w-full h-64 object-cover">
                        <div class="absolute top-0 right-0 bg-primary-600 text-white px-4 py-2 rounded-bl-lg font-medium">
                            Solar Farm
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-secondary-900 mb-2">Green Energy Solar Farm</h3>
                        <p class="text-secondary-600 mb-4">
                            A large-scale solar farm providing clean energy to the community and supporting local jobs.
                        </p>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-secondary-500">Completed: 2022</span>
                            <a href="#" class="text-primary-600 font-medium hover:underline">View Details</a>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl overflow-hidden shadow-lg border border-secondary-100 hover:shadow-xl transition-shadow duration-300 animate-on-scroll" data-animation="slide-up" data-delay="200">
                    <div class="relative">
                        <img src="https://image.pollinations.ai/prompt/modern%20wind%20turbine%20farm%20with%20wind%20turbines%20in%20open%20field%20clean%20energy%20project%20800x600" alt="Wind Turbine Project" class="w-full h-64 object-cover">
                        <div class="absolute top-0 right-0 bg-primary-600 text-white px-4 py-2 rounded-bl-lg font-medium">
                            Wind Farm
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-secondary-900 mb-2">EcoPower Wind Farm</h3>
                        <p class="text-secondary-600 mb-4">
                            A wind turbine farm providing renewable energy and supporting local economic development.
                        </p>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-secondary-500">Completed: 2021</span>
                            <a href="#" class="text-primary-600 font-medium hover:underline">View Details</a>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl overflow-hidden shadow-lg border border-secondary-100 hover:shadow-xl transition-shadow duration-300 animate-on-scroll" data-animation="slide-up" data-delay="400">
                    <div class="relative">
                        <img src="https://image.pollinations.ai/prompt/modern%20residential%20solar%20panel%20installation%20on%20rooftop%20clean%20energy%20project%20800x600" alt="Residential Solar Project" class="w-full h-64 object-cover">
                        <div class="absolute top-0 right-0 bg-primary-600 text-white px-4 py-2 rounded-bl-lg font-medium">
                            Residential
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-secondary-900 mb-2">SunPower Residential Solar</h3>
                        <p class="text-secondary-600 mb-4">
                            Residential solar panel installations helping homeowners reduce their energy costs and carbon footprint.
                        </p>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-secondary-500">Completed: 2023</span>
                            <a href="#" class="text-primary-600 font-medium hover:underline">View Details</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-16 text-center animate-on-scroll" data-animation="fade-in">
                <a href="#" class="inline-block bg-primary-600 hover:bg-primary-700 text-white px-8 py-3 rounded-lg font-medium transition-colors duration-200">
                    View All Projects
                </a>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 bg-secondary-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16 animate-on-scroll" data-animation="fade-in">
                <h2 class="text-3xl md:text-4xl font-bold text-secondary-900 mb-4">Get in Touch</h2>
                <p class="text-lg text-secondary-600 max-w-2xl mx-auto">
                    We'd love to hear from you. Contact us for more information or to schedule a consultation.
                </p>
            </div>

            <div class="flex flex-col md:flex-row gap-12">
                <div class="md:w-1/2 bg-white p-8 rounded-xl shadow-lg border border-secondary-100 animate-on-scroll" data-animation="slide-up">
                    <h3 class="text-2xl font-bold text-secondary-900 mb-6">Contact Information</h3>
                    <div class="space-y-6">
                        <div class="flex items-start">
                            <div class="bg-primary-100 p-3 rounded-full mr-4">
                                <svg class="h-6 w-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-secondary-800">Our Address</h4>
                                <p class="text-secondary-600">123 Green Energy Street, Eco City, 10001</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="bg-primary-100 p-3 rounded-full mr-4">
                                <svg class="h-6 w-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-secondary-800">Phone Number</h4>
                                <p class="text-secondary-600">+1 (555) 123-4567</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="bg-primary-100 p-3 rounded-full mr-4">
                                <svg class="h-6 w-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-secondary-800">Email Address</h4>
                                <p class="text-secondary-600">info@oxygen.com</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="bg-primary-100 p-3 rounded-full mr-4">
                                <svg class="h-6 w-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-secondary-800">Business Hours</h4>
                                <p class="text-secondary-600">Monday - Friday: 9am - 5pm</p>
                                <p class="text-secondary-600">Saturday: 10am - 2pm</p>
                                <p class="text-secondary-600">Sunday: Closed</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="md:w-1/2 bg-white p-8 rounded-xl shadow-lg border border-secondary-100 animate-on-scroll" data-animation="slide-up" data-delay="200">
                    <h3 class="text-2xl font-bold text-secondary-900 mb-6">Send Us a Message</h3>
                    <form>
                        <div class="mb-6">
                            <label for="name" class="block text-sm font-medium text-secondary-700 mb-2">Full Name</label>
                            <input type="text" id="name" name="name" class="w-full px-4 py-3 rounded-lg border border-secondary-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition-colors duration-200">
                        </div>

                        <div class="mb-6">
                            <label for="email" class="block text-sm font-medium text-secondary-700 mb-2">Email Address</label>
                            <input type="email" id="email" name="email" class="w-full px-4 py-3 rounded-lg border border-secondary-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition-colors duration-200">
                        </div>

                        <div class="mb-6">
                            <label for="phone" class="block text-sm font-medium text-secondary-700 mb-2">Phone Number</label>
                            <input type="tel" id="phone" name="phone" class="w-full px-4 py-3 rounded-lg border border-secondary-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition-colors duration-200">
                        </div>

                        <div class="mb-6">
                            <label for="message" class="block text-sm font-medium text-secondary-700 mb-2">Your Message</label>
                            <textarea id="message" name="message" rows="5" class="w-full px-4 py-3 rounded-lg border border-secondary-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-200 outline-none transition-colors duration-200"></textarea>
                        </div>

                        <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg font-medium transition-colors duration-200">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>

            <div class="mt-16 rounded-xl overflow-hidden shadow-lg animate-on-scroll" data-animation="slide-up">
                <div class="h-96 w-full">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.2153025368335!2d-73.9878440845942!3d40.74844097932853!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c259a9b3117469%3A0xd134e199a405a163!2sEmpire%20State%20Building!5e0!3m2!1sen!2sus!4v1620000000000!5m2!1sen!2sus" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </section>
@endsection