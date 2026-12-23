 <!-- Footer -->
        <footer class="bg-off-white footer">
            <div class="footer-shapes">
                <div class="footer-shape">
                    <img src="assets/images/shape-1.png" alt="shape">
                </div>
                <div class="footer-shape footer-round-shape">
                    <img src="assets/images/shape-2.png" alt="shape">
                </div>
            </div>
            <div class="footer-upper pt-100 pb-80 position-relative">
                <div class="container">
                    <div class="row" data-aos="fade-up" data-aos-duration="800">
                        <div class="col-sm-12 col-md-6 col-lg-3">
                            <div class="footer-content-item">
                                <div class="footer-logo">
                                    <a href="index.php"><img src="assets/images/jjr-tech-logo.png" alt="logo"></a>
                                </div>
                                <div class="footer-details">
                                    <h4>Empowering Businesses Through Technology</h4>
                                    <p>JJR Tech delivers innovative IT solutions, software development, and digital services that help businesses improve efficiency, simplify operations, and achieve sustainable growth.</p>
                                    <ul class="social-list social-list-btn">
                                        <li>
                                            <a href="https://www.facebook.com/" target="_blank"><i class="icofont-facebook"></i></a>
                                        </li>
                                        <li>
                                            <a href="https://twitter.com/" target="_blank"><i class="icofont-twitter"></i></a>
                                        </li>
                                        <li>
                                            <a href="https://www.instagram.com/" target="_blank"><i class="icofont-instagram"></i></a>
                                        </li>
                                        <li>
                                            <a href="https://www.pinterest.com/" target="_blank"><i class="icofont-pinterest"></i></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-3">
                            <div class="footer-content-list footer-content-item desk-pad-left-70">
                                <div class="footer-content-title">
                                    <h3>Useful Links</h3>
                                </div>
                                <ul class="footer-details footer-list">
                                    <li><a href="about-us.php">About Us</a></li>
                                    <li><a href="services.php">Our Services</a></li>
                                    <li><a href="products.php">Our Projects</a></li>
                                    <li><a href="blogs-without-right-sidebar.php">Insights & Blogs</a></li>
                                    <li><a href="careear.php">Careers</a></li>
                                    <li><a href="contact.php">Contact Us</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-3">
                            <div class="footer-content-list footer-content-item desk-pad-left-70">
                                <div class="footer-content-title">
                                    <h3>Services</h3>
                                </div>
                                <ul class="footer-details footer-list">
                                    <li><a href="service-details.php?service=it-infrastructure-network-solutions">IT Infrastructure & Networking</a></li>
                                    <li><a href="service-details.php?service=web-software-development">Web & Software Development</a></li>
                                    <li><a href="service-details.php?service=cloud-database-solutions">Cloud & Database Solutions</a></li>
                                    <li><a href="service-details.php?service=digital-platforms-support">Digital Platforms & Support</a></li>
                                    <li><a href="service-details.php?service=cybersecurity-solutions">Cybersecurity Solutions</a></li>
                                    <li><a href="service-details.php?service=it-consulting-maintenance">IT Consulting & Maintenance</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-3">
                            <div class="footer-content-list footer-content-item desk-pad-left-70">
                                <div class="footer-content-title">
                                    <h3>Contact</h3>
                                </div>
                                <div class="footer-details footer-address">
                                    <div class="footer-address-item">
                                        <div class="footer-address-text">
                                            <h4>Phone:</h4>
                                            <p><a href="tel:+971522877801">+971 52287 7801</a></p>
                                        </div>
                                    </div>
                                    <div class="footer-address-item">
                                        <div class="footer-address-text">
                                            <h4>Email:</h4>
                                            <p><a href="mailto:support@jjrtech.io"><span class="__cf_email__">support@jjrtech.io</span></a></p>
                                        </div>
                                    </div>
                                    <div class="footer-address-item">
                                        <div class="footer-address-text">
                                            <h4>Address:</h4>
                                            <p>Office No. 102-17, Bin Dasmal Building, Al Goze industrial first, Al quoz, Dubai, United Arab Emirates.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer-lower bg-blue position-relative">
                <div class="container">
                    <div class="footer-copyright-text footer-copyright-text-white">
                        <p>© Copyright 2026. All Rights Reserved By <a href="javascript:void(0);" target="_blank"> JJR Tech</a></p>
                    </div>
                </div>
            </div>
        </footer>
        <!-- Footer -->

        <!-- Scroll-top -->
        <div class="scroll-top" id="scrolltop">
            <div class="scroll-top-inner">
                <i class="icofont-long-arrow-up"></i>
            </div>
        </div>
        <!-- Scroll-top -->

        <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {

                const serviceDropdown = document.getElementById('service');

                if (serviceDropdown && typeof Choices !== 'undefined') {
                    new Choices(serviceDropdown, {
                        searchEnabled: false,
                        itemSelectText: '',
                        shouldSort: false,
                        allowHTML: false,
                        placeholder: true,
                        placeholderValue: 'Select Your Service*'
                    });
                }

            });
        </script>


        <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@25.2.1/build/js/intlTelInput.min.js"></script>

        <script>
        document.addEventListener("DOMContentLoaded", function () {

            if (typeof window.intlTelInput !== "function") { return; }

            document.querySelectorAll('input[type="tel"]').forEach(function (phoneInput) {

                const phoneForm = phoneInput.closest("form");

                const iti = window.intlTelInput(phoneInput, {
                    initialCountry: "in",
                    separateDialCode: true,
                    countryOrder: ["in", "us", "gb"],
                    countrySearch: true,
                    nationalMode: false,
                    formatOnDisplay: true,
                    loadUtils: () => import(
                        "https://cdn.jsdelivr.net/npm/intl-tel-input@25.2.1/build/js/utils.js"
                    )
                });

                // Make the instance available to page scripts (e.g. career form)
                phoneInput._iti = iti;

                phoneInput.addEventListener("input", function () {
                    phoneInput.setCustomValidity("");
                });

                // Forms that handle phone validation themselves opt out
                if (!phoneForm || phoneForm.hasAttribute("data-custom-phone")) { return; }

                // Validate phone number
                phoneForm.addEventListener("submit", function (e) {

                    if (!iti.isValidNumber()) {
                        e.preventDefault();

                        phoneInput.setCustomValidity("Please enter a valid phone number.");
                        phoneInput.reportValidity();
                        phoneInput.focus();

                        return false;
                    }

                    phoneInput.setCustomValidity("");

                    // Submit complete international number
                    phoneInput.value = iti.getNumber();

                });

            });

        });
        </script>


        <script src="assets/js/jquery.min.js"></script>
        <!--=== Bootstrap bundle min JS ===-->
        <script src="assets/js/bootstrap.bundle.min.js"></script>
        <!-- AOS js -->
        <script src="assets/js/aos.js"></script>
        <!-- magnific popup js -->
        <script src="assets/js/jquery.magnific-popup.min.js"></script>
        <!-- owl carousel js -->
        <script src="assets/js/owl.carousel.min.js"></script>
        <!-- nice select js -->
        <script src="assets/js/jquery.nice-select.min.js"></script>
        <!-- form ajaxChimp js -->
        <script src="assets/js/jquery.ajaxchimp.min.js"></script>
        <!-- form validator js  -->
        <script src="assets/js/form-validator.min.js"></script>
        <!-- contact form js -->
        <script src="assets/js/contact-form-script.js"></script>
        <!-- meanMenu js -->
        <script src="assets/js/jquery.meanmenu.min.js"></script>
        <!-- main js -->
        <script src="assets/js/script.js"></script>
    <script type="module" src="https://static.cloudflareinsights.com/beacon.min.js/vce701823e78c4301a35b7e07294d87301792088814092" integrity="sha512-UKNk8GbxkABxKcXYuLkO16EleLGUkcvJWtpSNmExE0Too3ZaFAxTscNWEc1OdAv5/BikHawapSCaiD2XCmp+Bw==" data-cf-beacon='{"version":"2024.11.0","token":"7c9a7e2977e842d39349d6471005e213","r":1,"spa":2}' crossorigin="anonymous"></script>
</body>
</html>