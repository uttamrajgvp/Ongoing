<?php
require_once __DIR__ . '/config/config.php';

// Page title
$pageTitle = 'Demo - ' . getSetting('site_name', 'DigitalPro');

include __DIR__ . '/includes/header.php';
?>

<div class="container mt-4 mb-4">
    <div class="text-center mb-4">
        <h1><i class="fas fa-laptop-code"></i> Demo Page</h1>
        <p style="color: var(--text-secondary); font-size: 1.125rem;">Quick overview of server and app info</p>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <h3 class="mb-3" style="color: var(--primary-color);">
                <i class="fas fa-info-circle"></i> Environment Details
            </h3>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <?php foreach ($demoData as $label => $value): ?>
                    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem;">
                        <strong><?php echo htmlspecialchars($label); ?></strong>
                        <span style="color: var(--text-secondary);"><?php echo htmlspecialchars($value); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Optional: phpinfo toggle -->
    <div class="text-center mb-4">
        <a href="?info=1" class="btn btn-lg" style="background-color: var(--primary-color); color: white;">
            <i class="fas fa-cogs"></i> View PHP Configuration
        </a>
    </div>

    <?php
    // Show phpinfo() if requested
    if (isset($_GET['info']) && $_GET['info'] == 1) {
        echo '<div class="card"><div class="card-body">';
        phpinfo();
        echo '</div></div>';
    }
    ?>

    <!-- Example interactive section -->
    <div class="card mt-4" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));">
        <div class="card-body text-center" style="padding: 2rem; color: white;">
            <h3 style="margin-bottom: 1rem;">Want to Test More?</h3>
            <p style="opacity: 0.9; margin-bottom: 1.5rem;">Try interacting with this demo to explore PHP capabilities.</p>
            <a href="<?php echo SITE_URL; ?>/contact.php" class="btn btn-lg" style="background-color: white; color: var(--primary-color);">
                <i class="fas fa-envelope"></i> Contact Support
            </a>
        </div>
    </div>
</div>

<style>
.card-body strong {
    color: var(--text-primary);
}
</style>

<?php include __DIR__ . '/includes/footer.php'; ?>
