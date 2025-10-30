<?php
require_once __DIR__ . '/config/config.php';

$pageTitle = 'Privacy Policy - ' . getSetting('site_name', 'DigitalPro');

include __DIR__ . '/includes/header.php';
?>

<div class="container mt-4 mb-4">
    <h1 class="text-center mb-4">Privacy Policy</h1>
    
    <div class="card">
        <div class="card-body" style="padding: 2rem;">
            <h2>1. Introduction</h2>
            <p>At <?php echo getSetting('site_name', 'DigitalPro'); ?>, we respect your privacy and are committed to protecting your personal data. This privacy policy explains how we collect, use, and safeguard your information.</p>
            
            <h2>2. Information We Collect</h2>
            <p>We collect the following types of information:</p>
            
            <h3>Personal Information</h3>
            <ul>
                <li>Name and email address</li>
                <li>Payment information (processed securely)</li>
                <li>Account credentials</li>
                <li>Purchase history</li>
            </ul>
            
            <h3>Technical Information</h3>
            <ul>
                <li>IP address</li>
                <li>Browser type and version</li>
                <li>Device information</li>
                <li>Usage data and analytics</li>
            </ul>
            
            <h2>3. How We Use Your Information</h2>
            <p>We use your information to:</p>
            <ul>
                <li>Process your orders and payments</li>
                <li>Provide customer support</li>
                <li>Send order confirmations and updates</li>
                <li>Improve our services</li>
                <li>Prevent fraud and enhance security</li>
                <li>Comply with legal obligations</li>
            </ul>
            
            <h2>4. Information Sharing</h2>
            <p>We do not sell or rent your personal information. We may share your data with:</p>
            <ul>
                <li>Payment processors (for transaction processing)</li>
                <li>Service providers (for hosting and support)</li>
                <li>Legal authorities (when required by law)</li>
            </ul>
            
            <h2>5. Data Security</h2>
            <p>We implement appropriate security measures to protect your data, including:</p>
            <ul>
                <li>Encryption of sensitive data</li>
                <li>Secure payment processing</li>
                <li>Regular security audits</li>
                <li>Access controls and authentication</li>
            </ul>
            
            <h2>6. Cookies</h2>
            <p>We use cookies to:</p>
            <ul>
                <li>Maintain your session</li>
                <li>Remember your preferences</li>
                <li>Analyze website usage</li>
                <li>Improve user experience</li>
            </ul>
            <p>You can disable cookies in your browser settings, but this may affect functionality.</p>
            
            <h2>7. Your Rights</h2>
            <p>You have the right to:</p>
            <ul>
                <li>Access your personal data</li>
                <li>Correct inaccurate information</li>
                <li>Request deletion of your data</li>
                <li>Object to data processing</li>
                <li>Export your data</li>
                <li>Withdraw consent</li>
            </ul>
            
            <h2>8. Data Retention</h2>
            <p>We retain your information for as long as necessary to:</p>
            <ul>
                <li>Provide our services</li>
                <li>Comply with legal obligations</li>
                <li>Resolve disputes</li>
                <li>Enforce our agreements</li>
            </ul>
            
            <h2>9. Third-Party Links</h2>
            <p>Our website may contain links to third-party websites. We are not responsible for the privacy practices of these sites and encourage you to read their privacy policies.</p>
            
            <h2>10. Children's Privacy</h2>
            <p>Our service is not directed to children under 13. We do not knowingly collect information from children. If you believe we have collected such information, please contact us.</p>
            
            <h2>11. International Data Transfers</h2>
            <p>Your information may be transferred to and processed in countries other than your own. We ensure appropriate safeguards are in place for such transfers.</p>
            
            <h2>12. Changes to This Policy</h2>
            <p>We may update this privacy policy from time to time. Changes will be posted on this page with an updated revision date.</p>
            
            <h2>13. Contact Us</h2>
            <p>If you have any questions about this Privacy Policy or wish to exercise your rights, please contact us at:</p>
            <p><strong>Email:</strong> <?php echo getSetting('site_email', 'privacy@digitalpro.com'); ?></p>
            
            <p style="margin-top: 2rem; color: var(--text-secondary);">
                <em>Last updated: <?php echo date('F d, Y'); ?></em>
            </p>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

