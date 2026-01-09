/**
 * ShopX E-Commerce - Shopping Cart JavaScript
 * Handles add to cart, update quantities, and cart management
 */

// ==================== Add to Cart ====================
function addToCart(productId, productName, productPrice, productImage, event) {
    // Get the correct path to cart_handler.php
    const currentPath = window.location.pathname;
    let cartHandlerUrl;

    // Determine the correct path based on current location
    if (currentPath.includes('/admin/') || currentPath.includes('/user/')) {
        cartHandlerUrl = '../cart_handler.php';
    } else {
        // For root directory pages, use relative path
        cartHandlerUrl = 'cart_handler.php';
    }

    console.log('Adding to cart:', { productId, productName, productPrice, productImage });
    console.log('Cart handler URL:', cartHandlerUrl);

    // Send AJAX request to add item to cart
    fetch(cartHandlerUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=add&product_id=${productId}&name=${encodeURIComponent(productName)}&price=${productPrice}&image=${encodeURIComponent(productImage)}`
    })
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);
            if (data.success) {
                // Update cart count
                updateCartCount(data.cart_count);

                // Show success toast
                showToast('success', 'Added to Cart', `${productName} has been added to your cart`);

                // Animate button if event is provided
                if (event && event.target) {
                    const button = event.target;
                    button.classList.add('animate-pulse');
                    setTimeout(() => button.classList.remove('animate-pulse'), 600);
                }
            } else {
                showToast('error', 'Error', data.message || 'Failed to add item to cart');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('error', 'Error', 'An error occurred. Please try again.');
        });
}

// ==================== Update Cart Quantity ====================
function updateCartQuantity(productId, quantity) {
    fetch('cart_handler.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=update&product_id=${productId}&quantity=${quantity}`
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update cart count
                updateCartCount(data.cart_count);

                // Update cart total
                updateCartTotal(data.cart_total);

                // Update item subtotal
                const itemSubtotal = document.querySelector(`[data-item-id="${productId}"] .item-subtotal`);
                if (itemSubtotal) {
                    itemSubtotal.textContent = '$' + (data.item_price * quantity).toFixed(2);
                }
            } else {
                showToast('error', 'Error', data.message || 'Failed to update cart');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('error', 'Error', 'An error occurred. Please try again.');
        });
}

// ==================== Remove from Cart ====================
function removeFromCart(productId, productName) {
    if (!confirm(`Remove ${productName} from cart?`)) {
        return;
    }

    fetch('cart_handler.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=remove&product_id=${productId}`
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Remove item from DOM with animation
                const cartItem = document.querySelector(`[data-item-id="${productId}"]`);
                if (cartItem) {
                    cartItem.style.animation = 'slideOutRight 0.3s ease-out';
                    setTimeout(() => {
                        cartItem.remove();

                        // Check if cart is empty
                        const cartItems = document.querySelectorAll('.cart-item');
                        if (cartItems.length === 0) {
                            showEmptyCart();
                        }
                    }, 300);
                }

                // Update cart count
                updateCartCount(data.cart_count);

                // Update cart total
                updateCartTotal(data.cart_total);

                showToast('success', 'Removed', `${productName} has been removed from your cart`);
            } else {
                showToast('error', 'Error', data.message || 'Failed to remove item');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('error', 'Error', 'An error occurred. Please try again.');
        });
}

// ==================== Update Cart Count ====================
function updateCartCount(count) {
    let cartBadge = document.querySelector('.cart-badge');

    // Create badge if it doesn't exist
    if (!cartBadge && count > 0) {
        const navbarCart = document.querySelector('.navbar-cart');
        if (navbarCart) {
            cartBadge = document.createElement('span');
            cartBadge.className = 'cart-badge';
            navbarCart.appendChild(cartBadge);
        }
    }

    if (cartBadge) {
        cartBadge.textContent = count;

        // Hide badge if count is 0
        if (count === 0) {
            cartBadge.style.display = 'none';
        } else {
            cartBadge.style.display = 'flex';
        }

        // Animate badge
        cartBadge.style.animation = 'none';
        setTimeout(() => {
            cartBadge.style.animation = 'scaleIn 0.3s ease-out';
        }, 10);
    }
}

// ==================== Update Cart Total ====================
function updateCartTotal(total) {
    const cartTotal = document.querySelector('.cart-total');
    if (cartTotal) {
        cartTotal.textContent = '$' + parseFloat(total).toFixed(2);
    }

    const cartSubtotal = document.querySelector('.cart-subtotal');
    if (cartSubtotal) {
        cartSubtotal.textContent = '$' + parseFloat(total).toFixed(2);
    }

    // Calculate tax (10%)
    const tax = total * 0.1;
    const cartTax = document.querySelector('.cart-tax');
    if (cartTax) {
        cartTax.textContent = '$' + tax.toFixed(2);
    }

    // Calculate grand total
    const grandTotal = parseFloat(total) + tax;
    const cartGrandTotal = document.querySelector('.cart-grand-total');
    if (cartGrandTotal) {
        cartGrandTotal.textContent = '$' + grandTotal.toFixed(2);
    }
}

// ==================== Show Empty Cart ====================
function showEmptyCart() {
    const cartContainer = document.querySelector('.cart-items-container');
    if (cartContainer) {
        cartContainer.innerHTML = `
            <div class="empty-state">
                <div class="empty-state-icon">🛒</div>
                <h3>Your cart is empty</h3>
                <p>Add some products to get started!</p>
                <a href="index.php" class="btn btn-primary mt-2">Continue Shopping</a>
            </div>
        `;
    }

    // Hide checkout button
    const checkoutBtn = document.querySelector('.checkout-btn');
    if (checkoutBtn) {
        checkoutBtn.style.display = 'none';
    }
}

// ==================== Initialize Cart Page ====================
document.addEventListener('DOMContentLoaded', function () {
    // Attach event listeners to quantity selectors
    const quantityInputs = document.querySelectorAll('.cart-item .qty-input');
    quantityInputs.forEach(input => {
        input.addEventListener('change', function () {
            const productId = this.closest('[data-item-id]').dataset.itemId;
            const quantity = parseInt(this.value);

            if (quantity > 0) {
                updateCartQuantity(productId, quantity);
            }
        });
    });

    // Attach event listeners to remove buttons
    const removeButtons = document.querySelectorAll('.remove-item-btn');
    removeButtons.forEach(button => {
        button.addEventListener('click', function () {
            const cartItem = this.closest('[data-item-id]');
            const productId = cartItem.dataset.itemId;
            const productName = cartItem.dataset.itemName;
            removeFromCart(productId, productName);
        });
    });
});

// ==================== Slide Out Right Animation ====================
const style = document.createElement('style');
style.textContent = `
    @keyframes slideOutRight {
        from {
            opacity: 1;
            transform: translateX(0);
        }
        to {
            opacity: 0;
            transform: translateX(100%);
        }
    }
`;
document.head.appendChild(style);
