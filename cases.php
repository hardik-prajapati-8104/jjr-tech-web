    <?php
      include_once ('elements/header.php')
    ?>

        <!-- Header -->
        <header class="inner-page-header">
            <div class="container">
                <div class="inner-header-content">
                    <h1>Our Cases</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                          <li class="breadcrumb-item active" aria-current="page">Our Cases</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </header>
        <!-- Header -->

        <!-- Case-study-section -->
        <section class="case-study-section pt-100 pb-100">
            <div class="container">
                <div class="row" data-aos="fade-up" data-aos-duration="800">
                    <div class="col-md-6 col-lg-4 pb-30">
                        <div class="project-flat-card">
                            <div class="project-flat-thumb">
                                <a href="single-case.html">
                                    <img src="assets/images/cases/case-lg-1.jpg" alt="project">
                                </a>
                            </div>
                            <div class="project-flat-text">
                                <h3><a href="single-case.html">Drone And Robot Training</a></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 pb-30">
                        <div class="project-flat-card">
                            <div class="project-flat-thumb">
                                <a href="single-case.html">
                                    <img src="assets/images/cases/case-lg-2.jpg" alt="project">
                                </a>
                            </div>
                            <div class="project-flat-text">
                                <h3><a href="single-case.html">ML Tech Robot Training</a></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 pb-30">
                        <div class="project-flat-card">
                            <div class="project-flat-thumb">
                                <a href="single-case.html">
                                    <img src="assets/images/cases/case-lg-7.jpg" alt="project">
                                </a>
                            </div>
                            <div class="project-flat-text">
                                <h3><a href="single-case.html">Devic Tech For Agriculture</a></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 pb-30">
                        <div class="project-flat-card">
                            <div class="project-flat-thumb">
                                <a href="single-case.html">
                                    <img src="assets/images/cases/case-lg-4.jpg" alt="project">
                                </a>
                            </div>
                            <div class="project-flat-text">
                                <h3><a href="single-case.html">Big Data Store</a></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 pb-30">
                        <div class="project-flat-card">
                            <div class="project-flat-thumb">
                                <a href="single-case.html">
                                    <img src="assets/images/cases/case-lg-5.jpg" alt="project">
                                </a>
                            </div>
                            <div class="project-flat-text">
                                <h3><a href="single-case.html">CX VirtualBox</a></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 pb-30">
                        <div class="project-flat-card">
                            <div class="project-flat-thumb">
                                <a href="single-case.html">
                                    <img src="assets/images/cases/case-lg-6.jpg" alt="project">
                                </a>
                            </div>
                            <div class="project-flat-text">
                                <h3><a href="single-case.html">Data Mining Software</a></h3>
                            </div>
                        </div>
                    </div>
                </div>
                <nav class="page-pagination" aria-label="Page Pagination">
                    <ul class="pagination">
                        <li class="page-item disabled">
                            <a class="page-link" href="cases.html" tabindex="-1" aria-disabled="true">
                                <i class="flaticon-left-chevron"></i>
                            </a>
                        </li>
                        <li class="page-item active">
                            <a class="page-link" href="cases.html">1</a>
                        </li>
                        <li class="page-item" aria-current="page">
                            <a class="page-link" href="cases.html">2</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="cases.html">3</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="cases.html">...</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="cases.html">10</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="cases.html">
                                <i class="flaticon-right-chevron"></i>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </section>
        <!-- Case-study-section -->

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
