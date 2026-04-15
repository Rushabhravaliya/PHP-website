<?php
// admin/users.php
include 'includes/header.php';
?>

<div class="page-header">
    <h1>Customers</h1>
    <p>View and manage registered customer accounts.</p>
</div>

<?php
$mock_users = [
    ['id' => 'USR-001', 'name' => 'Akira K.', 'email' => 'akira@neo-tokyo.jp', 'joined' => 'Oct 24, 2023', 'orders' => 5],
    ['id' => 'USR-002', 'name' => 'Motoko K.', 'email' => 'major@section9.jp', 'joined' => 'Oct 20, 2023', 'orders' => 12],
    ['id' => 'USR-003', 'name' => 'Spike S.', 'email' => 'spike@bebop.com', 'joined' => 'Sep 15, 2023', 'orders' => 2],
    ['id' => 'USR-004', 'name' => 'Shinji I.', 'email' => 'shinji@nerv.org', 'joined' => 'Aug 05, 2023', 'orders' => 8],
    ['id' => 'USR-005', 'name' => 'Rei A.', 'email' => 'rei@nerv.org', 'joined' => 'Aug 05, 2023', 'orders' => 4],
];
?>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h3 style="font-size: 1.25rem;">Customer Management</h3>
        <button class="btn btn-primary"><i class="ph ph-plus"></i> Add User</button>
    </div>
    
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Joined</th>
                    <th>Total Orders</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mock_users as $user): ?>
                <tr>
                    <td style="color: var(--color-text-muted); font-family: monospace;"><?= $user['id'] ?></td>
                    <td style="font-weight: 600;"><?= $user['name'] ?></td>
                    <td><?= $user['email'] ?></td>
                    <td><?= $user['joined'] ?></td>
                    <td><?= $user['orders'] ?></td>
                    <td style="text-align: right;">
                        <button class="btn btn-outline" style="padding: 0.25rem 0.6rem; border: none; color: var(--color-primary);">
                            <i class="ph-fill ph-eye"></i> View
                        </button>
                        <button class="btn btn-outline" style="padding: 0.25rem 0.6rem; border: none; color: var(--color-danger);">
                            <i class="ph-fill ph-prohibit"></i> Ban
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
