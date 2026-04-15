<?php
// admin/orders.php
include 'includes/header.php';
?>

<div class="page-header">
    <h1>Orders</h1>
    <p>View and manage all customer orders.</p>
</div>

<?php
$mock_orders = [
    ['id' => '#ORD-8942', 'customer' => 'Akira K.', 'email' => 'akira@neo-tokyo.jp', 'date' => 'Oct 24, 2023', 'items' => 1, 'amount' => '₹8,498', 'status' => 'Shipped', 'status_class' => 'success'],
    ['id' => '#ORD-8941', 'customer' => 'Motoko K.', 'email' => 'major@section9.jp', 'date' => 'Oct 24, 2023', 'items' => 2, 'amount' => '₹14,999', 'status' => 'Processing', 'status_class' => 'warning'],
    ['id' => '#ORD-8940', 'customer' => 'Spike S.', 'email' => 'spike@bebop.com', 'date' => 'Oct 23, 2023', 'items' => 1, 'amount' => '₹4,999', 'status' => 'Pending', 'status_class' => 'warning'],
    ['id' => '#ORD-8939', 'customer' => 'Faye V.', 'email' => 'faye@bebop.com', 'date' => 'Oct 23, 2023', 'items' => 3, 'amount' => '₹22,999', 'status' => 'Delivered', 'status_class' => 'success'],
    ['id' => '#ORD-8938', 'customer' => 'Jet B.', 'email' => 'jet@bebop.com', 'date' => 'Oct 22, 2023', 'items' => 1, 'amount' => '₹3,499', 'status' => 'Cancelled', 'status_class' => 'danger'],
    ['id' => '#ORD-8937', 'customer' => 'Shinji I.', 'email' => 'shinji@nerv.org', 'date' => 'Oct 21, 2023', 'items' => 4, 'amount' => '₹45,999', 'status' => 'Delivered', 'status_class' => 'success'],
    ['id' => '#ORD-8936', 'customer' => 'Rei A.', 'email' => 'rei@nerv.org', 'date' => 'Oct 20, 2023', 'items' => 2, 'amount' => '₹19,998', 'status' => 'Delivered', 'status_class' => 'success'],
];
?>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h3 style="font-size: 1.25rem;">Order History</h3>
        <button class="btn btn-outline"><i class="ph ph-export"></i> Export CSV</button>    </div>
    
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mock_orders as $order): ?>
                <tr>
                    <td style="font-weight: 600;"><?= $order['id'] ?></td>
                    <td>
                        <div><?= $order['customer'] ?></div>
                        <div style="font-size: 0.75rem; color: var(--color-text-muted);"><?= $order['email'] ?></div>
                    </td>
                    <td><?= $order['date'] ?></td>
                    <td><?= $order['items'] ?> items</td>
                    <td style="font-weight: 600;"><?= $order['amount'] ?></td>
                    <td><span class="status-badge status-<?= $order['status_class'] ?>"><?= $order['status'] ?></span></td>
                    <td style="text-align: right;">
                        <button class="btn btn-outline" style="padding: 0.25rem 0.6rem; font-size: 0.8rem;">
                            <i class="ph ph-eye"></i> View
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
