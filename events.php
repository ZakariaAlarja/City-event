<?php
require_once 'db.php';
require_once 'lang/config.php';

$category_filter = isset($_GET['category']) ? $_GET['category'] : 'all';
$search_query = isset($_GET['search']) ? $_GET['search'] : '';
$sql = "SELECT * FROM events WHERE 1=1";

if ($category_filter !== 'all') {
    $sql .= " AND category = '" . $conn->real_escape_string($category_filter) . "'";
}

if ($search_query !== '') {
    $search_term = $conn->real_escape_string($search_query);
    $sql .= " AND (title LIKE '%$search_term%' OR description LIKE '%$search_term%' OR location LIKE '%$search_term%')";
}

$sql .= " ORDER BY event_date ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="<?php echo getLangAttr(); ?>" dir="<?php echo getLangDir(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('all_events_title'); ?> - <?php echo t('city_events_directory'); ?></title>
    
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
                        <a class="nav-link" href="index.php"><?php echo t('home'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="events.php"><?php echo t('events'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php"><?php echo t('about'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php"><?php echo t('contact'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin/login.php"><?php echo t('admin'); ?></a>
                    </li>
                </ul>
                <div class="ms-3 d-flex align-items-center gap-2">
                    <!-- Language Switcher -->
                    <div class="language-switcher">
                        <a href="?lang=<?php echo getOppositeLang(); ?>" class="btn btn-outline-secondary btn-sm" title="<?php echo t('switch_language'); ?>">
                            <?php echo getLangFlag(getOppositeLang()); ?>
                        </a>
                    </div>
                    <!-- Theme Toggle -->
                    <div class="theme-toggle">
                        <button class="btn btn-outline-secondary btn-sm" id="themeToggle" title="<?php echo t('switch_theme'); ?>">
                            <i class="bi bi-sun" id="themeIcon"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="hero-section" style="padding: 3rem 0;">
        <div class="container text-center">
            <h1><?php echo t('all_events_title'); ?></h1>
            <p class="lead"><?php echo t('discover_upcoming_events'); ?></p>
        </div>
    </section>

    <!-- Search and Filter Bar -->
    <section class="container my-5">
        <div class="search-filter-bar">
            <form method="GET" action="events.php" class="row g-3">
                <div class="col-md-6">
                    <input type="text" class="form-control" id="searchInput" name="search" 
                           placeholder="<?php echo t('search_events_placeholder'); ?>" 
                           value="<?php echo htmlspecialchars($search_query); ?>">
                </div>
                <div class="col-md-4">
                    <select class="form-select" id="categoryFilter" name="category">
                        <option value="all" <?php echo $category_filter === 'all' ? 'selected' : ''; ?>><?php echo t('all_categories'); ?></option>
                        <option value="culture" <?php echo $category_filter === 'culture' ? 'selected' : ''; ?>><?php echo t('culture'); ?></option>
                        <option value="sports" <?php echo $category_filter === 'sports' ? 'selected' : ''; ?>><?php echo t('sports'); ?></option>
                        <option value="music" <?php echo $category_filter === 'music' ? 'selected' : ''; ?>><?php echo t('music'); ?></option>
                        <option value="family" <?php echo $category_filter === 'family' ? 'selected' : ''; ?>><?php echo t('family'); ?></option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> <?php echo t('search'); ?>
                    </button>
                </div>
            </form>
        </div>
    </section>

    <!-- Events Grid -->
    <section class="container my-5">
        <div class="row">
            <?php if ($result->num_rows > 0): ?>
                <?php while($event = $result->fetch_assoc()): ?>
                <div class="col-md-4 mb-4 event-item" data-category="<?php echo htmlspecialchars($event['category']); ?>">
                    <div class="card event-card">
                        <img src="assets/img/events/<?php echo htmlspecialchars($event['image']); ?>" 
                             class="card-img-top" alt="<?php echo htmlspecialchars($event['title']); ?>">
                        <div class="card-body">
                            <span class="category-label category-<?php echo htmlspecialchars($event['category']); ?>">
                                <?php echo t($event['category']); ?>
                            </span>
                            <h5 class="card-title mt-2"><?php echo htmlspecialchars(getLocalizedField($event, 'title')); ?></h5>
                            <p class="event-date">
                                <i class="bi bi-calendar"></i> <?php echo formatDate($event['event_date']); ?>
                            </p>
                            <p class="event-location">
                                <i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($event['location']); ?>
                            </p>
                            <p class="card-text">
                                <?php $desc = getLocalizedField($event, 'description'); echo htmlspecialchars(mb_substr($desc, 0, 120)) . '...'; ?>
                            </p>
                            <a href="event.php?id=<?php echo $event['id']; ?>" class="btn btn-primary w-100">
                                <i class="bi bi-eye"></i> <?php echo t('view_details'); ?>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="bi bi-info-circle"></i> <?php echo t('no_events_found'); ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5><?php echo t('city_events_directory'); ?></h5>
                    <p><?php echo t('footer_description'); ?></p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5><?php echo t('quick_links'); ?></h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php"><?php echo t('home'); ?></a></li>
                        <li><a href="events.php"><?php echo t('all_events'); ?></a></li>
                        <li><a href="about.php"><?php echo t('about'); ?></a></li>
                        <li><a href="contact.php"><?php echo t('contact'); ?></a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5><?php echo t('contact_info_footer'); ?></h5>
                    <p><i class="bi bi-envelope"></i> info@cityevents.com</p>
                    <p><i class="bi bi-phone"></i> +1 (555) 123-4567</p>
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
                <p>&copy; 2025 <?php echo t('city_events_directory'); ?>. <?php echo t('all_rights_reserved'); ?></p>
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

