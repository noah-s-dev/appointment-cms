<?php
/**
 * Dashboard Page
 * Appointment Reminder CMS
 */

require_once 'config/database.php';
require_once 'includes/functions.php';

// Require login
requireLogin();

$user_id = getCurrentUserId();
$username = getCurrentUsername();

try {
    $db = getDatabase();
    $pdo = $db->getConnection();
    
    // Get today's appointments
    $stmt = $pdo->prepare("SELECT * FROM appointments WHERE user_id = ? AND appointment_date = CURDATE() ORDER BY appointment_time ASC");
    $stmt->execute([$user_id]);
    $todays_appointments = $stmt->fetchAll();
    
    // Get upcoming appointments (next 7 days, excluding today)
    $stmt = $pdo->prepare("SELECT * FROM appointments WHERE user_id = ? AND appointment_date > CURDATE() AND appointment_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY) AND status = 'upcoming' ORDER BY appointment_date ASC, appointment_time ASC LIMIT 5");
    $stmt->execute([$user_id]);
    $upcoming_appointments = $stmt->fetchAll();
    
    // Get statistics
    $stats = [];
    
    // Total appointments
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $stats['total'] = $stmt->fetchColumn();
    
    // Upcoming appointments
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE user_id = ? AND status = 'upcoming' AND appointment_date >= CURDATE()");
    $stmt->execute([$user_id]);
    $stats['upcoming'] = $stmt->fetchColumn();
    
    // Completed appointments
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE user_id = ? AND status = 'completed'");
    $stmt->execute([$user_id]);
    $stats['completed'] = $stmt->fetchColumn();
    
    // This month's appointments
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE user_id = ? AND MONTH(appointment_date) = MONTH(CURDATE()) AND YEAR(appointment_date) = YEAR(CURDATE())");
    $stmt->execute([$user_id]);
    $stats['this_month'] = $stmt->fetchColumn();
    
} catch (Exception $e) {
    addFlashMessage('error', 'Failed to load dashboard data.');
    $todays_appointments = [];
    $upcoming_appointments = [];
    $stats = ['total' => 0, 'upcoming' => 0, 'completed' => 0, 'this_month' => 0];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Appointment CMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">

</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container mt-4">
        <!-- Welcome Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2>Welcome back, <?php echo htmlspecialchars($username); ?>!</h2>
                        <p class="text-muted mb-0">Here's your appointment overview for today</p>
                    </div>
                    <div>
                        <a href="appointment_form.php" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> New Appointment
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <?php displayFlashMessages(); ?>
        
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-0"><?php echo $stats['total']; ?></h4>
                                <p class="mb-0">Total Appointments</p>
                            </div>
                            <div class="align-self-center">
                                <i class="bi bi-calendar-check display-6"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-0"><?php echo $stats['upcoming']; ?></h4>
                                <p class="mb-0">Upcoming</p>
                            </div>
                            <div class="align-self-center">
                                <i class="bi bi-clock display-6"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-0"><?php echo $stats['completed']; ?></h4>
                                <p class="mb-0">Completed</p>
                            </div>
                            <div class="align-self-center">
                                <i class="bi bi-check-circle display-6"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-0"><?php echo $stats['this_month']; ?></h4>
                                <p class="mb-0">This Month</p>
                            </div>
                            <div class="align-self-center">
                                <i class="bi bi-calendar-month display-6"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- Today's Appointments -->
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bi bi-calendar-day"></i>
                            Today's Appointments
                        </h5>
                        <span class="badge bg-primary"><?php echo count($todays_appointments); ?></span>
                    </div>
                    <div class="card-body">
                        <?php if (empty($todays_appointments)): ?>
                            <div class="text-center py-4">
                                <i class="bi bi-calendar-x display-4 text-muted"></i>
                                <p class="mt-2 text-muted">No appointments scheduled for today</p>
                                <a href="appointment_form.php" class="btn btn-outline-primary btn-sm">Schedule One</a>
                            </div>
                        <?php else: ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($todays_appointments as $appointment): ?>
                                    <div class="list-group-item d-flex justify-content-between align-items-start">
                                        <div class="ms-2 me-auto">
                                            <div class="fw-bold"><?php echo htmlspecialchars($appointment['title']); ?></div>
                                            <small class="text-muted">
                                                <i class="bi bi-clock"></i> 
                                                <?php echo formatDate($appointment['appointment_time'], 'g:i A'); ?>
                                                <?php if (!empty($appointment['location'])): ?>
                                                    | <i class="bi bi-geo-alt"></i> 
                                                    <?php echo htmlspecialchars($appointment['location']); ?>
                                                <?php endif; ?>
                                            </small>
                                        </div>
                                        <span class="badge <?php echo getStatusBadgeClass($appointment['status']); ?>">
                                            <?php echo ucfirst($appointment['status']); ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="card-footer text-center">
                                <a href="appointments.php?status=all&search=" class="btn btn-outline-primary btn-sm">View All Appointments</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Upcoming Appointments -->
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bi bi-calendar-plus"></i>
                            Upcoming Appointments
                        </h5>
                        <span class="badge bg-success"><?php echo count($upcoming_appointments); ?></span>
                    </div>
                    <div class="card-body">
                        <?php if (empty($upcoming_appointments)): ?>
                            <div class="text-center py-4">
                                <i class="bi bi-calendar-plus display-4 text-muted"></i>
                                <p class="mt-2 text-muted">No upcoming appointments in the next 7 days</p>
                                <a href="appointment_form.php" class="btn btn-outline-success btn-sm">Schedule One</a>
                            </div>
                        <?php else: ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($upcoming_appointments as $appointment): ?>
                                    <div class="list-group-item d-flex justify-content-between align-items-start">
                                        <div class="ms-2 me-auto">
                                            <div class="fw-bold"><?php echo htmlspecialchars($appointment['title']); ?></div>
                                            <small class="text-muted">
                                                <i class="bi bi-calendar"></i> 
                                                <?php echo formatDate($appointment['appointment_date'] . ' ' . $appointment['appointment_time'], 'M j, g:i A'); ?>
                                                <?php if (!empty($appointment['location'])): ?>
                                                    <br><i class="bi bi-geo-alt"></i> 
                                                    <?php echo htmlspecialchars($appointment['location']); ?>
                                                <?php endif; ?>
                                            </small>
                                        </div>
                                        <span class="badge <?php echo getStatusBadgeClass($appointment['status']); ?>">
                                            <?php echo ucfirst($appointment['status']); ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="card-footer text-center">
                                <a href="appointments.php?status=upcoming&search=" class="btn btn-outline-success btn-sm">View All Upcoming</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-lightning"></i>
                            Quick Actions
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 col-sm-6 mb-2">
                                <a href="appointment_form.php" class="btn btn-outline-primary w-100">
                                    <i class="bi bi-plus-circle"></i> New Appointment
                                </a>
                            </div>
                            <div class="col-md-3 col-sm-6 mb-2">
                                <a href="appointments.php?status=upcoming" class="btn btn-outline-success w-100">
                                    <i class="bi bi-clock"></i> View Upcoming
                                </a>
                            </div>
                            <div class="col-md-3 col-sm-6 mb-2">
                                <a href="appointments.php?status=completed" class="btn btn-outline-info w-100">
                                    <i class="bi bi-check-circle"></i> View Completed
                                </a>
                            </div>
                            <div class="col-md-3 col-sm-6 mb-2">
                                <a href="appointments.php" class="btn btn-outline-secondary w-100">
                                    <i class="bi bi-calendar"></i> All Appointments
                                </a>
                            </div>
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

