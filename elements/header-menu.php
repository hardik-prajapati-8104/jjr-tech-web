        <?php
        $currentPage = basename(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH));
        $isCurrentPage = static function (array $pages) use ($currentPage) {
            return in_array($currentPage, $pages, true);
        };
        $isPagesSection = $isCurrentPage([
            'faqs.php', 'projects.php', 'single-project.php', 'cases.php',
            'single-case.php', 'testimonial.php', 'careers.php',
            'terms-of-service.php', 'privacy-policy.php'
        ]);
        ?>
        <!-- Navbar -->
        <div class="fixed-top bg-white">
            <div class="topbar">
                <div class="container">
                    <div class="topbar-inner">
                        <div class="row justify-content-center justify-content-lg-between">
                            <div class="topbar-item topbar-left">
                                <ul class="topbar-list">
                                    <li>
                                        <i class="icofont-headphone"></i>
                                        <a href="tel:+971 0000000000">+971 0000000000</a>
                                    </li>
                                    <li>
                                        <i class="icofont-ui-message"></i>
                                        <a href="mailto:support@jjrtech.io"><span class="__cf_email__">support@jjrtech.io</span></a>
                                    </li>
                                </ul>
                            </div>
                            <div class="topbar-item topbar-right">
                                <ul class="topbar-list">
                                    <li>
                                        <i class="icofont-paper-plane"></i>
                                        <a href="contact.php">Request For Demo</a>
                                    </li>
                                    <li>
                                        JJR TECH – Building Digital Excellence
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="navbar-area sticky-black">
                <div class="container">
                    <div class="mobile-nav">
                        <a href="index.php" class="mobile-brand">
                            <img src="assets/images/jjr-tech-logo.png" alt="logo" class="logo">
                        </a>
                    </div>
                </div>
                <div class="main-nav">
                    <div class="container">
                        <nav class="navbar navbar-expand-md navbar-light">
                            <a class="navbar-brand" href="index.php">
                                <img src="assets/images/jjr-tech-logo.png" alt="logo" class="logo">
                            </a>
                            <div class="collapse navbar-collapse mean-menu" id="navbarSupportedContent">
                                <ul class="navbar-nav mx-auto">
                                    <li class="nav-item">
                                        <a href="index.php" class="nav-link<?= $isCurrentPage(['index.php', '']) ? ' active' : '' ?>"<?= $isCurrentPage(['index.php', '']) ? ' aria-current="page"' : '' ?>>Home</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="about-us.php" class="nav-link<?= $isCurrentPage(['about-us.php']) ? ' active' : '' ?>"<?= $isCurrentPage(['about-us.php']) ? ' aria-current="page"' : '' ?>>About Us</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="services.php" class="nav-link<?= $isCurrentPage(['services.php', 'service-robotic-animation.php']) ? ' active' : '' ?>"<?= $isCurrentPage(['services.php', 'service-robotic-animation.php']) ? ' aria-current="page"' : '' ?>>Services</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#" class="nav-link dropdown-toggle<?= $isPagesSection ? ' active' : '' ?>">Pages</a>
                                        <ul class="dropdown-menu">
                                            <li class="nav-item">
                                                <a href="faqs.php" class="nav-link<?= $isCurrentPage(['faqs.php']) ? ' active' : '' ?>"<?= $isCurrentPage(['faqs.php']) ? ' aria-current="page"' : '' ?>>FAQ's</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="projects.php" class="nav-link<?= $isCurrentPage(['projects.php', 'single-project.php']) ? ' active' : '' ?>"<?= $isCurrentPage(['projects.php', 'single-project.php']) ? ' aria-current="page"' : '' ?>>Projects</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="cases.php" class="nav-link<?= $isCurrentPage(['cases.php', 'single-case.php']) ? ' active' : '' ?>"<?= $isCurrentPage(['cases.php', 'single-case.php']) ? ' aria-current="page"' : '' ?>>Case Study</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="testimonial.php" class="nav-link<?= $isCurrentPage(['testimonial.php']) ? ' active' : '' ?>"<?= $isCurrentPage(['testimonial.php']) ? ' aria-current="page"' : '' ?>>Testimonial</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="careers.php" class="nav-link<?= $isCurrentPage(['careers.php']) ? ' active' : '' ?>"<?= $isCurrentPage(['careers.php']) ? ' aria-current="page"' : '' ?>>Careers</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="terms-of-service.php" class="nav-link<?= $isCurrentPage(['terms-of-service.php']) ? ' active' : '' ?>"<?= $isCurrentPage(['terms-of-service.php']) ? ' aria-current="page"' : '' ?>>Terms Of Service</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="privacy-policy.php" class="nav-link<?= $isCurrentPage(['privacy-policy.php']) ? ' active' : '' ?>"<?= $isCurrentPage(['privacy-policy.php']) ? ' aria-current="page"' : '' ?>>Privacy Policy</a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="nav-item">
                                        <a href="blogs.php" class="nav-link<?= $isCurrentPage(['blogs.php', 'single-blog.php']) ? ' active' : '' ?>"<?= $isCurrentPage(['blogs.php', 'single-blog.php']) ? ' aria-current="page"' : '' ?>>Blogs</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="contact.php" class="nav-link<?= $isCurrentPage(['contact.php']) ? ' active' : '' ?>"<?= $isCurrentPage(['contact.php']) ? ' aria-current="page"' : '' ?>>Contact</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="navbar-option">
                                <div class="navbar-option-item">
                                    <a href="contact.php" class="btn main-btn">Contact Us</a>
                                </div>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <!-- Navbar -->
