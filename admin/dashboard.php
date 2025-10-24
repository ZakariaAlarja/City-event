<?php
session_start();
require_once '../lang/config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

require_once '../db.php';

// Fetch all events
$query = "SELECT * FROM events ORDER BY event_date DESC";
$result = $conn->query($query);

// Get statistics
$total_events = $result->num_rows;
$upcoming_query = "SELECT COUNT(*) as count FROM events WHERE event_date >= CURDATE()";
$upcoming_result = $conn->query($upcoming_query);
$upcoming_count = $upcoming_result->fetch_assoc()['count'];

$past_query = "SELECT COUNT(*) as count FROM events WHERE event_date < CURDATE()";
$past_result = $conn->query($past_query);
$past_count = $past_result->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="<?php echo getLangAttr(); ?>" dir="<?php echo getLangDir(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('dashboard'); ?> - <?php echo t('admin_panel'); ?></title>
    
    <!-- Bootstrap 5.3 CSS -->
    <?php if (isRTL()): ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <?php else: ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php endif; ?>
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Flag Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flag-icons/css/flag-icons.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="admin-sidebar" style="width: 250px;">
            <div class="text-center mb-4">
                <h4 style="color: var(--primary-color);">
                    <i class="bi bi-speedometer2"></i> Admin Panel
                </h4>
                <small class="text-light">Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></small>
            </div>
            
            <nav class="nav flex-column">
                <a class="nav-link active" href="dashboard.php">
                    <i class="bi bi-house-door"></i> Dashboard
                </a>
                <a class="nav-link" href="add_event.php">
                    <i class="bi bi-plus-circle"></i> Add Event
                </a>
                <a class="nav-link" href="../index.php" target="_blank">
                    <i class="bi bi-eye"></i> View Website
                </a>
                <a class="nav-link" href="logout.php">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-grow-1" style="background: #f8f9fa; min-height: 100vh;">
            <!-- Header -->
            <div class="admin-header">
                <div class="container-fluid">
                    <h3><i class="bi bi-speedometer2"></i> Dashboard</h3>
                </div>
            </div>

            <div class="container-fluid p-4">
                <!-- Success/Error Messages -->
                <?php if (isset($_SESSION['delete_success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle"></i> <?php echo htmlspecialchars($_SESSION['delete_success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['delete_success']); endif; ?>

                <?php if (isset($_SESSION['delete_error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle"></i> <?php echo htmlspecialchars($_SESSION['delete_error']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['delete_error']); endif; ?>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-4 mb-3">
                        <div class="card text-white" style="background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6>Total Events</h6>
                                        <h2><?php echo $total_events; ?></h2>
                                    </div>
                                    <i class="bi bi-calendar-event" style="font-size: 3rem; opacity: 0.5;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card text-white" style="background: linear-gradient(135deg, #10b981, #059669);">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6>Upcoming Events</h6>
                                        <h2><?php echo $upcoming_count; ?></h2>
                                    </div>
                                    <i class="bi bi-clock-history" style="font-size: 3rem; opacity: 0.5;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card text-white" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6>Past Events</h6>
                                        <h2><?php echo $past_count; ?></h2>
                                    </div>
                                    <i class="bi bi-archive" style="font-size: 3rem; opacity: 0.5;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Events Table -->
                <div class="admin-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4><i class="bi bi-list-ul"></i> All Events</h4>
                        <a href="add_event.php" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Add New Event
                        </a>
                    </div>

                    <?php if ($result->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Category</th>
                                    <th>Date</th>
                                    <th>Location</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($event = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $event['id']; ?></td>
                                    <td>
                                        <img src="../assets/img/events/<?php echo htmlspecialchars($event['image']); ?>" 
                                             alt="Event" style="width: 60px; height: 40px; object-fit: cover; border-radius: 5px;">
                                    </td>
                                    <td><?php echo htmlspecialchars($event['title']); ?></td>
                                    <td>
                                        <span class="badge bg-primary"><?php echo ucfirst(htmlspecialchars($event['category'])); ?></span>
                                    </td>
                                    <td><?php echo date('M j, Y', strtotime($event['event_date'])); ?></td>
                                    <td><?php echo htmlspecialchars(substr($event['location'], 0, 30)); ?></td>
                                    <td>
                                        <a href="edit_event.php?id=<?php echo $event['id']; ?>" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="delete_event.php?id=<?php echo $event['id']; ?>" 
                                           class="btn btn-sm btn-danger delete-event-btn" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> No events found. <a href="add_event.php">Add your first event</a>.
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="../assets/js/main.js"></script>
</body>
</html>

