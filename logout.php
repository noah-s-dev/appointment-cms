<?php
/**
 * Logout Script
 * Appointment Reminder CMS
 */

require_once 'includes/functions.php';

// Verify CSRF token if provided
if (isset($_GET['token'])) {
    if (!verifyCSRFToken($_GET['token'])) {
        addFlashMessage('error', 'Invalid logout token.');
        redirect('dashboard.php');
    }
}

// Logout user
logoutUser();

// Add success message for next page load
session_start();
addFlashMessage('success', 'You have been logged out successfully.');

// Redirect to login page
redirect('login.php');
?>

