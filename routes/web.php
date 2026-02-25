<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about.index', [
        'name' => 'John Doe',
        'age' => 30,
        'hobbies' => ['Reading', 'Traveling', 'Cooking']
    ]);
});

Route::get('/coffee', function () {
    $coffees = [
        [
            'name' => 'Caramel Macchiato',
            'price' => 4.50,
            'features' => ['Sweet', 'Creamy', 'Caramel Drizzle'],
            'is_hot' => true,
            'image' => 'https://images.unsplash.com/photo-1551030173-122ad3d81ca7?q=80&w=400'
        ],
        [
            'name' => 'Iced Americano',
            'price' => 3.00,
            'features' => ['Strong', 'Refreshing', 'Low Calorie'],
            'is_hot' => false,
            'image' => 'https://images.unsplash.com/photo-1551030173-122ad3d81ca7?q=80&w=400'
        ],
        [
            'name' => 'Oat Milk Latte',
            'price' => 5.25,
            'features' => ['Dairy-free', 'Smooth', 'Nutty Flavor'],
            'is_hot' => true,
            'image' => 'https://images.unsplash.com/photo-1551030173-122ad3d81ca7?q=80&w=400'
        ],
    ];

    return view('coffee.index', ['coffees' => $coffees]);
});