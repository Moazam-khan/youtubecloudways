<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title></title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->
      
    </head>
   <body> 

  <nav class="p-6 flex justify-end">
  <a href="/about" class="text-amber-700 font-medium hover:text-amber-900 transition-colors">
    About Us
  </a>

    <a href="/coffee" class="text-amber-700 font-medium hover:text-amber-900 transition-colors">
  Coffee Menu
  </a>
</nav>

<main class="flex flex-col items-center justify-center py-20 px-4 text-center">
  <h1 class="text-5xl md:text-6xl font-extrabold text-white bg-amber-700 px-6 py-3 rounded-lg shadow-xl transform -rotate-1">
    Welcome to <span class="block text-amber-200">Cloudways YouTube Channel</span>
  </h1>
  <p class="mt-6 text-gray-600 max-w-lg text-lg">
    Level up your cloud hosting game with expert tutorials, tips, and deep dives.
  </p>
</main>
   </body>
</html>
