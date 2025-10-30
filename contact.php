<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/classes/Support.php';

$pageTitle = 'Contact Us - ' . getSetting('site_name', 'DigitalPro');

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = 'All fields are required';
    } elseif (!isValidEmail($email)) {
        $error = 'Invalid email address';
    } else {
        $supportClass = new Support();
        
        $data = [
            'user_id' => getCurrentUserId(),
            'name' => $name,
            'email' => $email,
            'subject' => $subject,
            'message' => $message,
            'priority' => 'medium'
        ];
        
        $result = $supportClass->createTicket($data);
        
        if ($result['success']) {
            $success = 'Your message has been sent successfully! We will get back to you soon.';
            $_POST = []; // Clear form
        } else {
            $error = $result['message'];
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<div class="container mt-4 mb-4">
    <div class="text-center mb-4">
        <h1><i class="fas fa-envelope"></i> Contact Us</h1>
        <p style="color: var(--text-secondary); font-size: 1.125rem;">We're here to help! Send us a message.</p>
    </div>
    
    <div class="grid grid-cols-3" style="gap: 2rem;">
        <!-- Contact Form -->
        <div style="grid-column: span 2;">
            <div class="card">
                <div class="card-body" style="padding: 2rem;">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="name" class="form-label">Your Name</label>
                            <input 
                                type="text" 
                                id="name" 
                                name="name" 
                                class="form-control" 
                                placeholder="John Doe"
                                value="<?php echo htmlspecialchars($_POST['name'] ?? ($_SESSION['user_name'] ?? '')); ?>"
                                required
                            >
                        </div>
                        
                        <div class="form-group">
                            <label for="email" class="form-label">Email Address</label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                class="form-control" 
                                placeholder="your@email.com"
                                value="<?php echo htmlspecialchars($_POST['email'] ?? ($_SESSION['user_email'] ?? '')); ?>"
                                required
                            >
                        </div>
                        
                        <div class="form-group">
                            <label for="subject" class="form-label">Subject</label>
                            <input 
                                type="text" 
                                id="subject" 
                                name="subject" 
                                class="form-control" 
                                placeholder="How can we help?"
                                value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>"
                                required
                            >
                        </div>
                        
                        <div class="form-group">
                            <label for="message" class="form-label">Message</label>
                            <textarea 
                                id="message" 
                                name="message" 
                                class="form-control" 
                                rows="6"
                                placeholder="Tell us more about your inquiry..."
                                required
                            ><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-lg btn-block">
                                <i class="fas fa-paper-plane"></i> Send Message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Contact Information -->
        <div>
            <div class="card mb-3">
                <div class="card-body">
                    <h3 class="mb-3"><i class="fas fa-info-circle"></i> Get in Touch</h3>
                    
                    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                        <div>
                            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
                                <i class="fas fa-envelope" style="font-size: 1.5rem; color: var(--primary-color);"></i>
                                <strong>Email</strong>
                            </div>
                            <p style="color: var(--text-secondary); margin-left: 2.5rem;">
                                <?php echo htmlspecialchars(getSetting('site_email', 'support@digitalpro.com')); ?>
                            </p>
                        </div>
                        
                        <div>
                            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
                                <i class="fas fa-clock" style="font-size: 1.5rem; color: var(--primary-color);"></i>
                                <strong>Business Hours</strong>
                            </div>
                            <p style="color: var(--text-secondary); margin-left: 2.5rem;">
                                Monday - Friday<br>
                                9:00 AM - 6:00 PM (UTC)
                            </p>
                        </div>
                        
                        <div>
                            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
                                <i class="fas fa-headset" style="font-size: 1.5rem; color: var(--primary-color);"></i>
                                <strong>Support</strong>
                            </div>
                            <p style="color: var(--text-secondary); margin-left: 2.5rem;">
                                24/7 Email Support<br>
                                Response within 24 hours
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <h4 class="mb-3">Quick Links</h4>
                    <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                        <a href="<?php echo SITE_URL; ?>/faq.php" class="btn btn-outline btn-block">
                            <i class="fas fa-question-circle"></i> FAQ
                        </a>
                        <?php if (isLoggedIn()): ?>
                        <a href="<?php echo SITE_URL; ?>/orders.php" class="btn btn-outline btn-block">
                            <i class="fas fa-shopping-bag"></i> My Orders
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

