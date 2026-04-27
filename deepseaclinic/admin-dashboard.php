<?php
require_once 'config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin-login.php');
    exit();
}

// Handle Add Service - with POST/Redirect/GET pattern to prevent duplicate submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_service'])) {
    $name = trim($_POST['name']);
    $bio = trim($_POST['bio']);
    $description = trim($_POST['description']);
    $icon = trim($_POST['icon']);
    
    if (!empty($name) && !empty($bio) && !empty($description)) {
        $stmt = $pdo->prepare("INSERT INTO services (name, bio, description, icon) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $bio, $description, $icon]);
        
        // Store success message in session and redirect to prevent form resubmission
        $_SESSION['admin_success'] = "Service added successfully!";
        header('Location: admin-dashboard.php');
        exit();
    } else {
        $_SESSION['admin_error'] = "All fields are required!";
        header('Location: admin-dashboard.php');
        exit();
    }
}

// Handle Delete Service
if (isset($_GET['delete_service'])) {
    $id = (int)$_GET['delete_service'];
    $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['admin_success'] = "Service deleted successfully!";
    header('Location: admin-dashboard.php');
    exit();
}

// Handle Update Appointment Status
if (isset($_GET['update_status']) && isset($_GET['status'])) {
    $id = (int)$_GET['update_status'];
    $status = $_GET['status'];
    $stmt = $pdo->prepare("UPDATE appointment SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
    $_SESSION['admin_success'] = "Appointment status updated to " . ucfirst($status) . "!";
    header('Location: admin-dashboard.php');
    exit();
}

// Handle Delete Appointment
if (isset($_GET['delete_appointment'])) {
    $id = (int)$_GET['delete_appointment'];
    $stmt = $pdo->prepare("DELETE FROM appointment WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['admin_success'] = "Appointment deleted successfully!";
    header('Location: admin-dashboard.php');
    exit();
}

// Display success/error messages from session then clear them
$successMessage = '';
$errorMessage = '';

if (isset($_SESSION['admin_success'])) {
    $successMessage = $_SESSION['admin_success'];
    unset($_SESSION['admin_success']);
}

if (isset($_SESSION['admin_error'])) {
    $errorMessage = $_SESSION['admin_error'];
    unset($_SESSION['admin_error']);
}

// Get all appointments (corrected table name from 'appointment' to 'appointments')
$appointments = $pdo->query("SELECT * FROM appointment ORDER BY appointment_date DESC, created_at DESC")->fetchAll();

// Get all services
$services = $pdo->query("SELECT * FROM services ORDER BY id DESC")->fetchAll();

// Get counts
$totalAppointments = count($appointments);
$pendingAppointments = $pdo->query("SELECT COUNT(*) FROM appointment WHERE status = 'pending'")->fetchColumn();
$totalServices = count($services);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - City Care Clinic</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
        }
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 260px;
            height: 100%;
            background: #1a4d8c;
            color: white;
            padding: 20px 0;
            overflow-y: auto;
            z-index: 100;
        }
        .sidebar h3 {
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 20px;
        }
        .sidebar nav a {
            display: block;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
            transition: 0.3s;
        }
        .sidebar nav a:hover, .sidebar nav a.active {
            background: #ff7a2f;
        }
        .sidebar nav a i {
            width: 25px;
            margin-right: 10px;
        }
        .main-content {
            margin-left: 260px;
            padding: 20px;
        }
        .top-bar {
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .stat-card h3 {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }
        .stat-card .number {
            font-size: 2rem;
            font-weight: bold;
            color: #1a4d8c;
        }
        .card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .card h2 {
            margin-bottom: 20px;
            color: #1a4d8c;
            font-size: 1.3rem;
        }
        .table-wrapper {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        th {
            background: #f8f9fa;
            font-weight: 600;
        }
        .status-pending {
            background: #ffc107;
            color: #333;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            display: inline-block;
        }
        .status-confirmed {
            background: #28a745;
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            display: inline-block;
        }
        .status-completed {
            background: #17a2b8;
            color: white;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            display: inline-block;
        }
        .btn {
            padding: 5px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.8rem;
            display: inline-block;
            margin: 2px;
        }
        .btn-sm {
            padding: 5px 10px;
        }
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        .btn-success {
            background: #28a745;
            color: white;
        }
        .btn-warning {
            background: #ffc107;
            color: #333;
        }
        .btn-primary {
            background: #1a4d8c;
            color: white;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        textarea {
            resize: vertical;
        }
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            position: relative;
            animation: slideDown 0.3s ease;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .alert .close-alert {
            position: absolute;
            right: 15px;
            top: 12px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1.2rem;
        }
        @keyframes slideDown {
            from {
                transform: translateY(-30px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        @keyframes fadeOut {
            from {
                opacity: 1;
            }
            to {
                opacity: 0;
                visibility: hidden;
            }
        }
        .alert.fade-out {
            animation: fadeOut 0.5s ease forwards;
        }
        .service-grid-admin {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        .service-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
        }
        .service-item h3 {
            margin: 10px 0;
            color: #1a4d8c;
        }
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }
            .sidebar h3, .sidebar nav a span {
                display: none;
            }
            .sidebar nav a i {
                margin-right: 0;
            }
            .main-content {
                margin-left: 70px;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h3><i class="fas fa-hospital-user"></i> City Care</h3>
        <nav>
            <a href="#" class="active" data-section="dashboard"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a>
            <a href="#" data-section="appointments"><i class="fas fa-calendar-check"></i> <span>Appointments</span></a>
            <a href="#" data-section="services"><i class="fas fa-stethoscope"></i> <span>Services</span></a>
            <a href="#" data-section="add-service"><i class="fas fa-plus-circle"></i> <span>Add Service</span></a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
        </nav>
    </div>
    
    <div class="main-content">
        <div class="top-bar">
            <h2><i class="fas fa-user-shield"></i> Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></h2>
            <a href="index.php" target="_blank"><i class="fas fa-external-link-alt"></i> View Website</a>
        </div>
        
        <!-- Success Alert - Auto dismiss after 5 seconds -->
        <?php if($successMessage): ?>
        <div class="alert alert-success" id="successAlert">
            <span class="close-alert" onclick="dismissAlert(this)">&times;</span>
            <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($successMessage); ?>
        </div>
        <?php endif; ?>
        
        <!-- Error Alert -->
        <?php if($errorMessage): ?>
        <div class="alert alert-error" id="errorAlert">
            <span class="close-alert" onclick="dismissAlert(this)">&times;</span>
            <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($errorMessage); ?>
        </div>
        <?php endif; ?>
        
        <!-- Dashboard Section -->
        <div id="dashboard-section">
            <div class="stats">
                <div class="stat-card">
                    <h3>Total Appointments</h3>
                    <div class="number"><?php echo $totalAppointments; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Pending Appointments</h3>
                    <div class="number"><?php echo $pendingAppointments; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Total Services</h3>
                    <div class="number"><?php echo $totalServices; ?></div>
                </div>
            </div>
            
            <div class="card">
                <h2>Recent Appointments</h2>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr><th>Name</th><th>Service</th><th>Date</th><th>Period</th><th>Status</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php 
                            $recent = array_slice($appointments, 0, 5);
                            foreach($recent as $app): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($app['name']); ?></td>
                                <td><?php echo htmlspecialchars($app['service']); ?></td>
                                <td><?php echo $app['appointment_date']; ?></td>
                                <td><?php echo $app['period']; ?></td>
                                <td><span class="status-<?php echo $app['status']; ?>"><?php echo ucfirst($app['status']); ?></span></td>
                                <td>
                                    <a href="?update_status=<?php echo $app['id']; ?>&status=confirmed" class="btn btn-success btn-sm">Confirm</a>
                                    <a href="?update_status=<?php echo $app['id']; ?>&status=completed" class="btn btn-primary btn-sm">Complete</a>
                                    <a href="?delete_appointment=<?php echo $app['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this appointment?')">Delete</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(count($recent) == 0): ?>
                            <tr><td colspan="6" style="text-align:center">No appointments yet</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Appointments Section -->
        <div id="appointments-section" style="display:none;">
            <div class="card">
                <h2><i class="fas fa-calendar-check"></i> All Appointments</h2>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr><th>ID</th><th>Name</th><th>Email</th><th>Service</th><th>Date</th><th>Period</th><th>Status</th><th>Booked On</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach($appointments as $app): ?>
                            <tr>
                                <td><?php echo $app['id']; ?></td>
                                <td><?php echo htmlspecialchars($app['name']); ?></td>
                                <td><?php echo htmlspecialchars($app['email']); ?></td>
                                <td><?php echo htmlspecialchars($app['service']); ?></td>
                                <td><?php echo $app['appointment_date']; ?></td>
                                <td><?php echo $app['period']; ?></td>
                                <td><span class="status-<?php echo $app['status']; ?>"><?php echo ucfirst($app['status']); ?></span></td>
                                <td><?php echo date('M d, Y', strtotime($app['created_at'])); ?></td>
                                <td>
                                    <a href="?update_status=<?php echo $app['id']; ?>&status=confirmed" class="btn btn-success btn-sm">Confirm</a>
                                    <a href="?update_status=<?php echo $app['id']; ?>&status=completed" class="btn btn-primary btn-sm">Complete</a>
                                    <a href="?delete_appointment=<?php echo $app['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this appointment?')">Delete</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Services List Section -->
        <div id="services-section" style="display:none;">
            <div class="card">
                <h2><i class="fas fa-stethoscope"></i> All Services</h2>
                <div class="service-grid-admin">
                    <?php foreach($services as $service): ?>
                    <div class="service-item">
                        <i class="<?php echo $service['icon']; ?>" style="font-size: 32px; color:#1a4d8c"></i>
                        <h3><?php echo htmlspecialchars($service['name']); ?></h3>
                        <p><strong>Bio:</strong> <?php echo htmlspecialchars($service['bio']); ?></p>
                        <p><strong>Description:</strong> <?php echo htmlspecialchars(substr($service['description'], 0, 100)); ?>...</p>
                        <a href="?delete_service=<?php echo $service['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this service?')">Delete</a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <!-- Add Service Section -->
        <div id="add-service-section" style="display:none;">
            <div class="card">
                <h2><i class="fas fa-plus-circle"></i> Add New Service</h2>
                <form method="POST" id="addServiceForm">
                    <div class="form-group">
                        <label>Service Name *</label>
                        <input type="text" name="name" required placeholder="e.g., Dental Checkup">
                    </div>
                    <div class="form-group">
                        <label>Service Bio (max 30 words) *</label>
                        <input type="text" name="bio" required placeholder="Short bio under 30 words" maxlength="255">
                    </div>
                    <div class="form-group">
                        <label>Full Description *</label>
                        <textarea name="description" rows="5" required placeholder="Detailed description of the service"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Icon Class (FontAwesome)</label>
                        <input type="text" name="icon" value="fas fa-stethoscope" placeholder="e.g., fas fa-heartbeat">
                        <small style="color: #666;">Find icons at <a href="https://fontawesome.com/icons" target="_blank">FontAwesome</a></small>
                    </div>
                    <button type="submit" name="add_service" class="btn btn-primary">Add Service</button>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        // Auto-dismiss alert after 5 seconds
        function dismissAlert(element) {
            const alert = element.closest('.alert');
            if (alert) {
                alert.style.animation = 'fadeOut 0.5s ease forwards';
                setTimeout(() => {
                    alert.remove();
                }, 500);
            }
        }
        
        // Auto-dismiss success alerts after 5 seconds
        setTimeout(() => {
            const successAlert = document.getElementById('successAlert');
            if (successAlert) {
                successAlert.style.animation = 'fadeOut 0.5s ease forwards';
                setTimeout(() => {
                    if (successAlert) successAlert.remove();
                }, 500);
            }
            
            const errorAlert = document.getElementById('errorAlert');
            if (errorAlert) {
                setTimeout(() => {
                    if (errorAlert) errorAlert.style.animation = 'fadeOut 0.5s ease forwards';
                    setTimeout(() => {
                        if (errorAlert) errorAlert.remove();
                    }, 500);
                }, 5000); // Error alerts also dismiss after 5 seconds
            }
        }, 5000);
        
        // Section navigation
        const sections = ['dashboard', 'appointments', 'services', 'add-service'];
        document.querySelectorAll('.sidebar nav a[data-section]').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const section = link.getAttribute('data-section');
                sections.forEach(sec => {
                    const sectionEl = document.getElementById(`${sec}-section`);
                    if (sectionEl) {
                        sectionEl.style.display = sec === section ? 'block' : 'none';
                    }
                });
                document.querySelectorAll('.sidebar nav a').forEach(a => a.classList.remove('active'));
                link.classList.add('active');
            });
        });
        
        // Prevent double form submission
        const addServiceForm = document.getElementById('addServiceForm');
        if (addServiceForm) {
            let formSubmitted = false;
            addServiceForm.addEventListener('submit', function(e) {
                if (formSubmitted) {
                    e.preventDefault();
                    alert('Form is already being submitted. Please wait...');
                } else {
                    formSubmitted = true;
                    const submitBtn = this.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.textContent = 'Adding Service...';
                    }
                }
            });
        }
    </script>
</body>
</html>