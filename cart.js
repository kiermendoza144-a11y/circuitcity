document.addEventListener('DOMContentLoaded', function() {
    // Make sure cart is loaded from localStorage
    cart = JSON.parse(localStorage.getItem('cart')) || [];
    console.log('Cart loaded:', cart);
    displayCart();
});

// Display cart items
function displayCart() {
    const cartItemsContainer = document.getElementById('cartItems');
    const subtotalElement = document.getElementById('subtotal');
    const totalElement = document.getElementById('total');
    
    if (!cartItemsContainer || !subtotalElement || !totalElement) {
        console.error('Cart elements not found');
        return;
    }
    
    if (cart.length === 0) {
        cartItemsContainer.innerHTML = `
            <div class="empty-cart">
                <i class="fas fa-shopping-cart"></i>
                <h3>Your cart is empty</h3>
                <p>Add some products to get started!</p>
                <a href="products.php" class="btn">Browse Products</a>
            </div>
        `;
        subtotalElement.textContent = '₱0.00';
        totalElement.textContent = '₱560.00';
        return;
    }
    
    // Build cart items HTML
    const cartHTML = cart.map(item => {
        // Ensure price is a valid number
        const itemPrice = parseFloat(item.price) || 0;
        const itemQuantity = parseInt(item.quantity) || 1;
        
        console.log(`Item: ${item.name}, Price: ${itemPrice}, Quantity: ${itemQuantity}`);
        
        return `
            <div class="cart-item">
                <div class="cart-item-image">
                    <img src="${item.image}" alt="${item.name}" onerror="this.src='images/products/default.jpg'">
                </div>
                <div class="cart-item-info">
                    <span class="brand">${item.brand}</span>
                    <h3>${item.name}</h3>
                    <span class="price">₱${itemPrice.toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</span>
                </div>
                <div class="quantity-control">
                    <button onclick="updateQuantity(${item.id}, -1)">
                        <i class="fas fa-minus"></i>
                    </button>
                    <span>${itemQuantity}</span>
                    <button onclick="updateQuantity(${item.id}, 1)">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
                <button class="btn btn-secondary" onclick="removeFromCart(${item.id})">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `;
    }).join('');
    
    cartItemsContainer.innerHTML = cartHTML;
    updateCartSummary();
}

// Update quantity
function updateQuantity(productId, change) {
    const item = cart.find(item => item.id === productId);
    
    if (item) {
        item.quantity += change;
        
        if (item.quantity <= 0) {
            removeFromCart(productId);
        } else {
            localStorage.setItem('cart', JSON.stringify(cart));
            displayCart();
            updateCartCount();
        }
    }
}

// Remove from cart
function removeFromCart(productId) {
    cart = cart.filter(item => item.id !== productId);
    localStorage.setItem('cart', JSON.stringify(cart));
    displayCart();
    updateCartCount();
    showAlert('Item removed from cart', 'success');
}

// Update cart summary
function updateCartSummary() {
    const subtotalElement = document.getElementById('subtotal');
    const totalElement = document.getElementById('total');
    
    if (!subtotalElement || !totalElement) {
        console.error('Summary elements not found');
        return;
    }
    
    // Calculate subtotal with validation
    let subtotal = 0;
    cart.forEach(item => {
        const itemPrice = parseFloat(item.price) || 0;
        const itemQuantity = parseInt(item.quantity) || 0;
        subtotal += itemPrice * itemQuantity;
    });
    
    console.log('Calculated subtotal:', subtotal);
    
    const shipping = 560;
    const total = subtotal + shipping;
    
    // Format and display
    subtotalElement.textContent = `₱${subtotal.toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
    totalElement.textContent = `₱${total.toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
    
    console.log('Subtotal:', subtotalElement.textContent);
    console.log('Total:', totalElement.textContent);
}

// Checkout function
async function checkout() {
    if (cart.length === 0) {
        showAlert('Your cart is empty!', 'error');
        return;
    }
    
    try {
        const response = await fetch(API_BASE + 'checkout.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ cart: cart })
        });
        
        const result = await response.json();
        
        if (result.success) {
            showAlert('Order placed successfully! Order ID: ' + result.order_id, 'success');
            cart = [];
            localStorage.setItem('cart', JSON.stringify(cart));
            displayCart();
            updateCartCount();
            
            // Redirect to account page after 2 seconds
            setTimeout(() => {
                window.location.href = 'account.php';
            }, 2000);
        } else {
            showAlert(result.message, 'error');
        }
    } catch (error) {
        console.error('Checkout error:', error);
        showAlert('An error occurred. Please try again.', 'error');
    }
}