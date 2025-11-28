<?php
/**
 * Common Functions and Utilities
 * Appointment Reminder CMS
 */

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Security Functions
 */

/**
 * Sanitize input data
 * @param string $data
 * @return string
 */
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Hash password securely
 * @param string $password
 * @return string
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Verify password
 * @param string $password
 * @param string $hash
 * @return boolean
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Generate CSRF token
 * @return string
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 * @param string $token
 * @return boolean
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Session Management Functions
 */

/**
 * Check if user is logged in
 * @return boolean
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Get current user ID
 * @return int|null
 */
function getCurrentUserId() {
    return isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
}

/**
 * Get current username
 * @return string|null
 */
function getCurrentUsername() {
    return isset($_SESSION['username']) ? $_SESSION['username'] : null;
}

/**
 * Login user
 * @param int $user_id
 * @param string $username
 * @param string $email
 */
function loginUser($user_id, $username, $email) {
    $_SESSION['user_id'] = $user_id;
    $_SESSION['username'] = $username;
    $_SESSION['email'] = $email;
    $_SESSION['login_time'] = time();
}

/**
 * Logout user
 */
function logoutUser() {
    session_unset();
    session_destroy();
}

/**
 * Require login (redirect if not logged in)
 * @param string $redirect_url
 */
function requireLogin($redirect_url = 'login.php') {
    if (!isLoggedIn()) {
        header("Location: $redirect_url");
        exit();
    }
}

/**
 * Utility Functions
 */

/**
 * Redirect to URL
 * Uses relative paths to ensure compatibility with project subdirectories
 * Works with both http://localhost/appointment-cms/ and http://localhost:8080/appointment-cms/
 * @param string $url Relative or absolute URL
 */
function redirect($url) {
    // If URL is already absolute (starts with http:// or https://), use it as is
    if (preg_match('/^https?:\/\//', $url)) {
        header("Location: $url");
        exit();
    }
    
    // Use relative paths - browser will resolve them correctly based on current location
    // This ensures redirects work whether the project is at:
    // - http://localhost/appointment-cms/
    // - http://localhost:8080/appointment-cms/
    // - or any other base URL
    header("Location: $url");
    exit();
}

/**
 * Format date for display
 * @param string $date
 * @param string $format
 * @return string
 */
function formatDate($date, $format = 'Y-m-d H:i') {
    return date($format, strtotime($date));
}

/**
 * Format date for database
 * @param string $date
 * @return string
 */
function formatDateForDB($date) {
    return date('Y-m-d H:i:s', strtotime($date));
}

/**
 * Get appointment status badge class
 * @param string $status
 * @return string
 */
function getStatusBadgeClass($status) {
    switch (strtolower($status)) {
        case 'upcoming':
            return 'badge-primary';
        case 'completed':
            return 'badge-success';
        case 'canceled':
            return 'badge-danger';
        default:
            return 'badge-secondary';
    }
}

/**
 * Validate email format
 * @param string $email
 * @return boolean
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate date format
 * @param string $date
 * @param string $format
 * @return boolean
 */
function isValidDate($date, $format = 'Y-m-d H:i') {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

/**
 * Display flash messages
 */
function displayFlashMessages() {
    if (isset($_SESSION['flash_messages'])) {
        foreach ($_SESSION['flash_messages'] as $type => $messages) {
            foreach ($messages as $message) {
                echo "<div class='alert alert-$type alert-dismissible fade show' role='alert'>";
                echo htmlspecialchars($message);
                echo "<button type='button' class='btn-close' data-bs-dismiss='alert'></button>";
                echo "</div>";
            }
        }
        unset($_SESSION['flash_messages']);
    }
}

/**
 * Add flash message
 * @param string $type
 * @param string $message
 */
function addFlashMessage($type, $message) {
    if (!isset($_SESSION['flash_messages'])) {
        $_SESSION['flash_messages'] = [];
    }
    if (!isset($_SESSION['flash_messages'][$type])) {
        $_SESSION['flash_messages'][$type] = [];
    }
    $_SESSION['flash_messages'][$type][] = $message;
}
?>

