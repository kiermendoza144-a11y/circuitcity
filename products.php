<?php
$pageTitle = 'CircuitCity - Products';
$customCSS = 'products.css';
$customJS = 'products.js';
include 'includes/header.php';
require_once 'config.php';

$conn = getDBConnection();

// Search and filter
$search = $_GET['search'] ?? '';
$brand = $_GET['brand'] ?? '';
$sort = $_GET['sort'] ?? '';

$sql = "SELECT * FROM products WHERE 1=1";
$params = [];
$types = "";

if ($search) {
    $sql .= " AND (name LIKE ? OR brand LIKE ? OR description LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= "sss";
}

if ($brand && $brand !== 'all') {
    $sql .= " AND LOWER(TRIM(brand)) = LOWER(TRIM(?))";
    $params[] = $brand;
    $types .= "s";
}

switch($sort) {
    case 'price_asc':
        $sql .= " ORDER BY price ASC";
        break;
    case 'price_desc':
        $sql .= " ORDER BY price DESC";
        break;
    case 'name':
        $sql .= " ORDER BY name ASC";
        break;
    default:
        $sql .= " ORDER BY id DESC";
}

$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Get brands for filter - with proper formatting
$brandsQuery = $conn->query("SELECT DISTINCT TRIM(brand) as brand FROM products WHERE brand IS NOT NULL AND brand != '' ORDER BY brand");
?>

<div class="container">
    <h1 class="page-title">Our Products</h1>
    
    <div class="filters">
        <div class="filter-group">
            <select id="brandFilter" onchange="applyFilters()">
                <option value="">All Brands</option>
                <?php while($b = $brandsQuery->fetch_assoc()): ?>
                    <option value="<?php echo htmlspecialchars(trim($b['brand'])); ?>" 
                            <?php echo (isset($brand) && strtolower(trim($brand)) == strtolower(trim($b['brand']))) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars(trim($b['brand'])); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div class="filter-group">
            <select id="sortFilter" onchange="applyFilters()">
                <option value="">Default Sorting</option>
                <option value="price_asc" <?php echo $sort == 'price_asc' ? 'selected' : ''; ?>>Price: Low to High</option>
                <option value="price_desc" <?php echo $sort == 'price_desc' ? 'selected' : ''; ?>>Price: High to Low</option>
                <option value="name" <?php echo $sort == 'name' ? 'selected' : ''; ?>>Name: A-Z</option>
            </select>
        </div>
    </div>
    
    <?php if($result->num_rows > 0): ?>
        <div class="products-grid">
            <?php while($product = $result->fetch_assoc()): ?>
                <div class="product-card">
                    <a href="product-details.php?id=<?php echo $product['id']; ?>" class="product-link">
                        <div class="product-image">
                            <img src="images/products/<?php echo $product['image']; ?>" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                 onerror="this.src='images/products/default.jpg'">
                            <?php if($product['stock'] <= 0): ?>
                                <span class="out-of-stock">Out of Stock</span>
                            <?php elseif($product['stock'] < 10): ?>
                                <span class="low-stock">Only <?php echo $product['stock']; ?> left!</span>
                            <?php endif; ?>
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
                        <button class="btn-icon" onclick="event.preventDefault(); addToCart(<?php echo $product['id']; ?>)" 
                                <?php echo $product['stock'] <= 0 ? 'disabled' : ''; ?>>
                            <i class="fas fa-shopping-cart"></i>
                        </button>
                        <a href="product-details.php?id=<?php echo $product['id']; ?>" class="btn-icon btn-view">
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="products-grid">
            <p class="no-products">
                No products found
                <?php if($brand): ?>
                    for brand "<?php echo htmlspecialchars($brand); ?>"
                <?php endif; ?>
                <?php if($search): ?>
                    matching "<?php echo htmlspecialchars($search); ?>"
                <?php endif; ?>
                <br><br>
                <a href="products.php" class="btn">View All Products</a>
            </p>
        </div>
    <?php endif; ?>
</div>

<?php
$stmt->close();
$conn->close();
include 'includes/footer.php';
?>