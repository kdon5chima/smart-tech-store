<?php

use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $products = Product::all(); // Grabs all your laptops/phones
    return view('welcome', compact('products'));
});