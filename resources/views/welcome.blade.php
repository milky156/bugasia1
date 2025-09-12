<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Commerce Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="antialiased bg-gray-100 text-gray-800">

    <!-- Navbar -->
    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-indigo-600">Bugasia Shop</h1>
            <nav class="space-x-6">
                <a href="#" class="hover:text-indigo-600">Home</a>
                <a href="#" class="hover:text-indigo-600">Shop</a>
                <a href="#" class="hover:text-indigo-600">About</a>
                <a href="#" class="hover:text-indigo-600">Contact</a>
            </nav>
            <a href="#" class="relative">
                <svg xmlns="http://www.w3.org/2000/svg" 
                     class="h-6 w-6 text-gray-600 hover:text-indigo-600" 
                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                           d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-2.293 
                           2.293c-.63.63-.184 1.707.707 1.707H17m0 
                           0a2 2 0 100 4 2 2 0 000-4zm-8 
                           2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full px-1">3</span>
            </a>
        </div>
    </header>

    <!-- Hero -->
    <section class="bg-indigo-600 text-white py-20 text-center">
        <h2 class="text-4xl font-extrabold">Welcome to Bugasia E-Commerce</h2>
        <p class="mt-4 text-lg">Shop the latest products at unbeatable prices</p>
        <a href="#products" class="mt-6 inline-block bg-white text-indigo-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-200">Shop Now</a>
    </section>

    <!-- Products -->
    <section id="products" class="max-w-7xl mx-auto px-6 py-16">
        <h3 class="text-2xl font-bold mb-8 text-center">Featured Products</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
            
            <!-- Product Card -->
            <div class="bg-white rounded-lg shadow p-4">
                <img src="https://via.placeholder.com/300x200" alt="Product" class="rounded-md">
                <h4 class="mt-4 font-semibold text-lg">Product 1</h4>
                <p class="text-gray-600">$29.99</p>
                <button class="mt-3 bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Add to Cart</button>
            </div>

            <div class="bg-white rounded-lg shadow p-4">
                <img src="https://via.placeholder.com/300x200" alt="Product" class="rounded-md">
                <h4 class="mt-4 font-semibold text-lg">Product 2</h4>
                <p class="text-gray-600">$49.99</p>
                <button class="mt-3 bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Add to Cart</button>
            </div>

            <div class="bg-white rounded-lg shadow p-4">
                <img src="https://via.placeholder.com/300x200" alt="Product" class="rounded-md">
                <h4 class="mt-4 font-semibold text-lg">Product 3</h4>
                <p class="text-gray-600">$19.99</p>
                <button class="mt-3 bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Add to Cart</button>
            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-6 mt-12">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <p>&copy; {{ date('Y') }} Bugasia Shop. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
