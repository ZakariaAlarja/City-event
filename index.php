<?php
require_once 'db.php';
require_once 'lang/config.php';

$featured_query = "SELECT * FROM events ORDER BY event_date ASC LIMIT 6";
$featured_result = $conn->query($featured_query);

$carousel_query = "SELECT * FROM events ORDER BY event_date ASC LIMIT 3";
$carousel_result = $conn->query($carousel_query);
?>
<!DOCTYPE html>
<html lang="<?php echo getLangAttr(); ?>" dir="<?php echo getLangDir(); ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('city_events_directory'); ?> - <?php echo t('home'); ?></title>

    <?php if (isRTL()): ?>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <?php else: ?>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php endif; ?>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flag-icons/css/flag-icons.min.css">

    <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body>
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
                        <a class="nav-link active" href="index.php"><?php echo t('home'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="events.php"><?php echo t('events'); ?></a>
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

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container text-center">
            <h1><?php echo t('discover_amazing_events'); ?></h1>
            <p class="lead"><?php echo t('find_explore_events'); ?></p>
            <a href="events.php" class="btn btn-light btn-lg mt-3"><?php echo t('browse_all_events'); ?></a>
        </div>
    </section>

    <!-- Project Team Members Section -->
    <section class="team-section">
        <div class="container">
            <h2 class="text-center mb-4"><?php echo t('project_team'); ?></h2>
            <div class="row justify-content-center">
                <div class="col-md-2 col-6">
                    <div class="team-member">
                        <h5>Zakaria Alarja</h5>
                        <div class="team-member-id">ID: 191289</div>
                    </div>
                </div>
                <div class="col-md-2 col-6">
                    <div class="team-member">
                        <h5>Nouran Almuhr</h5>
                        <div class="team-member-id">ID: 187486</div>
                    </div>
                </div>
                <div class="col-md-2 col-6">
                    <div class="team-member">
                        <h5>Maya Kaerot</h5>
                        <div class="team-member-id">ID: 154303</div>
                    </div>
                </div>
                <div class="col-md-2 col-6">
                    <div class="team-member">
                        <h5>Ragheda Alkhateeb</h5>
                        <div class="team-member-id">ID: 235655</div>
                    </div>
                </div>
                <div class="col-md-2 col-6">
                    <div class="team-member">
                        <h5>Kareem Haddad</h5>
                        <div class="team-member-id">ID: 215608</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Events Carousel -->
    <section class="container my-5">
        <h2 class="text-center mb-4"><?php echo t('featured_events_week'); ?></h2>
        <div id="featuredCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <?php
                $carousel_result->data_seek(0);
                $index = 0;
                while ($row = $carousel_result->fetch_assoc()):
                ?>
                    <button type="button" data-bs-target="#featuredCarousel" data-bs-slide-to="<?php echo $index; ?>"
                        class="<?php echo $index === 0 ? 'active' : ''; ?>"></button>
                <?php
                    $index++;
                endwhile;
                ?>
            </div>
            <div class="carousel-inner">
                <?php
                $carousel_result->data_seek(0);
                $first = true;
                while ($event = $carousel_result->fetch_assoc()):
                ?>
                    <div class="carousel-item <?php echo $first ? 'active' : ''; ?>">
                        <img src="assets/img/events/<?php echo htmlspecialchars($event['image']); ?>"
                            class="d-block w-100" alt="<?php echo htmlspecialchars($event['title']); ?>"
                            style="height: 400px; object-fit: cover;">
                        <div class="carousel-caption d-none d-md-block" style="background: rgba(0,0,0,0.6); padding: 20px; border-radius: 10px;">
                            <h3><?php echo htmlspecialchars(getLocalizedField($event, 'title')); ?></h3>
                            <p><?php $desc = getLocalizedField($event, 'description');
                                echo htmlspecialchars(mb_substr($desc, 0, 100)) . '...'; ?></p>
                            <a href="event.php?id=<?php echo $event['id']; ?>" class="btn btn-primary">View Details</a>
                        </div>
                    </div>
                <?php
                    $first = false;
                endwhile;
                ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#featuredCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#featuredCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </section>

    <!-- Quick Category Filters -->
    <section class="container my-5">
        <h2 class="text-center mb-4"><?php echo t('browse_by_category'); ?></h2>
        <div class="category-filters">
            <a href="events.php" class="category-badge" data-category="all">
                <i class="bi bi-grid"></i> <?php echo t('all_events'); ?>
            </a>
            <a href="events.php?category=culture" class="category-badge" data-category="culture">
                <i class="bi bi-palette"></i> <?php echo t('culture'); ?>
            </a>
            <a href="events.php?category=sports" class="category-badge" data-category="sports">
                <i class="bi bi-trophy"></i> <?php echo t('sports'); ?>
            </a>
            <a href="events.php?category=music" class="category-badge" data-category="music">
                <i class="bi bi-music-note"></i> <?php echo t('music'); ?>
            </a>
            <a href="events.php?category=family" class="category-badge" data-category="family">
                <i class="bi bi-people"></i> <?php echo t('family'); ?>
            </a>
        </div>
    </section>

    <!-- Latest Events Grid -->
    <section class="container my-5">
        <h2 class="text-center mb-4"><?php echo t('latest_events'); ?></h2>
        <div class="row">
            <?php while ($event = $featured_result->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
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
                                <?php $desc = getLocalizedField($event, 'description');
                                echo htmlspecialchars(mb_substr($desc, 0, 100)) . '...'; ?>
                            </p>
                            <a href="event.php?id=<?php echo $event['id']; ?>" class="btn btn-primary w-100"><?php echo t('view_details'); ?></a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
        <div class="text-center mt-4">
            <a href="events.php" class="btn btn-outline-primary btn-lg"><?php echo t('view_all_events'); ?></a>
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
                    <p><i class="bi bi-phone"></i> +963 4444 333 22</p>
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