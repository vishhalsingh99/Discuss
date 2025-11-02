<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clothes Shop - Your Fashion Destination</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .product-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body class="bg-gray-50">
    <?php
    session_start();
    include('./shop/header.php');

    // Routing logic
    if (isset($_GET['product'])) {
        $productId = $_GET['product'];
        include('./shop/productDetails.php');
    } else if (isset($_GET['cart'])) {
        include('./shop/cart.php');
    } else if (isset($_GET['checkout'])) {
        include('./shop/checkout.php');
    } else if (isset($_GET['orders'])) {
        include('./shop/orders.php');
    } else if (isset($_GET['category'])) {
        $categoryId = $_GET['category'];
        include('./shop/products.php');
    } else if (isset($_GET['admin'])) {
        include('./shop/admin/dashboard.php');
    } else if (isset($_GET['admin-products'])) {
        include('./shop/admin/products.php');
    } else if (isset($_GET['admin-orders'])) {
        include('./shop/admin/orders.php');
    } else if (isset($_GET['search'])) {
        $search = $_GET['search'];
        include('./shop/products.php');
    } else {
        // Default: Show all products
        include('./shop/products.php');
    }
    ?>

    <footer class="bg-gray-900 text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">Clothes Shop</h3>
                    <p class="text-gray-400">Your destination for quality fashion and style.</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="shop.php" class="hover:text-white">Shop</a></li>
                        <li><a href="shop.php?category=1">Men's Clothing</a></li>
                        <li><a href="shop.php?category=2">Women's Clothing</a></li>
                        <li><a href="shop.php?category=3">Kids Clothing</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Customer Service</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white">Contact Us</a></li>
                        <li><a href="#" class="hover:text-white">Shipping Info</a></li>
                        <li><a href="#" class="hover:text-white">Returns</a></li>
                        <li><a href="#" class="hover:text-white">FAQ</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Connect With Us</h4>
                    <p class="text-gray-400 mb-2">Email: info@clothesshop.com</p>
                    <p class="text-gray-400">Phone: (555) 123-4567</p>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2025 Clothes Shop. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>

</html>
