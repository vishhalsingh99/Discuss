-- E-Commerce Database Schema for Clothes Shop

-- Product Categories Table
CREATE TABLE IF NOT EXISTS `product_categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT,
  `image` VARCHAR(255),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Products Table
CREATE TABLE IF NOT EXISTS `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `price` DECIMAL(10, 2) NOT NULL,
  `category_id` INT NOT NULL,
  `image` VARCHAR(255),
  `images` TEXT, -- JSON array of additional images
  `stock` INT DEFAULT 0,
  `sizes` VARCHAR(255), -- JSON array: ["S", "M", "L", "XL"]
  `colors` VARCHAR(255), -- JSON array: ["Red", "Blue", "Black"]
  `featured` BOOLEAN DEFAULT FALSE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `product_categories`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Shopping Cart Table
CREATE TABLE IF NOT EXISTS `cart` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `quantity` INT DEFAULT 1,
  `size` VARCHAR(10),
  `color` VARCHAR(50),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Orders Table
CREATE TABLE IF NOT EXISTS `orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `total_amount` DECIMAL(10, 2) NOT NULL,
  `status` ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
  `shipping_name` VARCHAR(255) NOT NULL,
  `shipping_email` VARCHAR(255) NOT NULL,
  `shipping_phone` VARCHAR(20) NOT NULL,
  `shipping_address` TEXT NOT NULL,
  `shipping_city` VARCHAR(100) NOT NULL,
  `shipping_state` VARCHAR(100) NOT NULL,
  `shipping_zip` VARCHAR(20) NOT NULL,
  `payment_method` VARCHAR(50) DEFAULT 'COD',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Order Items Table
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `product_name` VARCHAR(255) NOT NULL,
  `quantity` INT NOT NULL,
  `price` DECIMAL(10, 2) NOT NULL,
  `size` VARCHAR(10),
  `color` VARCHAR(50),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert Sample Categories
INSERT INTO `product_categories` (`name`, `description`, `image`) VALUES
('Men\'s Clothing', 'Stylish and comfortable clothing for men', 'mens.jpg'),
('Women\'s Clothing', 'Trendy and elegant clothing for women', 'womens.jpg'),
('Kids Clothing', 'Fun and comfortable clothing for children', 'kids.jpg'),
('Accessories', 'Complete your look with our accessories', 'accessories.jpg');

-- Insert Sample Products
INSERT INTO `products` (`name`, `description`, `price`, `category_id`, `image`, `stock`, `sizes`, `colors`, `featured`) VALUES
('Classic Cotton T-Shirt', 'Comfortable 100% cotton t-shirt perfect for everyday wear', 29.99, 1, 'tshirt-men.jpg', 50, '["S","M","L","XL","XXL"]', '["White","Black","Navy","Gray"]', TRUE),
('Slim Fit Jeans', 'Modern slim fit jeans with stretch comfort', 79.99, 1, 'jeans-men.jpg', 30, '["28","30","32","34","36","38"]', '["Blue","Black","Gray"]', TRUE),
('Floral Summer Dress', 'Light and breezy floral dress perfect for summer', 59.99, 2, 'dress-women.jpg', 25, '["XS","S","M","L","XL"]', '["Floral Blue","Floral Pink","Floral Yellow"]', TRUE),
('Women\'s Denim Jacket', 'Classic denim jacket with modern fit', 89.99, 2, 'jacket-women.jpg', 20, '["S","M","L","XL"]', '["Light Blue","Dark Blue","Black"]', FALSE),
('Kids Graphic Tee', 'Fun graphic t-shirt for kids', 19.99, 3, 'tshirt-kids.jpg', 40, '["2-3Y","4-5Y","6-7Y","8-9Y","10-11Y"]', '["Red","Blue","Green","Yellow"]', FALSE),
('Kids Joggers', 'Comfortable joggers for active kids', 34.99, 3, 'joggers-kids.jpg', 35, '["2-3Y","4-5Y","6-7Y","8-9Y","10-11Y"]', '["Black","Gray","Navy"]', FALSE),
('Leather Belt', 'Genuine leather belt with classic buckle', 39.99, 4, 'belt.jpg', 60, '["S","M","L","XL"]', '["Brown","Black","Tan"]', FALSE),
('Baseball Cap', 'Adjustable baseball cap with embroidered logo', 24.99, 4, 'cap.jpg', 80, '["One Size"]', '["Black","Navy","White","Red"]', FALSE),
('Casual Hoodie', 'Cozy fleece hoodie for cool weather', 49.99, 1, 'hoodie-men.jpg', 45, '["S","M","L","XL","XXL"]', '["Gray","Black","Navy","Burgundy"]', TRUE),
('Elegant Blouse', 'Sophisticated blouse for office or evening wear', 54.99, 2, 'blouse-women.jpg', 28, '["XS","S","M","L","XL"]', '["White","Black","Cream","Rose"]', TRUE);
