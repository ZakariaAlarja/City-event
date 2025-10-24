<?php
session_start();
require_once '../lang/config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

require_once '../db.php';

$success = '';
$error = '';
$event_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($event_id === 0) {
    header('Location: dashboard.php');
    exit();
}

// Fetch event details
$stmt = $conn->prepare("SELECT * FROM events WHERE id = ?");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: dashboard.php');
    exit();
}

$event = $result->fetch_assoc();
$stmt->close();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $title_ar = $_POST['title_ar'] ?? '';
    $description = $_POST['description'] ?? '';
    $description_ar = $_POST['description_ar'] ?? '';
    $category = $_POST['category'] ?? '';
    $location = $_POST['location'] ?? '';
    $event_date = $_POST['event_date'] ?? '';
    
    // Validate inputs
    if (empty($title) || empty($description) || empty($category) || empty($location) || empty($event_date)) {
        $error = 'All fields are required';
    } else {
        $image_name = $event['image']; // Keep existing image by default
        
        // Handle image upload if new image is provided
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            $file_type = $_FILES['image']['type'];
            
            if (in_array($file_type, $allowed_types)) {
                $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $image_name = 'event_' . time() . '_' . rand(1000, 9999) . '.' . $file_extension;
                $upload_path = '../assets/img/events/' . $image_name;
                
                if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    $error = 'Failed to upload image';
                } else {
                    // Delete old image if it's not a default one
                    if ($event['image'] !== 'event1.jpg' && file_exists('../assets/img/events/' . $event['image'])) {
                        unlink('../assets/img/events/' . $event['image']);
                    }
                }
            } else {
                $error = 'Invalid image format. Only JPG, PNG, and GIF are allowed';
            }
        }
        
        if (empty($error)) {
            // Ensure multilingual columns exist (safe no-op if already exist)
            try {
                $conn->query("ALTER TABLE events ADD COLUMN title_ar VARCHAR(255) NULL");
            } catch (Exception $e) {
                // Column might already exist, ignore error
            }
            try {
                $conn->query("ALTER TABLE events ADD COLUMN description_ar TEXT NULL");
            } catch (Exception $e) {
                // Column might already exist, ignore error
            }

            // Update database with multilingual fields
            $update_stmt = $conn->prepare("UPDATE events SET title = ?, title_ar = ?, description = ?, description_ar = ?, category = ?, location = ?, event_date = ?, image = ? WHERE id = ?");
            $update_stmt->bind_param("ssssssssi", $title, $title_ar, $description, $description_ar, $category, $location, $event_date, $image_name, $event_id);
            
            if ($update_stmt->execute()) {
                $success = 'Event updated successfully!';
                // Refresh event data
                $event['title'] = $title;
                $event['title_ar'] = $title_ar;
                $event['description'] = $description;
                $event['description_ar'] = $description_ar;
                $event['category'] = $category;
                $event['location'] = $location;
                $event['event_date'] = $event_date;
                $event['image'] = $image_name;
            } else {
                $error = 'Failed to update event: ' . $update_stmt->error;
            }
            
            $update_stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?php echo getLangAttr(); ?>" dir="<?php echo getLangDir(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event - Admin Panel</title>
    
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
                <a class="nav-link" href="dashboard.php">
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
                <div class="container-fluid d-flex justify-content-between align-items-center">
                    <h3><i class="bi bi-pencil-square"></i> Edit Event</h3>
                    <div class="d-flex align-items-center gap-2">
                        <a href="?lang=<?php echo getOppositeLang(); ?>" class="btn btn-outline-secondary btn-sm" title="<?php echo t('switch_language'); ?>">
                            <?php echo getLangFlag(getOppositeLang()); ?>
                        </a>
                    </div>
                </div>
            </div>

            <div class="container-fluid p-4">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="admin-card">
                            <?php if ($success): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                            <?php endif; ?>

                            <?php if ($error): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                            <?php endif; ?>

                            <form method="POST" action="edit_event.php?id=<?php echo $event_id; ?>" enctype="multipart/form-data" id="eventForm">
                                <div class="mb-3">
                                    <label for="eventTitle" class="form-label">Event Title (English) *</label>
                                    <input type="text" class="form-control" id="eventTitle" name="title" 
                                           placeholder="Enter event title" required 
                                           value="<?php echo htmlspecialchars($event['title']); ?>">
                                </div>

                                <div class="mb-3">
                                    <label for="eventTitleAr" class="form-label">عنوان الفعالية (عربي)</label>
                                    <input type="text" class="form-control" id="eventTitleAr" name="title_ar" 
                                           placeholder="اكتب عنوان الفعالية بالعربية" value="<?php echo htmlspecialchars($event['title_ar'] ?? ''); ?>">
                                </div>

                                <div class="mb-3">
                                    <label for="eventDescription" class="form-label">Description (English) *</label>
                                    <textarea class="form-control" id="eventDescription" name="description" 
                                              rows="5" placeholder="Enter event description" required><?php echo htmlspecialchars($event['description']); ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="eventDescriptionAr" class="form-label">الوصف (عربي)</label>
                                    <textarea class="form-control" id="eventDescriptionAr" name="description_ar" rows="5" placeholder="اكتب وصف الفعالية بالعربية"><?php echo htmlspecialchars($event['description_ar'] ?? ''); ?></textarea>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="eventCategory" class="form-label">Category *</label>
                                        <select class="form-select" id="eventCategory" name="category" required>
                                            <option value="">Select Category</option>
                                            <option value="culture" <?php echo $event['category'] === 'culture' ? 'selected' : ''; ?>>Culture</option>
                                            <option value="sports" <?php echo $event['category'] === 'sports' ? 'selected' : ''; ?>>Sports</option>
                                            <option value="music" <?php echo $event['category'] === 'music' ? 'selected' : ''; ?>>Music</option>
                                            <option value="family" <?php echo $event['category'] === 'family' ? 'selected' : ''; ?>>Family</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="eventDate" class="form-label">Event Date *</label>
                                        <input type="date" class="form-control" id="eventDate" name="event_date" required
                                               value="<?php echo htmlspecialchars($event['event_date']); ?>">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="eventLocation" class="form-label">Location *</label>
                                    <input type="text" class="form-control" id="eventLocation" name="location" 
                                           placeholder="Enter event location" required
                                           value="<?php echo htmlspecialchars($event['location']); ?>">
                                </div>

                                <div class="mb-3">
                                    <label for="eventImage" class="form-label">Event Image</label>
                                    <div class="mb-2">
                                        <img src="../assets/img/events/<?php echo htmlspecialchars($event['image']); ?>" 
                                             alt="Current Image" class="img-thumbnail" style="max-height: 150px;">
                                        <p class="small text-muted mt-1">Current image</p>
                                    </div>
                                    <input type="file" class="form-control" id="eventImage" name="image" accept="image/*">
                                    <small class="text-muted">Leave empty to keep current image. Accepted formats: JPG, PNG, GIF (Max 5MB)</small>
                                    <div id="imagePreview" class="mt-2"></div>
                                </div>

                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <a href="dashboard.php" class="btn btn-secondary">
                                        <i class="bi bi-x-circle"></i> Cancel
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle"></i> Update Event
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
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

