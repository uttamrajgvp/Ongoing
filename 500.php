<?php
require_once __DIR__ . '/config/config.php';

$pageTitle = '500 - Server Error - ' . getSetting('site_name', 'DigitalPro');

// Log 500 error
error_log("500 Error - Requested URL: " . ($_SERVER['REQUEST_URI'] ?? 'Unknown') . " - Time: " . date('Y-m-d H:i:s'));

include __DIR__ . '/includes/header.php';
?>

<div class="container mt-4 mb-4">
    <div class="card" style="max-width: 800px; margin: 0 auto;">
        <div class="card-body text-center" style="padding: 4rem 2rem;">
            <!-- Error Icon -->
            <div style="margin-bottom: 2rem;">
                <i class="fas fa-server" style="font-size: 6rem; color: var(--danger-color); opacity: 0.8;"></i>
            </div>
            
            <!-- Error Code -->
            <h1 style="font-size: 4rem; font-weight: 800; color: var(--text-primary); margin-bottom: 1rem;">500</h1>
            
            <!-- Error Message -->
            <h2 style="font-size: 2rem; font-weight: 600; color: var(--text-primary); margin-bottom: 1rem;">
                Internal Server Error
            </h2>
            
            <p style="font-size: 1.125rem; color: var(--text-secondary); margin-bottom: 2rem; max-width: 600px; margin-left: auto; margin-right: auto;">
                Oops! Something went wrong on our end. We're working to fix the problem. 
                Please try again in a few moments.
            </p>
            
            <!-- Status Information -->
            <div style="background-color: var(--background-secondary); border-radius: 0.5rem; padding: 1.5rem; margin-bottom: 2rem; max-width: 600px; margin-left: auto; margin-right: auto;">
                <div style="display: flex; align-items: center; gap: 1rem; justify-content: center; margin-bottom: 1rem;">
                    <i class="fas fa-info-circle" style="color: var(--info-color); font-size: 1.5rem;"></i>
                    <h4 style="margin: 0; color: var(--text-primary);">What happened?</h4>
                </div>
                <p style="color: var(--text-secondary); margin: 0;">
                    Our server encountered an unexpected condition that prevented it from fulfilling your request. 
                    This issue has been automatically logged and our technical team will investigate it.
                </p>
            </div>
            
            <!-- Action Buttons -->
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-bottom: 3rem;">
                <button onclick="location.reload()" class="btn btn-primary btn-lg">
                    <i class="fas fa-sync-alt"></i> Try Again
                </button>
                <a href="<?php echo SITE_URL; ?>/index.php" class="btn btn-outline btn-lg">
                    <i class="fas fa-home"></i> Go to Homepage
                </a>
                <button onclick="window.history.back()" class="btn btn-outline btn-lg">
                    <i class="fas fa-arrow-left"></i> Go Back
                </button>
            </div>
            
            <!-- Helpful Actions -->
            <div style="border-top: 1px solid var(--border-color); padding-top: 2rem;">
                <h4 style="margin-bottom: 1.5rem; color: var(--text-primary);">What can you do?</h4>
                <div style="display: grid; gap: 1rem; text-align: left; max-width: 600px; margin: 0 auto;">
                    <div style="display: flex; gap: 1rem; align-items: start;">
                        <i class="fas fa-check-circle" style="color: var(--success-color); margin-top: 0.25rem;"></i>
                        <div>
                            <strong style="color: var(--text-primary);">Refresh the page</strong>
                            <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">
                                The issue might be temporary. Click the "Try Again" button above.
                            </p>
                        </div>
                    </div>
                    
                    <div style="display: flex; gap: 1rem; align-items: start;">
                        <i class="fas fa-check-circle" style="color: var(--success-color); margin-top: 0.25rem;"></i>
                        <div>
                            <strong style="color: var(--text-primary);">Wait a few minutes</strong>
                            <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">
                                We might be performing maintenance or experiencing high traffic.
                            </p>
                        </div>
                    </div>
                    
                    <div style="display: flex; gap: 1rem; align-items: start;">
                        <i class="fas fa-check-circle" style="color: var(--success-color); margin-top: 0.25rem;"></i>
                        <div>
                            <strong style="color: var(--text-primary);">Contact support</strong>
                            <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">
                                If the problem persists, let us know so we can help you.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Support Section -->
    <div class="grid grid-cols-3" style="margin-top: 3rem;">
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-headset" style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                <h4>Contact Support</h4>
                <p class="card-text" style="margin-bottom: 1rem;">Our team is ready to help resolve this issue</p>
                <a href="<?php echo SITE_URL; ?>/contact.php" class="btn btn-outline">Get Help</a>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-clock" style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                <h4>Check Status</h4>
                <p class="card-text" style="margin-bottom: 1rem;">See if we're experiencing any known issues</p>
                <a href="<?php echo SITE_URL; ?>/index.php" class="btn btn-outline">Visit Homepage</a>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-book" style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                <h4>Help Center</h4>
                <p class="card-text" style="margin-bottom: 1rem;">Browse our FAQ for common questions</p>
                <a href="<?php echo SITE_URL; ?>/faq.php" class="btn btn-outline">View FAQ</a>
            </div>
        </div>
    </div>
    
    <!-- Error Reference (for support) -->
    <div style="margin-top: 3rem; text-align: center;">
        <p style="color: var(--text-tertiary); font-size: 0.875rem;">
            <i class="fas fa-hashtag"></i> Error Reference: <?php echo date('YmdHis') . '-' . substr(md5($_SERVER['REQUEST_URI'] ?? ''), 0, 8); ?>
        </p>
        <p style="color: var(--text-tertiary); font-size: 0.75rem;">
            Please include this reference when contacting support
        </p>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

