// Home page - Our Services slider
(function () {
    "use strict";
    if (typeof Swiper === "undefined") { return; }

    var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    new Swiper(".services-swiper", {
        slidesPerView: 1,
        spaceBetween: 24,
        speed: 600,
        watchOverflow: true,
        autoplay: reduceMotion ? false : { delay: 4000, disableOnInteraction: false, pauseOnMouseEnter: true },
        keyboard: { enabled: true, onlyInViewport: true },
        pagination: { el: ".services-swiper .swiper-pagination", clickable: true },
        breakpoints: {
            768: { slidesPerView: 2 },
            992: { slidesPerView: 3 }
        }
    });
}());
