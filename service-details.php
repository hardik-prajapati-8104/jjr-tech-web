<?php
$services = include __DIR__ . '/elements/services-data.php';
$slug = isset($_GET['service']) ? (string) $_GET['service'] : '';
if (!isset($services[$slug])) {
    header('Location: services.php');
    exit;
}
$svc  = $services[$slug];
$e    = function ($v) { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); };
$related = array_filter($services, function ($k) use ($slug) { return $k !== $slug; }, ARRAY_FILTER_USE_KEY);
$related = array_slice($related, 0, 3, true);
$pageTitle = $svc['title'] . ' - JJR TECH';
include_once 'elements/header.php';
?>
        <!-- Header -->
        <header class="inner-page-header">
            <div class="container">
                <div class="inner-header-content">
                    <h1><?= $e($svc['title']) ?></h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                          <li class="breadcrumb-item"><a href="services.php">Services</a></li>
                          <li class="breadcrumb-item active" aria-current="page"><?= $e($svc['title']) ?></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </header>
        <!-- Header -->

        <!-- Service-details-section -->
        <section class="service-detail-section pt-100 pb-70">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 pb-30">
                        <div class="service-detail-main">

                            <!-- Hero banner -->
                            <div class="service-detail-hero" data-aos="fade-up" data-aos-duration="800">
                                <span class="service-detail-hero-shape"></span>
                                <div class="service-detail-hero-icon">
                                    <img src="assets/images/service-icon-<?= (int) $svc['icon'] ?>.png" alt="<?= $e($svc['title']) ?>" width="90" height="90">
                                </div>
                                <div class="service-detail-hero-text">
                                    <small>Our Service</small>
                                    <h2><?= $e($svc['title']) ?></h2>
                                    <p><?= $e($svc['tagline']) ?></p>
                                    <a href="contact.php" class="service-detail-btn">Get A Free Quote <i class="icofont-rounded-right"></i></a>
                                </div>
                            </div>

                            <!-- Overview -->
                            <div class="service-detail-block" data-aos="fade-up" data-aos-duration="800">
                                <h3 class="service-detail-heading">Service Overview</h3>
                                <?php foreach ($svc['overview'] as $para): ?>
                                    <p><?= $e($para) ?></p>
                                <?php endforeach; ?>
                            </div>

                            <!-- Features -->
                            <div class="service-detail-block" data-aos="fade-up" data-aos-duration="800">
                                <h3 class="service-detail-heading">What We Offer</h3>
                                <ul class="service-feature-list">
                                    <?php foreach ($svc['features'] as $f): ?>
                                        <li><i class="icofont-check-circled"></i> <span><?= $e($f) ?></span></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>

                            <!-- Benefits -->
                            <div class="service-detail-block" data-aos="fade-up" data-aos-duration="800">
                                <h3 class="service-detail-heading">Key Benefits</h3>
                                <div class="row">
                                    <?php foreach ($svc['benefits'] as $b): ?>
                                        <div class="col-sm-6 mb-20">
                                            <div class="service-benefit">
                                                <div class="service-benefit-icon"><i class="<?= $e($b[0]) ?>"></i></div>
                                                <div>
                                                    <h4><?= $e($b[1]) ?></h4>
                                                    <p><?= $e($b[2]) ?></p>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- Process -->
                            <div class="service-detail-block" data-aos="fade-up" data-aos-duration="800">
                                <h3 class="service-detail-heading">Our Working Process</h3>
                                <div class="row service-steps">
                                    <?php foreach ($svc['steps'] as $i => $s): ?>
                                        <div class="col-sm-6 col-xl-3 mb-20">
                                            <div class="service-step">
                                                <span class="service-step-no">0<?= $i + 1 ?></span>
                                                <h4><?= $e($s[0]) ?></h4>
                                                <p><?= $e($s[1]) ?></p>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- Technologies -->
                            <div class="service-detail-block" data-aos="fade-up" data-aos-duration="800">
                                <h3 class="service-detail-heading">Technologies &amp; Tools</h3>
                                <div class="service-tech">
                                    <?php foreach ($svc['tech'] as $t): ?>
                                        <span><?= $e($t) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- FAQ -->
                            <div class="service-detail-block" data-aos="fade-up" data-aos-duration="800">
                                <h3 class="service-detail-heading">Frequently Asked Questions</h3>
                                <div class="accordion service-faq" id="serviceFaq">
                                    <?php foreach ($svc['faqs'] as $i => $f): ?>
                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="svcFaqHead<?= $i ?>">
                                                <button class="accordion-button<?= $i ? ' collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#svcFaq<?= $i ?>" aria-expanded="<?= $i ? 'false' : 'true' ?>" aria-controls="svcFaq<?= $i ?>"><?= $e($f[0]) ?></button>
                                            </h2>
                                            <div id="svcFaq<?= $i ?>" class="accordion-collapse collapse<?= $i ? '' : ' show' ?>" aria-labelledby="svcFaqHead<?= $i ?>" data-bs-parent="#serviceFaq">
                                                <div class="accordion-body"><?= $e($f[1]) ?></div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="col-lg-4 pb-30">
                        <aside class="service-detail-sidebar">
                            <div class="sidebar-item sidebar-bg">
                                <h3>All Services</h3>
                                <ul class="service-side-list">
                                    <?php foreach ($services as $key => $s): ?>
                                        <li>
                                            <a href="service-details.php?service=<?= $e($key) ?>"<?= $key === $slug ? ' class="active" aria-current="page"' : '' ?>>
                                                <span><?= $e($s['title']) ?></span>
                                                <i class="icofont-rounded-right"></i>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <div class="service-side-cta">
                                <span class="service-side-cta-shape"></span>
                                <h3>Need This Service?</h3>
                                <p>Talk to our experts and get a tailored solution for your business.</p>
                                <a href="tel:+971 0000000000"><i class="icofont-phone"></i> +971 0000000000</a>
                                <a href="mailto:support@jjrtech.io"><i class="icofont-email"></i> support@jjrtech.io</a>
                                <a href="contact.php" class="service-detail-btn">Contact Us <i class="icofont-rounded-right"></i></a>
                            </div>
                        </aside>
                    </div>
                </div>
            </div>
        </section>
        <!-- Service-details-section -->

        <!-- Related-services-section -->
        <section class="service-related-section pt-100 pb-70">
            <div class="container">
                <div class="section-title">
                    <small>More Services</small>
                    <h2>Explore Our Other Services</h2>
                </div>
                <div class="row" data-aos="fade-up" data-aos-duration="800">
                    <?php foreach ($related as $key => $s): ?>
                        <div class="col-md-6 col-lg-4 pb-30">
                            <div class="service-card h-100">
                                <div class="service-card-thumb">
                                    <img src="assets/images/service-icon-<?= (int) $s['icon'] ?>.png" alt="" width="70" height="70">
                                </div>
                                <div class="service-card-body">
                                    <h3><?= $e($s['title']) ?></h3>
                                    <p><?= $e($s['tagline']) ?></p>
                                    <a href="service-details.php?service=<?= $e($key) ?>" class="redirect-link">Discover More <i class="icofont-rounded-right"></i></a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <!-- Related-services-section -->

        <!-- Newsletter-section -->
        <section class="newsletter-section pt-min-100 pb-100 page-bg page-bg-2 page-bg-overlay">
            <div class="container position-relative" data-aos="fade-up" data-aos-duration="800">
                <div class="section-title section-title-white">
                    <h2>Subscribe For Newsletter</h2>
                    <p>Subscribe to our newsletter & stay updated</p>
                </div>
                <form class="newsletter-form">
                    <div class="form-group m-0 newsletter-form">
                        <input type="text" name="EMAIL" id="emails" class="form-control" placeholder="Enter Address*" required>
                        <button class="btn main-btn" type="submit">Subscribe</button>
                    </div>
                    <div id="validator-newsletter" class="form-result"></div>
                </form>
            </div>
        </section>
        <!-- Newsletter-section -->

    <?php
      include_once ('elements/footer.php')
    ?>
