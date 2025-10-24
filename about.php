<?php
require_once 'lang/config.php';
?>
<!DOCTYPE html>
<html lang="<?php echo getLangAttr(); ?>" dir="<?php echo getLangDir(); ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('about_title'); ?> - <?php echo t('city_events_directory'); ?></title>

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
                        <a class="nav-link" href="events.php"><?php echo t('events'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="about.php"><?php echo t('about'); ?></a>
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
            <h1><?php echo t('about_title'); ?></h1>
            <p class="lead"><?php echo t('connecting_communities'); ?></p>
        </div>
    </section>

    <!-- About Content -->
    <section class="container my-5">
        <div class="row align-items-center mb-5">
            <div class="col-lg-6">
                <h2><?php echo t('our_mission'); ?></h2>
                <p class="lead"><?php echo t('mission_text'); ?></p>
                <p><?php echo t('mission_description'); ?></p>
                <p><?php echo t('mission_vision'); ?></p>
            </div>
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=600&h=400&fit=crop"
                    class="img-fluid rounded shadow" alt="Events">
            </div>
        </div>

        <div class="row align-items-center mb-5">
            <div class="col-lg-6 order-lg-2">
                <h2><?php echo t('our_vision'); ?></h2>
                <p class="lead"><?php echo t('vision_text'); ?></p>
                <p><?php echo t('vision_description'); ?></p>
                <ul>
                    <?php foreach (t('vision_points') as $point): ?>
                        <li><?php echo $point; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="col-lg-6 order-lg-1">
                <img src="https://images.unsplash.com/photo-1511578314322-379afb476865?w=600&h=400&fit=crop"
                    class="img-fluid rounded shadow" alt="Vision">
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="container my-5">
        <h2 class="text-center mb-5"><?php echo t('meet_our_team'); ?></h2>
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="bi bi-person-circle" style="font-size: 5rem; color: var(--primary-color);"></i>
                        </div>
                        <h5 class="card-title">Zakaria Alarja</h5>
                        <p class="text-muted"><?php echo t('zakaria_191289'); ?></p>
                        <div class="social-links">
                            <a href="#"><i class="bi bi-linkedin"></i></a>
                            <a href="#"><i class="bi bi-twitter"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="bi bi-person-circle" style="font-size: 5rem; color: var(--primary-color);"></i>
                        </div>
                        <h5 class="card-title">Nouran Almuhr</h5>
                        <p class="text-muted"><?php echo t('nouran_187486'); ?></p>
                        <div class="social-links">
                            <a href="#"><i class="bi bi-linkedin"></i></a>
                            <a href="#"><i class="bi bi-github"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="bi bi-person-circle" style="font-size: 5rem; color: var(--primary-color);"></i>
                        </div>
                        <h5 class="card-title">Maya kaerot</h5>
                        <p class="text-muted"><?php echo t('maya_15303'); ?></p>
                        <div class="social-links">
                            <a href="#"><i class="bi bi-linkedin"></i></a>
                            <a href="#"><i class="bi bi-github"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="bi bi-person-circle" style="font-size: 5rem; color: var(--primary-color);"></i>
                        </div>
                        <h5 class="card-title">Ragheda Alkhateeb</h5>
                        <p class="text-muted"><?php echo t('ragheda_235655'); ?></p>
                        <div class="social-links">
                            <a href="#"><i class="bi bi-linkedin"></i></a>
                            <a href="#"><i class="bi bi-twitter"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="bi bi-person-circle" style="font-size: 5rem; color: var(--primary-color);"></i>
                        </div>
                        <h5 class="card-title">Kareem Haddad</h5>
                        <p class="text-muted"><?php echo t('kareem_215608'); ?></p>
                        <div class="social-links">
                            <a href="#"><i class="bi bi-linkedin"></i></a>
                            <a href="#"><i class="bi bi-twitter"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Event Submission Policies -->
    <section class="container my-5">
        <div class="card">
            <div class="card-body p-5">
                <h2 class="mb-4"><?php echo t('event_submission_policies'); ?></h2>

                <h4><?php echo t('who_can_submit'); ?></h4>
                <p><?php echo t('who_can_submit_text'); ?></p>

                <h4 class="mt-4"><?php echo t('submission_guidelines'); ?></h4>
                <ul>
                    <?php foreach (t('submission_guidelines_list') as $guideline): ?>
                        <li><?php echo $guideline; ?></li>
                    <?php endforeach; ?>
                </ul>

                <h4 class="mt-4"><?php echo t('review_process'); ?></h4>
                <p><?php echo t('review_process_text'); ?></p>
                <ul>
                    <?php foreach (t('review_process_list') as $item): ?>
                        <li><?php echo $item; ?></li>
                    <?php endforeach; ?>
                </ul>

                <h4 class="mt-4"><?php echo t('content_policy'); ?></h4>
                <p><?php echo t('content_policy_text'); ?></p>
                <ul>
                    <?php foreach (t('content_policy_list') as $policy): ?>
                        <li><?php echo $policy; ?></li>
                    <?php endforeach; ?>
                </ul>

                <div class="mt-4">
                    <a href="contact.php" class="btn btn-primary btn-lg">
                        <i class="bi bi-envelope"></i> <?php echo t('submit_event'); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="container my-5">
        <div class="card" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white;">
            <div class="card-body text-center p-5">
                <h2><?php echo t('ready_to_explore'); ?></h2>
                <p class="lead"><?php echo t('discover_events_today'); ?></p>
                <a href="events.php" class="btn btn-light btn-lg mt-3"><?php echo t('browse_all_events'); ?></a>
            </div>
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