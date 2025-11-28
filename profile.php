<?php
/**
 * User Profile Page
 * Appointment Reminder CMS
 */

require_once 'config/database.php';
require_once 'includes/functions.php';

// Require login
requireLogin();

$user_id = getCurrentUserId();
$error_messages = [];
$success_message = '';

$db = getDatabase();
$pdo = $db->getConnection();

// Load user data
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    
    if (!$user) {
        addFlashMessage('error', 'User not found.');
        redirect('dashboard.php');
    }
} catch (Exception $e) {
    addFlashMessage('error', 'Failed to load profile.');
    redirect('dashboard.php');
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = sanitizeInput($_POST['first_name'] ?? '');
    $last_name = sanitizeInput($_POST['last_name'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    // Validate CSRF token
    if (!verifyCSRFToken($csrf_token)) {
        $error_messages[] = 'Invalid security token. Please try again.';
    } else {
        // Validate basic info
        if (empty($first_name)) {
            $error_messages[] = 'First name is required.';
        }
        
        if (empty($last_name)) {
            $error_messages[] = 'Last name is required.';
        }
        
        if (empty($email)) {
            $error_messages[] = 'Email is required.';
        } elseif (!isValidEmail($email)) {
            $error_messages[] = 'Please enter a valid email address.';
        }
        
        // Check if email is already taken by another user
        if (empty($error_messages) && $email !== $user['email']) {
            try {
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ? AND id != ?");
                $stmt->execute([$email, $user_id]);
                $count = $stmt->fetchColumn();
                
                if ($count > 0) {
                    $error_messages[] = 'Email address is already in use.';
                }
            } catch (Exception $e) {
                $error_messages[] = 'Database error. Please try again.';
            }
        }
        
        // Validate password change if requested
        $update_password = false;
        if (!empty($new_password) || !empty($confirm_password)) {
            if (empty($current_password)) {
                $error_messages[] = 'Current password is required to change password.';
            } elseif (!verifyPassword($current_password, $user['password_hash'])) {
                $error_messages[] = 'Current password is incorrect.';
            } elseif (strlen($new_password) < 6) {
                $error_messages[] = 'New password must be at least 6 characters long.';
            } elseif ($new_password !== $confirm_password) {
                $error_messages[] = 'New passwords do not match.';
            } else {
                $update_password = true;
            }
        }
        
        // Update profile if no errors
        if (empty($error_messages)) {
            try {
                if ($update_password) {
                    $password_hash = hashPassword($new_password);
                    $stmt = $pdo->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ?, password_hash = ? WHERE id = ?");
                    $stmt->execute([$first_name, $last_name, $email, $password_hash, $user_id]);
                } else {
                    $stmt = $pdo->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ? WHERE id = ?");
                    $stmt->execute([$first_name, $last_name, $email, $user_id]);
                }
                
                // Update session data
                $_SESSION['email'] = $email;
                
                $success_message = 'Profile updated successfully.';
                
                // Reload user data
                $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->execute([$user_id]);
                $user = $stmt->fetch();
                
            } catch (Exception $e) {
                $error_messages[] = 'Failed to update profile. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Appointment CMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">

</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">
                            <i class="bi bi-person-circle"></i>
                            My Profile
                        </h4>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($error_messages)): ?>
                            <div class="alert alert-danger" role="alert">
                                <ul class="mb-0">
                                    <?php foreach ($error_messages as $error): ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($success_message)): ?>
                            <div class="alert alert-success" role="alert">
                                <?php echo htmlspecialchars($success_message); ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            
                            <h6 class="border-bottom pb-2 mb-3">Basic Information</h6>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="first_name" class="form-label">First Name</label>
                                        <input type="text" class="form-control" id="first_name" name="first_name" 
                                               value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="last_name" class="form-label">Last Name</label>
                                        <input type="text" class="form-control" id="last_name" name="last_name" 
                                               value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" 
                                       value="<?php echo htmlspecialchars($user['username']); ?>" readonly>
                                <div class="form-text">Username cannot be changed</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?php echo htmlspecialchars($user['email']); ?>" required>
                            </div>
                            
                            <h6 class="border-bottom pb-2 mb-3 mt-4">Change Password</h6>
                            <p class="text-muted small">Leave blank if you don't want to change your password</p>
                            
                            <div class="mb-3">
                                <label for="current_password" class="form-label">Current Password</label>
                                <input type="password" class="form-control" id="current_password" name="current_password">
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="new_password" class="form-label">New Password</label>
                                        <input type="password" class="form-control" id="new_password" name="new_password">
                                        <div class="form-text">Minimum 6 characters</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="confirm_password" class="form-label">Confirm New Password</label>
                                        <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="dashboard.php" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Back to Dashboard
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> Update Profile
                                </button>
                            </div>
                        </form>
                        
                        <hr class="my-4">
                        
                        <div class="text-muted small">
                            <p><strong>Account created:</strong> <?php echo formatDate($user['created_at'], 'M j, Y g:i A'); ?></p>
                            <p><strong>Last updated:</strong> <?php echo formatDate($user['updated_at'], 'M j, Y g:i A'); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Copyright Footer -->
    <footer class="bg-light mt-5 py-4">
        <div class="container">
            <div class="text-center">
                <div>
                    <span>© 2025 . </span>
                    <span class="text-muted">Developed by </span>
                    <a href="https://rivertheme.com" class="fw-bold text-decoration-none" target="_blank" rel="noopener">RiverTheme</a>
                </div>
            </div>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

