<div class="max-w-4xl mx-auto py-12">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-800 mb-4">Compare Prices Across Top Stores</h1>
        <p class="text-xl text-gray-600">Find the best deals on Flipkart, Amazon and Snapdeal</p>
    </div>

    <form action="results.php" method="POST" class="bg-white p-8 rounded-lg shadow-lg">
        <div class="flex">
            <input type="text" name="searchtext" placeholder="Search for products..." 
                   class="flex-grow p-4 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button type="submit" class="bg-blue-600 text-white px-6 rounded-r-lg hover:bg-blue-700 transition">
                <i class="fas fa-search mr-2"></i> Search
            </button>
        </div>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">
        <div class="bg-blue-600 p-6 rounded-lg shadow text-center text-white">
            <i class="fas fa-store text-4xl mb-4"></i>
            <h3 class="text-xl font-bold mb-2">Flipkart</h3>
            <p>Compare prices from India's leading online marketplace</p>
        </div>
        <div class="bg-gray-900 p-6 rounded-lg shadow text-center text-white">
            <i class="fab fa-amazon text-4xl mb-4"></i>
            <h3 class="text-xl font-bold mb-2">Amazon</h3>
            <p>Find the best deals on Amazon India</p>
        </div>
        <div class="bg-red-600 p-6 rounded-lg shadow text-center text-white">
            <i class="fas fa-tag text-4xl mb-4"></i>
            <h3 class="text-xl font-bold mb-2">Snapdeal</h3>
            <p>Discover great value products on Snapdeal</p>
        </div>
    </div>
</div>