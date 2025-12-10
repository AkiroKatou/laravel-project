<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - My Laravel Site</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen font-sans">

    @include('partials.nav')

    <div class="container mx-auto px-6 py-16 text-center">
        <h1 class="text-5xl md:text-6xl font-extrabold text-gray-800 mb-6">
            Welcome to Our Website
        </h1>
        <p class="text-xl text-gray-600 max-w-3xl mx-auto mb-10">
            We are glad to have you here! This is a simple Laravel project built with Blade templates 
            to demonstrate routing and views.
        </p>
        <div class="flex justify-center space-x-6">
            <a href="{{ route('about') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-8 rounded-lg shadow-lg transition">
                Learn More About Us
            </a>
            <a href="{{ route('contact') }}" 
               class="bg-green-600 hover:bg-green-700 text-white font-bold py-4 px-8 rounded-lg shadow-lg transition">
                Get in Touch
            </a>
        </div>
    </div>

    <footer class="bg-gray-800 text-white text-center py-8 mt-20">
        <p>&copy; {{ date('Y') }} My Laravel Site. All rights reserved.</p>
    </footer>
</body>
</html>