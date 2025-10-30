<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/classes/User.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect(SITE_URL . '/index.php');
}

$pageTitle = 'Reset Password - DigitalPro';
$error = '';
$success = '';
$token = sanitize($_GET['token'] ?? '');

if (empty($token)) {
    redirect(SITE_URL . '/forgot-password.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    if (empty($password) || empty($confirmPassword)) {
        $error = 'All fields are required';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match';
    } else {
        $user = new User();
        $result = $user->resetPassword($token, $password);
        
        if ($result['success']) {
            setFlash('success', 'Password reset successfully! You can now login.');
            redirect(SITE_URL . '/login.php');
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
                <i class="fas fa-lock"></i> Reset Password
            </h2>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="password" class="form-label">New Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-control" 
                        placeholder="Minimum 6 characters"
                        required
                    >
                    <small id="password-strength" style="display: block; margin-top: 0.5rem;"></small>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password" class="form-label">Confirm New Password</label>
                    <input 
                        type="password" 
                        id="confirm_password" 
                        name="confirm_password" 
                        class="form-control" 
                        placeholder="Re-enter your password"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-block btn-lg">
                        <i class="fas fa-check"></i> Reset Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

