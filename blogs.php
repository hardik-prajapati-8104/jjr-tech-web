    <?php
      include_once ('elements/header.php')
    ?>


        <!-- Header -->
        <header class="inner-page-header">
            <div class="container">
                <div class="inner-header-content">
                    <h1>Latest News & Blogs</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                          <li class="breadcrumb-item active" aria-current="page">Blogs</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </header>
        <!-- Header -->

        <!-- Blog-section -->
        <?php
            $posts       = include 'elements/blogs-data.php';
            $perPage     = 6;
            $totalPosts  = count($posts);
            $totalPages  = max(1, (int) ceil($totalPosts / $perPage));
            $page        = isset($_GET['page']) ? (int) $_GET['page'] : 1;
            $page        = min(max($page, 1), $totalPages);
            $first       = ($page - 1) * $perPage;
            $e           = static function ($v) { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); };
        ?>
        <section class="blog-section insights-section pt-100 pb-100" id="insights">
            <div class="container">
                <div class="section-title section-title-lg">
                    <small>Insights &amp; Updates</small>
                    <h2>Explore the Latest Technology Trends &amp; Insights</h2>
                    <p>Stay informed with expert insights, emerging technologies, and practical ideas shaping the digital world. Discover articles that help businesses innovate, adapt, and grow.</p>
                </div>

                <div class="row" id="blogList" data-per-page="<?= $perPage ?>">
                    <?php foreach ($posts as $i => [$category, $date, $minutes, $title, $excerpt, $photo, $fallback]): ?>
                    <div class="col-md-6 col-lg-4 pb-30 blog-page-item"<?= ($i < $first || $i >= $first + $perPage) ? ' hidden' : '' ?>>
                        <article class="insight-card">
                            <a class="insight-image" href="<?= blog_url($title) ?>" tabindex="-1" aria-hidden="true">
                                <img src="https://images.unsplash.com/photo-<?= $e($photo) ?>?auto=format&amp;fit=crop&amp;w=800&amp;h=520&amp;q=80"
                                     onerror="this.onerror=null;this.src='assets/images/blogs/<?= $e($fallback) ?>';"
                                     alt="" width="800" height="520" loading="lazy">
                            </a>
                            <div class="insight-body">
                                <span class="blog-category"><?= $e($category) ?></span>
                                <h3><a href="<?= blog_url($title) ?>"><?= $e($title) ?></a></h3>
                                <p><?= $e($excerpt) ?></p>
                                <div class="insight-meta">
                                    <span><i class="icofont-calendar"></i> <?= $e($date) ?></span>
                                    <span><i class="icofont-clock-time"></i> <?= (int) $minutes ?> min read</span>
                                </div>
                            </div>
                        </article>
                    </div>
                    <?php endforeach; ?>
                </div>

                <p class="insight-count" id="blogCount" aria-live="polite">Showing <?= $first + 1 ?>–<?= min($first + $perPage, $totalPosts) ?> of <?= $totalPosts ?> articles</p>

                <?php if ($totalPages > 1): ?>
                <nav class="page-pagination" aria-label="Blog pagination">
                    <ul class="pagination justify-content-center" id="blogPagination">
                        <li class="page-item<?= $page === 1 ? ' disabled' : '' ?>" data-step="-1">
                            <a class="page-link" href="blogs.php?page=<?= max(1, $page - 1) ?>" aria-label="Previous page"><i class="icofont-rounded-left"></i></a>
                        </li>
                        <?php for ($n = 1; $n <= $totalPages; $n++): ?>
                        <li class="page-item<?= $n === $page ? ' active' : '' ?>" data-page="<?= $n ?>">
                            <a class="page-link" href="blogs.php?page=<?= $n ?>" aria-label="Page <?= $n ?>"<?= $n === $page ? ' aria-current="page"' : '' ?>><?= $n ?></a>
                        </li>
                        <?php endfor; ?>
                        <li class="page-item<?= $page === $totalPages ? ' disabled' : '' ?>" data-step="1">
                            <a class="page-link" href="blogs.php?page=<?= min($totalPages, $page + 1) ?>" aria-label="Next page"><i class="icofont-rounded-right"></i></a>
                        </li>
                    </ul>
                </nav>
                <?php endif; ?>
            </div>
        </section>
        <script src="assets/js/blog-pagination.js" defer></script>
        <!-- Blog-section -->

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
