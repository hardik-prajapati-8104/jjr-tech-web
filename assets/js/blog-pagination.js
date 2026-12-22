/*==============================================================*/
// Blogs - Bootstrap pagination without page reload
/*==============================================================*/
(function () {
    "use strict";

    var list = document.getElementById("blogList");
    if (!list) { return; }

    var pager = document.getElementById("blogPagination");
    if (!pager) { return; }

    var items = list.querySelectorAll(".blog-page-item");
    var count = document.getElementById("blogCount");
    var perPage = parseInt(list.getAttribute("data-per-page"), 10) || 6;
    var total = Math.ceil(items.length / perPage);

    function pageFromUrl() {
        var p = parseInt(new URLSearchParams(window.location.search).get("page"), 10) || 1;
        return Math.min(Math.max(p, 1), total);
    }

    var current = pageFromUrl();

    function show(page) {
        current = page;
        var start = (page - 1) * perPage;
        var end = Math.min(start + perPage, items.length);

        items.forEach(function (item, i) {
            var visible = i >= start && i < end;
            item.hidden = !visible;
            item.classList.remove("insight-in");
            if (visible) {
                void item.offsetWidth; // restart the animation
                item.classList.add("insight-in");
            }
        });

        pager.querySelectorAll(".page-item").forEach(function (li) {
            var link = li.querySelector(".page-link");
            var step = parseInt(li.getAttribute("data-step"), 10);

            if (step) {
                var target = current + step;
                var off = target < 1 || target > total;
                li.classList.toggle("disabled", off);
                link.setAttribute("aria-disabled", off);
                link.setAttribute("href", "blogs.php?page=" + Math.min(Math.max(target, 1), total));
            } else {
                var active = parseInt(li.getAttribute("data-page"), 10) === current;
                li.classList.toggle("active", active);
                if (active) { link.setAttribute("aria-current", "page"); }
                else { link.removeAttribute("aria-current"); }
            }
        });

        if (count) {
            count.textContent = "Showing " + (start + 1) + "–" + end + " of " + items.length + " articles";
        }
    }

    function scrollToSection() {
        var header = document.querySelector(".fixed-top");
        var offset = header ? header.offsetHeight : 100;
        var top = list.getBoundingClientRect().top + window.pageYOffset - offset - 20;
        window.scrollTo({ top: top, behavior: "smooth" });
    }

    pager.addEventListener("click", function (e) {
        var link = e.target.closest(".page-link");
        if (!link || e.ctrlKey || e.metaKey || e.shiftKey) { return; }
        e.preventDefault(); // no page refresh

        var page = parseInt(new URL(link.href).searchParams.get("page"), 10);
        if (link.parentElement.classList.contains("disabled") || page === current) { return; }

        show(page);
        window.history.pushState(null, "", "?page=" + page);
        scrollToSection();
    });

    // Browser Back / Forward buttons
    window.addEventListener("popstate", function () { show(pageFromUrl()); });

    show(current);
}());
