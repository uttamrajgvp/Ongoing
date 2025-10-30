<?php
require_once __DIR__ . '/config/config.php';

$pageTitle = 'Terms of Service - ' . getSetting('site_name', 'DigitalPro');

include __DIR__ . '/includes/header.php';
?>

<div class="container mt-4 mb-4">
    <h1 class="text-center mb-4">Terms of Service</h1>
    
    <div class="card">
        <div class="card-body" style="padding: 2rem;">
            <h2>1. Introduction</h2>
            <p>Welcome to <?php echo getSetting('site_name', 'DigitalPro'); ?>. By accessing and using this website, you accept and agree to be bound by the terms and provision of this agreement.</p>
            
            <h2>2. Use of Service</h2>
            <p>Our digital marketplace provides a platform for purchasing and downloading digital products. You agree to use our service only for lawful purposes and in accordance with these Terms of Service.</p>
            
            <h2>3. Account Registration</h2>
            <p>To purchase products, you must create an account. You are responsible for:</p>
            <ul>
                <li>Maintaining the confidentiality of your account credentials</li>
                <li>All activities that occur under your account</li>
                <li>Providing accurate and complete information</li>
                <li>Notifying us immediately of any unauthorized use</li>
            </ul>
            
            <h2>4. Product Purchases</h2>
            <p>All sales are final unless otherwise specified. Digital products cannot be returned once downloaded. By purchasing, you agree to:</p>
            <ul>
                <li>Pay all applicable fees and taxes</li>
                <li>Use products in accordance with their licenses</li>
                <li>Not share or redistribute purchased products</li>
                <li>Not claim ownership of purchased digital products</li>
            </ul>
            
            <h2>5. Payment Terms</h2>
            <p>We accept payment through authorized payment gateways. By making a purchase, you agree that:</p>
            <ul>
                <li>All payments are processed securely</li>
                <li>Prices are subject to change without notice</li>
                <li>You authorize us to charge your payment method</li>
                <li>Refunds are subject to our refund policy</li>
            </ul>
            
            <h2>6. Intellectual Property</h2>
            <p>All content, trademarks, and intellectual property on this site are owned by us or our licensors. You may not:</p>
            <ul>
                <li>Copy, modify, or distribute our content</li>
                <li>Use our trademarks without permission</li>
                <li>Reverse engineer any aspect of the service</li>
                <li>Violate any applicable laws</li>
            </ul>
            
            <h2>7. User Conduct</h2>
            <p>You agree not to:</p>
            <ul>
                <li>Use the service for any illegal purpose</li>
                <li>Transmit viruses or malicious code</li>
                <li>Attempt to gain unauthorized access</li>
                <li>Interfere with the service or servers</li>
                <li>Impersonate others or provide false information</li>
            </ul>
            
            <h2>8. Disclaimer of Warranties</h2>
            <p>The service is provided "as is" without warranties of any kind. We do not guarantee that:</p>
            <ul>
                <li>The service will be uninterrupted or error-free</li>
                <li>Products will meet your specific requirements</li>
                <li>Errors will be corrected</li>
                <li>The service is free from harmful components</li>
            </ul>
            
            <h2>9. Limitation of Liability</h2>
            <p>We shall not be liable for any indirect, incidental, special, or consequential damages resulting from the use or inability to use our service.</p>
            
            <h2>10. Termination</h2>
            <p>We reserve the right to terminate or suspend your account at any time, without notice, for conduct that we believe violates these Terms or is harmful to other users, us, or third parties.</p>
            
            <h2>11. Changes to Terms</h2>
            <p>We reserve the right to modify these terms at any time. Changes will be effective immediately upon posting. Your continued use of the service constitutes acceptance of the modified terms.</p>
            
            <h2>12. Contact Information</h2>
            <p>If you have any questions about these Terms, please contact us at:</p>
            <p><strong>Email:</strong> <?php echo getSetting('site_email', 'support@digitalpro.com'); ?></p>
            
            <p style="margin-top: 2rem; color: var(--text-secondary);">
                <em>Last updated: <?php echo date('F d, Y'); ?></em>
            </p>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

