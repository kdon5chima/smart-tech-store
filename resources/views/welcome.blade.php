<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Tech Store - Buy Laptops & Phones</title>
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 font-sans">

    <nav class="bg-blue-600 p-4 text-white shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold">Smart Tech Store 💻</h1>
            <a href="/admin" class="bg-white text-blue-600 px-4 py-2 rounded-lg font-bold">Seller Login</a>
        </div>
    </nav>

    <div class="container mx-auto py-10 px-4">
        <h2 class="text-3xl font-bold mb-8 text-gray-800 text-center">Our Latest Inventory</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @foreach($products as $product)
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
                <img src="{{ asset('storage/' . $product->thumbnail) }}" 
                     alt="{{ $product->name }}" 
                     class="h-48 w-full object-cover">

                <div class="p-5">
                    <span class="text-xs font-semibold text-blue-500 uppercase">{{ $product->brand }}</span>
                    <h3 class="text-lg font-bold text-gray-900 mt-1">{{ $product->name }}</h3>
                    <p class="text-gray-600 text-sm mt-2 line-clamp-2">{!! $product->description !!}</p>
                    
                    <div class="mt-4 flex justify-between items-center">
                        <span class="text-xl font-bold text-green-600">₦{{ number_format($product->price) }}</span>
                        <span class="text-xs px-2 py-1 bg-gray-200 rounded text-gray-600">Stock: {{ $product->stock }}</span>
                    </div>

                    <button class="w-full mt-6 bg-blue-600 text-white py-2 rounded-lg font-semibold hover:bg-blue-700">
                        Buy Now
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</body>
</html>