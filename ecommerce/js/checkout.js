// Checkout page JavaScript

document.addEventListener('DOMContentLoaded', function() {
    loadOrderSummary();
    setupPlaceOrder();
});

// Load order summary
function loadOrderSummary() {
    const orderItemsContainer = document.getElementById('orderItems');
    const subtotalElement = document.getElementById('subtotal');
    const shippingElement = document.getElementById('shipping');
    const taxElement = document.getElementById('tax');
    const totalElement = document.getElementById('total');

    if (!orderItemsContainer) return;

    // Check if cart is empty
    if (cart.items.length === 0) {
        orderItemsContainer.innerHTML = `
            <div class="text-center py-8">
                <i class="fas fa-shopping-cart text-4xl text-gray-300 mb-2"></i>
                <p class="text-gray-500">Your cart is empty</p>
                <a href="shop.html" class="inline-block mt-4 text-indigo-600 hover:text-indigo-700">Go Shopping</a>
            </div>
        `;
        return;
    }

    // Render cart items
    orderItemsContainer.innerHTML = cart.items.map(item => `
        <div class="flex gap-3 mb-4 pb-4 border-b">
            <img src="${item.image}" alt="${item.name}" class="w-16 h-16 object-cover rounded">
            <div class="flex-1">
                <h4 class="font-semibold text-sm">${item.name}</h4>
                ${item.size ? `<p class="text-xs text-gray-500">Size: ${item.size}</p>` : ''}
                ${item.color ? `<p class="text-xs text-gray-500">Color: ${item.color}</p>` : ''}
                <p class="text-sm text-gray-600">Qty: ${item.quantity}</p>
            </div>
            <div class="text-right">
                <p class="font-semibold">$${(item.price * item.quantity).toFixed(2)}</p>
            </div>
        </div>
    `).join('');

    // Calculate totals
    const subtotal = cart.getTotal();
    const shipping = subtotal >= 50 ? 0 : 9.99;
    const tax = subtotal * 0.08; // 8% tax
    const total = subtotal + shipping + tax;

    // Update display
    if (subtotalElement) subtotalElement.textContent = `$${subtotal.toFixed(2)}`;
    if (shippingElement) {
        shippingElement.textContent = shipping === 0 ? 'FREE' : `$${shipping.toFixed(2)}`;
        shippingElement.parentElement.classList.toggle('text-green-600', shipping === 0);
    }
    if (taxElement) taxElement.textContent = `$${tax.toFixed(2)}`;
    if (totalElement) totalElement.textContent = `$${total.toFixed(2)}`;
}

// Setup place order button
function setupPlaceOrder() {
    const placeOrderBtn = document.getElementById('placeOrderBtn');
    const checkoutForm = document.getElementById('checkoutForm');

    if (placeOrderBtn && checkoutForm) {
        placeOrderBtn.addEventListener('click', function(e) {
            e.preventDefault();

            // Validate form
            if (!checkoutForm.checkValidity()) {
                checkoutForm.reportValidity();
                return;
            }

            // Check if cart is empty
            if (cart.items.length === 0) {
                alert('Your cart is empty!');
                window.location.href = 'shop.html';
                return;
            }

            // Show loading state
            placeOrderBtn.disabled = true;
            placeOrderBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Processing...';

            // Simulate order processing
            setTimeout(() => {
                // Generate order number
                const orderNumber = 'ORD-' + Math.random().toString(36).substr(2, 9).toUpperCase();

                // Store order details
                localStorage.setItem('lastOrder', JSON.stringify({
                    orderNumber: orderNumber,
                    items: cart.items,
                    total: cart.getTotal(),
                    date: new Date().toISOString()
                }));

                // Clear cart
                cart.clearCart();

                // Redirect to confirmation page
                window.location.href = 'order-confirmation.html?order=' + orderNumber;
            }, 2000);
        });
    }
}
