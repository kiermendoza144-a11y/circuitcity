<?php
$pageTitle = 'Product Details - CircuitCity';
$customCSS = 'product-details.css';
$customJS = 'product-details.js';
include 'includes/header.php';
require_once 'config.php';

// Get product ID from URL
$productId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($productId <= 0) {
    header('Location: products.php');
    exit;
}

$conn = getDBConnection();

// Get product details
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $productId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: products.php');
    exit;
}

$product = $result->fetch_assoc();

// Get related products (same brand)
$relatedStmt = $conn->prepare("SELECT * FROM products WHERE brand = ? AND id != ? ORDER BY RAND() LIMIT 4");
$relatedStmt->bind_param("si", $product['brand'], $productId);
$relatedStmt->execute();
$relatedProducts = $relatedStmt->get_result();
?>

<div class="product-details-container">
    <div class="container">
        <!-- Breadcrumb -->
        <nav class="breadcrumb">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="products.php">Products</a>
            <span>/</span>
            <a href="products.php?brand=<?php echo urlencode($product['brand']); ?>"><?php echo htmlspecialchars($product['brand']); ?></a>
            <span>/</span>
            <span class="current"><?php echo htmlspecialchars($product['name']); ?></span>
        </nav>

        <!-- Product Details Section -->
        <div class="product-details-grid">
            <!-- Product Image -->
            <div class="product-image-section">
                <div class="main-image">
                    <img id="mainImage" src="images/products/<?php echo $product['image']; ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>" 
                         onerror="this.src='images/products/default.jpg'">
                    <?php if($product['stock'] <= 0): ?>
                        <div class="out-of-stock-badge">Out of Stock</div>
                    <?php elseif($product['stock'] < 10): ?>
                        <div class="low-stock-badge">Only <?php echo $product['stock']; ?> left!</div>
                    <?php endif; ?>
                </div>
                
                <!-- Thumbnail images (you can add more images later) -->
                <div class="thumbnail-images">
                    <img src="images/products/<?php echo $product['image']; ?>" 
                         alt="Thumbnail 1" 
                         class="thumbnail active"
                         onclick="changeImage(this.src)"
                         onerror="this.src='images/products/default.jpg'">
                </div>
            </div>

            <!-- Product Info -->
            <div class="product-info-section">
                <span class="brand-badge"><?php echo htmlspecialchars($product['brand']); ?></span>
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                
                <div class="rating">
                    <span class="stars">★★★★★</span>
                    <span class="rating-text">(4.5/5) - 128 reviews</span>
                </div>

                <div class="price-section">
                    <span class="current-price">₱<?php echo number_format($product['price'], 2); ?></span>
                    <span class="original-price">₱<?php echo number_format($product['price'] * 1.2, 2); ?></span>
                    <span class="discount-badge">Save 20%</span>
                </div>

                <div class="stock-info">
                    <?php if($product['stock'] > 0): ?>
                        <i class="fas fa-check-circle"></i>
                        <span class="in-stock">In Stock (<?php echo $product['stock']; ?> available)</span>
                    <?php else: ?>
                        <i class="fas fa-times-circle"></i>
                        <span class="out-of-stock">Out of Stock</span>
                    <?php endif; ?>
                </div>

                <div class="description">
                    <h3>Description</h3>
                    <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                </div>

                <!-- Key Features -->
                <div class="key-features">
                    <h3>Key Features</h3>
                    <ul>
                        <li><i class="fas fa-mobile-alt"></i> Latest Display Technology</li>
                        <li><i class="fas fa-camera"></i> High-Resolution Camera</li>
                        <li><i class="fas fa-battery-full"></i> Long-Lasting Battery</li>
                        <li><i class="fas fa-microchip"></i> Powerful Processor</li>
                        <li><i class="fas fa-shield-alt"></i> 1 Year Warranty</li>
                    </ul>
                </div>

                <!-- Quantity and Add to Cart -->
                <div class="purchase-section">
                    <div class="quantity-selector">
                        <label>Quantity:</label>
                        <div class="quantity-control">
                            <button onclick="decreaseQuantity()" <?php echo $product['stock'] <= 0 ? 'disabled' : ''; ?>>
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" id="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" readonly>
                            <button onclick="increaseQuantity()" <?php echo $product['stock'] <= 0 ? 'disabled' : ''; ?>>
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>

                    <button class="btn btn-add-cart" onclick="addToCartDetails(<?php echo $product['id']; ?>)" 
                            <?php echo $product['stock'] <= 0 ? 'disabled' : ''; ?>>
                        <i class="fas fa-shopping-cart"></i>
                        <?php echo $product['stock'] > 0 ? 'Add to Cart' : 'Out of Stock'; ?>
                    </button>
                    
                    <button class="btn btn-buy-now" onclick="buyNow(<?php echo $product['id']; ?>)"
                            <?php echo $product['stock'] <= 0 ? 'disabled' : ''; ?>>
                        <i class="fas fa-bolt"></i> Buy Now
                    </button>
                </div>

                <!-- Trust Badges -->
                <div class="trust-badges">
                    <div class="badge">
                        <i class="fas fa-truck"></i>
                        <span>Free Shipping</span>
                    </div>
                    <div class="badge">
                        <i class="fas fa-undo"></i>
                        <span>30-Day Returns</span>
                    </div>
                    <div class="badge">
                        <i class="fas fa-shield-alt"></i>
                        <span>Secure Payment</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Information Tabs -->
        <div class="product-tabs">
            <div class="tab-buttons">
                <button class="tab-button active" onclick="showTab('specifications')">Specifications</button>
                <button class="tab-button" onclick="showTab('reviews')">Reviews</button>
                <button class="tab-button" onclick="showTab('shipping')">Shipping Info</button>
            </div>

            <div class="tab-content">
                <div id="specifications" class="tab-pane active">
                    <h3>Technical Specifications</h3>
                    <table class="specs-table">
                        <tr>
                            <td><strong>Brand</strong></td>
                            <td><?php echo htmlspecialchars($product['brand']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Model</strong></td>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Display</strong></td>
                            <td>6.7" AMOLED, 120Hz</td>
                        </tr>
                        <tr>
                            <td><strong>Processor</strong></td>
                            <td>Octa-core 2.4GHz</td>
                        </tr>
                        <tr>
                            <td><strong>RAM</strong></td>
                            <td>8GB</td>
                        </tr>
                        <tr>
                            <td><strong>Storage</strong></td>
                            <td>128GB / 256GB</td>
                        </tr>
                        <tr>
                            <td><strong>Camera</strong></td>
                            <td>50MP Main + 8MP Ultra Wide</td>
                        </tr>
                        <tr>
                            <td><strong>Battery</strong></td>
                            <td>5000mAh with Fast Charging</td>
                        </tr>
                        <tr>
                            <td><strong>Operating System</strong></td>
                            <td>Android 13</td>
                        </tr>
                        <tr>
                            <td><strong>Warranty</strong></td>
                            <td>1 Year Manufacturer Warranty</td>
                        </tr>
                    </table>
                </div>

                <div id="reviews" class="tab-pane">
                    <h3>Customer Reviews</h3>
                    <div class="review-summary">
                        <div class="rating-overview">
                            <span class="big-rating">4.5</span>
                            <div class="stars-large">★★★★★</div>
                            <p>Based on 128 reviews</p>
                        </div>
                    </div>
                    
                    <div class="review-item">
                        <div class="review-header">
                            <span class="reviewer-name">Jestoni Mabandos</span>
                            <span class="review-stars">★★★★★</span>
                        </div>
                        <p class="review-text">Amazing phone! Great battery life and camera quality. Highly recommend!</p>
                        <span class="review-date">2 days ago</span>
                    </div>

                    <div class="review-item">
                        <div class="review-header">
                            <span class="reviewer-name">Carl Peñaranda</span>
                            <span class="review-stars">★★★★☆</span>
                        </div>
                        <p class="review-text">Good value for money. Fast delivery and excellent condition.</p>
                        <span class="review-date">1 week ago</span>
                    </div>

                    <div class="review-item">
                        <div class="review-header">
                            <span class="reviewer-name">Manny Pacquiao</span>
                            <span class="review-stars">★★★★★</span>
                        </div>
                        <p class="review-text">Best phone I've owned! Smooth performance and beautiful display.</p>
                        <span class="review-date">2 weeks ago</span>
                    </div>
                </div>

                <div id="shipping" class="tab-pane">
                    <h3>Shipping Information</h3>
                    <div class="shipping-info">
                        <div class="info-block">
                            <i class="fas fa-truck"></i>
                            <h4>Free Shipping</h4>
                            <p>Free standard shipping on all orders. Delivery within 3-5 business days.</p>
                        </div>
                        <div class="info-block">
                            <i class="fas fa-box"></i>
                            <h4>Secure Packaging</h4>
                            <p>All products are carefully packaged to ensure safe delivery.</p>
                        </div>
                        <div class="info-block">
                            <i class="fas fa-undo"></i>
                            <h4>Easy Returns</h4>
                            <p>30-day return policy. No questions asked if you're not satisfied.</p>
                        </div>
                        <div class="info-block">
                            <i class="fas fa-headset"></i>
                            <h4>Customer Support</h4>
                            <p>24/7 customer support available for any questions or concerns.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <?php if($relatedProducts->num_rows > 0): ?>
        <div class="related-products">
            <h2>More from <?php echo htmlspecialchars($product['brand']); ?></h2>
            <div class="products-grid">
                <?php while($related = $relatedProducts->fetch_assoc()): ?>
                    <div class="product-card">
                        <a href="product-details.php?id=<?php echo $related['id']; ?>">
                            <div class="product-image">
                                <img src="images/products/<?php echo $related['image']; ?>" 
                                     alt="<?php echo htmlspecialchars($related['name']); ?>"
                                     onerror="this.src='images/products/default.jpg'">
                            </div>
                            <div class="product-info">
                                <span class="brand"><?php echo htmlspecialchars($related['brand']); ?></span>
                                <h3><?php echo htmlspecialchars($related['name']); ?></h3>
                                <div class="product-footer">
                                    <span class="price">₱<?php echo number_format($related['price'], 2); ?></span>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php
$stmt->close();
$relatedStmt->close();
$conn->close();
include 'includes/footer.php';
?>