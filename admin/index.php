<?php
// admin/index.php — Dashboard
include 'includes/header.php';
?>

<div class="page-header">
    <h1>Dashboard</h1>
    <p>Welcome back, Admin. Here's what's happening in your store.</p>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon cyan"><i class="ph-fill ph-package"></i></div>
        <div class="stat-info">
            <h3>48</h3>
            <p>Total Orders</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="ph-fill ph-currency-inr"></i></div>
        <div class="stat-info">
            <h3>₹1,24,892</h3>
            <p>Total Revenue</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon yellow"><i class="ph-fill ph-users"></i></div>
        <div class="stat-info">
            <h3>5</h3>
            <p>Registered Users</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="ph-fill ph-t-shirt"></i></div>
        <div class="stat-info">
            <h3>12</h3>
            <p>Products Listed</p>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem;">
        <h3 style="font-size:1.1rem; font-weight:700;">Recent Orders</h3>
        <a href="orders.php" class="btn btn-outline">View All</a>
    </div>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="font-weight:600; color:var(--color-primary);">#ORD-8942</td>
                    <td>Akira K.</td>
                    <td style="color:var(--color-text-muted);">Oct 24, 2023</td>
                    <td style="font-weight:600;">₹8,498</td>
                    <td><span class="status-badge status-success">Shipped</span></td>
                </tr>
                <tr>
                    <td style="font-weight:600; color:var(--color-primary);">#ORD-8941</td>
                    <td>Motoko K.</td>
                    <td style="color:var(--color-text-muted);">Oct 24, 2023</td>
                    <td style="font-weight:600;">₹14,999</td>
                    <td><span class="status-badge status-warning">Processing</span></td>
                </tr>
                <tr>
                    <td style="font-weight:600; color:var(--color-primary);">#ORD-8940</td>
                    <td>Spike S.</td>
                    <td style="color:var(--color-text-muted);">Oct 23, 2023</td>
                    <td style="font-weight:600;">₹4,999</td>
                    <td><span class="status-badge status-warning">Pending</span></td>
                </tr>
                <tr>
                    <td style="font-weight:600; color:var(--color-primary);">#ORD-8939</td>
                    <td>Faye V.</td>
                    <td style="color:var(--color-text-muted);">Oct 23, 2023</td>
                    <td style="font-weight:600;">₹22,999</td>
                    <td><span class="status-badge status-success">Delivered</span></td>
                </tr>
                <tr>
                    <td style="font-weight:600; color:var(--color-primary);">#ORD-8938</td>
                    <td>Jet B.</td>
                    <td style="color:var(--color-text-muted);">Oct 22, 2023</td>
                    <td style="font-weight:600;">₹3,499</td>
                    <td><span class="status-badge status-danger">Cancelled</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
