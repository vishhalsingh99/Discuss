// Product Detail page JavaScript

let currentProduct = null;
let selectedSize = null;
let selectedColor = null;

document.addEventListener('DOMContentLoaded', function() {
    // Get product ID from URL
    const urlParams = new URLSearchParams(window.location.search);
    const productId = urlParams.get('id');

    if (!productId) {
        window.location.href = 'shop.html';
        return;
    }

    currentProduct = getProductById(parseInt(productId));

    if (!currentProduct) {
        window.location.href = 'shop.html';
        return;
    }

    loadProductDetails();
    loadRelatedProducts();
    setupTabs();
    setupQuantity();
    setupAddToCart();
});

// Load product details
function loadProductDetails() {
    // Set breadcrumb
    const breadcrumbCategory = document.getElementById('breadcrumbCategory');
    if (breadcrumbCategory) {
        breadcrumbCategory.textContent = currentProduct.name;
    }

    // Set product image
    const imageContainer = document.getElementById('productImageContainer');
    if (imageContainer) {
        imageContainer.innerHTML = `
            <img src="${currentProduct.image}" alt="${currentProduct.name}" class="w-full h-full object-cover">
        `;
    }

    // Set product name
    const productName = document.getElementById('productName');
    if (productName) {
        productName.textContent = currentProduct.name;
    }

    // Set product price
    const productPrice = document.getElementById('productPrice');
    if (productPrice) {
        productPrice.textContent = `$${currentProduct.price.toFixed(2)}`;
    }

    // Set original price if on sale
    const productOriginalPrice = document.getElementById('productOriginalPrice');
    if (productOriginalPrice) {
        if (currentProduct.originalPrice) {
            productOriginalPrice.textContent = `$${currentProduct.originalPrice.toFixed(2)}`;
        } else {
            productOriginalPrice.style.display = 'none';
        }
    }

    // Set product description
    const productDescription = document.getElementById('productDescription');
    if (productDescription) {
        productDescription.textContent = currentProduct.description;
    }

    // Set full description
    const fullDescription = document.getElementById('fullDescription');
    if (fullDescription) {
        fullDescription.textContent = currentProduct.fullDescription;
    }

    // Load color options
    loadColorOptions();

    // Load size options
    loadSizeOptions();
}

// Load color options
function loadColorOptions() {
    const colorOptions = document.getElementById('colorOptions');
    if (!colorOptions || !currentProduct.colors) return;

    colorOptions.innerHTML = currentProduct.colors.map((color, index) => {
        const colorClass = index === 0 ? 'ring-2 ring-indigo-600' : '';
        return `
            <button class="color-option w-10 h-10 rounded-full border-2 flex items-center justify-center ${colorClass}"
                    data-color="${color}" title="${color}">
                <span class="text-xs">${color.substring(0, 1)}</span>
            </button>
        `;
    }).join('');

    // Set first color as selected
    selectedColor = currentProduct.colors[0];

    // Add click handlers
    document.querySelectorAll('.color-option').forEach(button => {
        button.addEventListener('click', function() {
            document.querySelectorAll('.color-option').forEach(btn => {
                btn.classList.remove('ring-2', 'ring-indigo-600');
            });
            this.classList.add('ring-2', 'ring-indigo-600');
            selectedColor = this.dataset.color;
        });
    });
}

// Load size options
function loadSizeOptions() {
    const sizeOptions = document.getElementById('sizeOptions');
    if (!sizeOptions || !currentProduct.sizes) return;

    sizeOptions.innerHTML = currentProduct.sizes.map((size, index) => {
        const selectedClass = index === 0 ? 'bg-indigo-600 text-white' : '';
        return `
            <button class="size-option px-4 py-2 border rounded-lg hover:bg-indigo-600 hover:text-white transition ${selectedClass}"
                    data-size="${size}">
                ${size}
            </button>
        `;
    }).join('');

    // Set first size as selected
    selectedSize = currentProduct.sizes[0];

    // Add click handlers
    document.querySelectorAll('.size-option').forEach(button => {
        button.addEventListener('click', function() {
            document.querySelectorAll('.size-option').forEach(btn => {
                btn.classList.remove('bg-indigo-600', 'text-white');
            });
            this.classList.add('bg-indigo-600', 'text-white');
            selectedSize = this.dataset.size;
        });
    });
}

// Load related products
function loadRelatedProducts() {
    const relatedProductsContainer = document.getElementById('relatedProducts');
    if (!relatedProductsContainer) return;

    const relatedProducts = getRelatedProducts(currentProduct.id, currentProduct.category, 4);

    relatedProductsContainer.innerHTML = relatedProducts.map(product => createProductCard(product)).join('');
}

// Setup tabs
function setupTabs() {
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');

    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const tabName = this.dataset.tab;

            // Remove active classes from all buttons
            tabButtons.forEach(btn => {
                btn.classList.remove('border-b-2', 'border-indigo-600', 'text-indigo-600');
                btn.classList.add('text-gray-600');
            });

            // Add active class to clicked button
            this.classList.add('border-b-2', 'border-indigo-600', 'text-indigo-600');
            this.classList.remove('text-gray-600');

            // Hide all tab contents
            tabContents.forEach(content => {
                content.classList.add('hidden');
            });

            // Show selected tab content
            const selectedTab = document.getElementById(`${tabName}Tab`);
            if (selectedTab) {
                selectedTab.classList.remove('hidden');
            }
        });
    });
}

// Setup quantity controls
function setupQuantity() {
    const quantityInput = document.getElementById('quantity');
    const increaseBtn = document.getElementById('increaseQty');
    const decreaseBtn = document.getElementById('decreaseQty');

    if (increaseBtn && quantityInput) {
        increaseBtn.addEventListener('click', function() {
            quantityInput.value = parseInt(quantityInput.value) + 1;
        });
    }

    if (decreaseBtn && quantityInput) {
        decreaseBtn.addEventListener('click', function() {
            const currentValue = parseInt(quantityInput.value);
            if (currentValue > 1) {
                quantityInput.value = currentValue - 1;
            }
        });
    }
}

// Setup add to cart
function setupAddToCart() {
    const addToCartBtn = document.getElementById('addToCartBtn');
    const quantityInput = document.getElementById('quantity');

    if (addToCartBtn) {
        addToCartBtn.addEventListener('click', function() {
            const quantity = parseInt(quantityInput.value);

            if (!selectedSize) {
                alert('Please select a size');
                return;
            }

            if (!selectedColor) {
                alert('Please select a color');
                return;
            }

            cart.addItem(currentProduct.id, quantity, selectedSize, selectedColor);
        });
    }

    // Wishlist button
    const wishlistBtn = document.getElementById('wishlistBtn');
    if (wishlistBtn) {
        wishlistBtn.addEventListener('click', function() {
            this.innerHTML = this.innerHTML.includes('far')
                ? '<i class="fas fa-heart text-xl"></i>'
                : '<i class="far fa-heart text-xl"></i>';
        });
    }
}
