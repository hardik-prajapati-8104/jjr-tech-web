<?php
    $posts = include 'elements/blogs-data.php';
    $slug  = isset($_GET['slug']) && is_string($_GET['slug']) ? $_GET['slug'] : '';
    $index = ($slug === '' && $posts) ? 0 : null;
    foreach ($posts as $i => $p) {
        if (blog_slug($p[3]) === $slug) { $index = $i; break; }
    }
    $found = $index !== null;
    if (!$found) { http_response_code(404); }
    $e = static function ($v) { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); };
    $img = static function ($p, $w, $h) use ($e) {
        return 'src="https://images.unsplash.com/photo-' . $e($p[5]) . "?auto=format&amp;fit=crop&amp;w=$w&amp;h=$h&amp;q=80\""
             . " width=\"$w\" height=\"$h\" onerror=\"this.onerror=null;this.src='assets/images/blogs/" . $e($p[6]) . "';\"";
    };
    if ($found) {
        [$category, $date, $minutes, $title, $excerpt, , , $intro, $sections] = $post = $posts[$index];
        $pageTitle = $title . ' | JJR TECH';
        // Related: the next three articles in the list
        $related = [];
        for ($k = 1; $k <= 3 && $k < count($posts); $k++) { $related[] = $posts[($index + $k) % count($posts)]; }
        $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        $link  = rawurlencode(($https ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? '') . strtok($_SERVER['REQUEST_URI'], '?') . '?slug=' . blog_slug($title));
    } else {
        $title = 'Article not found';
        $pageTitle = $title . ' | JJR TECH';
    }
    include_once 'elements/header.php';
?>

        <!-- Header -->
        <header class="inner-page-header">
            <div class="container">
                <div class="inner-header-content">
                    <h1><?= $found ? 'Blog Details' : $e($title) ?></h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li class="breadcrumb-item"><a href="blogs.php">Blogs</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><?= $e($found ? $category : $title) ?></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </header>
        <!-- Header -->

        <?php if (!$found): ?>
        <section class="pt-100 pb-100 text-center">
            <div class="container">
                <p>This article is not available. Choose another one from our blog.</p>
                <a class="btn main-btn" href="blogs.php">View all articles</a>
            </div>
        </section>
        <?php else: ?>
        <section class="pt-100 pb-70">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 pb-30">
                        <article class="post">
                            <img class="post-cover" <?= $img($post, 1200, 650) ?> alt="">
                            <span class="blog-category"><?= $e($category) ?></span>
                            <h2 class="post-title"><?= $e($title) ?></h2>
                            <div class="post-meta">
                                <span><i class="icofont-user-alt-4"></i> JJR Tech</span>
                                <span><i class="icofont-calendar"></i> <?= $e($date) ?></span>
                                <span><i class="icofont-clock-time"></i> <?= (int) $minutes ?> min read</span>
                            </div>
                            <p class="post-intro"><?= $e($intro) ?></p>
                            <?php foreach ($sections as $n => [$heading, $text]): ?>
                            <h3 id="section-<?= $n + 1 ?>"><?= $e($heading) ?></h3>
                            <p><?= $e($text) ?></p>
                            <?php endforeach; ?>

                            <div class="post-share">
                                <strong>Share this article</strong>
                                <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $link ?>" target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="icofont-facebook"></i></a>
                                <a href="https://twitter.com/intent/tweet?url=<?= $link ?>&amp;text=<?= rawurlencode($title) ?>" target="_blank" rel="noopener" aria-label="Share on X"><i class="icofont-twitter"></i></a>
                                <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= $link ?>" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><i class="icofont-linkedin"></i></a>
                            </div>

                            <nav class="post-nav" aria-label="More articles">
                                <?php if ($index > 0): $p = $posts[$index - 1]; ?>
                                <a href="<?= blog_url($p[3]) ?>"><small>Previous article</small><?= $e($p[3]) ?></a>
                                <?php endif; ?>
                                <?php if ($index < count($posts) - 1): $p = $posts[$index + 1]; ?>
                                <a class="next" href="<?= blog_url($p[3]) ?>"><small>Next article</small><?= $e($p[3]) ?></a>
                                <?php endif; ?>
                            </nav>
                        </article>
                    </div>

                    <aside class="col-lg-4 pb-30">
                        <div class="post-sidebar">
                            <div class="post-box">
                                <h4>In this article</h4>
                                <ul>
                                    <?php foreach ($sections as $n => $s): ?>
                                    <li><a href="#section-<?= $n + 1 ?>"><?= $e($s[0]) ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <div class="post-box">
                                <h4>Latest articles</h4>
                                <?php foreach (array_slice(array_filter($posts, static function ($p) use ($title) { return $p[3] !== $title; }), 0, 3) as $p): ?>
                                <a class="post-recent" href="<?= blog_url($p[3]) ?>">
                                    <img <?= $img($p, 160, 160) ?> alt="" loading="lazy">
                                    <span><?= $e($p[3]) ?><small><?= $e($p[1]) ?></small></span>
                                </a>
                                <?php endforeach; ?>
                            </div>
                            <div class="post-box post-cta">
                                <h4>Planning a project?</h4>
                                <p>Tell us what you need and our team will get in touch.</p>
                                <a class="btn main-btn" href="contact.php">Contact us</a>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </section>

        <section class="insights-section pb-70">
            <div class="container">
                <div class="section-title"><h2>Related articles</h2></div>
                <div class="row">
                    <?php foreach ($related as $p): ?>
                    <div class="col-md-6 col-lg-4 pb-30">
                        <article class="insight-card">
                            <a class="insight-image" href="<?= blog_url($p[3]) ?>" tabindex="-1" aria-hidden="true"><img <?= $img($p, 800, 520) ?> alt="" loading="lazy"></a>
                            <div class="insight-body">
                                <span class="blog-category"><?= $e($p[0]) ?></span>
                                <h3><a href="<?= blog_url($p[3]) ?>"><?= $e($p[3]) ?></a></h3>
                                <p><?= $e($p[4]) ?></p>
                            </div>
                        </article>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php endif; ?>

    <?php
      include_once ('elements/footer.php')
    ?>
