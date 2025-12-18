<?php
$pageTitle = 'CircuitCity - Home';
$customCSS = 'home.css';
$customJS = 'home.js';
include 'includes/header.php';
require_once 'config.php';

$conn = getDBConnection();
$featured = $conn->query("SELECT * FROM products ORDER BY RAND() LIMIT 6");
?>

<div class="hero">
    <div class="hero-content">
        <h1>Tech it to the Limit!</h1>
        <p>Discover a wide range of products tailored to your style, needs, and budget.</p>
        <p>If you're looking for the latest trends, essential gadgets, we've got you covered.</p>
        <a href="products.php" class="btn">Shop Now</a>
    </div>
</div>

<section class="features">
    <div class="feature-card">
        <i class="fas fa-money-bill-wave"></i>
        <h3>Cash on delivery</h3>
        <p>Swift and Safe Delivery Services.</p>
    </div>
    <div class="feature-card">
        <i class="fas fa-truck"></i>
        <h3>Free shipping</h3>
        <p>Complimentary shipping, the perfect reason to treat yourself.</p>
    </div>
    <div class="feature-card">
        <i class="fas fa-headset"></i>
        <h3>30 days free return</h3>
        <p>Don't hesitate if there is any problem.</p>
    </div>
</section>

<section class="container">
    <div class="section-header">
        <h2>Featured Products</h2>
        <a href="products.php" class="view-all">View all</a>
    </div>
    
    <div class="products-grid">
        <?php while($product = $featured->fetch_assoc()): ?>
            <div class="product-card">
                <a href="product-details.php?id=<?php echo $product['id']; ?>" class="product-link">
                    <div class="product-image">
                        <img src="images/products/<?php echo $product['image']; ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>" 
                             onerror="this.src='images/products/default.jpg'">
                    </div>
                    <div class="product-info">
                        <span class="brand"><?php echo htmlspecialchars($product['brand']); ?></span>
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="description"><?php echo htmlspecialchars($product['description']); ?></p>
                        <div class="product-footer">
                            <span class="price">₱<?php echo number_format($product['price'], 2); ?></span>
                            <span class="stock">Stock: <?php echo $product['stock']; ?></span>
                        </div>
                    </div>
                </a>
                <div class="product-overlay">
                    <button class="btn-icon" onclick="event.preventDefault(); addToCart(<?php echo $product['id']; ?>)">
                        <i class="fas fa-shopping-cart"></i>
                    </button>
                    <a href="product-details.php?id=<?php echo $product['id']; ?>" class="btn-icon btn-view">
                        <i class="fas fa-eye"></i>
                    </a>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<?php
$conn->close();
include 'includes/footer.php';
?>
