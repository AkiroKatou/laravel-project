<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-green-50 to-teal-100 min-h-screen font-sans">

    @include('partials.nav')

    <div class="container mx-auto px-6 py-16">
        <h1 class="text-5xl font-bold text-center text-gray-800 mb-12">About Us</h1>

        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-semibold text-gray-700 mb-4">Our Mission</h2>
                <p class="text-lg text-gray-600 leading-relaxed">
                    To deliver clean, fast, and beautiful web experiences using modern tools like Laravel and Tailwind CSS.
                </p>
                <p class="text-lg text-gray-600 leading-relaxed mt-4">
                    We believe in simplicity, performance, and writing code that is easy to understand and maintain.
                </p>
            </div>
            <div class="bg-white p-8 rounded-xl shadow-xl">
                <h3 class="text-2xl font-bold text-indigo-600 mb-4">Why Laravel?</h3>
                <ul class="space-y-3 text-gray-700">
                    <li class="flex items-start"><span class="text-green-500 mr-2">✓</span> Elegant syntax</li>
                    <li class="flex items-start"><span class="text-green-500 mr-2">✓</span> Powerful routing system</li>
                    <li class="flex items-start"><span class="text-green-500 mr-2">✓</span> Blade templating engine</li>
                    <li class="flex items-start"><span class="text-green-500 mr-2">✓</span> Great community & documentation</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>