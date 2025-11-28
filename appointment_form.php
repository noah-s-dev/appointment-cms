<?php
/**
 * Appointment Form (Add/Edit)
 * Appointment Reminder CMS
 */

require_once 'config/database.php';
require_once 'includes/functions.php';

// Require login
requireLogin();

$user_id = getCurrentUserId();
$appointment_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$is_edit = $appointment_id > 0;
$error_messages = [];
$form_data = [
    'title' => '',
    'description' => '',
    'appointment_date' => '',
    'appointment_time' => '',
    'location' => '',
    'notes' => '',
    'status' => 'upcoming'
];

$db = getDatabase();
$pdo = $db->getConnection();

// Load existing appointment for editing
if ($is_edit) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM appointments WHERE id = ? AND user_id = ?");
        $stmt->execute([$appointment_id, $user_id]);
        $appointment = $stmt->fetch();
        
        if (!$appointment) {
            addFlashMessage('error', 'Appointment not found.');
            redirect('appointments.php');
        }
        
        $form_data = [
            'title' => $appointment['title'],
            'description' => $appointment['description'],
            'appointment_date' => $appointment['appointment_date'],
            'appointment_time' => substr($appointment['appointment_time'], 0, 5), // Remove seconds
            'location' => $appointment['location'],
            'notes' => $appointment['notes'],
            'status' => $appointment['status']
        ];
    } catch (Exception $e) {
        addFlashMessage('error', 'Failed to load appointment.');
        redirect('appointments.php');
    }
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form_data = [
        'title' => sanitizeInput($_POST['title'] ?? ''),
        'description' => sanitizeInput($_POST['description'] ?? ''),
        'appointment_date' => sanitizeInput($_POST['appointment_date'] ?? ''),
        'appointment_time' => sanitizeInput($_POST['appointment_time'] ?? ''),
        'location' => sanitizeInput($_POST['location'] ?? ''),
        'notes' => sanitizeInput($_POST['notes'] ?? ''),
        'status' => sanitizeInput($_POST['status'] ?? 'upcoming')
    ];
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    // Validate CSRF token
    if (!verifyCSRFToken($csrf_token)) {
        $error_messages[] = 'Invalid security token. Please try again.';
    } else {
        // Validate form data
        if (empty($form_data['title'])) {
            $error_messages[] = 'Title is required.';
        }
        
        if (empty($form_data['appointment_date'])) {
            $error_messages[] = 'Appointment date is required.';
        } elseif (!isValidDate($form_data['appointment_date'], 'Y-m-d')) {
            $error_messages[] = 'Invalid appointment date format.';
        }
        
        if (empty($form_data['appointment_time'])) {
            $error_messages[] = 'Appointment time is required.';
        } elseif (!isValidDate($form_data['appointment_time'], 'H:i')) {
            $error_messages[] = 'Invalid appointment time format.';
        }
        
        if (!in_array($form_data['status'], ['upcoming', 'completed', 'canceled'])) {
            $error_messages[] = 'Invalid status selected.';
        }
        
        // Save appointment if no errors
        if (empty($error_messages)) {
            try {
                if ($is_edit) {
                    // Update existing appointment
                    $stmt = $pdo->prepare("UPDATE appointments SET title = ?, description = ?, appointment_date = ?, appointment_time = ?, location = ?, notes = ?, status = ? WHERE id = ? AND user_id = ?");
                    $stmt->execute([
                        $form_data['title'],
                        $form_data['description'],
                        $form_data['appointment_date'],
                        $form_data['appointment_time'],
                        $form_data['location'],
                        $form_data['notes'],
                        $form_data['status'],
                        $appointment_id,
                        $user_id
                    ]);
                    addFlashMessage('success', 'Appointment updated successfully.');
                } else {
                    // Create new appointment
                    $stmt = $pdo->prepare("INSERT INTO appointments (user_id, title, description, appointment_date, appointment_time, location, notes, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([
                        $user_id,
                        $form_data['title'],
                        $form_data['description'],
                        $form_data['appointment_date'],
                        $form_data['appointment_time'],
                        $form_data['location'],
                        $form_data['notes'],
                        $form_data['status']
                    ]);
                    addFlashMessage('success', 'Appointment created successfully.');
                }
                
                redirect('appointments.php');
                
            } catch (Exception $e) {
                $error_messages[] = $is_edit ? 'Failed to update appointment.' : 'Failed to create appointment.';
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
    <title><?php echo $is_edit ? 'Edit' : 'New'; ?> Appointment - Appointment CMS</title>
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
                            <i class="bi bi-calendar-plus"></i>
                            <?php echo $is_edit ? 'Edit Appointment' : 'New Appointment'; ?>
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
                        
                        <form method="POST" action="">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            
                            <div class="mb-3">
                                <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="<?php echo htmlspecialchars($form_data['title']); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($form_data['description']); ?></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="appointment_date" class="form-label">Date <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="appointment_date" name="appointment_date" 
                                               value="<?php echo htmlspecialchars($form_data['appointment_date']); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="appointment_time" class="form-label">Time <span class="text-danger">*</span></label>
                                        <input type="time" class="form-control" id="appointment_time" name="appointment_time" 
                                               value="<?php echo htmlspecialchars($form_data['appointment_time']); ?>" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="location" class="form-label">Location</label>
                                <input type="text" class="form-control" id="location" name="location" 
                                       value="<?php echo htmlspecialchars($form_data['location']); ?>" 
                                       placeholder="e.g., Conference Room A, Doctor's Office">
                            </div>
                            
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="upcoming" <?php echo $form_data['status'] === 'upcoming' ? 'selected' : ''; ?>>Upcoming</option>
                                    <option value="completed" <?php echo $form_data['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                    <option value="canceled" <?php echo $form_data['status'] === 'canceled' ? 'selected' : ''; ?>>Canceled</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="notes" class="form-label">Notes</label>
                                <textarea class="form-control" id="notes" name="notes" rows="3" 
                                          placeholder="Additional notes or reminders"><?php echo htmlspecialchars($form_data['notes']); ?></textarea>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="appointments.php" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Back to Appointments
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i>
                                    <?php echo $is_edit ? 'Update' : 'Create'; ?> Appointment
                                </button>
                            </div>
                        </form>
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
    
    <script>
        // Set minimum date to today
        document.getElementById('appointment_date').min = new Date().toISOString().split('T')[0];
    </script>
</body>
</html>

