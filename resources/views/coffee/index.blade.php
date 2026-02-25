<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffee Shop | Menu</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-100 text-stone-900">

    <nav class="p-6 bg-white shadow-sm flex justify-between items-center">
        <span class="text-2xl font-black text-amber-800 tracking-tighter">☕ CAFE.LO</span>
        <div class="space-x-6 font-semibold">
            <a href="/" class="text-stone-400 hover:text-stone-900">Home</a>
            <a href="/coffee" class="text-amber-800">Menu</a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto py-16 px-6">
        <h1 class="text-5xl font-black mb-12">Our Coffee Menu</h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($coffees as $coffee)
                <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col">
                    
                    <div class="h-48 overflow-hidden">
                        <img src="{{ $coffee['image'] }}" class="w-full h-full object-cover" alt="{{ $coffee['name'] }}">
                    </div>

                    <div class="p-8 flex-grow">
                        <div class="flex justify-between items-center mb-4">
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest {{ ($coffee['is_hot'] ?? true) ? 'bg-orange-100 text-orange-700' : 'bg-blue-100 text-blue-700' }}">
                                {{ ($coffee['is_hot'] ?? true) ? 'Hot' : 'Cold' }}
                            </span>
                            <span class="text-xl font-bold">${{ number_format($coffee['price'], 2) }}</span>
                        </div>

                        <h2 class="text-2xl font-bold mb-4">{{ $coffee['name'] }}</h2>
                        
                        <ul class="space-y-2 mb-8">
                            @foreach($coffee['features'] as $feature)
                                <li class="text-stone-500 text-sm flex items-center">
                                    <span class="w-1 h-1 bg-amber-600 rounded-full mr-2"></span>
                                    {{ $feature }}
                                </li>
                            @endforeach
                        </ul>

                        <button class="w-full py-4 bg-stone-900 text-white rounded-2xl font-bold hover:bg-amber-800 transition mt-auto">
                            Add to Order
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </main>

</body>
</html>