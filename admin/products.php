<?php
require_once 'config.php';
requireAdminLogin();

$pdo = getDBConnection();
$message = '';

// Handle form submissions
if ($_POST) {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $stmt = $pdo->prepare("INSERT INTO products (name, price, description, image) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_POST['name'], $_POST['price'], $_POST['description'], $_POST['image']]);
        $message = 'Product added successfully!';
    } elseif ($action === 'edit') {
        $stmt = $pdo->prepare("UPDATE products SET name=?, price=?, description=?, image=? WHERE id=?");
        $stmt->execute([$_POST['name'], $_POST['price'], $_POST['description'], $_POST['image'], $_POST['id']]);
        $message = 'Product updated successfully!';
    } elseif ($action === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
        $stmt->execute([$_POST['id']]);
        $message = 'Product deleted successfully!';
    }
}

// Get all products
$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

// Get product for editing
$editProduct = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $editProduct = $stmt->fetch(PDO::FETCH_ASSOC);
}

$showForm = isset($_GET['action']) && $_GET['action'] === 'add' || $editProduct;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products Management - SolarTech Admin</title>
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
                <li><a href="products.php" class="active"><i class="fas fa-box"></i> Products</a></li>
                <li><a href="orders.php"><i class="fas fa-shopping-bag"></i> Orders</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="admin-main">
            <header class="admin-header">
                <h1>Products Management</h1>
                <div class="admin-user">
                    Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
                </div>
            </header>

            <?php if ($message): ?>
                <div style="margin: 1rem 2rem; padding: 1rem; background: #d4edda; color: #155724; border-radius: 5px;">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <?php if ($showForm): ?>
            <!-- Add/Edit Product Form -->
            <div class="admin-section">
                <h2><?php echo $editProduct ? 'Edit Product' : 'Add New Product'; ?></h2>
                <form class="admin-form" method="POST">
                    <input type="hidden" name="action" value="<?php echo $editProduct ? 'edit' : 'add'; ?>">
                    <?php if ($editProduct): ?>
                        <input type="hidden" name="id" value="<?php echo $editProduct['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="name">Product Name</label>
                            <input type="text" id="name" name="name" required 
                                   value="<?php echo $editProduct ? htmlspecialchars($editProduct['name']) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="price">Price ($)</label>
                            <input type="number" id="price" name="price" step="0.01" required 
                                   value="<?php echo $editProduct ? $editProduct['price'] : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="image">Image Type</label>
                            <select id="image" name="image" required>
                                <option value="">Select Image Type</option>
                                <option value="solar-panel" <?php echo ($editProduct && $editProduct['image'] === 'solar-panel') ? 'selected' : ''; ?>>Solar Panel</option>
                                <option value="battery" <?php echo ($editProduct && $editProduct['image'] === 'battery') ? 'selected' : ''; ?>>Battery</option>
                                <option value="inverter" <?php echo ($editProduct && $editProduct['image'] === 'inverter') ? 'selected' : ''; ?>>Inverter</option>
                                <option value="controller" <?php echo ($editProduct && $editProduct['image'] === 'controller') ? 'selected' : ''; ?>>Controller</option>
                                <option value="flexible-panel" <?php echo ($editProduct && $editProduct['image'] === 'flexible-panel') ? 'selected' : ''; ?>>Flexible Panel</option>
                                <option value="monitor" <?php echo ($editProduct && $editProduct['image'] === 'monitor') ? 'selected' : ''; ?>>Monitor</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="3" required><?php echo $editProduct ? htmlspecialchars($editProduct['description']) : ''; ?></textarea>
                    </div>
                    
                    <div style="display: flex; gap: 1rem;">
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-save"></i> <?php echo $editProduct ? 'Update Product' : 'Add Product'; ?>
                        </button>
                        <a href="products.php" class="btn-danger">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
            <?php else: ?>
            <!-- Products List -->
            <div class="admin-section">
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 1.5rem 2rem; margin: 0; background: #f8f9fa; border-bottom: 1px solid #eee;">
                    <h2 style="margin: 0;">All Products</h2>
                    <a href="products.php?action=add" class="btn-primary">
                        <i class="fas fa-plus"></i> Add New Product
                    </a>
                </div>
                
                <div class="products-grid">
                    <?php foreach ($products as $product): ?>
                    <div class="admin-product-card">
                        <div class="admin-product-image">
                            <i class="fas <?php 
                                $icons = [
                                    'solar-panel' => 'fa-solar-panel',
                                    'battery' => 'fa-battery-full',
                                    'inverter' => 'fa-microchip',
                                    'controller' => 'fa-sliders-h',
                                    'flexible-panel' => 'fa-solar-panel',
                                    'monitor' => 'fa-desktop'
                                ];
                                echo $icons[$product['image']] ?? 'fa-solar-panel';
                            ?>"></i>
                        </div>
                        <div class="admin-product-info">
                            <div class="admin-product-name"><?php echo htmlspecialchars($product['name']); ?></div>
                            <div class="admin-product-price">$<?php echo number_format($product['price'], 2); ?></div>
                            <p style="color: #666; font-size: 0.9rem; margin-bottom: 1rem;">
                                <?php echo htmlspecialchars($product['description']); ?>
                            </p>
                            <div class="admin-product-actions">
                                <a href="products.php?edit=<?php echo $product['id']; ?>" class="btn-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form method="POST" style="display: inline;" 
                                      onsubmit="return confirm('Are you sure you want to delete this product?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                    <button type="submit" class="btn-delete">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>