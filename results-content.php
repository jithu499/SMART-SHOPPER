<div class="max-w-7xl mx-auto py-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Search Results for "<?php echo htmlspecialchars($search_query ?? ''); ?>"</h2>
    
    <?php if(empty($search_query)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            Please enter a search term on the home page.
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Flipkart Results -->
            <div class="bg-blue-600 rounded-lg shadow overflow-hidden text-white">
                <div class="p-4">
                    <div class="flex items-center mb-4">
                        <i class="fas fa-store text-2xl mr-2"></i>
                        <h3 class="text-xl font-bold">Flipkart</h3>
                    </div>
                    
                    <?php if(!empty($flipkart_results['products'])): ?>
                        <div class="space-y-4">
                            <?php foreach(array_slice($flipkart_results['products'], 0, PRODUCT_COUNT) as $product): ?>
                                <div class="bg-white text-gray-800 p-3 rounded">
                                    <p class="font-medium"><?php echo htmlspecialchars($product['title']) ?></p>
                                    <p class="text-green-600 font-bold"><?php echo htmlspecialchars($product['price']) ?></p>
                                    <a href="<?php echo htmlspecialchars($product['url']) ?>" 
                                       class="inline-block mt-2 px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                                        View Product
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="bg-white text-gray-800 p-3 rounded">
                            No products found on Flipkart
                        </div>
                    <?php endif; ?>
                    
                    <a href="https://www.flipkart.com/search?q=<?php echo urlencode($search_query); ?>" 
                       class="block mt-4 text-center bg-white text-blue-600 px-4 py-2 rounded hover:bg-gray-100 transition">
                        View All on Flipkart
                    </a>
                </div>
            </div>
            
            <!-- Amazon Results -->
            <div class="bg-gray-900 rounded-lg shadow overflow-hidden text-white">
                <div class="p-4">
                    <div class="flex items-center mb-4">
                        <i class="fab fa-amazon text-2xl mr-2"></i>
                        <h3 class="text-xl font-bold">Amazon</h3>
                    </div>
                    
                    <?php if(!empty($amazon_results['products'])): ?>
                        <div class="space-y-4">
                            <?php foreach(array_slice($amazon_results['products'], 0, PRODUCT_COUNT) as $product): ?>
                                <div class="bg-white text-gray-800 p-3 rounded">
                                    <p class="font-medium"><?php echo htmlspecialchars($product['title']) ?></p>
                                    <p class="text-green-600 font-bold"><?php echo htmlspecialchars($product['price']) ?></p>
                                    <a href="<?php echo htmlspecialchars($product['url']) ?>" 
                                       class="inline-block mt-2 px-3 py-1 bg-gray-900 text-white rounded hover:bg-gray-800 transition">
                                        View Product
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="bg-white text-gray-800 p-3 rounded">
                            No products found on Amazon
                        </div>
                    <?php endif; ?>
                    
                    <a href="https://www.amazon.in/s?k=<?php echo urlencode($search_query); ?>" 
                       class="block mt-4 text-center bg-white text-gray-900 px-4 py-2 rounded hover:bg-gray-100 transition">
                        View All on Amazon
                    </a>
                </div>
            </div>
            
            <!-- Snapdeal Results -->
            <div class="bg-red-600 rounded-lg shadow overflow-hidden text-white">
                <div class="p-4">
                    <div class="flex items-center mb-4">
                        <i class="fas fa-tag text-2xl mr-2"></i>
                        <h3 class="text-xl font-bold">Snapdeal</h3>
                    </div>
                    
                    <?php if(!empty($snapdeal_results['products'])): ?>
                        <div class="space-y-4">
                            <?php foreach(array_slice($snapdeal_results['products'], 0, PRODUCT_COUNT) as $product): ?>
                                <div class="bg-white text-gray-800 p-3 rounded">
                                    <p class="font-medium"><?php echo htmlspecialchars($product['title']) ?></p>
                                    <p class="text-green-600 font-bold"><?php echo htmlspecialchars($product['price']) ?></p>
                                    <a href="<?php echo htmlspecialchars($product['url']) ?>" 
                                       class="inline-block mt-2 px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">
                                        View Product
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="bg-white text-gray-800 p-3 rounded">
                            No products found on Snapdeal
                        </div>
                    <?php endif; ?>
                    
                    <a href="https://www.snapdeal.com/search?keyword=<?php echo urlencode($search_query); ?>" 
                       class="block mt-4 text-center bg-white text-red-600 px-4 py-2 rounded hover:bg-gray-100 transition">
                        View All on Snapdeal
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>