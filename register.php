<?php
/**
 * Registration Page
 * Appointment Reminder CMS
 */

require_once 'config/database.php';
require_once 'includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('dashboard.php');
}

$error_messages = [];
$success_message = '';
$form_data = [];

// Process registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form_data = [
        'username' => sanitizeInput($_POST['username'] ?? ''),
        'email' => sanitizeInput($_POST['email'] ?? ''),
        'first_name' => sanitizeInput($_POST['first_name'] ?? ''),
        'last_name' => sanitizeInput($_POST['last_name'] ?? ''),
        'password' => $_POST['password'] ?? '',
        'confirm_password' => $_POST['confirm_password'] ?? ''
    ];
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    // Validate CSRF token
    if (!verifyCSRFToken($csrf_token)) {
        $error_messages[] = 'Invalid security token. Please try again.';
    } else {
        // Validate form data
        if (empty($form_data['username'])) {
            $error_messages[] = 'Username is required.';
        } elseif (strlen($form_data['username']) < 3) {
            $error_messages[] = 'Username must be at least 3 characters long.';
        } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $form_data['username'])) {
            $error_messages[] = 'Username can only contain letters, numbers, and underscores.';
        }
        
        if (empty($form_data['email'])) {
            $error_messages[] = 'Email is required.';
        } elseif (!isValidEmail($form_data['email'])) {
            $error_messages[] = 'Please enter a valid email address.';
        }
        
        if (empty($form_data['first_name'])) {
            $error_messages[] = 'First name is required.';
        }
        
        if (empty($form_data['last_name'])) {
            $error_messages[] = 'Last name is required.';
        }
        
        if (empty($form_data['password'])) {
            $error_messages[] = 'Password is required.';
        } elseif (strlen($form_data['password']) < 6) {
            $error_messages[] = 'Password must be at least 6 characters long.';
        }
        
        if ($form_data['password'] !== $form_data['confirm_password']) {
            $error_messages[] = 'Passwords do not match.';
        }
        
        // Check if username or email already exists
        if (empty($error_messages)) {
            try {
                $db = getDatabase();
                $pdo = $db->getConnection();
                
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ? OR email = ?");
                $stmt->execute([$form_data['username'], $form_data['email']]);
                $count = $stmt->fetchColumn();
                
                if ($count > 0) {
                    $error_messages[] = 'Username or email already exists.';
                }
            } catch (Exception $e) {
                $error_messages[] = 'Database error. Please try again.';
            }
        }
        
        // Create user if no errors
        if (empty($error_messages)) {
            try {
                $password_hash = hashPassword($form_data['password']);
                
                $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, first_name, last_name) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([
                    $form_data['username'],
                    $form_data['email'],
                    $password_hash,
                    $form_data['first_name'],
                    $form_data['last_name']
                ]);
                
                $success_message = 'Account created successfully! You can now log in.';
                $form_data = []; // Clear form data
                
            } catch (Exception $e) {
                $error_messages[] = 'Registration failed. Please try again.';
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
    <title>Register - Appointment CMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card mt-5">
                    <div class="card-header text-center">
                        <h3>Create Account</h3>
                        <p class="mb-0">Join Appointment CMS</p>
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
                                <div class="mt-2">
                                    <a href="login.php" class="btn btn-primary btn-sm">Go to Login</a>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="first_name" class="form-label">First Name</label>
                                        <input type="text" class="form-control" id="first_name" name="first_name" 
                                               value="<?php echo htmlspecialchars($form_data['first_name'] ?? ''); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="last_name" class="form-label">Last Name</label>
                                        <input type="text" class="form-control" id="last_name" name="last_name" 
                                               value="<?php echo htmlspecialchars($form_data['last_name'] ?? ''); ?>" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" 
                                       value="<?php echo htmlspecialchars($form_data['username'] ?? ''); ?>" required>
                                <div class="form-text">3+ characters, letters, numbers, and underscores only</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?php echo htmlspecialchars($form_data['email'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                                <div class="form-text">Minimum 6 characters</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Create Account</button>
                            </div>
                        </form>
                        
                        <div class="text-center mt-3">
                            <p>Already have an account? <a href="login.php">Sign in here</a></p>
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

