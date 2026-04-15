<?php
// admin/settings.php
include 'includes/header.php';
?>

<div class="page-header">
    <h1>Settings</h1>
    <p>Manage your store configuration and preferences.</p>
</div>

<div class="card">
    <div style="margin-bottom: 1.5rem;">
        <h3 style="font-size: 1.25rem;">Store Settings</h3>
        <p style="color: var(--color-text-muted); font-size: 0.9rem;">Manage your store configuration.</p>
    </div>
    
    <form>
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-size: 0.85rem; color: var(--color-text-muted);">Store Name</label>
            <input type="text" value="Otaku Nation" style="width: 100%; max-width: 400px; padding: 0.75rem 1rem; border-radius: var(--radius-md); border: 1px solid var(--glass-border); background: rgba(0,0,0,0.2); color: #fff;">
        </div>
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-size: 0.85rem; color: var(--color-text-muted);">Contact Email</label>
            <input type="email" value="support@otakunation.com" style="width: 100%; max-width: 400px; padding: 0.75rem 1rem; border-radius: var(--radius-md); border: 1px solid var(--glass-border); background: rgba(0,0,0,0.2); color: #fff;">
        </div>
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-size: 0.85rem; color: var(--color-text-muted);">Currency</label>
            <select style="width: 100%; max-width: 400px; padding: 0.75rem 1rem; border-radius: var(--radius-md); border: 1px solid var(--glass-border); background: rgba(0,0,0,0.2); color: #fff;">
                <option value="INR" selected>INR (₹)</option>
                <option value="USD">USD ($)</option>
                <option value="EUR">EUR (€)</option>
            </select>
        </div>
        
        <button type="button" class="btn btn-primary">
            <i class="ph-fill ph-floppy-disk"></i> Save Changes
        </button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
