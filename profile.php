<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/classes/User.php';

// Require login
if (!isLoggedIn()) {
    setFlash('warning', 'Please login to view your profile');
    redirect(SITE_URL . '/login.php');
}

$pageTitle = 'My Profile - ' . getSetting('site_name', 'DigitalPro');

$userClass = new User();
$userId = getCurrentUserId();
$user = $userClass->getUserById($userId);

$error = '';
$success = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'update_profile') {
        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        
        $result = $userClass->updateProfile($userId, $name, $email);
        
        if ($result['success']) {
            $success = $result['message'];
            $user = $userClass->getUserById($userId);
        } else {
            $error = $result['message'];
        }
        
    } elseif ($action === 'change_password') {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        if ($newPassword !== $confirmPassword) {
            $error = 'New passwords do not match';
        } else {
            $result = $userClass->changePassword($userId, $currentPassword, $newPassword);
            
            if ($result['success']) {
                $success = $result['message'];
            } else {
                $error = $result['message'];
            }
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<div class="container mt-4 mb-4">
    <h1 class="mb-4"><i class="fas fa-user"></i> My Profile</h1>
    
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    
    <div class="grid grid-cols-3" style="gap: 2rem;">
        <!-- Profile Information -->
        <div style="grid-column: span 2;">
            <div class="card mb-3">
                <div class="card-body">
                    <h3 class="mb-3"><i class="fas fa-user-edit"></i> Profile Information</h3>
                    
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="update_profile">
                        
                        <div class="form-group">
                            <label for="name" class="form-label">Full Name</label>
                            <input 
                                type="text" 
                                id="name" 
                                name="name" 
                                class="form-control" 
                                value="<?php echo htmlspecialchars($user['name']); ?>"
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
                                value="<?php echo htmlspecialchars($user['email']); ?>"
                                required
                            >
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Change Password -->
            <div class="card">
                <div class="card-body">
                    <h3 class="mb-3"><i class="fas fa-lock"></i> Change Password</h3>
                    
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="change_password">
                        
                        <div class="form-group">
                            <label for="current_password" class="form-label">Current Password</label>
                            <input 
                                type="password" 
                                id="current_password" 
                                name="current_password" 
                                class="form-control" 
                                required
                            >
                        </div>
                        
                        <div class="form-group">
                            <label for="new_password" class="form-label">New Password</label>
                            <input 
                                type="password" 
                                id="new_password" 
                                name="new_password" 
                                class="form-control" 
                                required
                            >
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm_password" class="form-label">Confirm New Password</label>
                            <input 
                                type="password" 
                                id="confirm_password" 
                                name="confirm_password" 
                                class="form-control" 
                                required
                            >
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-key"></i> Change Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Account Info Sidebar -->
        <div>
            <div class="card mb-3">
                <div class="card-body text-center">
                    <div style="width: 120px; height: 120px; border-radius: 50%; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 3rem; color: white; font-weight: 700;">
                        <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                    </div>
                    
                    <h3><?php echo htmlspecialchars($user['name']); ?></h3>
                    <p style="color: var(--text-secondary);"><?php echo htmlspecialchars($user['email']); ?></p>
                    
                    <div style="padding: 1rem; background-color: var(--bg-secondary); border-radius: 0.5rem; margin-top: 1rem;">
                        <div style="margin-bottom: 0.5rem;">
                            <strong>Role:</strong> 
                            <span style="text-transform: capitalize;"><?php echo htmlspecialchars($user['role']); ?></span>
                        </div>
                        <div>
                            <strong>Member since:</strong><br>
                            <?php echo date('F Y', strtotime($user['created_at'])); ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <h4 class="mb-3">Quick Links</h4>
                    <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                        <a href="<?php echo SITE_URL; ?>/orders.php" class="btn btn-outline btn-block">
                            <i class="fas fa-shopping-bag"></i> My Orders
                        </a>
                        <a href="<?php echo SITE_URL; ?>/cart.php" class="btn btn-outline btn-block">
                            <i class="fas fa-shopping-cart"></i> Shopping Cart
                        </a>
                        <a href="<?php echo SITE_URL; ?>/contact.php" class="btn btn-outline btn-block">
                            <i class="fas fa-envelope"></i> Contact Support
                        </a>
                        <?php if (isAdmin()): ?>
                        <a href="<?php echo SITE_URL; ?>/admin/dashboard.php" class="btn btn-primary btn-block">
                            <i class="fas fa-tachometer-alt"></i> Admin Dashboard
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

