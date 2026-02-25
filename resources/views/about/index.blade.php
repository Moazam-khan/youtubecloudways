<x-layout>
    <nav class="p-6 flex justify-end">
        <a href="/" class="text-amber-700 font-medium hover:text-amber-900 transition-colors">
            Home
        </a>
    </nav>

    <main class="flex flex-col items-center justify-center py-20 px-4 text-center">
        <h1 class="text-5xl md:text-6xl font-extrabold text-white bg-amber-700 px-6 py-3 rounded-lg shadow-xl transform -rotate-1">
            About Us
        </h1>
        <p class="mt-6 text-gray-600 max-w-lg text-lg">
            Hi, I'm {{ $name }}. I'm {{ $age }} years old and I enjoy {{ implode(', ', $hobbies) }}.
        </p>
    </main>
</x-layout>