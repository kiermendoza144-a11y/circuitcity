<?php
$pageTitle = 'CircuitCity - Cart';
$customCSS = 'cart.css';
$customJS = 'cart.js';
include 'includes/header.php';
?>

<div class="container">
    <h1 class="page-title">Shopping Cart</h1>
    
    <div class="cart-container">
        <div class="cart-items" id="cartItems">
            <!-- Cart items will be loaded via JavaScript -->
        </div>
        
        <div class="cart-summary">
            <h2>Order Summary</h2>
            <div class="summary-row">
                <span>Subtotal:</span>
                <span id="subtotal">₱0.00</span>
            </div>
            <div class="summary-row">
                <span>Shipping:</span>
                <span>₱560.00</span>
            </div>
            <hr>
            <div class="summary-row total">
                <span>Total:</span>
                <span id="total">₱560.00</span>
            </div>
            <button class="btn btn-primary" onclick="checkout()">Proceed to Checkout</button>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
