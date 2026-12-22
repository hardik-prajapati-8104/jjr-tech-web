/*==============================================================*/
// Services - Bootstrap pagination without page reload
/*==============================================================*/
(function () {
    "use strict";

    var list = document.getElementById("serviceList");
    var pager = document.getElementById("servicePagination");
    if (!list || !pager) { return; }

    var items = Array.prototype.slice.call(list.querySelectorAll(".service-page-item"));
    var perPage = parseInt(list.getAttribute("data-per-page"), 10) || 6;
    var totalPages = Math.ceil(items.length / perPage);
    var current = 1;

    if (totalPages <= 1) { return; }

    function li(label, page, opts) {
        opts = opts || {};
        var item = document.createElement("li");
        item.className = "page-item" + (opts.disabled ? " disabled" : "") + (opts.active ? " active" : "");
        var a = document.createElement("a");
        a.className = "page-link";
        a.href = "#our-services";
        a.innerHTML = label;
        if (opts.aria) { a.setAttribute("aria-label", opts.aria); }
        if (opts.active) { a.setAttribute("aria-current", "page"); }
        if (opts.disabled) { a.setAttribute("tabindex", "-1"); a.setAttribute("aria-disabled", "true"); }
        a.addEventListener("click", function (e) {
            e.preventDefault();               // no page refresh / no hash jump
            if (!opts.disabled && page !== current) { show(page, true); }
        });
        item.appendChild(a);
        return item;
    }

    function renderPager() {
        pager.innerHTML = "";
        pager.appendChild(li('<i class="icofont-rounded-left"></i>', current - 1, { disabled: current === 1, aria: "Previous" }));
        for (var i = 1; i <= totalPages; i++) {
            pager.appendChild(li(String(i), i, { active: i === current, aria: "Page " + i }));
        }
        pager.appendChild(li('<i class="icofont-rounded-right"></i>', current + 1, { disabled: current === totalPages, aria: "Next" }));
    }

    function show(page, scroll) {
        current = page;
        var start = (page - 1) * perPage;
        var end = start + perPage;
        items.forEach(function (item, i) {
            var visible = i >= start && i < end;
            item.hidden = !visible;
            item.classList.remove("service-fade-in");
            if (visible) {
                void item.offsetWidth;        // restart the animation
                item.style.animationDelay = ((i - start) * 70) + "ms";
                item.classList.add("service-fade-in");
            }
        });
        renderPager();
        if (scroll) {
            var section = document.getElementById("our-services");
            var top = section.getBoundingClientRect().top + window.pageYOffset - 100;
            window.scrollTo({ top: top, behavior: "smooth" });
        }
    }

    show(1, false);
}());
