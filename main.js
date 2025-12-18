// Configuration
const API_BASE = 'api/';

// Initialize cart from localStorage
let cart = JSON.parse(localStorage.getItem('cart')) || [];

// Update cart count on page load
document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
    
    // Newsletter form
    const newsletterForm = document.getElementById('newsletterForm');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            try {
                const response = await fetch(API_BASE + 'subscribe.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                
                if (result.success) {
                    showAlert('Successfully subscribed to newsletter!', 'success');
                    this.reset();
                } else {
                    showAlert(result.message, 'error');
                }
            } catch (error) {
                showAlert('An error occurred. Please try again.', 'error');
            }
        });
    }
});

// Add to cart function
function addToCart(productId) {
    // Get product info from the page
    const productCard = event.target.closest('.product-card');
    if (!productCard) {
        console.error('Product card not found');
        return;
    }
    
    const productNameElement = productCard.querySelector('h3');
    const priceElement = productCard.querySelector('.price');
    const brandElement = productCard.querySelector('.brand');
    const imageElement = productCard.querySelector('img');
    
    if (!productNameElement || !priceElement) {
        console.error('Required elements not found');
        showAlert('Error adding product to cart', 'error');
        return;
    }
    
    const productName = productNameElement.textContent.trim();
    const productBrand = brandElement ? brandElement.textContent.trim() : 'Unknown Brand';
    const productImage = imageElement ? imageElement.src : 'images/products/default.jpg';
    
    // Get and clean price - handle multiple formats
    let priceText = priceElement.textContent || priceElement.innerText || '';
    console.log('Raw price text:', priceText);
    
    // Remove all non-numeric characters except decimal point
    // This handles: ₱25,000.00, ₱25000.00, 25,000.00, etc.
    priceText = priceText.replace(/[^\d.]/g, '');
    console.log('Cleaned price text:', priceText);
    
    const productPrice = parseFloat(priceText);
    console.log('Parsed price:', productPrice);
    
    // Validate price
    if (isNaN(productPrice) || productPrice <= 0) {
        console.error('Invalid price detected');
        console.error('Original text:', priceElement.textContent);
        console.error('Cleaned text:', priceText);
        console.error('Parsed value:', productPrice);
        showAlert('Error: Could not read product price', 'error');
        return;
    }
    
    // Check if product already in cart
    const existingItem = cart.find(item => item.id === productId);
    
    if (existingItem) {
        existingItem.quantity++;
        console.log('Updated quantity for:', productName);
    } else {
        const newItem = {
            id: productId,
            name: productName,
            price: productPrice,
            brand: productBrand,
            image: productImage,
            quantity: 1
        };
        cart.push(newItem);
        console.log('Added new item to cart:', newItem);
    }
    
    // Save to localStorage
    localStorage.setItem('cart', JSON.stringify(cart));
    console.log('Current cart:', cart);
    
    // Update cart count
    updateCartCount();
    
    // Show success message
    showAlert(`${productName} added to cart!`, 'success');
}

// Update cart count
function updateCartCount() {
    const count = cart.reduce((sum, item) => sum + item.quantity, 0);
    const cartCountElement = document.getElementById('cartCount');
    if (cartCountElement) {
        cartCountElement.textContent = count;
    }
}

// Show alert
function showAlert(message, type) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    alertDiv.style.position = 'fixed';
    alertDiv.style.top = '100px';
    alertDiv.style.right = '20px';
    alertDiv.style.zIndex = '9999';
    alertDiv.style.minWidth = '300px';
    alertDiv.style.animation = 'slideInRight 0.3s ease';
    
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        alertDiv.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(() => alertDiv.remove(), 300);
    }, 3000);
}

// Animation keyframes
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);