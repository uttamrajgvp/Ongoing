<?php
require_once __DIR__ . '/../config/config.php';

$pageTitle = 'Settings - Admin Panel';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        setFlash('danger', 'Invalid security token');
    } else {
        $settings = [
            'site_name' => sanitize($_POST['site_name'] ?? ''),
            'site_email' => sanitize($_POST['site_email'] ?? ''),
            'site_description' => sanitize($_POST['site_description'] ?? ''),
            'footer_text' => sanitize($_POST['footer_text'] ?? ''),
            'tax_percentage' => floatval($_POST['tax_percentage'] ?? 0),
            'currency_symbol' => sanitize($_POST['currency_symbol'] ?? '$'),
            'items_per_page' => intval($_POST['items_per_page'] ?? 12),
            'enable_registration' => isset($_POST['enable_registration']) ? '1' : '0',
            'enable_reviews' => isset($_POST['enable_reviews']) ? '1' : '0',
            'maintenance_mode' => isset($_POST['maintenance_mode']) ? '1' : '0'
        ];
        
        $success = true;
        foreach ($settings as $key => $value) {
            if (!updateSetting($key, $value)) {
                $success = false;
            }
        }
        
        if ($success) {
            setFlash('success', 'Settings updated successfully');
        } else {
            setFlash('warning', 'Some settings could not be updated');
        }
        
        redirect(SITE_URL . '/admin/settings.php');
    }
}

include __DIR__ . '/includes/admin_header.php';
?>

<h1><i class="fas fa-cog"></i> Settings</h1>

<div class="grid grid-cols-2" style="gap: 2rem; margin-top: 2rem;">
    <!-- General Settings -->
    <div>
        <div class="card mb-4">
            <div class="card-header">
                <h3 style="margin: 0;"><i class="fas fa-globe"></i> General Settings</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    
                    <div class="form-group">
                        <label for="site_name" class="form-label">Site Name</label>
                        <input 
                            type="text" 
                            id="site_name" 
                            name="site_name" 
                            class="form-control" 
                            value="<?php echo htmlspecialchars(getSetting('site_name', 'DigitalPro')); ?>"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="site_email" class="form-label">Site Email</label>
                        <input 
                            type="email" 
                            id="site_email" 
                            name="site_email" 
                            class="form-control" 
                            value="<?php echo htmlspecialchars(getSetting('site_email', 'admin@digitalpro.com')); ?>"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="site_description" class="form-label">Site Description</label>
                        <textarea 
                            id="site_description" 
                            name="site_description" 
                            class="form-control" 
                            rows="3"
                        ><?php echo htmlspecialchars(getSetting('site_description', '')); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="footer_text" class="form-label">Footer Text</label>
                        <input 
                            type="text" 
                            id="footer_text" 
                            name="footer_text" 
                            class="form-control" 
                            value="<?php echo htmlspecialchars(getSetting('footer_text', '© 2025 DigitalPro. All rights reserved.')); ?>"
                        >
                    </div>
                    
                    <div class="grid grid-cols-2" style="gap: 1rem;">
                        <div class="form-group">
                            <label for="currency_symbol" class="form-label">Currency Symbol</label>
                            <input 
                                type="text" 
                                id="currency_symbol" 
                                name="currency_symbol" 
                                class="form-control" 
                                value="<?php echo htmlspecialchars(getSetting('currency_symbol', '$')); ?>"
                            >
                        </div>
                        
                        <div class="form-group">
                            <label for="tax_percentage" class="form-label">Tax Percentage (%)</label>
                            <input 
                                type="number" 
                                id="tax_percentage" 
                                name="tax_percentage" 
                                class="form-control" 
                                step="0.01"
                                value="<?php echo getSetting('tax_percentage', 0); ?>"
                            >
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="items_per_page" class="form-label">Items Per Page</label>
                        <input 
                            type="number" 
                            id="items_per_page" 
                            name="items_per_page" 
                            class="form-control" 
                            value="<?php echo getSetting('items_per_page', 12); ?>"
                        >
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save General Settings
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Feature Settings -->
    <div>
        <div class="card mb-4">
            <div class="card-header">
                <h3 style="margin: 0;"><i class="fas fa-toggle-on"></i> Feature Settings</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    
                    <div class="form-group">
                        <div class="form-check">
                            <input 
                                type="checkbox" 
                                id="enable_registration" 
                                name="enable_registration" 
                                class="form-check-input"
                                <?php echo getSetting('enable_registration', '1') ? 'checked' : ''; ?>
                            >
                            <label for="enable_registration" class="form-check-label">
                                <strong>Enable User Registration</strong>
                                <br>
                                <small style="color: var(--text-secondary);">Allow new users to register</small>
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="form-check">
                            <input 
                                type="checkbox" 
                                id="enable_reviews" 
                                name="enable_reviews" 
                                class="form-check-input"
                                <?php echo getSetting('enable_reviews', '1') ? 'checked' : ''; ?>
                            >
                            <label for="enable_reviews" class="form-check-label">
                                <strong>Enable Product Reviews</strong>
                                <br>
                                <small style="color: var(--text-secondary);">Allow customers to review products</small>
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="form-check">
                            <input 
                                type="checkbox" 
                                id="maintenance_mode" 
                                name="maintenance_mode" 
                                class="form-check-input"
                                <?php echo getSetting('maintenance_mode', '0') ? 'checked' : ''; ?>
                            >
                            <label for="maintenance_mode" class="form-check-label">
                                <strong>Maintenance Mode</strong>
                                <br>
                                <small style="color: var(--text-secondary);">Put site in maintenance mode (admin can still access)</small>
                            </label>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Feature Settings
                    </button>
                </form>
            </div>
        </div>
        
        <!-- System Info -->
        <div class="card">
            <div class="card-header">
                <h3 style="margin: 0;"><i class="fas fa-info-circle"></i> System Information</h3>
            </div>
            <div class="card-body">
                <table style="width: 100%;">
                    <tr>
                        <td style="padding: 0.5rem 0;"><strong>PHP Version:</strong></td>
                        <td style="text-align: right;"><?php echo phpversion(); ?></td>
                    </tr>
                    <tr>
                        <td style="padding: 0.5rem 0;"><strong>Server Software:</strong></td>
                        <td style="text-align: right;"><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></td>
                    </tr>
                    <tr>
                        <td style="padding: 0.5rem 0;"><strong>Database:</strong></td>
                        <td style="text-align: right;">
                            <?php
                            try {
                                $db = Database::getInstance()->getConnection();
                                echo 'MySQL ' . $db->getAttribute(PDO::ATTR_SERVER_VERSION);
                            } catch (Exception $e) {
                                echo 'Error';
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 0.5rem 0;"><strong>Max Upload Size:</strong></td>
                        <td style="text-align: right;"><?php echo ini_get('upload_max_filesize'); ?></td>
                    </tr>
                    <tr>
                        <td style="padding: 0.5rem 0;"><strong>Memory Limit:</strong></td>
                        <td style="text-align: right;"><?php echo ini_get('memory_limit'); ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>

