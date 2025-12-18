<?php
$pageTitle = 'CircuitCity - About Us';
$customCSS = 'about.css';
include 'includes/header.php';
?>

<div class="container">
    <h1 class="page-title">About CircuitCity</h1>
    
    <div class="about-content">
        <div class="about-image">
            <img src="images/about-phone.jpg" alt="About CircuitCity" onerror="this.src='images/about-phone.jpg'">
        </div>
        <div class="about-text">
            <h2>Your Trusted Smartphone Partner</h2>
            <p>At CircuitCity, we're passionate about connecting people with the latest smartphone technology. Founded in 2020, we've been dedicated to providing premium mobile devices that enhance your digital lifestyle.</p>
            <p>We carefully curate our selection to bring you only the best smartphones on the market, backed by exceptional customer service and competitive pricing.</p>
            <p>Our mission is simple: to make cutting-edge technology accessible to everyone.</p>
            
            <div class="stats">
                <div class="stat-item">
                    <h3>10,000+</h3>
                    <p>Happy Customers</p>
                </div>
                <div class="stat-item">
                    <h3>99+</h3>
                    <p>Phone Models</p>
                </div>
                <div class="stat-item">
                    <h3>24/7</h3>
                    <p>Customer Support</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="values">
        <h2>Our Values</h2>
        <div class="values-grid">
            <div class="value-card">
                <i class="fas fa-shield-alt"></i>
                <h3>Quality</h3>
                <p>We only offer authentic, high-quality smartphones from trusted brands.</p>
            </div>
            <div class="value-card">
                <i class="fas fa-star"></i>
                <h3>Customer First</h3>
                <p>Your satisfaction is our priority. We're here to help every step of the way.</p>
            </div>
            <div class="value-card">
                <i class="fas fa-bolt"></i>
                <h3>Innovation</h3>
                <p>We stay ahead of the curve, bringing you the latest technology trends.</p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>