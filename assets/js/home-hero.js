// Home page - hero content slider (background stays fixed)
(function () {
    "use strict";
    if (typeof Swiper === "undefined") { return; }

    var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    // Keep hidden slides out of keyboard and screen reader focus
    function syncSlides(swiper) {
        Array.prototype.forEach.call(swiper.slides, function (slide, i) {
            slide.inert = i !== swiper.activeIndex;
        });
    }

    new Swiper(".hero-swiper", {
        effect: "fade",
        fadeEffect: { crossFade: true },
        speed: reduceMotion ? 0 : 700,
        rewind: true,
        autoplay: reduceMotion ? false : { delay: 5000, disableOnInteraction: false, pauseOnMouseEnter: true },
        keyboard: { enabled: true, onlyInViewport: true },
        pagination: { el: ".hero-swiper .swiper-pagination", clickable: true },
        on: { init: syncSlides, slideChange: syncSlides }
    });
}());
