<?php
// admin/products.php
include 'includes/header.php';
?>

<div class="page-header">
    <h1>Products</h1>
    <p>Manage your product inventory and listings.</p>
</div>

<?php
$mock_products = [
    ['id' => 'PRD-001', 'name' => 'Akatsuki Shell Jacket', 'category' => 'Outerwear', 'price' => '₹24,999', 'stock' => 12, 'status' => 'Active'],
    ['id' => 'PRD-002', 'name' => 'Tokyo Street Runners', 'category' => 'Footwear', 'price' => '₹19,999', 'stock' => 5, 'status' => 'Low Stock'],
    ['id' => 'PRD-003', 'name' => 'Shinobi Cargo Pants', 'category' => 'Bottoms', 'price' => '₹14,999', 'stock' => 34, 'status' => 'Active'],
    ['id' => 'PRD-004', 'name' => 'Shinigami Oversized Tee', 'category' => 'Tops', 'price' => '₹4,999', 'stock' => 0, 'status' => 'Out of Stock'],
    ['id' => 'PRD-005', 'name' => 'Stealth Commuter Pack', 'category' => 'Accessories', 'price' => '₹11,999', 'stock' => 8, 'status' => 'Low Stock'],
    ['id' => 'PRD-006', 'name' => 'Shadow Graphic Hoodie', 'category' => 'Outerwear', 'price' => '₹2,999', 'stock' => 45, 'status' => 'Active'],
    ['id' => 'PRD-007', 'name' => 'Cyber-Ronin Tech Bomber', 'category' => 'Outerwear', 'price' => '₹35,999', 'stock' => 20, 'status' => 'Active'],
    ['id' => 'PRD-008', 'name' => 'Mecha Utility Cargos', 'category' => 'Bottoms', 'price' => '₹16,999', 'stock' => 15, 'status' => 'Active'],
];
?>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h3 style="font-size: 1.25rem;">Product Inventory</h3>
        <button class="btn btn-primary"><i class="ph-fill ph-plus-circle"></i> Add Product</button>
    </div>
    
    <div style="display: flex; gap: 1rem; margin-bottom: 1.5rem;">
        <input type="text" placeholder="Search products..." style="padding: 0.5rem 1rem; border-radius: var(--radius-md); border: 1px solid var(--glass-border); background: rgba(0,0,0,0.2); color: #fff; width: 300px;">
        <select style="padding: 0.5rem 1rem; border-radius: var(--radius-md); border: 1px solid var(--glass-border); background: rgba(0,0,0,0.2); color: var(--color-text-muted);">
            <option>All Categories</option>
            <option>Outerwear</option>
            <option>Tops</option>
            <option>Bottoms</option>
            <option>Footwear</option>
        </select>
    </div>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mock_products as $prod): 
                    $status_class = 'success';
                    if ($prod['status'] == 'Low Stock') $status_class = 'warning';
                    if ($prod['status'] == 'Out of Stock') $status_class = 'danger';
                ?>
                <tr>
                    <td style="color: var(--color-text-muted); font-family: monospace;"><?= $prod['id'] ?></td>
                    <td style="font-weight: 600;"><?= $prod['name'] ?></td>
                    <td><?= $prod['category'] ?></td>
                    <td><?= $prod['price'] ?></td>
                    <td><?= $prod['stock'] ?></td>
                    <td><span class="status-badge status-<?= $status_class ?>"><?= $prod['status'] ?></span></td>
                    <td style="text-align: right;">
                        <button class="btn btn-outline" style="padding: 0.25rem 0.6rem; border: none; color: var(--color-primary);">
                            <i class="ph-fill ph-pencil-simple"></i> Edit
                        </button>
                        <button class="btn btn-outline" style="padding: 0.25rem 0.6rem; border: none; color: var(--color-danger);">
                            <i class="ph-fill ph-trash"></i> Delete
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1.5rem; color: var(--color-text-muted); font-size: 0.85rem;">
        <div>Showing 1 to 8 of 48 entries</div>
        <div style="display: flex; gap: 0.5rem;">
            <button class="btn btn-outline" style="padding: 0.25rem 0.5rem;">Prev</button>
            <button class="btn btn-primary" style="padding: 0.25rem 0.75rem;">1</button>
            <button class="btn btn-outline" style="padding: 0.25rem 0.75rem;">2</button>
            <button class="btn btn-outline" style="padding: 0.25rem 0.75rem;">3</button>
            <button class="btn btn-outline" style="padding: 0.25rem 0.5rem;">Next</button>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
