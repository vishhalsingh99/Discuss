<?php
if (!isset($_SESSION['user'])) {
    echo "<div class='max-w-7xl mx-auto px-4 py-16 text-center'>";
    echo "<h2 class='text-2xl font-bold text-gray-900 mb-4'>Please login to view your cart</h2>";
    echo "<a href='index.php?login' class='bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 inline-block'>Login</a>";
    echo "</div>";
    return;
}

$userId = $_SESSION['user']['user_id'];

// Get cart items
$cartQuery = $conn->prepare("SELECT c.*, p.name, p.price, p.image, p.stock 
                             FROM cart c 
                             JOIN products p ON c.product_id = p.id 
                             WHERE c.user_id = ?");
$cartQuery->bind_param("i", $userId);
$cartQuery->execute();
$cartResult = $cartQuery->get_result();

$cartItems = [];
$subtotal = 0;

while ($item = $cartResult->fetch_assoc()) {
    $cartItems[] = $item;
    $subtotal += $item['price'] * $item['quantity'];
}

$shipping = $subtotal > 50 ? 0 : 10;
$total = $subtotal + $shipping;
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Shopping Cart</h1>

    <?php if (empty($cartItems)): ?>
        <div class="text-center py-16">
            <svg class="w-24 h-24 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Your cart is empty</h2>
            <p class="text-gray-600 mb-6">Add some products to get started!</p>
            <a href="shop.php" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 inline-block">
                Continue Shopping
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Cart Items -->
            <div class="lg:col-span-2 space-y-4">
                <?php foreach ($cartItems as $item): ?>
                    <div class="bg-white rounded-lg shadow-md p-6 flex items-center space-x-4">
                        <div class="w-24 h-24 bg-gray-200 rounded-lg overflow-hidden flex-shrink-0">
                            <?php if ($item['image']): ?>
                                <img src="public/images/products/<?php echo htmlspecialchars($item['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($item['name']); ?>"
                                     class="w-full h-full object-cover"
                                     onerror="this.src='https://via.placeholder.com/100x100?text=Product'">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-indigo-100 to-purple-100">
                                    <span class="text-2xl">👕</span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-gray-900">
                                <a href="shop.php?product=<?php echo $item['product_id']; ?>" class="hover:text-indigo-600">
                                    <?php echo htmlspecialchars($item['name']); ?>
                                </a>
                            </h3>
                            <div class="text-sm text-gray-600 mt-1">
                                <?php if ($item['size']): ?>
                                    <span>Size: <?php echo htmlspecialchars($item['size']); ?></span>
                                <?php endif; ?>
                                <?php if ($item['color']): ?>
                                    <span class="ml-3">Color: <?php echo htmlspecialchars($item['color']); ?></span>
                                <?php endif; ?>
                            </div>
                            <p class="text-lg font-bold text-indigo-600 mt-2">$<?php echo number_format($item['price'], 2); ?></p>
                        </div>

                        <div class="flex items-center space-x-4">
                            <!-- Quantity Update -->
                            <form action="server/shopRequests.php" method="POST" class="flex items-center space-x-2">
                                <input type="hidden" name="updateCart" value="1">
                                <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                                <button type="submit" name="action" value="decrease" 
                                        class="w-8 h-8 bg-gray-200 rounded-full hover:bg-gray-300 flex items-center justify-center">
                                    <span class="text-xl">-</span>
                                </button>
                                <span class="w-12 text-center font-semibold"><?php echo $item['quantity']; ?></span>
                                <button type="submit" name="action" value="increase" 
                                        class="w-8 h-8 bg-gray-200 rounded-full hover:bg-gray-300 flex items-center justify-center"
                                        <?php echo ($item['quantity'] >= $item['stock']) ? 'disabled' : ''; ?>>
                                    <span class="text-xl">+</span>
                                </button>
                            </form>

                            <!-- Remove Button -->
                            <form action="server/shopRequests.php" method="POST">
                                <input type="hidden" name="removeFromCart" value="<?php echo $item['id']; ?>">
                                <button type="submit" class="text-red-600 hover:text-red-800">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-24">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Order Summary</h2>
                    
                    <div class="space-y-3 mb-4">
                        <div class="flex justify-between text-gray-700">
                            <span>Subtotal</span>
                            <span>$<?php echo number_format($subtotal, 2); ?></span>
                        </div>
                        <div class="flex justify-between text-gray-700">
                            <span>Shipping</span>
                            <span><?php echo $shipping > 0 ? '$' . number_format($shipping, 2) : 'FREE'; ?></span>
                        </div>
                        <?php if ($subtotal < 50 && $subtotal > 0): ?>
                            <p class="text-sm text-gray-600 bg-yellow-50 p-2 rounded">
                                Add $<?php echo number_format(50 - $subtotal, 2); ?> more for free shipping!
                            </p>
                        <?php endif; ?>
                        <div class="border-t pt-3 flex justify-between text-lg font-bold text-gray-900">
                            <span>Total</span>
                            <span>$<?php echo number_format($total, 2); ?></span>
                        </div>
                    </div>

                    <a href="shop.php?checkout" 
                       class="block w-full bg-indigo-600 text-white text-center py-3 rounded-lg font-semibold hover:bg-indigo-700 mb-3">
                        Proceed to Checkout
                    </a>
                    <a href="shop.php" 
                       class="block w-full bg-gray-200 text-gray-700 text-center py-3 rounded-lg font-semibold hover:bg-gray-300">
                        Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
