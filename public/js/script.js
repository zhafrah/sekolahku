document.addEventListener("DOMContentLoaded", function () {
 // MENU NAVIGASI MOBILE
    const menuToggle = document.getElementById("menuToggle");
    const navMenu = document.getElementById("navMenu");

    if (menuToggle && navMenu) {
        menuToggle.addEventListener("click", function () {
            navMenu.classList.toggle("active");

            const isExpanded = navMenu.classList.contains("active");

            menuToggle.setAttribute("aria-expanded", isExpanded);
            menuToggle.innerHTML = isExpanded ? "✕" : "☰";
        });

        navMenu.querySelectorAll("a").forEach(function (link) {
            link.addEventListener("click", function () {
                navMenu.classList.remove("active");
                menuToggle.setAttribute("aria-expanded", "false");
                menuToggle.innerHTML = "☰";
            });
        });
    }

    // PILIH JENJANG SMA ATAU SMK
    const pilihanJenjang = document.querySelectorAll(
        'input[name="jenjang"]'
    );

    pilihanJenjang.forEach(function (input) {
        input.addEventListener("change", function () {
            if (this.checked) {
                window.location.href =
                    "/peta?jenjang=" + encodeURIComponent(this.value);
            }
        });
    });

    // ANIMASI SAAT BAGIAN HALAMAN MUNCUL
    const animatedElements = document.querySelectorAll(
        ".statistics, .features, .cta-section"
    );

    animatedElements.forEach(function (element) {
        element.classList.add("reveal-on-scroll");
    });

    if ("IntersectionObserver" in window) {
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add("is-visible");
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.15
        });

        animatedElements.forEach(function (element) {
            observer.observe(element);
        });
    } else {
        animatedElements.forEach(function (element) {
            element.classList.add("is-visible");
        });
    }

});