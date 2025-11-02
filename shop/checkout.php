<?php
if (!isset($_SESSION['user'])) {
    header("Location: index.php?login");
    exit();
}

$userId = $_SESSION['user']['user_id'];

// Get cart items
$cartQuery = $conn->prepare("SELECT c.*, p.name, p.price, p.stock 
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

if (empty($cartItems)) {
    header("Location: shop.php?cart");
    exit();
}

$shipping = $subtotal > 50 ? 0 : 10;
$total = $subtotal + $shipping;

// Get user info
$userQuery = $conn->prepare("SELECT * FROM users WHERE id = ?");
$userQuery->bind_param("i", $userId);
$userQuery->execute();
$user = $userQuery->get_result()->fetch_assoc();
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Checkout</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Checkout Form -->
        <div class="lg:col-span-2">
            <form action="server/shopRequests.php" method="POST" class="space-y-6">
                <input type="hidden" name="placeOrder" value="1">

                <!-- Shipping Information -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Shipping Information</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Full Name *</label>
                            <input type="text" name="shipping_name" required
                                   value="<?php echo htmlspecialchars($user['username']); ?>"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Email *</label>
                            <input type="email" name="shipping_email" required
                                   value="<?php echo htmlspecialchars($user['email']); ?>"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Phone Number *</label>
                            <input type="tel" name="shipping_phone" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">City *</label>
                            <input type="text" name="shipping_city" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">State/Province *</label>
                            <input type="text" name="shipping_state" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">ZIP/Postal Code *</label>
                            <input type="text" name="shipping_zip" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Street Address *</label>
                            <textarea name="shipping_address" required rows="3"
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Payment Method</h2>
                    
                    <div class="space-y-3">
                        <label class="flex items-center p-4 border-2 border-gray-300 rounded-lg cursor-pointer hover:border-indigo-500">
                            <input type="radio" name="payment_method" value="COD" checked class="mr-3">
                            <div class="flex-1">
                                <span class="font-semibold text-gray-900">Cash on Delivery</span>
                                <p class="text-sm text-gray-600">Pay when you receive your order</p>
                            </div>
                        </label>
                        <label class="flex items-center p-4 border-2 border-gray-300 rounded-lg cursor-pointer hover:border-indigo-500 opacity-50">
                            <input type="radio" name="payment_method" value="Card" disabled class="mr-3">
                            <div class="flex-1">
                                <span class="font-semibold text-gray-900">Credit/Debit Card</span>
                                <p class="text-sm text-gray-600">Coming soon</p>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Place Order Button -->
                <button type="submit" 
                        class="w-full bg-indigo-600 text-white py-4 rounded-lg font-semibold hover:bg-indigo-700 text-lg">
                    Place Order - $<?php echo number_format($total, 2); ?>
                </button>
            </form>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-24">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Order Summary</h2>
                
                <!-- Cart Items -->
                <div class="space-y-3 mb-4 max-h-64 overflow-y-auto">
                    <?php foreach ($cartItems as $item): ?>
                        <div class="flex items-center space-x-3 pb-3 border-b">
                            <div class="flex-1">
                                <p class="font-semibold text-sm text-gray-900"><?php echo htmlspecialchars($item['name']); ?></p>
                                <p class="text-xs text-gray-600">
                                    Qty: <?php echo $item['quantity']; ?>
                                    <?php if ($item['size']): ?>
                                        | Size: <?php echo htmlspecialchars($item['size']); ?>
                                    <?php endif; ?>
                                    <?php if ($item['color']): ?>
                                        | <?php echo htmlspecialchars($item['color']); ?>
                                    <?php endif; ?>
                                </p>
                            </div>
                            <span class="font-semibold text-gray-900">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Totals -->
                <div class="space-y-3">
                    <div class="flex justify-between text-gray-700">
                        <span>Subtotal</span>
                        <span>$<?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    <div class="flex justify-between text-gray-700">
                        <span>Shipping</span>
                        <span><?php echo $shipping > 0 ? '$' . number_format($shipping, 2) : 'FREE'; ?></span>
                    </div>
                    <div class="border-t pt-3 flex justify-between text-lg font-bold text-gray-900">
                        <span>Total</span>
                        <span>$<?php echo number_format($total, 2); ?></span>
                    </div>
                </div>

                <!-- Security Badge -->
                <div class="mt-6 pt-6 border-t">
                    <div class="flex items-center text-sm text-gray-600">
                        <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                        <span>Secure checkout</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
