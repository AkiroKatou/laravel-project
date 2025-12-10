<nav class="bg-indigo-700 text-white shadow-lg sticky top-0 z-50">
    <div class="container mx-auto px-6 py-5 flex justify-between items-center">
        <a href="{{ route('home') }}" class="text-2xl font-bold">MyLaravel</a>
        <div class="space-x-8 text-lg">
            <a href="{{ route('home') }}" class="hover:text-yellow-300 transition">Home</a>
            <a href="{{ route('about') }}" class="hover:text-yellow-300 transition">About</a>
            <a href="{{ route('contact') }}" class="hover:text-yellow-300 transition">Contact</a>
        </div>
    </div>
</nav>