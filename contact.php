    <?php
      include_once ('elements/header.php')
    ?>

        <!-- Header -->
        <header class="inner-page-header">
            <div class="container">
                <div class="inner-header-content">
                    <h1>Contact</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                          <li class="breadcrumb-item active" aria-current="page">Contact</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </header>
        <!-- Header -->

        <!-- Contact-info-section -->
        <section class="contact-info-section pt-100 pb-100" data-aos="fade-up" data-aos-duration="900">
            <div class="container">
                <div class="section-title section-title-lg">
                    <small>Contact Information</small>
                    <h2>Let's Talk About For Your Business</h2>
                    <p>Proin gravida nibh vel velit auctor aliquet. Aenean sollicitudin, lorem quis bibendum auctor, nisi elit consequat ipsum, nec sagittis sem nibh id elit. Duis sed odio sit amet nibh vulputate cursus a sit amet mauris.</p>
                </div>
                <!-- Contact-info -->
                <div class="contact-info mb-15">
                    <div class="row">
                        <div class="col-md-6 col-lg-4 pb-30">
                            <div class="contact-info-item">
                                <div class="contact-info-header">
                                    <div class="contact-info-header-icon">
                                        <i class="icofont-location-pin"></i>
                                    </div>
                                    <div class="contact-info-header-text">
                                        <h3>Location</h3>
                                        <p>Visit Our Office</p>
                                    </div>
                                </div>
                                <div class="contact-info-body">
                                    <a href="https://maps.app.goo.gl/1WuMPniYHKSU42q19" class="text-dark" style="font-size:18px; color: #767676 !important; font-weight: 500; ">Office No. 102-17, Bin Dasmal Building, Al Goze industrial first, Al quoz, Dubai, <br>United Arab Emirates.</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4 pb-30">
                            <div class="contact-info-item">
                                <div class="contact-info-header">
                                    <div class="contact-info-header-icon">
                                        <i class="icofont-ui-call"></i>
                                    </div>
                                    <div class="contact-info-header-text">
                                        <h3>Give Us a Call</h3>
                                        <p>Speak With Our Experts</p>
                                    </div>
                                </div>
                                <div class="contact-info-body">
                                    <p>
                                        <a href="tel:+971 0000000000">+971 0000000000</a>
                                    </p>
                                    <p>Mon - Fri: 09.00 to 6.00</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4 pb-30 offset-lg-0 offset-md-3">
                            <div class="contact-info-item">
                                <div class="contact-info-header">
                                    <div class="contact-info-header-icon">
                                        <i class="icofont-email"></i>
                                    </div>
                                    <div class="contact-info-header-text">
                                        <h3>Send Us an Email</h3>
                                        <p>We're Just an Email Away</p>
                                    </div>
                                </div>
                                <div class="contact-info-body">
                                    <p>
                                        <a href="mailto:support@jjrtech.io"><span class="__cf_email__">support@jjrtech.io</span></a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Contact-info -->
            </div>
        </section>
        <!-- Contact-info-section -->

        <!-- Contact-form-section -->
        <section class="contact-form-section pb-100">
            <div class="container">
                <!-- Contact-form-box -->
                <div class="contact-form-box">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="contact-map contact-form-item">
                                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3611.262329336953!2d55.230233276082075!3d25.16061863317994!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e5f72a3d7bfb71b%3A0xe29b398a711df676!2sBin%20Dasmal%20Group%20-%20Al%20Quoz%20Head%20Office!5e0!3m2!1sen!2sin!4v1797934466719!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="contact-form-item desk-pad-left-40">
                                <div class="section-title text-start section-title-left">
                                    <h2>Let's Get In Touch!</h2>
                                    <p>Proin gravida nibh vel velit auctor aliquet. Aenean sollicitudin, lorem quis bibendum auctor, nisi elit</p>
                                </div>
                                                  
                                <form class="contact-form" id="contactForm" method="POST" action="contact-submit.php" novalidate>

                                    <!-- Name & Email -->
                                    <div class="row">

                                        <div class="col-md-6 form-group mb-20">
                                            <input type="text" name="name" id="name"
                                                class="form-control"
                                                placeholder="Your Name*"
                                                maxlength="100"
                                                autocomplete="name"
                                                required>
                                        </div>

                                        <div class="col-md-6 form-group mb-20">
                                            <input type="email" name="email" id="email"
                                                class="form-control"
                                                placeholder="Your Email*"
                                                maxlength="254"
                                                autocomplete="email"
                                                required>
                                        </div>

                                    </div>

                                    <!-- Service Dropdown -->
                                    <div class="form-group mb-20">

                                        <select name="service" id="service"
                                                class="form-control" required>

                                            <option value="" selected disabled>
                                                Select Your Service*
                                            </option>

                                            <option value="Web Design & Development">
                                                Web Design & Development
                                            </option>

                                            <option value="Mobile App Development">
                                                Mobile App Development
                                            </option>

                                            <option value="Software Development">
                                                Software Development
                                            </option>

                                            <option value="E-Commerce Development">
                                                E-Commerce Development
                                            </option>

                                            <option value="UI/UX Design">
                                                UI/UX Design
                                            </option>

                                            <option value="Digital Marketing">
                                                Digital Marketing
                                            </option>

                                            <option value="SEO Services">
                                                SEO Services
                                            </option>

                                            <option value="IT Consulting & Maintenance">
                                                IT Consulting & Maintenance
                                            </option>

                                            <option value="Other Services">
                                                Other Services
                                            </option>

                                        </select>

                                    </div>

                                    <!-- Phone -->
                                    <div class="form-group mb-20 phone-group">

                                        <input type="tel" name="phone" id="phone"
                                            class="form-control"
                                            placeholder="Your Phone*"
                                            maxlength="25"
                                            autocomplete="tel"
                                            required>

                                    </div>

                                    <!-- Subject -->
                                    <div class="form-group mb-20">

                                        <input type="text" name="subject" id="subject"
                                            class="form-control"
                                            placeholder="Your Subject*"
                                            maxlength="200"
                                            required>

                                    </div>

                                    <!-- Message -->
                                    <div class="form-group mb-20">

                                        <textarea name="message" id="message"
                                            class="form-control" rows="4"
                                            placeholder="Tell Us About Your Project*"
                                            maxlength="10000"
                                            required></textarea>

                                    </div>

                                    <!-- Terms & Conditions -->
                                    <div class="input-checkbox mb-20">

                                        <input type="checkbox"
                                            name="terms"
                                            value="Yes"
                                            id="contact1"
                                            required>

                                        <label for="contact1">
                                            I agree to the
                                            <a href="terms-of-service.html">Terms of Service</a>
                                            and
                                            <a href="privacy-policy">Privacy Policy</a>
                                        </label>

                                    </div>

                                    <!-- Spam Protection -->
                                    <div style="position:absolute;left:-9999px;"
                                        aria-hidden="true">

                                        <input type="text" name="website"
                                            tabindex="-1" autocomplete="off">

                                    </div>
                                    
                                    <div class="form-button">

                                        <a href="javascript:void(0);"
                                        class="btn main-btn full-width"
                                        id="contactSubmit">

                                            Get In Touch
                                            <i class="fas fa-arrow-right ms-2"></i>

                                        </a>

                                        <div id="msgSubmit"></div>
                                        <div class="clearfix"></div>

                                    </div>

                                    <script>
                                        document.addEventListener("DOMContentLoaded", function () {

                                            const form = document.getElementById("contactForm");
                                            const submitBtn = document.getElementById("contactSubmit");

                                            submitBtn.addEventListener("click", function (e) {

                                                e.preventDefault();

                                                // Validate all required fields
                                                if (!form.checkValidity()) {
                                                    form.reportValidity();
                                                    return;
                                                }

                                                // Prevent multiple submissions
                                                submitBtn.style.pointerEvents = "none";
                                                submitBtn.style.opacity = "0.7";

                                                // Change button text
                                                submitBtn.innerHTML = 'Sending...';

                                                // Submit directly to PHP
                                                // Bypasses old AJAX submit handlers
                                                HTMLFormElement.prototype.submit.call(form);

                                            });

                                        });
                                    </script>



                                </form>

                                <style>

                                        /* Choices Dropdown */
                                        .contact-form .choices {
                                            margin-bottom: 0;
                                            font-family: 'Poppins', sans-serif;
                                        }

                                        .contact-form .choices__inner {
                                            min-height: 54px;
                                            padding: 12px 25px !important;
                                            background-color: #f5f7fc;
                                            border: 1px solid #edf0f5 !important;
                                            border-radius: 10px !important;
                                            font-size: 14px;
                                            color: #555;
                                            display: flex;
                                            align-items: center;
                                            transition: all 0.3s ease;
                                        }

                                        .contact-form .choices.is-focused .choices__inner,
                                        .contact-form .choices.is-open .choices__inner {
                                            border-color: #0162f4 !important;
                                            box-shadow: 0 0 0 3px rgba(37, 53, 111, 0.07);
                                        }

                                        .contact-form .choices[data-type*="select-one"]::after {
                                            right: 22px;
                                            border-color: #0162f4 transparent transparent;
                                            border-width: 6px 5px 0;
                                            margin-top: -3px;
                                        }

                                        .contact-form .choices[data-type*="select-one"].is-open::after {
                                            border-color: transparent transparent #0162f4;
                                            border-width: 0 5px 6px;
                                        }

                                        /* Dropdown Options */
                                        .contact-form .choices__list--dropdown {
                                            margin-top: 8px;
                                            border: 1px solid #edf0f5 !important;
                                            border-radius: 14px !important;
                                            background: #fff;
                                            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.10);
                                            overflow: hidden;
                                            z-index: 99;
                                        }

                                        .contact-form .choices__list--dropdown .choices__item {
                                            padding: 12px 20px;
                                            font-size: 13px;
                                            color: #555;
                                            transition: all 0.2s ease;
                                        }

                                        .contact-form .choices__list--dropdown .choices__item--selectable.is-highlighted {
                                            background-color: #f0f3fb;
                                            color: #0162f4;
                                        }

                                        .contact-form .choices__list--dropdown .choices__item--selectable.is-selected {
                                            background-color: #0162f4;
                                            color: #fff;
                                        }

                                        .contact-form .choices__list--dropdown .choices__item--selectable::after {
                                            display: none;
                                        }

                                        /* Selected placeholder */
                                        .contact-form .choices__placeholder {
                                            opacity: 1;
                                            color: #666;
                                        }


                                        /* International Phone Input */
                                        .contact-form .iti {
                                            width: 100%;
                                            display: block;
                                        }

                                        .contact-form .iti input.form-control {
                                            width: 100%;
                                            height: 54px;
                                            padding-left: 100px !important;
                                            padding-right: 20px;
                                            border-radius: 10px !important;
                                            background-color: #f5f7fc;
                                            border: 1px solid #edf0f5;
                                            font-family: 'Poppins', sans-serif;
                                            font-size: 14px;
                                            color: #555;
                                            transition: all 0.3s ease;
                                        }

                                        .contact-form .iti input.form-control:focus {
                                            border-color: #25356f;
                                            box-shadow: 0 0 0 3px rgba(37, 53, 111, 0.07);
                                            outline: none;
                                        }

                                        /* Country selector */
                                        .contact-form .iti__country-container {
                                            padding-left: 10px;
                                        }

                                        .contact-form .iti__selected-country {
                                            border-radius: 50px 0 0 50px;
                                            padding: 0 10px;
                                            background: transparent;
                                        }

                                        .contact-form .iti__selected-country:hover {
                                            background: rgba(37, 53, 111, 0.05);
                                        }

                                        /* Country dropdown */
                                        .contact-form .iti__dropdown-content {
                                            border: 1px solid #edf0f5;
                                            border-radius: 14px;
                                            margin-top: 8px;
                                            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.10);
                                            font-family: 'Poppins', sans-serif;
                                            z-index: 9999;
                                        }

                                        .contact-form .iti__country {
                                            padding: 10px 15px;
                                            font-size: 13px;
                                        }

                                        .contact-form .iti__country:hover {
                                            background: #f0f3fb;
                                            color: #0162f4;
                                        }

                                        .contact-form .iti__country.iti__highlight {
                                            background: #f0f3fb;
                                        }

                                        .contact-form .iti__search-input {
                                            padding: 12px 15px;
                                            font-family: 'Poppins', sans-serif;
                                            border-radius: 8px;
                                            border: 1px solid #edf0f5;
                                            margin: 8px;
                                            width: calc(100% - 16px);
                                        }


                                </style>

                            </div>
                        </div>
                    </div>
                </div>
                <!-- Contact-form-box -->
            </div>
        </section>
        <!-- Contact-form-section -->

        <!-- Newsletter-section -->
        <section class="newsletter-section pt-min-100 pb-100 page-bg page-bg-2 page-bg-overlay">
            <div class="container position-relative" data-aos="fade-up" data-aos-duration="800">
                <div class="section-title section-title-white">
                    <h2>Subscribe For Newsletter</h2>
                    <p>Subscribe to our newsletter & stay updated</p>
                </div>
                <form class="newsletter-form">
                    <div class="form-group m-0 newsletter-form">
                        <input type="text" name="email" id="emails" class="form-control" placeholder="Enter Address*" required>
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
