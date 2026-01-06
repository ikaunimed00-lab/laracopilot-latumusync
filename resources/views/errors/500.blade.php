@extends('layouts.app')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-primary-50 to-white">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center justify-center">
                <div class="md:w-1/2 mb-12 md:mb-0 text-center md:text-left">
                    <h1 class="text-6xl md:text-8xl font-bold text-primary-600 mb-4">500</h1>
                    <h2 class="text-2xl md:text-3xl font-bold text-secondary-900 mb-4">Server Error</h2>
                    <p class="text-lg text-secondary-600 mb-8 max-w-md">
                        Something went wrong on our end. Please try again later.
                    </p>
                    <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                        <a href="/" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg font-medium transition-colors duration-200">
                            Go to Homepage
                        </a>
                        <a href="#contact" class="border border-primary-600 hover:bg-primary-50 text-primary-600 px-6 py-3 rounded-lg font-medium transition-colors duration-200">
                            Contact Support
                        </a>
                    </div>
                </div>
                <div class="md:w-1/2">
                    <img src="https://image.pollinations.ai/prompt/500%20server%20error%20page%20illustration%20with%20modern%20clean%20energy%20theme%20solar%20panels%20and%20wind%20turbines%20in%20background%20800x600" alt="500 Error Illustration" class="rounded-xl shadow-2xl w-full h-auto">
                </div>
            </div>
        </div>
    </div>
@endsection