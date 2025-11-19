<?php
require_once 'config.php';
requireAdminLogin();

$orderId = $_GET['id'] ?? 0;
$pdo = getDBConnection();

// Get order details
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$orderId]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header('Location: orders.php');
    exit();
}

// Get order items
$stmt = $pdo->prepare("
    SELECT oi.*, p.name as product_name 
    FROM order_items oi 
    LEFT JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
");
$stmt->execute([$orderId]);
$orderItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order #<?php echo $order['id']; ?> - SolarTech Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <nav class="admin-sidebar">
            <div class="admin-logo">
                <i class="fas fa-sun"></i>
                <span>SolarTech Admin</span>
            </div>
            <ul class="admin-nav">
                <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="products.php"><i class="fas fa-box"></i> Products</a></li>
                <li><a href="orders.php" class="active"><i class="fas fa-shopping-bag"></i> Orders</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="admin-main">
            <header class="admin-header">
                <h1>Order #<?php echo $order['id']; ?></h1>
                <div class="admin-user">
                    <a href="orders.php" class="btn-view">
                        <i class="fas fa-arrow-left"></i> Back to Orders
                    </a>
                </div>
            </header>

            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; padding: 2rem;">
                <!-- Order Items -->
                <div class="admin-section">
                    <h2>Order Items</h2>
                    <div class="table-container">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orderItems as $item): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['product_name'] ?: 'Product #' . $item['product_id']); ?></td>
                                    <td>$<?php echo number_format($item['price'], 2); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr style="font-weight: bold; background: #f8f9fa;">
                                    <td colspan="3">Total Amount:</td>
                                    <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- Customer Information -->
                <div class="admin-section">
                    <h2>Customer Information</h2>
                    <div style="padding: 2rem;">
                        <div style="margin-bottom: 1rem;">
                            <strong>Name:</strong><br>
                            <?php echo htmlspecialchars($order['customer_name']); ?>
                        </div>
                        
                        <div style="margin-bottom: 1rem;">
                            <strong>Email:</strong><br>
                            <a href="mailto:<?php echo htmlspecialchars($order['email']); ?>">
                                <?php echo htmlspecialchars($order['email']); ?>
                            </a>
                        </div>
                        
                        <div style="margin-bottom: 1rem;">
                            <strong>Phone:</strong><br>
                            <a href="tel:<?php echo htmlspecialchars($order['phone']); ?>">
                                <?php echo htmlspecialchars($order['phone']); ?>
                            </a>
                        </div>
                        
                        <div style="margin-bottom: 1rem;">
                            <strong>Address:</strong><br>
                            <?php echo nl2br(htmlspecialchars($order['address'])); ?>
                        </div>
                        
                        <div style="margin-bottom: 1rem;">
                            <strong>Order Date:</strong><br>
                            <?php echo date('F j, Y g:i A', strtotime($order['order_date'])); ?>
                        </div>
                        
                        <div style="margin-bottom: 1rem;">
                            <strong>Total Amount:</strong><br>
                            <span style="font-size: 1.5rem; color: #4a7c59; font-weight: bold;">
                                $<?php echo number_format($order['total_amount'], 2); ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>