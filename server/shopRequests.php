<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
include("../common/db.php");

// ADD TO CART
if (isset($_POST['addToCart'])) {
    if (!isset($_SESSION['user'])) {
        header("Location: ../index.php?login");
        exit();
    }

    $userId = $_SESSION['user']['user_id'];
    $productId = $_POST['product_id'];
    $quantity = $_POST['quantity'] ?? 1;
    $size = $_POST['size'] ?? null;
    $color = $_POST['color'] ?? null;

    // Check if product already in cart with same size and color
    $checkStmt = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ? AND size = ? AND color = ?");
    $checkStmt->bind_param("iiss", $userId, $productId, $size, $color);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();

    if ($checkResult->num_rows > 0) {
        // Update quantity
        $existing = $checkResult->fetch_assoc();
        $newQuantity = $existing['quantity'] + $quantity;
        $updateStmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        $updateStmt->bind_param("ii", $newQuantity, $existing['id']);
        $updateStmt->execute();
    } else {
        // Insert new cart item
        $insertStmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity, size, color) VALUES (?, ?, ?, ?, ?)");
        $insertStmt->bind_param("iiiss", $userId, $productId, $quantity, $size, $color);
        $insertStmt->execute();
    }

    header("Location: ../shop.php?cart");
    exit();
}

// UPDATE CART QUANTITY
else if (isset($_POST['updateCart'])) {
    $cartId = $_POST['cart_id'];
    $action = $_POST['action'];

    $cartStmt = $conn->prepare("SELECT quantity FROM cart WHERE id = ?");
    $cartStmt->bind_param("i", $cartId);
    $cartStmt->execute();
    $cartItem = $cartStmt->get_result()->fetch_assoc();

    if ($action === 'increase') {
        $newQuantity = $cartItem['quantity'] + 1;
    } else if ($action === 'decrease') {
        $newQuantity = max(1, $cartItem['quantity'] - 1);
    }

    $updateStmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
    $updateStmt->bind_param("ii", $newQuantity, $cartId);
    $updateStmt->execute();

    header("Location: ../shop.php?cart");
    exit();
}

// REMOVE FROM CART
else if (isset($_POST['removeFromCart'])) {
    $cartId = $_POST['removeFromCart'];
    
    $deleteStmt = $conn->prepare("DELETE FROM cart WHERE id = ?");
    $deleteStmt->bind_param("i", $cartId);
    $deleteStmt->execute();

    header("Location: ../shop.php?cart");
    exit();
}

// PLACE ORDER
else if (isset($_POST['placeOrder'])) {
    if (!isset($_SESSION['user'])) {
        header("Location: ../index.php?login");
        exit();
    }

    $userId = $_SESSION['user']['user_id'];
    
    // Get shipping details
    $shippingName = $_POST['shipping_name'];
    $shippingEmail = $_POST['shipping_email'];
    $shippingPhone = $_POST['shipping_phone'];
    $shippingAddress = $_POST['shipping_address'];
    $shippingCity = $_POST['shipping_city'];
    $shippingState = $_POST['shipping_state'];
    $shippingZip = $_POST['shipping_zip'];
    $paymentMethod = $_POST['payment_method'];

    // Get cart items
    $cartQuery = $conn->prepare("SELECT c.*, p.name, p.price, p.stock 
                                 FROM cart c 
                                 JOIN products p ON c.product_id = p.id 
                                 WHERE c.user_id = ?");
    $cartQuery->bind_param("i", $userId);
    $cartQuery->execute();
    $cartResult = $cartQuery->get_result();

    if ($cartResult->num_rows === 0) {
        header("Location: ../shop.php?cart");
        exit();
    }

    // Calculate total
    $subtotal = 0;
    $cartItems = [];
    while ($item = $cartResult->fetch_assoc()) {
        $cartItems[] = $item;
        $subtotal += $item['price'] * $item['quantity'];
    }
    
    $shipping = $subtotal > 50 ? 0 : 10;
    $totalAmount = $subtotal + $shipping;

    // Create order
    $orderStmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, status, shipping_name, shipping_email, shipping_phone, shipping_address, shipping_city, shipping_state, shipping_zip, payment_method) 
                                 VALUES (?, ?, 'pending', ?, ?, ?, ?, ?, ?, ?, ?)");
    $orderStmt->bind_param("idsssssss", $userId, $totalAmount, $shippingName, $shippingEmail, $shippingPhone, $shippingAddress, $shippingCity, $shippingState, $shippingZip, $paymentMethod);
    
    if ($orderStmt->execute()) {
        $orderId = $conn->insert_id;

        // Insert order items and update stock
        foreach ($cartItems as $item) {
            $itemStmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, price, size, color) 
                                        VALUES (?, ?, ?, ?, ?, ?, ?)");
            $itemStmt->bind_param("iisidss", $orderId, $item['product_id'], $item['name'], $item['quantity'], $item['price'], $item['size'], $item['color']);
            $itemStmt->execute();

            // Update product stock
            $newStock = $item['stock'] - $item['quantity'];
            $stockStmt = $conn->prepare("UPDATE products SET stock = ? WHERE id = ?");
            $stockStmt->bind_param("ii", $newStock, $item['product_id']);
            $stockStmt->execute();
        }

        // Clear cart
        $clearCartStmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
        $clearCartStmt->bind_param("i", $userId);
        $clearCartStmt->execute();

        header("Location: ../shop.php?orders");
        exit();
    } else {
        echo "Error placing order: " . $orderStmt->error;
    }
}

// CANCEL ORDER
else if (isset($_POST['cancelOrder'])) {
    $orderId = $_POST['cancelOrder'];
    $userId = $_SESSION['user']['user_id'];

    // Verify order belongs to user
    $verifyStmt = $conn->prepare("SELECT id FROM orders WHERE id = ? AND user_id = ? AND status = 'pending'");
    $verifyStmt->bind_param("ii", $orderId, $userId);
    $verifyStmt->execute();
    
    if ($verifyStmt->get_result()->num_rows > 0) {
        // Restore stock
        $itemsQuery = $conn->prepare("SELECT product_id, quantity FROM order_items WHERE order_id = ?");
        $itemsQuery->bind_param("i", $orderId);
        $itemsQuery->execute();
        $itemsResult = $itemsQuery->get_result();

        while ($item = $itemsResult->fetch_assoc()) {
            $restoreStmt = $conn->prepare("UPDATE products SET stock = stock + ? WHERE id = ?");
            $restoreStmt->bind_param("ii", $item['quantity'], $item['product_id']);
            $restoreStmt->execute();
        }

        // Update order status
        $cancelStmt = $conn->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ?");
        $cancelStmt->bind_param("i", $orderId);
        $cancelStmt->execute();
    }

    header("Location: ../shop.php?orders");
    exit();
}

// ADMIN: ADD PRODUCT
else if (isset($_POST['addProduct'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $categoryId = $_POST['category_id'];
    $stock = $_POST['stock'];
    $sizes = $_POST['sizes'];
    $colors = $_POST['colors'];
    $featured = isset($_POST['featured']) ? 1 : 0;

    $stmt = $conn->prepare("INSERT INTO products (name, description, price, category_id, stock, sizes, colors, featured) 
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdisssi", $name, $description, $price, $categoryId, $stock, $sizes, $colors, $featured);
    
    if ($stmt->execute()) {
        header("Location: ../shop.php?admin-products&success=added");
    } else {
        header("Location: ../shop.php?admin-products&error=add_failed");
    }
    exit();
}

// ADMIN: UPDATE PRODUCT
else if (isset($_POST['updateProduct'])) {
    $productId = $_POST['product_id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $categoryId = $_POST['category_id'];
    $stock = $_POST['stock'];
    $sizes = $_POST['sizes'];
    $colors = $_POST['colors'];
    $featured = isset($_POST['featured']) ? 1 : 0;

    $stmt = $conn->prepare("UPDATE products SET name = ?, description = ?, price = ?, category_id = ?, stock = ?, sizes = ?, colors = ?, featured = ? 
                           WHERE id = ?");
    $stmt->bind_param("ssdisssii", $name, $description, $price, $categoryId, $stock, $sizes, $colors, $featured, $productId);
    
    if ($stmt->execute()) {
        header("Location: ../shop.php?admin-products&success=updated");
    } else {
        header("Location: ../shop.php?admin-products&error=update_failed");
    }
    exit();
}

// ADMIN: DELETE PRODUCT
else if (isset($_POST['deleteProduct'])) {
    $productId = $_POST['deleteProduct'];
    
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $productId);
    
    if ($stmt->execute()) {
        header("Location: ../shop.php?admin-products&success=deleted");
    } else {
        header("Location: ../shop.php?admin-products&error=delete_failed");
    }
    exit();
}

// ADMIN: UPDATE ORDER STATUS
else if (isset($_POST['updateOrderStatus'])) {
    $orderId = $_POST['order_id'];
    $status = $_POST['status'];
    
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $orderId);
    
    if ($stmt->execute()) {
        header("Location: ../shop.php?admin-orders&success=updated");
    } else {
        header("Location: ../shop.php?admin-orders&error=update_failed");
    }
    exit();
}

// LOGOUT
else if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: ../shop.php");
    exit();
}

?>
