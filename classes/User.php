<?php
/**
 * User Class
 */

class User {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Register new user
     */
    public function register($name, $email, $password) {
        // Validate input
        if (empty($name) || empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'All fields are required'];
        }
        
        if (!isValidEmail($email)) {
            return ['success' => false, 'message' => 'Invalid email address'];
        }
        
        if (strlen($password) < 6) {
            return ['success' => false, 'message' => 'Password must be at least 6 characters'];
        }
        
        // Check if email already exists
        if ($this->emailExists($email)) {
            return ['success' => false, 'message' => 'Email already registered'];
        }
        
        // Hash password
        $hashedPassword = hashPassword($password);
        
        // Insert user
        try {
            $stmt = $this->db->prepare("
                INSERT INTO users (name, email, password, role)
                VALUES (?, ?, ?, 'user')
            ");
            $stmt->execute([$name, $email, $hashedPassword]);
            
            logActivity('user_registered', 'user', $this->db->lastInsertId());
            
            return ['success' => true, 'message' => 'Registration successful'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Registration failed'];
        }
    }
    
    /**
     * Login user
     */
    public function login($email, $password) {
        if (empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'All fields are required'];
        }
        
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if (!$user) {
            return ['success' => false, 'message' => 'Invalid credentials'];
        }
        
        if ($user['status'] === 'blocked') {
            return ['success' => false, 'message' => 'Your account has been blocked'];
        }
        
        if (!verifyPassword($password, $user['password'])) {
            return ['success' => false, 'message' => 'Invalid credentials'];
        }
        
        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        
        logActivity('user_login', 'user', $user['id']);
        
        return ['success' => true, 'message' => 'Login successful', 'user' => $user];
    }
    
    /**
     * Logout user
     */
    public function logout() {
        session_destroy();
        return ['success' => true, 'message' => 'Logged out successfully'];
    }
    
    /**
     * Check if email exists
     */
    public function emailExists($email) {
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch() !== false;
    }
    
    /**
     * Get user by ID
     */
    public function getUserById($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Update user profile
     */
    public function updateProfile($userId, $name, $email) {
        if (empty($name) || empty($email)) {
            return ['success' => false, 'message' => 'All fields are required'];
        }
        
        if (!isValidEmail($email)) {
            return ['success' => false, 'message' => 'Invalid email address'];
        }
        
        // Check if email exists for other users
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $userId]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Email already in use'];
        }
        
        try {
            $stmt = $this->db->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
            $stmt->execute([$name, $email, $userId]);
            
            // Update session
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;
            
            logActivity('profile_updated', 'user', $userId);
            
            return ['success' => true, 'message' => 'Profile updated successfully'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Update failed'];
        }
    }
    
    /**
     * Change password
     */
    public function changePassword($userId, $currentPassword, $newPassword) {
        if (empty($currentPassword) || empty($newPassword)) {
            return ['success' => false, 'message' => 'All fields are required'];
        }
        
        if (strlen($newPassword) < 6) {
            return ['success' => false, 'message' => 'New password must be at least 6 characters'];
        }
        
        $user = $this->getUserById($userId);
        
        if (!verifyPassword($currentPassword, $user['password'])) {
            return ['success' => false, 'message' => 'Current password is incorrect'];
        }
        
        $hashedPassword = hashPassword($newPassword);
        
        try {
            $stmt = $this->db->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hashedPassword, $userId]);
            
            logActivity('password_changed', 'user', $userId);
            
            return ['success' => true, 'message' => 'Password changed successfully'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Password change failed'];
        }
    }
    
    /**
     * Request password reset
     */
    public function requestPasswordReset($email) {
        if (!isValidEmail($email)) {
            return ['success' => false, 'message' => 'Invalid email address'];
        }
        
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if (!$user) {
            // Don't reveal if email exists
            return ['success' => true, 'message' => 'If the email exists, a reset link has been sent'];
        }
        
        // Generate reset token
        $token = generateToken();
        $expiresAt = date('Y-m-d H:i:s', time() + TOKEN_EXPIRY);
        
        // Delete old tokens
        $stmt = $this->db->prepare("DELETE FROM password_resets WHERE user_id = ?");
        $stmt->execute([$user['id']]);
        
        // Insert new token
        $stmt = $this->db->prepare("
            INSERT INTO password_resets (user_id, token, expires_at)
            VALUES (?, ?, ?)
        ");
        $stmt->execute([$user['id'], $token, $expiresAt]);
        
        // Send email
        $resetLink = SITE_URL . "/reset-password.php?token=$token";
        $subject = "Password Reset Request";
        $body = "
            <h2>Password Reset Request</h2>
            <p>Hi {$user['name']},</p>
            <p>You requested to reset your password. Click the link below to reset it:</p>
            <p><a href='$resetLink'>Reset Password</a></p>
            <p>This link will expire in 1 hour.</p>
            <p>If you didn't request this, please ignore this email.</p>
        ";
        
        sendEmail($email, $subject, $body);
        
        logActivity('password_reset_requested', 'user', $user['id']);
        
        return ['success' => true, 'message' => 'If the email exists, a reset link has been sent'];
    }
    
    /**
     * Reset password with token
     */
    public function resetPassword($token, $newPassword) {
        if (empty($token) || empty($newPassword)) {
            return ['success' => false, 'message' => 'All fields are required'];
        }
        
        if (strlen($newPassword) < 6) {
            return ['success' => false, 'message' => 'Password must be at least 6 characters'];
        }
        
        // Find valid token
        $stmt = $this->db->prepare("
            SELECT * FROM password_resets
            WHERE token = ? AND expires_at > NOW()
        ");
        $stmt->execute([$token]);
        $reset = $stmt->fetch();
        
        if (!$reset) {
            return ['success' => false, 'message' => 'Invalid or expired reset token'];
        }
        
        // Update password
        $hashedPassword = hashPassword($newPassword);
        
        try {
            $stmt = $this->db->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hashedPassword, $reset['user_id']]);
            
            // Delete used token
            $stmt = $this->db->prepare("DELETE FROM password_resets WHERE id = ?");
            $stmt->execute([$reset['id']]);
            
            logActivity('password_reset_completed', 'user', $reset['user_id']);
            
            return ['success' => true, 'message' => 'Password reset successfully'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Password reset failed'];
        }
    }
    
    /**
     * Get all users (admin)
     */
    public function getAllUsers($page = 1, $limit = 20, $search = '') {
        $offset = ($page - 1) * $limit;
        
        $searchQuery = $search ? "WHERE name LIKE ? OR email LIKE ?" : "";
        $searchParam = "%$search%";
        
        // Get total count
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM users $searchQuery");
        if ($search) {
            $stmt->execute([$searchParam, $searchParam]);
        } else {
            $stmt->execute();
        }
        $total = $stmt->fetchColumn();
        
        // Get users
        $stmt = $this->db->prepare("
            SELECT id, name, email, role, status, profile_image, created_at, updated_at
            FROM users
            $searchQuery
            ORDER BY created_at DESC
            LIMIT ? OFFSET ?
        ");
        
        if ($search) {
            $stmt->execute([$searchParam, $searchParam, $limit, $offset]);
        } else {
            $stmt->execute([$limit, $offset]);
        }
        
        $users = $stmt->fetchAll();
        
        return [
            'users' => $users,
            'total' => $total,
            'pages' => ceil($total / $limit)
        ];
    }
    
    /**
     * Update user status (admin)
     */
    public function updateUserStatus($userId, $status) {
        $stmt = $this->db->prepare("UPDATE users SET status = ? WHERE id = ?");
        $stmt->execute([$status, $userId]);
        
        logActivity('user_status_updated', 'user', $userId);
        
        return ['success' => true, 'message' => 'User status updated'];
    }
}

