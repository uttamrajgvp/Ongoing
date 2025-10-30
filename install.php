<?php
/**
 * DigitalPro Installation Script
 * This file helps you set up the database and initial configuration
 */

// Check if already installed
if (file_exists(__DIR__ . '/config/installed.lock')) {
    die('DigitalPro is already installed. Delete config/installed.lock to reinstall.');
}

$step = isset($_GET['step']) ? intval($_GET['step']) : 1;
$error = '';
$success = '';

// Step 1: Check Requirements
if ($step == 1) {
    $requirements = [
        'PHP Version >= 7.4' => version_compare(PHP_VERSION, '7.4.0', '>='),
        'MySQL Extension' => extension_loaded('pdo_mysql'),
        'GD Library' => extension_loaded('gd'),
        'mbstring Extension' => extension_loaded('mbstring'),
        'fileinfo Extension' => extension_loaded('fileinfo'),
    ];
    
    $allMet = !in_array(false, $requirements);
}

// Step 2: Database Configuration
if ($step == 2 && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $dbHost = $_POST['db_host'] ?? 'localhost';
    $dbUser = $_POST['db_user'] ?? '';
    $dbPass = $_POST['db_pass'] ?? '';
    $dbName = $_POST['db_name'] ?? '';
    
    try {
        $conn = new PDO("mysql:host=$dbHost", $dbUser, $dbPass);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Create database
        $conn->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $conn->exec("USE `$dbName`");
        
        // Read and execute schema
        $schema = file_get_contents(__DIR__ . '/database/schema.sql');
        $conn->exec($schema);
        
        // Update config file
        $configFile = __DIR__ . '/config/database.php';
        $configContent = file_get_contents($configFile);
        $configContent = str_replace("define('DB_HOST', 'localhost');", "define('DB_HOST', '$dbHost');", $configContent);
        $configContent = str_replace("define('DB_USER', 'root');", "define('DB_USER', '$dbUser');", $configContent);
        $configContent = str_replace("define('DB_PASS', '');", "define('DB_PASS', '$dbPass');", $configContent);
        $configContent = str_replace("define('DB_NAME', 'digitalpro');", "define('DB_NAME', '$dbName');", $configContent);
        file_put_contents($configFile, $configContent);
        
        $step = 3;
        $success = 'Database created and configured successfully!';
        
    } catch (PDOException $e) {
        $error = 'Database error: ' . $e->getMessage();
        $step = 2;
    }
}

// Step 3: Site Configuration
if ($step == 3 && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['site_url'])) {
    $siteUrl = rtrim($_POST['site_url'], '/');
    $siteName = $_POST['site_name'] ?? 'DigitalPro';
    
    // Update config file
    $configFile = __DIR__ . '/config/config.php';
    $configContent = file_get_contents($configFile);
    $configContent = str_replace("define('SITE_URL', 'http://localhost/digital-pro');", "define('SITE_URL', '$siteUrl');", $configContent);
    file_put_contents($configFile, $configContent);
    
    // Create lock file
    file_put_contents(__DIR__ . '/config/installed.lock', date('Y-m-d H:i:s'));
    
    $step = 4;
    $success = 'Installation completed successfully!';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Install DigitalPro</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #6366f1, #ec4899);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        
        .installer {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 600px;
            width: 100%;
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #6366f1, #ec4899);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        
        .header h1 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
        
        .content {
            padding: 2rem;
        }
        
        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
        }
        
        .step {
            flex: 1;
            text-align: center;
            padding: 0.5rem;
            position: relative;
        }
        
        .step::after {
            content: '';
            position: absolute;
            top: 1.5rem;
            left: 50%;
            width: 100%;
            height: 2px;
            background: #e5e7eb;
            z-index: -1;
        }
        
        .step:last-child::after {
            display: none;
        }
        
        .step-number {
            width: 3rem;
            height: 3rem;
            border-radius: 50%;
            background: #e5e7eb;
            color: #6b7280;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .step.active .step-number {
            background: #6366f1;
            color: white;
        }
        
        .step.completed .step-number {
            background: #10b981;
            color: white;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #374151;
        }
        
        input, select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            font-size: 1rem;
        }
        
        input:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }
        
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background: #6366f1;
            color: white;
            border: none;
            border-radius: 0.5rem;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .btn:hover {
            background: #4f46e5;
            transform: translateY(-2px);
        }
        
        .btn-block {
            width: 100%;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
        }
        
        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        
        .requirement {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .requirement:last-child {
            border-bottom: none;
        }
        
        .badge {
            padding: 0.25rem 0.75rem;
            border-radius: 0.25rem;
            font-size: 0.875rem;
            font-weight: 600;
        }
        
        .badge-success {
            background: #d1fae5;
            color: #065f46;
        }
        
        .badge-danger {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .success-icon {
            font-size: 4rem;
            color: #10b981;
            text-align: center;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="installer">
        <div class="header">
            <h1><i class="fas fa-shopping-bag"></i> DigitalPro</h1>
            <p>Installation Wizard</p>
        </div>
        
        <div class="content">
            <!-- Step Indicator -->
            <div class="step-indicator">
                <div class="step <?php echo $step >= 1 ? ($step > 1 ? 'completed' : 'active') : ''; ?>">
                    <div class="step-number">1</div>
                    <div>Requirements</div>
                </div>
                <div class="step <?php echo $step >= 2 ? ($step > 2 ? 'completed' : 'active') : ''; ?>">
                    <div class="step-number">2</div>
                    <div>Database</div>
                </div>
                <div class="step <?php echo $step >= 3 ? ($step > 3 ? 'completed' : 'active') : ''; ?>">
                    <div class="step-number">3</div>
                    <div>Configuration</div>
                </div>
                <div class="step <?php echo $step >= 4 ? 'active' : ''; ?>">
                    <div class="step-number">4</div>
                    <div>Complete</div>
                </div>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <!-- Step 1: Requirements -->
            <?php if ($step == 1): ?>
                <h2>System Requirements</h2>
                <p style="color: #6b7280; margin-bottom: 2rem;">Please ensure your server meets the following requirements:</p>
                
                <div style="border: 1px solid #e5e7eb; border-radius: 0.5rem; margin-bottom: 2rem;">
                    <?php foreach ($requirements as $name => $met): ?>
                        <div class="requirement">
                            <span><?php echo $name; ?></span>
                            <span class="badge <?php echo $met ? 'badge-success' : 'badge-danger'; ?>">
                                <?php echo $met ? '<i class="fas fa-check"></i> OK' : '<i class="fas fa-times"></i> Failed'; ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if ($allMet): ?>
                    <a href="?step=2" class="btn btn-block">Continue <i class="fas fa-arrow-right"></i></a>
                <?php else: ?>
                    <div class="alert alert-danger">
                        Please fix the requirements above before continuing.
                    </div>
                <?php endif; ?>
            <?php endif; ?>
            
            <!-- Step 2: Database Configuration -->
            <?php if ($step == 2): ?>
                <h2>Database Configuration</h2>
                <p style="color: #6b7280; margin-bottom: 2rem;">Enter your database credentials:</p>
                
                <form method="POST" action="?step=2">
                    <div class="form-group">
                        <label>Database Host</label>
                        <input type="text" name="db_host" value="localhost" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Database Name</label>
                        <input type="text" name="db_name" value="digitalpro" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Database Username</label>
                        <input type="text" name="db_user" value="root" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Database Password</label>
                        <input type="password" name="db_pass">
                    </div>
                    
                    <button type="submit" class="btn btn-block">
                        Continue <i class="fas fa-arrow-right"></i>
                    </button>
                </form>
            <?php endif; ?>
            
            <!-- Step 3: Site Configuration -->
            <?php if ($step == 3): ?>
                <h2>Site Configuration</h2>
                <p style="color: #6b7280; margin-bottom: 2rem;">Configure your site settings:</p>
                
                <form method="POST" action="?step=3">
                    <div class="form-group">
                        <label>Site URL</label>
                        <input 
                            type="url" 
                            name="site_url" 
                            value="<?php echo (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']); ?>" 
                            required
                        >
                        <small style="color: #6b7280;">The full URL to your site (without trailing slash)</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Site Name</label>
                        <input type="text" name="site_name" value="DigitalPro" required>
                    </div>
                    
                    <button type="submit" class="btn btn-block">
                        Complete Installation <i class="fas fa-check"></i>
                    </button>
                </form>
            <?php endif; ?>
            
            <!-- Step 4: Complete -->
            <?php if ($step == 4): ?>
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                
                <h2 style="text-align: center; margin-bottom: 1rem;">Installation Complete!</h2>
                <p style="text-align: center; color: #6b7280; margin-bottom: 2rem;">
                    DigitalPro has been successfully installed.
                </p>
                
                <div style="background: #f3f4f6; padding: 1.5rem; border-radius: 0.5rem; margin-bottom: 2rem;">
                    <h3 style="margin-bottom: 1rem;">Default Admin Credentials:</h3>
                    <p><strong>Email:</strong> admin@digitalpro.com</p>
                    <p><strong>Password:</strong> admin123</p>
                    <p style="color: #ef4444; margin-top: 1rem;">
                        <i class="fas fa-exclamation-triangle"></i> 
                        <strong>Important:</strong> Please change these credentials after your first login!
                    </p>
                </div>
                
                <div style="display: flex; gap: 1rem;">
                    <a href="index.php" class="btn" style="flex: 1; text-align: center;">
                        <i class="fas fa-home"></i> Visit Site
                    </a>
                    <a href="admin/dashboard.php" class="btn" style="flex: 1; text-align: center; background: #10b981;">
                        <i class="fas fa-tachometer-alt"></i> Admin Panel
                    </a>
                </div>
                
                <p style="text-align: center; margin-top: 2rem; color: #6b7280; font-size: 0.875rem;">
                    For security, please delete the install.php file.
                </p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

