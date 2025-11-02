<?php
// Build query based on filters
$whereClause = "WHERE 1=1";
$params = [];

if (isset($categoryId)) {
    $whereClause .= " AND p.category_id = ?";
    $params[] = $categoryId;
}

if (isset($search) && !empty($search)) {
    $whereClause .= " AND (p.name LIKE ? OR p.description LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

// Prepare and execute query
$query = "SELECT p.*, pc.name as category_name 
          FROM products p 
          JOIN product_categories pc ON p.category_id = pc.id 
          $whereClause 
          ORDER BY p.featured DESC, p.created_at DESC";

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $types = str_repeat('s', count($params));
    if (isset($categoryId)) {
        $types = 'i' . substr($types, 1);
    }
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$productsResult = $stmt->get_result();

// Get all categories for filter
$categoriesResult = $conn->query("SELECT * FROM product_categories ORDER BY name");
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <!-- Hero Section -->
    <?php if (!isset($categoryId) && !isset($search)): ?>
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl p-12 mb-12 text-white">
        <div class="max-w-2xl">
            <h1 class="text-5xl font-bold mb-4">Welcome to Our Store</h1>
            <p class="text-xl mb-6">Discover the latest trends in fashion. Quality clothing for everyone.</p>
            <a href="#products" class="bg-white text-indigo-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 inline-block">
                Shop Now
            </a>
        </div>
    </div>
    <?php endif; ?>

    <!-- Page Title -->
    <div class="mb-8">
        <?php if (isset($search)): ?>
            <h2 class="text-3xl font-bold text-gray-900">Search Results for "<?php echo htmlspecialchars($search); ?>"</h2>
        <?php elseif (isset($categoryId)): ?>
            <?php
            $catQuery = $conn->query("SELECT name FROM product_categories WHERE id = $categoryId");
            $catName = $catQuery->fetch_assoc()['name'];
            ?>
            <h2 class="text-3xl font-bold text-gray-900"><?php echo htmlspecialchars($catName); ?></h2>
        <?php else: ?>
            <h2 class="text-3xl font-bold text-gray-900" id="products">All Products</h2>
        <?php endif; ?>
        <p class="text-gray-600 mt-2"><?php echo $productsResult->num_rows; ?> products found</p>
    </div>

    <div class="flex flex-col md:flex-row gap-8">
        <!-- Sidebar Filters -->
        <div class="w-full md:w-64 flex-shrink-0">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">Categories</h3>
                <ul class="space-y-2">
                    <li>
                        <a href="shop.php" class="text-gray-700 hover:text-indigo-600 <?php echo !isset($categoryId) ? 'font-semibold text-indigo-600' : ''; ?>">
                            All Products
                        </a>
                    </li>
                    <?php while ($cat = $categoriesResult->fetch_assoc()): ?>
                        <li>
                            <a href="shop.php?category=<?php echo $cat['id']; ?>" 
                               class="text-gray-700 hover:text-indigo-600 <?php echo (isset($categoryId) && $categoryId == $cat['id']) ? 'font-semibold text-indigo-600' : ''; ?>">
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </a>
                        </li>
                    <?php endwhile; ?>
                </ul>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="flex-1">
            <?php if ($productsResult->num_rows > 0): ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php while ($product = $productsResult->fetch_assoc()): ?>
                        <div class="bg-white rounded-lg shadow-md overflow-hidden product-card">
                            <a href="shop.php?product=<?php echo $product['id']; ?>">
                                <div class="relative h-64 bg-gray-200">
                                    <?php if ($product['image']): ?>
                                        <img src="public/images/products/<?php echo htmlspecialchars($product['image']); ?>" 
                                             alt="<?php echo htmlspecialchars($product['name']); ?>"
                                             class="w-full h-full object-cover"
                                             onerror="this.src='https://via.placeholder.com/400x400?text=<?php echo urlencode($product['name']); ?>'">
                                    <?php else: ?>
                                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-indigo-100 to-purple-100">
                                            <span class="text-4xl text-indigo-600">👕</span>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ($product['featured']): ?>
                                        <span class="absolute top-2 right-2 bg-yellow-400 text-yellow-900 px-3 py-1 rounded-full text-xs font-semibold">
                                            Featured
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div class="p-4">
                                    <p class="text-sm text-gray-500 mb-1"><?php echo htmlspecialchars($product['category_name']); ?></p>
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2"><?php echo htmlspecialchars($product['name']); ?></h3>
                                    <p class="text-gray-600 text-sm mb-3 line-clamp-2"><?php echo htmlspecialchars(substr($product['description'], 0, 80)) . '...'; ?></p>
                                    <div class="flex justify-between items-center">
                                        <span class="text-2xl font-bold text-indigo-600">$<?php echo number_format($product['price'], 2); ?></span>
                                        <?php if ($product['stock'] > 0): ?>
                                            <span class="text-green-600 text-sm">In Stock</span>
                                        <?php else: ?>
                                            <span class="text-red-600 text-sm">Out of Stock</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-16">
                    <svg class="w-24 h-24 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">No products found</h3>
                    <p class="text-gray-600">Try adjusting your search or filter criteria</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
