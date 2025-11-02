// Product Database
const products = [
    // Men's Clothing
    {
        id: 1,
        name: "Classic Denim Jacket",
        category: "men",
        price: 79.99,
        originalPrice: 99.99,
        image: "https://images.unsplash.com/photo-1551028719-00167b16eac5?w=500",
        description: "A timeless denim jacket perfect for any casual occasion. Made from premium denim with a comfortable fit.",
        fullDescription: "This classic denim jacket is a wardrobe essential. Crafted from high-quality denim fabric, it features a traditional button-front closure, chest pockets, and side pockets. The versatile design pairs perfectly with jeans or chinos for a stylish casual look. Durable construction ensures this jacket will last for years to come.",
        rating: 4.5,
        reviews: 128,
        colors: ["Blue", "Black", "Light Blue"],
        sizes: ["S", "M", "L", "XL", "XXL"],
        featured: true,
        sale: true
    },
    {
        id: 2,
        name: "Premium Cotton T-Shirt",
        category: "men",
        price: 24.99,
        originalPrice: 34.99,
        image: "https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=500",
        description: "Soft, breathable cotton t-shirt in multiple colors. Perfect for everyday wear.",
        fullDescription: "Experience ultimate comfort with our premium cotton t-shirt. Made from 100% organic cotton, this shirt features a classic crew neck design and a relaxed fit. The breathable fabric keeps you cool all day long, while the durable construction ensures it maintains its shape wash after wash.",
        rating: 4.7,
        reviews: 256,
        colors: ["White", "Black", "Navy", "Gray"],
        sizes: ["S", "M", "L", "XL"],
        featured: true,
        sale: true
    },
    {
        id: 3,
        name: "Slim Fit Chino Pants",
        category: "men",
        price: 59.99,
        originalPrice: null,
        image: "https://images.unsplash.com/photo-1473966968600-fa801b869a1a?w=500",
        description: "Modern slim fit chino pants with stretch fabric for comfort and style.",
        fullDescription: "Elevate your casual wardrobe with these slim fit chino pants. Featuring a modern cut and stretch fabric blend, these pants offer both style and comfort. The versatile design makes them perfect for work or weekend wear. Available in multiple colors to match any outfit.",
        rating: 4.6,
        reviews: 89,
        colors: ["Khaki", "Navy", "Black", "Olive"],
        sizes: ["28", "30", "32", "34", "36"],
        featured: false,
        sale: false
    },
    {
        id: 4,
        name: "Casual Button-Down Shirt",
        category: "men",
        price: 49.99,
        originalPrice: 69.99,
        image: "https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=500",
        description: "Versatile button-down shirt perfect for work or casual occasions.",
        fullDescription: "This classic button-down shirt is a versatile addition to any wardrobe. Made from a premium cotton blend, it features a regular fit, button-front closure, and a pointed collar. The wrinkle-resistant fabric makes it perfect for travel and busy lifestyles.",
        rating: 4.4,
        reviews: 145,
        colors: ["White", "Blue", "Pink", "Black"],
        sizes: ["S", "M", "L", "XL"],
        featured: true,
        sale: true
    },

    // Women's Clothing
    {
        id: 5,
        name: "Floral Summer Dress",
        category: "women",
        price: 69.99,
        originalPrice: 89.99,
        image: "https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=500",
        description: "Beautiful floral print dress perfect for summer events and casual outings.",
        fullDescription: "Embrace the warmth of summer with this stunning floral dress. Featuring a flattering A-line silhouette and a vibrant floral print, this dress is perfect for garden parties, beach outings, or casual dates. The lightweight fabric keeps you cool and comfortable all day long.",
        rating: 4.8,
        reviews: 312,
        colors: ["Floral Blue", "Floral Pink", "Floral Yellow"],
        sizes: ["XS", "S", "M", "L", "XL"],
        featured: true,
        sale: true
    },
    {
        id: 6,
        name: "High-Waisted Skinny Jeans",
        category: "women",
        price: 64.99,
        originalPrice: null,
        image: "https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=500",
        description: "Flattering high-waisted skinny jeans with stretch denim for all-day comfort.",
        fullDescription: "These high-waisted skinny jeans are designed to flatter your figure while providing ultimate comfort. Made from premium stretch denim, they feature a classic five-pocket design and a zip fly with button closure. The high-rise fit elongates your legs and pairs perfectly with any top.",
        rating: 4.7,
        reviews: 198,
        colors: ["Dark Blue", "Black", "Light Blue"],
        sizes: ["24", "26", "28", "30", "32"],
        featured: false,
        sale: false
    },
    {
        id: 7,
        name: "Elegant Blazer",
        category: "women",
        price: 89.99,
        originalPrice: 119.99,
        image: "https://images.unsplash.com/photo-1591369822096-ffd140ec948f?w=500",
        description: "Professional blazer perfect for office wear or formal events.",
        fullDescription: "Make a statement with this elegant blazer. Tailored to perfection, it features a single-button closure, notched lapels, and functional front pockets. The structured silhouette creates a polished look that's perfect for the office or special occasions. Pair it with trousers or a skirt for a complete ensemble.",
        rating: 4.6,
        reviews: 87,
        colors: ["Black", "Navy", "Gray", "Beige"],
        sizes: ["XS", "S", "M", "L", "XL"],
        featured: true,
        sale: true
    },
    {
        id: 8,
        name: "Cozy Knit Sweater",
        category: "women",
        price: 54.99,
        originalPrice: null,
        image: "https://images.unsplash.com/photo-1434389677669-e08b4cac3105?w=500",
        description: "Soft and warm knit sweater perfect for cooler weather.",
        fullDescription: "Stay cozy and stylish with this soft knit sweater. Made from a blend of wool and acrylic, it provides warmth without being too heavy. The relaxed fit and ribbed hem make it perfect for layering or wearing on its own. A versatile piece that works with jeans, skirts, or leggings.",
        rating: 4.9,
        reviews: 223,
        colors: ["Cream", "Burgundy", "Forest Green", "Black"],
        sizes: ["XS", "S", "M", "L", "XL"],
        featured: true,
        sale: false
    },

    // Kids' Clothing
    {
        id: 9,
        name: "Kids' Graphic T-Shirt",
        category: "kids",
        price: 19.99,
        originalPrice: 24.99,
        image: "https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?w=500",
        description: "Fun graphic tee for kids featuring colorful designs and comfortable fit.",
        fullDescription: "Let your kids express themselves with this fun graphic t-shirt. Made from soft cotton, it features vibrant prints that kids love. The durable fabric withstands active play and frequent washing. Perfect for school, playdates, or casual outings.",
        rating: 4.5,
        reviews: 167,
        colors: ["Blue", "Red", "Green", "Yellow"],
        sizes: ["4", "6", "8", "10", "12"],
        featured: false,
        sale: true
    },
    {
        id: 10,
        name: "Kids' Denim Overalls",
        category: "kids",
        price: 44.99,
        originalPrice: null,
        image: "https://images.unsplash.com/photo-1503944583220-79d8926ad5e2?w=500",
        description: "Classic denim overalls for kids with adjustable straps and multiple pockets.",
        fullDescription: "These classic denim overalls are a kids' wardrobe staple. Featuring adjustable straps for a perfect fit, multiple pockets for storing treasures, and durable denim construction. The timeless design works for boys and girls and pairs well with any t-shirt or long-sleeve top.",
        rating: 4.6,
        reviews: 134,
        colors: ["Classic Blue", "Black"],
        sizes: ["4", "6", "8", "10", "12"],
        featured: true,
        sale: false
    },
    {
        id: 11,
        name: "Kids' Hoodie",
        category: "kids",
        price: 34.99,
        originalPrice: 44.99,
        image: "https://images.unsplash.com/photo-1620799140408-edc6dcb6d633?w=500",
        description: "Warm and comfortable hoodie for kids with kangaroo pocket.",
        fullDescription: "Keep your kids warm and cozy with this comfortable hoodie. Made from a soft cotton blend, it features a hood with drawstring, a front kangaroo pocket, and ribbed cuffs. Perfect for layering or wearing on its own during cooler months.",
        rating: 4.7,
        reviews: 201,
        colors: ["Gray", "Navy", "Pink", "Black"],
        sizes: ["4", "6", "8", "10", "12"],
        featured: true,
        sale: true
    },
    {
        id: 12,
        name: "Kids' Leggings",
        category: "kids",
        price: 16.99,
        originalPrice: null,
        image: "https://images.unsplash.com/photo-1519278409-9f2c552e9e1e?w=500",
        description: "Comfortable stretch leggings for active kids in fun colors.",
        fullDescription: "These comfortable leggings are perfect for active kids. Made from stretchy fabric that moves with them, they're ideal for play, sports, or everyday wear. The elastic waistband ensures a secure fit, and the durable fabric holds up to frequent washing.",
        rating: 4.4,
        reviews: 89,
        colors: ["Black", "Navy", "Pink", "Purple"],
        sizes: ["4", "6", "8", "10", "12"],
        featured: false,
        sale: false
    },

    // Accessories
    {
        id: 13,
        name: "Leather Crossbody Bag",
        category: "accessories",
        price: 79.99,
        originalPrice: 99.99,
        image: "https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=500",
        description: "Stylish leather crossbody bag perfect for everyday use.",
        fullDescription: "This elegant crossbody bag combines style and functionality. Made from genuine leather with a adjustable strap, it features multiple compartments to keep your essentials organized. The compact design is perfect for day trips, shopping, or evening outings.",
        rating: 4.8,
        reviews: 156,
        colors: ["Brown", "Black", "Tan"],
        sizes: ["One Size"],
        featured: true,
        sale: true
    },
    {
        id: 14,
        name: "Classic Aviator Sunglasses",
        category: "accessories",
        price: 39.99,
        originalPrice: 59.99,
        image: "https://images.unsplash.com/photo-1511499767150-a48a237f0083?w=500",
        description: "Timeless aviator sunglasses with UV protection.",
        fullDescription: "Protect your eyes in style with these classic aviator sunglasses. Featuring UV400 protection lenses and a durable metal frame, they provide both fashion and function. The iconic design suits all face shapes and complements any outfit.",
        rating: 4.5,
        reviews: 234,
        colors: ["Gold/Green", "Silver/Gray", "Black/Black"],
        sizes: ["One Size"],
        featured: true,
        sale: true
    },
    {
        id: 15,
        name: "Wool Beanie Hat",
        category: "accessories",
        price: 24.99,
        originalPrice: null,
        image: "https://images.unsplash.com/photo-1576871337632-b9aef4c17ab9?w=500",
        description: "Warm wool beanie perfect for cold weather.",
        fullDescription: "Stay warm during cold months with this cozy wool beanie. Made from soft wool blend, it provides excellent insulation while remaining breathable. The classic design works for both men and women and comes in various colors to match any winter outfit.",
        rating: 4.6,
        reviews: 178,
        colors: ["Black", "Gray", "Navy", "Burgundy"],
        sizes: ["One Size"],
        featured: false,
        sale: false
    },
    {
        id: 16,
        name: "Leather Belt",
        category: "accessories",
        price: 34.99,
        originalPrice: 49.99,
        image: "https://images.unsplash.com/photo-1624222247344-550fb60583bd?w=500",
        description: "Classic leather belt with metal buckle.",
        fullDescription: "Complete your look with this classic leather belt. Made from genuine leather with a polished metal buckle, it's perfect for both casual and formal wear. The durable construction ensures it will last for years, developing a beautiful patina over time.",
        rating: 4.7,
        reviews: 145,
        colors: ["Brown", "Black"],
        sizes: ["S", "M", "L", "XL"],
        featured: true,
        sale: true
    }
];

// Get products by category
function getProductsByCategory(category) {
    if (category === 'all' || !category) {
        return products;
    }
    return products.filter(product => product.category === category);
}

// Get featured products
function getFeaturedProducts() {
    return products.filter(product => product.featured);
}

// Get product by ID
function getProductById(id) {
    return products.find(product => product.id === parseInt(id));
}

// Get related products (same category, different ID)
function getRelatedProducts(productId, category, limit = 4) {
    return products
        .filter(product => product.category === category && product.id !== productId)
        .slice(0, limit);
}

// Search products
function searchProducts(query) {
    const searchTerm = query.toLowerCase();
    return products.filter(product =>
        product.name.toLowerCase().includes(searchTerm) ||
        product.description.toLowerCase().includes(searchTerm) ||
        product.category.toLowerCase().includes(searchTerm)
    );
}

// Filter products by price range
function filterByPrice(products, minPrice, maxPrice) {
    return products.filter(product => product.price >= minPrice && product.price <= maxPrice);
}

// Sort products
function sortProducts(products, sortBy) {
    const sorted = [...products];

    switch(sortBy) {
        case 'price-low':
            return sorted.sort((a, b) => a.price - b.price);
        case 'price-high':
            return sorted.sort((a, b) => b.price - a.price);
        case 'name':
            return sorted.sort((a, b) => a.name.localeCompare(b.name));
        case 'featured':
        default:
            return sorted.sort((a, b) => (b.featured ? 1 : 0) - (a.featured ? 1 : 0));
    }
}

// Create product card HTML
function createProductCard(product) {
    const discount = product.originalPrice
        ? Math.round((1 - product.price / product.originalPrice) * 100)
        : 0;

    return `
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
            ${discount > 0 ? `<div class="absolute top-2 right-2 bg-red-500 text-white px-2 py-1 rounded-full text-sm font-bold z-10">-${discount}%</div>` : ''}
            <a href="product-detail.html?id=${product.id}" class="block">
                <div class="relative aspect-w-1 aspect-h-1 bg-gray-200 overflow-hidden h-64">
                    <img src="${product.image}" alt="${product.name}" class="w-full h-full object-cover hover:scale-110 transition-transform duration-300">
                </div>
            </a>
            <div class="p-4">
                <a href="product-detail.html?id=${product.id}" class="block">
                    <h3 class="font-semibold text-lg mb-2 hover:text-indigo-600 transition">${product.name}</h3>
                </a>
                <p class="text-gray-600 text-sm mb-3 line-clamp-2">${product.description}</p>
                <div class="flex items-center mb-3">
                    <div class="flex text-yellow-400 text-sm mr-2">
                        ${generateStars(product.rating)}
                    </div>
                    <span class="text-gray-500 text-sm">(${product.reviews})</span>
                </div>
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-2xl font-bold text-indigo-600">$${product.price.toFixed(2)}</span>
                        ${product.originalPrice ? `<span class="text-sm text-gray-400 line-through ml-2">$${product.originalPrice.toFixed(2)}</span>` : ''}
                    </div>
                </div>
                <button onclick="addToCart(${product.id})" class="mt-4 w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition font-semibold">
                    <i class="fas fa-shopping-cart mr-2"></i>Add to Cart
                </button>
            </div>
        </div>
    `;
}

// Generate star rating HTML
function generateStars(rating) {
    const fullStars = Math.floor(rating);
    const hasHalfStar = rating % 1 !== 0;
    let stars = '';

    for (let i = 0; i < fullStars; i++) {
        stars += '<i class="fas fa-star"></i>';
    }

    if (hasHalfStar) {
        stars += '<i class="fas fa-star-half-alt"></i>';
    }

    const emptyStars = 5 - Math.ceil(rating);
    for (let i = 0; i < emptyStars; i++) {
        stars += '<i class="far fa-star"></i>';
    }

    return stars;
}

// Export for use in other scripts
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        products,
        getProductsByCategory,
        getFeaturedProducts,
        getProductById,
        getRelatedProducts,
        searchProducts,
        filterByPrice,
        sortProducts,
        createProductCard,
        generateStars
    };
}
