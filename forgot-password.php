<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/classes/User.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect(SITE_URL . '/index.php');
}

$pageTitle = 'Forgot Password - DigitalPro';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    
    if (empty($email)) {
        $error = 'Email address is required';
    } else {
        $user = new User();
        $result = $user->requestPasswordReset($email);
        
        if ($result['success']) {
            $success = $result['message'];
        } else {
            $error = $result['message'];
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<div class="container" style="max-width: 500px; margin: 3rem auto;">
    <div class="card">
        <div class="card-body" style="padding: 2rem;">
            <h2 class="text-center mb-4">
                <i class="fas fa-key"></i> Forgot Password
            </h2>
            
            <p class="text-center" style="color: var(--text-secondary); margin-bottom: 2rem;">
                Enter your email address and we'll send you a link to reset your password.
            </p>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="form-control" 
                        placeholder="your@email.com"
                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-block btn-lg">
                        <i class="fas fa-paper-plane"></i> Send Reset Link
                    </button>
                </div>
                
                <hr style="margin: 1.5rem 0;">
                
                <div class="text-center">
                    <p><a href="<?php echo SITE_URL; ?>/login.php"><i class="fas fa-arrow-left"></i> Back to Login</a></p>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

