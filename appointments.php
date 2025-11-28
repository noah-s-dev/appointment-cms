<?php
/**
 * Appointments Listing Page
 * Appointment Reminder CMS
 */

require_once 'config/database.php';
require_once 'includes/functions.php';

// Require login
requireLogin();

$user_id = getCurrentUserId();
$appointments = [];
$filter_status = $_GET['status'] ?? 'all';
$search_query = $_GET['search'] ?? '';

try {
    $db = getDatabase();
    $pdo = $db->getConnection();
    
    // Build query based on filters
    $sql = "SELECT * FROM appointments WHERE user_id = ?";
    $params = [$user_id];
    
    if ($filter_status !== 'all') {
        $sql .= " AND status = ?";
        $params[] = $filter_status;
    }
    
    if (!empty($search_query)) {
        $sql .= " AND (title LIKE ? OR description LIKE ? OR location LIKE ?)";
        $search_param = '%' . $search_query . '%';
        $params[] = $search_param;
        $params[] = $search_param;
        $params[] = $search_param;
    }
    
    $sql .= " ORDER BY appointment_date DESC, appointment_time DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $appointments = $stmt->fetchAll();
    
} catch (Exception $e) {
    addFlashMessage('error', 'Failed to load appointments.');
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $appointment_id = (int)$_POST['appointment_id'];
    $new_status = $_POST['status'];
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    if (verifyCSRFToken($csrf_token) && in_array($new_status, ['upcoming', 'completed', 'canceled'])) {
        try {
            $stmt = $pdo->prepare("UPDATE appointments SET status = ? WHERE id = ? AND user_id = ?");
            $stmt->execute([$new_status, $appointment_id, $user_id]);
            addFlashMessage('success', 'Appointment status updated successfully.');
            redirect('appointments.php');
        } catch (Exception $e) {
            addFlashMessage('error', 'Failed to update appointment status.');
        }
    }
}

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_appointment'])) {
    $appointment_id = (int)$_POST['appointment_id'];
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    if (verifyCSRFToken($csrf_token)) {
        try {
            $stmt = $pdo->prepare("DELETE FROM appointments WHERE id = ? AND user_id = ?");
            $stmt->execute([$appointment_id, $user_id]);
            addFlashMessage('success', 'Appointment deleted successfully.');
            redirect('appointments.php');
        } catch (Exception $e) {
            addFlashMessage('error', 'Failed to delete appointment.');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments - Appointment CMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">

</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>My Appointments</h2>
                    <a href="appointment_form.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> New Appointment
                    </a>
                </div>
                
                <?php displayFlashMessages(); ?>
                
                <!-- Filters -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-4">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="all" <?php echo $filter_status === 'all' ? 'selected' : ''; ?>>All</option>
                                    <option value="upcoming" <?php echo $filter_status === 'upcoming' ? 'selected' : ''; ?>>Upcoming</option>
                                    <option value="completed" <?php echo $filter_status === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                    <option value="canceled" <?php echo $filter_status === 'canceled' ? 'selected' : ''; ?>>Canceled</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="search" class="form-label">Search</label>
                                <input type="text" class="form-control" id="search" name="search" 
                                       value="<?php echo htmlspecialchars($search_query); ?>" 
                                       placeholder="Search by title, description, or location">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">&nbsp;</label>
                                <button type="submit" class="btn btn-outline-primary d-block w-100">Filter</button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Appointments List -->
                <?php if (empty($appointments)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-calendar-x display-1 text-muted"></i>
                        <h4 class="mt-3">No appointments found</h4>
                        <p class="text-muted">Create your first appointment to get started.</p>
                        <a href="appointment_form.php" class="btn btn-primary">Create Appointment</a>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($appointments as $appointment): ?>
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card h-100">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0"><?php echo htmlspecialchars($appointment['title']); ?></h6>
                                        <span class="badge <?php echo getStatusBadgeClass($appointment['status']); ?>">
                                            <?php echo ucfirst($appointment['status']); ?>
                                        </span>
                                    </div>
                                    <div class="card-body">
                                        <p class="card-text">
                                            <i class="bi bi-calendar"></i> 
                                            <?php echo formatDate($appointment['appointment_date'] . ' ' . $appointment['appointment_time'], 'M j, Y g:i A'); ?>
                                        </p>
                                        
                                        <?php if (!empty($appointment['location'])): ?>
                                            <p class="card-text">
                                                <i class="bi bi-geo-alt"></i> 
                                                <?php echo htmlspecialchars($appointment['location']); ?>
                                            </p>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($appointment['description'])): ?>
                                            <p class="card-text text-muted">
                                                <?php echo htmlspecialchars(substr($appointment['description'], 0, 100)); ?>
                                                <?php echo strlen($appointment['description']) > 100 ? '...' : ''; ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="card-footer">
                                        <div class="btn-group w-100" role="group">
                                            <a href="appointment_form.php?id=<?php echo $appointment['id']; ?>" 
                                               class="btn btn-outline-primary btn-sm">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
                                            
                                            <!-- Status Update Dropdown -->
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-outline-secondary btn-sm dropdown-toggle" 
                                                        data-bs-toggle="dropdown">
                                                    Status
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <?php foreach (['upcoming', 'completed', 'canceled'] as $status): ?>
                                                        <?php if ($status !== $appointment['status']): ?>
                                                            <li>
                                                                <form method="POST" class="d-inline">
                                                                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                                                    <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                                                    <input type="hidden" name="status" value="<?php echo $status; ?>">
                                                                    <button type="submit" name="update_status" class="dropdown-item">
                                                                        Mark as <?php echo ucfirst($status); ?>
                                                                    </button>
                                                                </form>
                                                            </li>
                                                        <?php endif; ?>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </div>
                                            
                                            <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this appointment?');">
                                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                                <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                                <button type="submit" name="delete_appointment" class="btn btn-outline-danger btn-sm">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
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

