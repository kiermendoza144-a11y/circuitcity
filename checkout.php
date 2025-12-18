<?php
require_once '../config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Please login to checkout']);
        exit;
    }
    
    $data = json_decode(file_get_contents('php://input'), true);
    $cartItems = $data['cart'] ?? [];
    
    if (empty($cartItems)) {
        echo json_encode(['success' => false, 'message' => 'Cart is empty']);
        exit;
    }
    
    $conn = getDBConnection();
    $conn->begin_transaction();
    
    try {
        // Calculate total
        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        $total += 560; // Add shipping cost in pesos
        
        // Create order
        $userId = $_SESSION['user_id'];
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total, status) VALUES (?, ?, 'pending')");
        $stmt->bind_param("id", $userId, $total);
        $stmt->execute();
        $orderId = $conn->insert_id;
        $stmt->close();
        
        // Insert order items and update stock
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $updateStmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");
        
        foreach ($cartItems as $item) {
            $stmt->bind_param("iiid", $orderId, $item['id'], $item['quantity'], $item['price']);
            $stmt->execute();
            
            // Update stock
            $updateStmt->bind_param("iii", $item['quantity'], $item['id'], $item['quantity']);
            if (!$updateStmt->execute() || $updateStmt->affected_rows === 0) {
                throw new Exception("Insufficient stock for product ID: " . $item['id']);
            }
        }
        
        $stmt->close();
        $updateStmt->close();
        
        $conn->commit();
        
        echo json_encode([
            'success' => true,
            'message' => 'Order placed successfully',
            'order_id' => $orderId
        ]);
        
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    
    $conn->close();
}
?>