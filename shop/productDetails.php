<?php
// Get product details
$stmt = $conn->prepare("SELECT p.*, pc.name as category_name 
                        FROM products p 
                        JOIN product_categories pc ON p.category_id = pc.id 
                        WHERE p.id = ?");
$stmt->bind_param("i", $productId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<div class='max-w-7xl mx-auto px-4 py-16 text-center'>";
    echo "<h2 class='text-2xl font-bold text-gray-900'>Product not found</h2>";
    echo "<a href='shop.php' class='text-indigo-600 hover:underline mt-4 inline-block'>Back to Shop</a>";
    echo "</div>";
    return;
}

$product = $result->fetch_assoc();
$sizes = json_decode($product['sizes'], true) ?? [];
$colors = json_decode($product['colors'], true) ?? [];
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <!-- Breadcrumb -->
    <nav class="mb-8 text-sm">
        <a href="shop.php" class="text-indigo-600 hover:underline">Home</a>
        <span class="mx-2 text-gray-500">/</span>
        <a href="shop.php?category=<?php echo $product['category_id']; ?>" class="text-indigo-600 hover:underline">
            <?php echo htmlspecialchars($product['category_name']); ?>
        </a>
        <span class="mx-2 text-gray-500">/</span>
        <span class="text-gray-700"><?php echo htmlspecialchars($product['name']); ?></span>
    </nav>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
        <!-- Product Image -->
        <div>
            <div class="bg-gray-200 rounded-lg overflow-hidden mb-4">
                <?php if ($product['image']): ?>
                    <img src="public/images/products/<?php echo htmlspecialchars($product['image']); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                         class="w-full h-96 object-cover"
                         onerror="this.src='https://via.placeholder.com/600x600?text=<?php echo urlencode($product['name']); ?>'">
                <?php else: ?>
                    <div class="w-full h-96 flex items-center justify-center bg-gradient-to-br from-indigo-100 to-purple-100">
                        <span class="text-8xl">👕</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Product Info -->
        <div>
            <h1 class="text-4xl font-bold text-gray-900 mb-4"><?php echo htmlspecialchars($product['name']); ?></h1>
            
            <div class="flex items-center mb-6">
                <span class="text-4xl font-bold text-indigo-600">$<?php echo number_format($product['price'], 2); ?></span>
                <?php if ($product['stock'] > 0): ?>
                    <span class="ml-4 text-green-600 font-medium">In Stock (<?php echo $product['stock']; ?> available)</span>
                <?php else: ?>
                    <span class="ml-4 text-red-600 font-medium">Out of Stock</span>
                <?php endif; ?>
            </div>

            <div class="border-t border-b border-gray-200 py-6 mb-6">
                <p class="text-gray-700 leading-relaxed"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
            </div>

            <form action="server/shopRequests.php" method="POST" class="space-y-6">
                <input type="hidden" name="addToCart" value="1">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

                <!-- Size Selection -->
                <?php if (!empty($sizes)): ?>
                <div>
                    <label class="block text-sm font-semibold text-gray-900 mb-3">Select Size</label>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach ($sizes as $size): ?>
                            <label class="cursor-pointer">
                                <input type="radio" name="size" value="<?php echo htmlspecialchars($size); ?>" 
                                       class="peer sr-only" required>
                                <div class="px-4 py-2 border-2 border-gray-300 rounded-lg peer-checked:border-indigo-600 peer-checked:bg-indigo-50 hover:border-indigo-400">
                                    <?php echo htmlspecialchars($size); ?>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Color Selection -->
                <?php if (!empty($colors)): ?>
                <div>
                    <label class="block text-sm font-semibold text-gray-900 mb-3">Select Color</label>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach ($colors as $color): ?>
                            <label class="cursor-pointer">
                                <input type="radio" name="color" value="<?php echo htmlspecialchars($color); ?>" 
                                       class="peer sr-only" required>
                                <div class="px-4 py-2 border-2 border-gray-300 rounded-lg peer-checked:border-indigo-600 peer-checked:bg-indigo-50 hover:border-indigo-400">
                                    <?php echo htmlspecialchars($color); ?>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Quantity -->
                <div>
                    <label class="block text-sm font-semibold text-gray-900 mb-3">Quantity</label>
                    <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>"
                           class="w-24 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <!-- Add to Cart Button -->
                <?php if ($product['stock'] > 0): ?>
                    <?php if (isset($_SESSION['user'])): ?>
                        <button type="submit" 
                                class="w-full bg-indigo-600 text-white py-4 rounded-lg font-semibold hover:bg-indigo-700 transition duration-200 flex items-center justify-center space-x-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            <span>Add to Cart</span>
                        </button>
                    <?php else: ?>
                        <a href="index.php?login" 
                           class="block w-full bg-gray-600 text-white py-4 rounded-lg font-semibold hover:bg-gray-700 transition duration-200 text-center">
                            Login to Purchase
                        </a>
                    <?php endif; ?>
                <?php else: ?>
                    <button type="button" disabled
                            class="w-full bg-gray-400 text-white py-4 rounded-lg font-semibold cursor-not-allowed">
                        Out of Stock
                    </button>
                <?php endif; ?>
            </form>

            <!-- Product Details -->
            <div class="mt-8 space-y-4">
                <div class="flex items-start">
                    <svg class="w-6 h-6 text-indigo-600 mr-3 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <div>
                        <h4 class="font-semibold text-gray-900">Free Shipping</h4>
                        <p class="text-gray-600 text-sm">On orders over $50</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <svg class="w-6 h-6 text-indigo-600 mr-3 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    <div>
                        <h4 class="font-semibold text-gray-900">Easy Returns</h4>
                        <p class="text-gray-600 text-sm">30-day return policy</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <?php
    $relatedStmt = $conn->prepare("SELECT * FROM products WHERE category_id = ? AND id != ? LIMIT 4");
    $relatedStmt->bind_param("ii", $product['category_id'], $productId);
    $relatedStmt->execute();
    $relatedResult = $relatedStmt->get_result();
    
    if ($relatedResult->num_rows > 0):
    ?>
    <div class="mt-16">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">You May Also Like</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php while ($related = $relatedResult->fetch_assoc()): ?>
                <a href="shop.php?product=<?php echo $related['id']; ?>" class="bg-white rounded-lg shadow-md overflow-hidden product-card">
                    <div class="h-48 bg-gray-200">
                        <?php if ($related['image']): ?>
                            <img src="public/images/products/<?php echo htmlspecialchars($related['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($related['name']); ?>"
                                 class="w-full h-full object-cover"
                                 onerror="this.src='https://via.placeholder.com/300x300?text=<?php echo urlencode($related['name']); ?>'">
                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-indigo-100 to-purple-100">
                                <span class="text-4xl">👕</span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-900 mb-2"><?php echo htmlspecialchars($related['name']); ?></h3>
                        <span class="text-xl font-bold text-indigo-600">$<?php echo number_format($related['price'], 2); ?></span>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>
    </div>
    <?php endif; ?>
</div>
