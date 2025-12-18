<?php
$pageTitle = 'CircuitCity - Account';
$customCSS = 'account.css';
$customJS = 'account.js';
include 'includes/header.php';
require_once 'config.php';

$isLoggedIn = isset($_SESSION['user_id']);

if ($isLoggedIn) {
    $conn = getDBConnection();
    $userId = $_SESSION['user_id'];
    
    // Get user orders
    $stmt = $conn->prepare("
        SELECT o.id, o.total, o.status, o.created_at,
        GROUP_CONCAT(CONCAT(p.name, ' x', oi.quantity) SEPARATOR ', ') as items
        FROM orders o
        LEFT JOIN order_items oi ON o.id = oi.order_id
        LEFT JOIN products p ON oi.product_id = p.id
        WHERE o.user_id = ?
        GROUP BY o.id
        ORDER BY o.created_at DESC
    ");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $orders = $stmt->get_result();
}
?>

<div class="container">
    <?php if (!$isLoggedIn): ?>
        <div class="auth-container">
            <div class="auth-tabs">
                <button class="tab active" onclick="showTab('login')">Login</button>
                <button class="tab" onclick="showTab('signup')">Sign Up</button>
            </div>
            
            <div id="alertContainer"></div>
            
            <form id="loginForm" class="auth-form">
                <h2>Welcome Back</h2>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" id="loginEmail" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" id="loginPassword" required>
                </div>
                <button type="submit" class="btn btn-primary">Login</button>
            </form>
            
            <form id="signupForm" class="auth-form hidden">
                <h2>Create Account</h2>
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" id="signupName" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" id="signupEmail" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" id="signupPassword" required minlength="6">
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" id="signupConfirmPassword" required>
                </div>
                <button type="submit" class="btn btn-primary">Sign Up</button>
            </form>
        </div>
    <?php else: ?>
        <div class="account-dashboard">
            <div class="user-profile">
                <h2>My Account</h2>
                <div class="profile-info">
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
                </div>
                <button class="btn btn-secondary" onclick="logout()">Logout</button>
            </div>
            
            <div class="orders-section">
                <h2>My Orders</h2>
                <?php if($orders->num_rows > 0): ?>
                    <div class="orders-list">
                        <?php while($order = $orders->fetch_assoc()): ?>
                            <div class="order-card">
                                <div class="order-header">
                                    <h3>Order #<?php echo $order['id']; ?></h3>
                                    <span class="status status-<?php echo $order['status']; ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </div>
                                <p><strong>Date:</strong> <?php echo date('F d, Y', strtotime($order['created_at'])); ?></p>
                                <p><strong>Total:</strong> ₱<?php echo number_format($order['total'], 2); ?></p>
                                <p><strong>Items:</strong> <?php echo htmlspecialchars($order['items']); ?></p>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <p class="no-orders">No orders yet. <a href="products.php">Start shopping!</a></p>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php
if ($isLoggedIn) {
    $stmt->close();
    $conn->close();
}
include 'includes/footer.php';
?>
