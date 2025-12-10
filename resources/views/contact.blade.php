<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-purple-50 to-pink-100 min-h-screen font-sans">

    @include('partials.nav')

    <div class="container mx-auto px-6 py-16">
        <h1 class="text-5xl font-bold text-center text-gray-800 mb-12">Contact Us</h1>

        <div class="max-w-4xl mx-auto grid md:grid-cols-2 gap-12">
            <!-- Contact Info -->
            <div class="bg-white p-10 rounded-xl shadow-2xl">
                <h2 class="text-3xl font-bold text-purple-700 mb-6">Get in Touch</h2>
                <div class="space-y-5 text-lg text-gray-700">
                    <p class="flex items-center"><strong class="mr-3">Email:</strong> hello@example.com</p>
                    <p class="flex items-center"><strong class="mr-3">Phone:</strong> +123 456 7890</p>
                    <p class="flex items-center"><strong class="mr-3">Address:</strong> 123 Laravel Street, Web City</p>
                    <p class="flex items-center"><strong class="mr-3">Working Hours:</strong> Mon–Fri, 9AM–6PM</p>
                </div>
            </div>

            <!-- Simple Contact Form (static - no backend needed for assignment) -->
            <div class="bg-white p-10 rounded-xl shadow-2xl">
                <h2 class="text-3xl font-bold text-pink-700 mb-6">Send Us a Message</h2>
                <form class="space-y-6">
                    <input type="text" placeholder="Your Name" class="w-full p-4 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500">
                    <input type="email" placeholder="Your Email" class="w-full p-4 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500">
                    <textarea rows="5" placeholder="Your Message" class="w-full p-4 border border-gray-300 rounded-lg focus:outline-none focus:border-pink-500"></textarea>
                    <button type="submit" class="w-full bg-pink-600 hover:bg-pink-700 text-white font-bold py-4 rounded-lg transition">
                        Send Message
                    </button>
                </form>
                <p class="text-sm text-gray-500 mt-4 text-center">* This is a demo form (no email will be sent)</p>
            </div>
        </div>
    </div>
</body>
</html>