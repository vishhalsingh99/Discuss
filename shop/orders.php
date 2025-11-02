<?php
if (!isset($_SESSION['user'])) {
    header("Location: index.php?login");
    exit();
}

$userId = $_SESSION['user']['user_id'];

// Get user orders
$ordersQuery = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$ordersQuery->bind_param("i", $userId);
$ordersQuery->execute();
$ordersResult = $ordersQuery->get_result();
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">My Orders</h1>

    <?php if ($ordersResult->num_rows === 0): ?>
        <div class="text-center py-16">
            <svg class="w-24 h-24 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">No orders yet</h2>
            <p class="text-gray-600 mb-6">Start shopping to see your orders here!</p>
            <a href="shop.php" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 inline-block">
                Start Shopping
            </a>
        </div>
    <?php else: ?>
        <div class="space-y-6">
            <?php while ($order = $ordersResult->fetch_assoc()): ?>
                <?php
                // Get order items
                $itemsQuery = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
                $itemsQuery->bind_param("i", $order['id']);
                $itemsQuery->execute();
                $itemsResult = $itemsQuery->get_result();
                
                // Status badge colors
                $statusColors = [
                    'pending' => 'bg-yellow-100 text-yellow-800',
                    'processing' => 'bg-blue-100 text-blue-800',
                    'shipped' => 'bg-purple-100 text-purple-800',
                    'delivered' => 'bg-green-100 text-green-800',
                    'cancelled' => 'bg-red-100 text-red-800'
                ];
                $statusColor = $statusColors[$order['status']] ?? 'bg-gray-100 text-gray-800';
                ?>
                
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <!-- Order Header -->
                    <div class="bg-gray-50 px-6 py-4 border-b flex flex-wrap justify-between items-center">
                        <div>
                            <p class="text-sm text-gray-600">Order #<?php echo $order['id']; ?></p>
                            <p class="text-sm text-gray-600">Placed on <?php echo date('F j, Y', strtotime($order['created_at'])); ?></p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <span class="px-3 py-1 rounded-full text-sm font-semibold <?php echo $statusColor; ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                            <span class="text-lg font-bold text-gray-900">$<?php echo number_format($order['total_amount'], 2); ?></span>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="p-6">
                        <div class="space-y-4 mb-6">
                            <?php while ($item = $itemsResult->fetch_assoc()): ?>
                                <div class="flex items-center space-x-4">
                                    <div class="w-16 h-16 bg-gray-200 rounded-lg flex-shrink-0 flex items-center justify-center">
                                        <span class="text-2xl">👕</span>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="font-semibold text-gray-900"><?php echo htmlspecialchars($item['product_name']); ?></h3>
                                        <p class="text-sm text-gray-600">
                                            Quantity: <?php echo $item['quantity']; ?>
                                            <?php if ($item['size']): ?>
                                                | Size: <?php echo htmlspecialchars($item['size']); ?>
                                            <?php endif; ?>
                                            <?php if ($item['color']): ?>
                                                | Color: <?php echo htmlspecialchars($item['color']); ?>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                    <span class="font-semibold text-gray-900">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                                </div>
                            <?php endwhile; ?>
                        </div>

                        <!-- Shipping Address -->
                        <div class="border-t pt-4">
                            <h4 class="font-semibold text-gray-900 mb-2">Shipping Address</h4>
                            <p class="text-gray-700"><?php echo htmlspecialchars($order['shipping_name']); ?></p>
                            <p class="text-gray-700"><?php echo htmlspecialchars($order['shipping_address']); ?></p>
                            <p class="text-gray-700">
                                <?php echo htmlspecialchars($order['shipping_city']); ?>, 
                                <?php echo htmlspecialchars($order['shipping_state']); ?> 
                                <?php echo htmlspecialchars($order['shipping_zip']); ?>
                            </p>
                            <p class="text-gray-700 mt-1">
                                Phone: <?php echo htmlspecialchars($order['shipping_phone']); ?>
                            </p>
                        </div>

                        <!-- Order Actions -->
                        <div class="border-t pt-4 mt-4 flex justify-end space-x-3">
                            <?php if ($order['status'] === 'pending'): ?>
                                <form action="server/shopRequests.php" method="POST" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                                    <input type="hidden" name="cancelOrder" value="<?php echo $order['id']; ?>">
                                    <button type="submit" class="px-4 py-2 border border-red-600 text-red-600 rounded-lg hover:bg-red-50">
                                        Cancel Order
                                    </button>
                                </form>
                            <?php endif; ?>
                            <a href="shop.php" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                                Shop Again
                            </a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>
