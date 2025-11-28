<?php
/**
 * Main Index Page
 * Appointment Reminder CMS
 */

require_once 'includes/functions.php';

// Redirect based on login status
if (isLoggedIn()) {
    redirect('dashboard.php');
} else {
    redirect('login.php');
}
?>

