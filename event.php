<?php
require_once 'db.php';
require_once 'lang/config.php';

// Get event ID from URL
$event_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch event details
$event_query = "SELECT * FROM events WHERE id = $event_id";
$event_result = $conn->query($event_query);

if ($event_result->num_rows === 0) {
    header('Location: events.php');
    exit();
}

$event = $event_result->fetch_assoc();

// Fetch related events (same category, excluding current event)
$related_query = "SELECT * FROM events WHERE category = '" . $conn->real_escape_string($event['category']) . "' 
                  AND id != $event_id ORDER BY event_date ASC LIMIT 3";
$related_result = $conn->query($related_query);
?>
<!DOCTYPE html>
<html lang="<?php echo getLangAttr(); ?>" dir="<?php echo getLangDir(); ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(getLocalizedField($event, 'title')); ?> - <?php echo t('city_events_directory'); ?></title>

    <!-- Bootstrap 5.3 CSS -->
    <?php if (isRTL()): ?>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <?php else: ?>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php endif; ?>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-calendar-event"></i> City Events
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="events.php">Events</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin/login.php">Admin</a>
                    </li>
                </ul>
                <div class="ms-3">
                    <div class="dark-mode-toggle" id="darkModeToggle"></div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Event Details -->
    <section class="container my-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="events.php">Events</a></li>
                <li class="breadcrumb-item active"><?php echo htmlspecialchars(getLocalizedField($event, 'title')); ?></li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-lg-8">
                <div class="card event-card mb-4">
                    <img src="assets/img/events/<?php echo htmlspecialchars($event['image']); ?>"
                        class="card-img-top" alt="<?php echo htmlspecialchars(getLocalizedField($event, 'title')); ?>"
                        style="height: 400px; object-fit: cover;">
                    <div class="card-body">
                        <span class="category-label category-<?php echo htmlspecialchars($event['category']); ?>">
                            <?php echo t($event['category']); ?>
                        </span>
                        <h1 class="mt-3"><?php echo htmlspecialchars(getLocalizedField($event, 'title')); ?></h1>

                        <div class="event-meta my-4">
                            <p class="event-date mb-2">
                                <i class="bi bi-calendar3"></i>
                                <strong>Date:</strong> <?php echo date('l, F j, Y', strtotime($event['event_date'])); ?>
                            </p>
                            <p class="event-location mb-2">
                                <i class="bi bi-geo-alt-fill"></i>
                                <strong>Location:</strong> <?php echo htmlspecialchars($event['location']); ?>
                            </p>
                            <p class="mb-2">
                                <i class="bi bi-tag"></i>
                                <strong>Category:</strong> <?php echo ucfirst(htmlspecialchars($event['category'])); ?>
                            </p>
                        </div>

                        <hr>

                        <h4>About This Event</h4>
                        <p class="lead"><?php $desc = getLocalizedField($event, 'description');
                                        echo nl2br(htmlspecialchars($desc)); ?></p>

                        <hr>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                            <button class="btn btn-primary btn-lg" id="addToCalendarBtn">
                                <i class="bi bi-calendar-plus"></i> Add to Calendar
                            </button>
                            <button class="btn btn-outline-primary btn-lg" id="shareEventBtn">
                                <i class="bi bi-share"></i> Share Event
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card mb-4" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white;">
                    <div class="card-body text-center">
                        <h4>Event Information</h4>
                        <hr style="border-color: rgba(255,255,255,0.3);">
                        <div class="mb-3">
                            <i class="bi bi-clock" style="font-size: 2rem;"></i>
                            <p class="mt-2 mb-0"><strong>Date</strong></p>
                            <p><?php echo date('M j, Y', strtotime($event['event_date'])); ?></p>
                        </div>
                        <div class="mb-3">
                            <i class="bi bi-pin-map" style="font-size: 2rem;"></i>
                            <p class="mt-2 mb-0"><strong>Venue</strong></p>
                            <p><?php echo htmlspecialchars($event['location']); ?></p>
                        </div>
                        <div>
                            <i class="bi bi-bookmark-star" style="font-size: 2rem;"></i>
                            <p class="mt-2 mb-0"><strong>Category</strong></p>
                            <p><?php echo ucfirst(htmlspecialchars($event['category'])); ?></p>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h5>Need Help?</h5>
                        <p>Have questions about this event?</p>
                        <a href="contact.php" class="btn btn-outline-primary w-100">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Events -->
    <?php if ($related_result->num_rows > 0): ?>
        <section class="container my-5">
            <h2 class="mb-4">Related Events</h2>
            <div class="row">
                <?php while ($related = $related_result->fetch_assoc()): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card event-card">
                            <img src="assets/img/events/<?php echo htmlspecialchars($related['image']); ?>"
                                class="card-img-top" alt="<?php echo htmlspecialchars($related['title']); ?>">
                            <div class="card-body">
                                <span class="category-label category-<?php echo htmlspecialchars($related['category']); ?>">
                                    <?php echo t($related['category']); ?>
                                </span>
                                <h5 class="card-title mt-2"><?php echo htmlspecialchars(getLocalizedField($related, 'title')); ?></h5>
                                <p class="event-date">
                                    <i class="bi bi-calendar"></i> <?php echo date('F j, Y', strtotime($related['event_date'])); ?>
                                </p>
                                <p class="event-location">
                                    <i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($related['location']); ?>
                                </p>
                                <a href="event.php?id=<?php echo $related['id']; ?>" class="btn btn-primary w-100">View Details</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- Share Modal -->
    <div class="modal fade" id="shareModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Share This Event</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <p>Share this event on social media:</p>
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary">
                            <i class="bi bi-facebook"></i> Share on Facebook
                        </button>
                        <button class="btn btn-info text-white">
                            <i class="bi bi-twitter"></i> Share on Twitter
                        </button>
                        <button class="btn btn-success">
                            <i class="bi bi-whatsapp"></i> Share on WhatsApp
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5>City Events Directory</h5>
                    <p>Your ultimate guide to discovering amazing events happening in your city.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="events.php">All Events</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Contact Info</h5>
                    <p><i class="bi bi-envelope"></i> info@cityevents.com</p>
                    <p><i class="bi bi-phone"></i>+963 4444 333 22</p>
                    <div class="social-links">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-twitter"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
            </div>
            <hr style="border-color: rgba(255,255,255,0.1);">
            <div class="text-center">
                <p>&copy; 2025 City Events Directory. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Scroll to Top Button -->
    <div class="scroll-to-top" id="scrollTopBtn">
        <i class="bi bi-arrow-up"></i>
    </div>

    <!-- Bootstrap 5.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JS -->
    <script src="assets/js/main.js"></script>
</body>

</html>