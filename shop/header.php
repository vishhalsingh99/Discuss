<?php
include('./common/db.php');

// Get cart count
$cartCount = 0;
if (isset($_SESSION['user'])) {
    $userId = $_SESSION['user']['user_id'];
    $cartQuery = $conn->query("SELECT SUM(quantity) as total FROM cart WHERE user_id = $userId");
    $cartData = $cartQuery->fetch_assoc();
    $cartCount = $cartData['total'] ?? 0;
}

// Get categories
$categoriesQuery = $conn->query("SELECT * FROM product_categories ORDER BY name");
?>

<nav class="bg-white shadow-lg sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center py-4">
            <!-- Logo -->
            <div class="flex items-center space-x-8">
                <a href="shop.php" class="text-2xl font-bold text-gray-900">
                    <span class="text-indigo-600">Clothes</span>Shop
                </a>
                
                <!-- Categories -->
                <div class="hidden md:flex space-x-6">
                    <a href="shop.php" class="text-gray-700 hover:text-indigo-600 font-medium">All Products</a>
                    <?php while ($category = $categoriesQuery->fetch_assoc()): ?>
                        <a href="shop.php?category=<?php echo $category['id']; ?>" 
                           class="text-gray-700 hover:text-indigo-600 font-medium">
                            <?php echo htmlspecialchars($category['name']); ?>
                        </a>
                    <?php endwhile; ?>
                </div>
            </div>

            <!-- Search Bar -->
            <div class="hidden md:block flex-1 max-w-md mx-8">
                <form action="shop.php" method="GET" class="relative">
                    <input type="text" 
                           name="search" 
                           placeholder="Search products..." 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <button type="submit" class="absolute right-3 top-2.5 text-gray-500 hover:text-indigo-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </button>
                </form>
            </div>

            <!-- Right Menu -->
            <div class="flex items-center space-x-6">
                <!-- Cart -->
                <a href="shop.php?cart" class="relative text-gray-700 hover:text-indigo-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <?php if ($cartCount > 0): ?>
                        <span class="absolute -top-2 -right-2 bg-indigo-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                            <?php echo $cartCount; ?>
                        </span>
                    <?php endif; ?>
                </a>

                <!-- User Menu -->
                <?php if (isset($_SESSION['user'])): ?>
                    <div class="relative group">
                        <button class="flex items-center space-x-2 text-gray-700 hover:text-indigo-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <span class="hidden md:block"><?php echo htmlspecialchars($_SESSION['user']['username']); ?></span>
                        </button>
                        <div class="hidden group-hover:block absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2">
                            <a href="shop.php?orders" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">My Orders</a>
                            <?php if (isset($_SESSION['user']['email']) && $_SESSION['user']['email'] === 'admin@shop.com'): ?>
                                <a href="shop.php?admin" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Admin Dashboard</a>
                            <?php endif; ?>
                            <a href="server/shopRequests.php?logout" class="block px-4 py-2 text-red-600 hover:bg-gray-100">Logout</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="index.php?login" class="text-gray-700 hover:text-indigo-600 font-medium">Login</a>
                    <a href="index.php?signup" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Mobile Search -->
        <div class="md:hidden pb-4">
            <form action="shop.php" method="GET" class="relative">
                <input type="text" 
                       name="search" 
                       placeholder="Search products..." 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </form>
        </div>
    </div>
</nav>
