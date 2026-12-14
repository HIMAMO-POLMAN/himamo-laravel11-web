
document.addEventListener("DOMContentLoaded", function () {

    // =========================================
    // TOP NAVBAR HIMAMO
    // =========================================

    const navbarToggle = document.getElementById("topNavbarToggle");
    const navbarMenu = document.getElementById("topNavbarMenu");
    const dropdowns = document.querySelectorAll(".top-nav-dropdown");

    // BUKA / TUTUP MENU MOBILE
    if (navbarToggle && navbarMenu) {
        navbarToggle.addEventListener("click", function () {
            navbarMenu.classList.toggle("show");

            const icon = navbarToggle.querySelector("i");

            if (icon) {
                icon.classList.toggle("bx-menu");
                icon.classList.toggle("bx-x");
            }
        });
    }

    // DROPDOWN TENTANG KAMI
    dropdowns.forEach(function (dropdown) {
        const dropdownToggle = dropdown.querySelector(
            ".top-nav-dropdown-toggle"
        );

        if (dropdownToggle) {
            dropdownToggle.addEventListener("click", function (event) {
                event.preventDefault();

                dropdown.classList.toggle("open");
            });
        }
    });

    // TUTUP MENU MOBILE SETELAH LINK DIPILIH
    document.querySelectorAll(
        ".top-navbar-menu .top-nav-link"
    ).forEach(function (link) {

        link.addEventListener("click", function () {

            // Jangan tutup menu ketika dropdown diklik
            if (link.classList.contains("top-nav-dropdown-toggle")) {
                return;
            }

            if (navbarMenu) {
                navbarMenu.classList.remove("show");
            }

            if (navbarToggle) {
                const icon = navbarToggle.querySelector("i");

                if (icon) {
                    icon.classList.add("bx-menu");
                    icon.classList.remove("bx-x");
                }
            }

            dropdowns.forEach(function (dropdown) {
                dropdown.classList.remove("open");
            });
        });
    });

    // =========================================
    // ACTIVE NAVBAR BERDASARKAN SECTION
    // =========================================

    const sectionLinks = document.querySelectorAll(
        ".top-navbar-menu a[data-section]"
    );

    const sections = document.querySelectorAll(
        "#home, #history, #about, #leader, #division, #ae-informasi, #ae-pustaka, #kalender-kegiatan"
    );

    if ("IntersectionObserver" in window) {
        const sectionObserver = new IntersectionObserver(
            function (entries) {

                entries.forEach(function (entry) {

                    if (entry.isIntersecting) {
                        const sectionId = entry.target.id;

                        sectionLinks.forEach(function (link) {
                            link.classList.toggle(
                                "active",
                                link.dataset.section === sectionId
                            );
                        });
                    }

                });

            },
            {
                rootMargin: "-30% 0px -60% 0px",
                threshold: 0
            }
        );

        sections.forEach(function (section) {
            sectionObserver.observe(section);
        });
    }

    // =========================================
    // GSAP ANIMATION
    // =========================================

    if (typeof gsap !== "undefined" &&
        typeof ScrollTrigger !== "undefined") {

        gsap.registerPlugin(ScrollTrigger);

        var wideScreen = window.matchMedia("(min-width: 800px)");

        gsap.utils.toArray(".gs_reveal").forEach(function (elem) {

            if (wideScreen.matches) {
                hide(elem);
            } else {
                unhide(elem);
            }

            ScrollTrigger.matchMedia({

                // DESKTOP
                "(min-width: 800px)": function () {

                    ScrollTrigger.create({
                        trigger: elem,

                        onEnter: function () {
                            animateFrom(elem);
                        },

                        onEnterBack: function () {
                            animateFrom(elem, -1);
                        },

                        onLeave: function () {
                            hide(elem);
                        }
                    });

                },

                // MOBILE
                "(max-width: 799px)": function () {

                    ScrollTrigger.saveStyles(
                        ".gs_reveal_fromLeft, .gs_reveal_fromRight, .gs_reveal"
                    );

                },

                // ALL SCREEN
                "all": function () {
                    // Tidak ada aksi tambahan
                }

            });

        });
    }

    // =========================================
    // TOMBOL KEMBALI KE ATAS
    // =========================================

    const mybutton = document.getElementById("myBtn");

    if (mybutton) {
        mybutton.style.display = "none";
    }

    // =========================================
    // OWL CAROUSEL
    // =========================================

    if (typeof $ !== "undefined" && $.fn.owlCarousel) {

        $(document).ready(function () {

            $(".owl-one").owlCarousel({
                autoplay: false,
                margin: 30,
                loop: true,
                nav: true,
                touchDrag: true,
                navText: [
                    "<i class='bx bxs-chevron-left-circle'></i>",
                    "<i class='bx bxs-chevron-right-circle'></i>"
                ],
                autoplaySpeed: 1000,
                dots: false,
                responsiveClass: true,
                responsive: {
                    0: {
                        items: 1,
                        center: true,
                        stagePadding: 10,
                        singleItem: true
                    },
                    600: {
                        items: 1,
                        center: true,
                        stagePadding: 10
                    },
                    1000: {
                        items: 2,
                        rtl: false,
                        stagePadding: 0
                    }
                }
            });

            // FEATURED CAROUSEL
            var featuredItems = $(".featured-carousel .item").length;

            $(".featured-carousel").owlCarousel({
                loop: featuredItems > 1,
                touchDrag: true,
                autoplay: false,
                autoplaySpeed: 5000,
                dots: false,
                responsiveClass: true,
                navText: [
                    "<i class='bx bxs-chevron-left-circle'></i>",
                    "<i class='bx bxs-chevron-right-circle'></i>"
                ],
                nav: true,
                responsive: {
                    0: {
                        items: 1,
                        center: true,
                        stagePadding: 10,
                        margin: 30,
                        singleItem: true
                    },
                    600: {
                        items: 1,
                        center: true,
                        stagePadding: 5
                    },
                    1000: {
                        items: 2,
                        rtl: true,
                        stagePadding: 0,
                        margin: 30
                    }
                }
            });

            // TESTIMONY CAROUSEL
            $(".carousel-testimony").owlCarousel({
                center: true,
                loop: true,
                autoplay: false,
                autoplaySpeed: 2000,
                items: 1,
                margin: 30,
                stagePadding: 0,
                nav: false,
                dots: true,
                responsive: {
                    0: {
                        items: 1
                    },
                    600: {
                        items: 1
                    },
                    1000: {
                        items: 3
                    }
                }
            });

        });
    }

    // =========================================
    // SCROLLING HEADER DAN TOMBOL KE ATAS
    // =========================================

    window.addEventListener("scroll", function () {

        const scroll = window.scrollY;
        const header = document.getElementById("header");

        // TOMBOL KEMBALI KE ATAS
        if (scroll > 20) {

            if (mybutton) {
                mybutton.style.display = "block";
            }

            if (header) {
                header.classList.add("bg-light");
            }

        } else {

            if (mybutton) {
                mybutton.style.display = "none";
            }

            if (header) {
                header.classList.remove("bg-light");
            }
        }

    });

    // =========================================
    // COUNTER UP
    // =========================================

    const counters = document.querySelectorAll(".value");
    const speed = 1000;

    counters.forEach(function (counter) {

        const animate = function () {

            const value = Number(counter.getAttribute("count"));
            const data = Number(counter.innerText);

            const time = value / speed;

            if (data < value) {
                counter.innerText = Math.ceil(data + time);
                setTimeout(animate, 1);
            } else {
                counter.innerText = value;
            }

        };

        animate();

    });

});


// =========================================
// FUNGSI GLOBAL
// =========================================

// TOMBOL KEMBALI KE ATAS
function topFunction() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
}

// PRELOADER
function load() {
    const loading = document.getElementById("loading");

    if (loading) {
        setTimeout(function () {
            loading.style.display = "none";
        }, 1500);
    }
}

// =========================================
// GSAP HELPER FUNCTIONS
// =========================================

function animateFrom(elem, direction) {

    direction = direction || 1;

    var x = 0;
    var y = direction * 100;

    if (elem.classList.contains("gs_reveal_fromLeft")) {
        x = -100;
        y = 0;

    } else if (elem.classList.contains("gs_reveal_fromRight")) {
        x = 100;
        y = 0;
    }

    gsap.fromTo(
        elem,
        {
            x: x,
            y: y,
            autoAlpha: 0
        },
        {
            duration: 1.5,
            x: 0,
            y: 0,
            autoAlpha: 1,
            ease: "expo",
            overwrite: "auto"
        }
    );
}

function hide(elem) {
    gsap.set(elem, {
        autoAlpha: 0
    });
}

function unhide(elem) {
    gsap.set(elem, {
        autoAlpha: 1
    });
}
