// Shopping Cart Manager
class ShoppingCart {
    constructor() {
        this.items = this.loadCart();
        this.updateCartUI();
    }

    // Load cart from localStorage
    loadCart() {
        const savedCart = localStorage.getItem('cart');
        return savedCart ? JSON.parse(savedCart) : [];
    }

    // Save cart to localStorage
    saveCart() {
        localStorage.setItem('cart', JSON.stringify(this.items));
        this.updateCartUI();
    }

    // Add item to cart
    addItem(productId, quantity = 1, size = null, color = null) {
        const product = getProductById(productId);
        if (!product) return false;

        // Check if item already exists in cart
        const existingItemIndex = this.items.findIndex(item =>
            item.id === productId &&
            item.size === size &&
            item.color === color
        );

        if (existingItemIndex !== -1) {
            this.items[existingItemIndex].quantity += quantity;
        } else {
            this.items.push({
                id: productId,
                name: product.name,
                price: product.price,
                image: product.image,
                quantity: quantity,
                size: size,
                color: color
            });
        }

        this.saveCart();
        this.showNotification(`${product.name} added to cart!`);
        return true;
    }

    // Remove item from cart
    removeItem(index) {
        this.items.splice(index, 1);
        this.saveCart();
    }

    // Update item quantity
    updateQuantity(index, quantity) {
        if (quantity <= 0) {
            this.removeItem(index);
        } else {
            this.items[index].quantity = quantity;
            this.saveCart();
        }
    }

    // Get cart total
    getTotal() {
        return this.items.reduce((total, item) => total + (item.price * item.quantity), 0);
    }

    // Get cart item count
    getItemCount() {
        return this.items.reduce((count, item) => count + item.quantity, 0);
    }

    // Clear cart
    clearCart() {
        this.items = [];
        this.saveCart();
    }

    // Update cart UI
    updateCartUI() {
        const cartCount = document.getElementById('cartCount');
        if (cartCount) {
            const count = this.getItemCount();
            cartCount.textContent = count;
            cartCount.style.display = count > 0 ? 'flex' : 'none';
        }

        this.renderCartItems();
    }

    // Render cart items in sidebar
    renderCartItems() {
        const cartItemsContainer = document.getElementById('cartItems');
        const cartTotalElement = document.getElementById('cartTotal');

        if (!cartItemsContainer) return;

        if (this.items.length === 0) {
            cartItemsContainer.innerHTML = `
                <div class="text-center py-8">
                    <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500 text-lg">Your cart is empty</p>
                    <a href="shop.html" class="inline-block mt-4 text-indigo-600 hover:text-indigo-700">Continue Shopping</a>
                </div>
            `;
            if (cartTotalElement) {
                cartTotalElement.textContent = '$0.00';
            }
            return;
        }

        cartItemsContainer.innerHTML = this.items.map((item, index) => `
            <div class="flex gap-4 mb-4 pb-4 border-b">
                <img src="${item.image}" alt="${item.name}" class="w-20 h-20 object-cover rounded">
                <div class="flex-1">
                    <h4 class="font-semibold mb-1">${item.name}</h4>
                    ${item.size ? `<p class="text-sm text-gray-500">Size: ${item.size}</p>` : ''}
                    ${item.color ? `<p class="text-sm text-gray-500">Color: ${item.color}</p>` : ''}
                    <p class="text-indigo-600 font-semibold">$${item.price.toFixed(2)}</p>
                    <div class="flex items-center gap-2 mt-2">
                        <button onclick="cart.updateQuantity(${index}, ${item.quantity - 1})" class="w-6 h-6 border rounded hover:bg-gray-100">
                            <i class="fas fa-minus text-xs"></i>
                        </button>
                        <span class="w-8 text-center">${item.quantity}</span>
                        <button onclick="cart.updateQuantity(${index}, ${item.quantity + 1})" class="w-6 h-6 border rounded hover:bg-gray-100">
                            <i class="fas fa-plus text-xs"></i>
                        </button>
                        <button onclick="cart.removeItem(${index}); cart.updateCartUI();" class="ml-auto text-red-500 hover:text-red-700">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `).join('');

        if (cartTotalElement) {
            cartTotalElement.textContent = `$${this.getTotal().toFixed(2)}`;
        }
    }

    // Show notification
    showNotification(message) {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = 'fixed top-20 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-fade-in';
        notification.innerHTML = `
            <div class="flex items-center gap-2">
                <i class="fas fa-check-circle"></i>
                <span>${message}</span>
            </div>
        `;

        document.body.appendChild(notification);

        // Remove notification after 3 seconds
        setTimeout(() => {
            notification.style.opacity = '0';
            notification.style.transition = 'opacity 0.3s';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }
}

// Initialize cart
const cart = new ShoppingCart();

// Add to cart function (global)
function addToCart(productId, quantity = 1, size = null, color = null) {
    cart.addItem(productId, quantity, size, color);
}

// Toggle cart sidebar
function toggleCart() {
    const cartSidebar = document.getElementById('cartSidebar');
    const cartOverlay = document.getElementById('cartOverlay');

    if (cartSidebar && cartOverlay) {
        const isOpen = !cartSidebar.classList.contains('translate-x-full');

        if (isOpen) {
            cartSidebar.classList.add('translate-x-full');
            cartOverlay.classList.add('hidden');
            document.body.style.overflow = 'auto';
        } else {
            cartSidebar.classList.remove('translate-x-full');
            cartOverlay.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
    }
}

// Initialize cart event listeners
document.addEventListener('DOMContentLoaded', function() {
    const cartBtn = document.getElementById('cartBtn');
    const closeCartBtn = document.getElementById('closeCartBtn');
    const cartOverlay = document.getElementById('cartOverlay');

    if (cartBtn) {
        cartBtn.addEventListener('click', toggleCart);
    }

    if (closeCartBtn) {
        closeCartBtn.addEventListener('click', toggleCart);
    }

    if (cartOverlay) {
        cartOverlay.addEventListener('click', toggleCart);
    }
});
