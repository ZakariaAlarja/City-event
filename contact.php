<?php
require_once 'lang/config.php';
?>
<!DOCTYPE html>
<html lang="<?php echo getLangAttr(); ?>" dir="<?php echo getLangDir(); ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('contact_title'); ?> - <?php echo t('city_events_directory'); ?></title>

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
                        <a class="nav-link" href="about.php"><?php echo t('about'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="contact.php"><?php echo t('contact'); ?></a>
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
            <h1><?php echo t('get_in_touch'); ?></h1>
            <p class="lead">We'd love to hear from you!</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="container my-5">
        <div class="row">
            <!-- Contact Form -->
            <div class="col-lg-7 mb-4">
                <div class="contact-form">
                    <h2 class="mb-4"><?php echo t('contact_form'); ?></h2>
                    <p class="text-muted mb-4">Fill out the form below and we'll get back to you as soon as possible.</p>

                    <!-- Alert Container -->
                    <div id="contactAlert"></div>

                    <form id="contactForm">
                        <div class="mb-3">
                            <label for="contactName" class="form-label"><?php echo t('name'); ?> *</label>
                            <input type="text" class="form-control" id="contactName" placeholder="Enter your name" required>
                        </div>

                        <div class="mb-3">
                            <label for="contactEmail" class="form-label"><?php echo t('email'); ?> *</label>
                            <input type="email" class="form-control" id="contactEmail" placeholder="Enter your email" required>
                        </div>

                        <div class="mb-3">
                            <label for="contactSubject" class="form-label">Subject</label>
                            <select class="form-select" id="contactSubject">
                                <option value="general">General Inquiry</option>
                                <option value="event">Event Submission</option>
                                <option value="partnership">Partnership Opportunity</option>
                                <option value="technical">Technical Support</option>
                                <option value="feedback">Feedback</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="contactMessage" class="form-label"><?php echo t('message'); ?> *</label>
                            <textarea class="form-control" id="contactMessage" rows="5" placeholder="Write your message here..." required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="bi bi-send"></i> <?php echo t('send_message'); ?>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="col-lg-5">
                <div class="card mb-4">
                    <div class="card-body">
                        <h4 class="mb-4"><?php echo t('contact_info'); ?></h4>

                        <div class="d-flex align-items-start mb-4">
                            <div class="me-3">
                                <i class="bi bi-geo-alt-fill" style="font-size: 1.5rem; color: var(--primary-color);"></i>
                            </div>
                            <div>
                                <h6>Office Address</h6>
                                <p class="text-muted">123 Main Street<br>Downtown District<br>City, State 12345</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-start mb-4">
                            <div class="me-3">
                                <i class="bi bi-envelope-fill" style="font-size: 1.5rem; color: var(--primary-color);"></i>
                            </div>
                            <div>
                                <h6>Email</h6>
                                <p class="text-muted">info@cityevents.com<br>support@cityevents.com</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-start mb-4">
                            <div class="me-3">
                                <i class="bi bi-telephone-fill" style="font-size: 1.5rem; color: var(--primary-color);"></i>
                            </div>
                            <div>
                                <h6>Phone</h6>
                                <p class="text-muted">+963 4444 333 22<br>+963 4444 333 22</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-start">
                            <div class="me-3">
                                <i class="bi bi-clock-fill" style="font-size: 1.5rem; color: var(--primary-color);"></i>
                            </div>
                            <div>
                                <h6>Business Hours</h6>
                                <p class="text-muted">Monday - Friday: 9:00 AM - 6:00 PM<br>Saturday: 10:00 AM - 4:00 PM<br>Sunday: Closed</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h4 class="mb-4"><?php echo t('follow_us'); ?></h4>
                        <p class="text-muted mb-3">Stay connected with us on social media for the latest updates!</p>
                        <div class="d-flex gap-3">
                            <a href="#" class="btn btn-outline-primary flex-fill">
                                <i class="bi bi-facebook"></i>
                            </a>
                            <a href="#" class="btn btn-outline-info flex-fill">
                                <i class="bi bi-twitter"></i>
                            </a>
                            <a href="#" class="btn btn-outline-danger flex-fill">
                                <i class="bi bi-instagram"></i>
                            </a>
                            <a href="#" class="btn btn-outline-primary flex-fill">
                                <i class="bi bi-linkedin"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="container my-5">
        <h2 class="text-center mb-4">Frequently Asked Questions</h2>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                How can I submit an event?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                You can submit an event by contacting us through the form above or by emailing us at info@cityevents.com with event details including title, description, date, location, and high-quality images.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Is there a fee for listing events?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Basic event listings are completely free! We also offer premium listing options for enhanced visibility. Contact us for more information about premium features.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                How long does it take to approve an event?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Event submissions are typically reviewed and approved within 24-48 hours. You'll receive an email notification once your event is live on the platform.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                Can I edit or delete my event after it's published?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes! Contact us with your event ID and the changes you'd like to make. For immediate updates, you can email support@cityevents.com.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                Do you offer partnership opportunities?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes! We're always interested in partnering with venues, event organizers, and sponsors. Select "Partnership Opportunity" in the contact form or email us directly.
                            </div>
                        </div>
                    </div>
                </div>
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