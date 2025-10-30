<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/classes/User.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect(SITE_URL . '/index.php');
}

$pageTitle = 'Login - DigitalPro';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (!empty($email) && !empty($password)) {
        $user = new User();
        $result = $user->login($email, $password);
        
        if ($result['success']) {
            // Redirect based on role
            if (isAdmin()) {
                redirect(SITE_URL . '/admin/dashboard.php');
            } else {
                redirect(SITE_URL . '/index.php');
            }
        } else {
            $error = $result['message'];
        }
    } else {
        $error = 'All fields are required';
    }
}

include __DIR__ . '/includes/header.php';
?>

<div class="container" style="max-width: 500px; margin: 3rem auto;">
    <div class="card">
        <div class="card-body" style="padding: 2rem;">
            <h2 class="text-center mb-4">
                <i class="fas fa-sign-in-alt"></i> Login
            </h2>
            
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
                    <label for="password" class="form-label">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-control" 
                        placeholder="Enter your password"
                        required
                    >
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-block btn-lg">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </button>
                </div>
                
                <div class="text-center mt-3">
                    <a href="<?php echo SITE_URL; ?>/forgot-password.php">Forgot Password?</a>
                </div>
                
                <hr style="margin: 1.5rem 0;">
                
                <div class="text-center">
                    <p>Don't have an account? <a href="<?php echo SITE_URL; ?>/signup.php"><strong>Sign Up</strong></a></p>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

