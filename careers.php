    <?php
      include_once ('elements/header.php')
    ?>
        <!-- Header -->
        <header class="inner-page-header">
            <div class="container">
                <div class="inner-header-content">
                    <h1>Careers</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                          <li class="breadcrumb-item active" aria-current="page">Careers</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </header>
        <!-- Header -->

        <!-- Job-section -->
        <section class="job-section pt-100 pb-70">
            <div class="container">
                <div class="section-title">
                    <small>Erudex Jobs</small>
                    <h2>Searching For A Job? Get Your Suitable One</h2>
                </div>
                <div class="row">
                    <div class="col-12 col-md-6 col-lg-4 pb-30">
                        <div class="job-card">
                            <div class="job-card-title">
                                <h3>Assistant Programmer</h3>
                                <h4>New York, USA</h4>
                                <p>Erudex Ltd.</p>
                            </div>
                            <div class="job-card-brief">
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                            </div>
                            <a href="contact.html" class="btn main-btn">Apply Now</a>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4 pb-30">
                        <div class="job-card">
                            <div class="job-card-title">
                                <h3>Senior Associate</h3>
                                <h4>New York, USA</h4>
                                <p>Erudex Ltd.</p>
                            </div>
                            <div class="job-card-brief">
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                            </div>
                            <a href="contact.html" class="btn main-btn">Apply Now</a>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4 pb-30 offset-md-3 offset-lg-0">
                        <div class="job-card">
                            <div class="job-card-title">
                                <h3>Junior Programmer</h3>
                                <h4>New York, USA</h4>
                                <p>Erudex Ltd.</p>
                            </div>
                            <div class="job-card-brief">
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                            </div>
                            <a href="contact.html" class="btn main-btn">Apply Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Job-section -->

        <!-- Newsletter-section -->
        <section class="newsletter-section pt-min-100 pb-100 page-bg page-bg-2 page-bg-overlay">
            <div class="container position-relative" data-cues="slideInUp" data-duration="800">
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
