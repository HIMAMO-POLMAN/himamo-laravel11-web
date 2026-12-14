
document.addEventListener("DOMContentLoaded", function () {

    // =========================================
    // TOP NAVBAR
    // =========================================

    const navbarToggle = document.getElementById("topNavbarToggle");
    const navbarMenu = document.getElementById("topNavbarMenu");
    const dropdowns = document.querySelectorAll(".top-nav-dropdown");

    // Toggle menu mobile
    if (navbarToggle && navbarMenu) {
        navbarToggle.addEventListener("click", function () {
            navbarMenu.classList.toggle("menu-open");

            const icon = navbarToggle.querySelector("i");

            if (icon) {
                icon.classList.toggle("bx-menu");
                icon.classList.toggle("bx-x");
            }
        });
    }

    
   
    // =========================================
    // MULTILEVEL DROPDOWN TENTANG KAMI
    // =========================================

    const isMobile = window.matchMedia("(max-width: 989px)");

    dropdowns.forEach(function (dropdown) {

        const dropdownToggle = dropdown.querySelector(
            ":scope > .top-nav-dropdown-toggle"
        );

        if (!dropdownToggle) return;

        dropdownToggle.addEventListener("click", function (event) {

            // Desktop menggunakan hover, bukan klik
            if (!isMobile.matches) {
                event.preventDefault();
                return;
            }

            // Mobile menggunakan klik
            event.preventDefault();
            event.stopPropagation();

            const parentMenu = dropdown.parentElement;

            if (parentMenu) {
                parentMenu.querySelectorAll(
                    ":scope > .top-nav-dropdown.open"
                ).forEach(function (otherDropdown) {

                    if (otherDropdown !== dropdown) {
                        otherDropdown.classList.remove("open");
                    }

                });
            }

            dropdown.classList.toggle("open");

        });

    });


    // Tutup menu setelah link diklik
    document.querySelectorAll(
        ".top-navbar-menu .top-nav-link"
    ).forEach(function (link) {

        link.addEventListener("click", function () {

            if (link.classList.contains("top-nav-dropdown-toggle")) {
                return;
            }

            if (navbarMenu) {
                navbarMenu.classList.remove("menu-open");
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

    const sectionIds = [
        "home",
        "history",
        "about",
        "leader",
        "division",
        "ae-informasi",
        "ae-pustaka",
        "kalender-kegiatan"
    ];

    const sections = document.querySelectorAll(
        sectionIds.map(function (id) {
            return "#" + id;
        }).join(", ")
    );

    if ("IntersectionObserver" in window && sections.length > 0) {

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

    if (
        typeof gsap !== "undefined" &&
        typeof ScrollTrigger !== "undefined"
    ) {

        gsap.registerPlugin(ScrollTrigger);

        const wideScreen = window.matchMedia(
            "(min-width: 800px)"
        );

        gsap.utils.toArray(".gs_reveal").forEach(function (elem) {

            if (wideScreen.matches) {
                hide(elem);
            } else {
                unhide(elem);
            }

            ScrollTrigger.matchMedia({

                // Desktop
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

                // Mobile
                "(max-width: 799px)": function () {
                    ScrollTrigger.saveStyles(
                        ".gs_reveal_fromLeft, .gs_reveal_fromRight, .gs_reveal"
                    );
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

    if (
        typeof $ !== "undefined" &&
        $.fn.owlCarousel
    ) {

        // Owl One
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

        // Featured Carousel
        const featuredItems = $(".featured-carousel .item").length;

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

        // Carousel Testimony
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

    }

    // =========================================
    // SCROLL HEADER
    // =========================================

    window.addEventListener("scroll", function () {

        const scroll = window.scrollY;
        const header = document.getElementById("header");

        if (header) {
            header.classList.toggle("navbar-scrolled", scroll > 20);
        }

        if (mybutton) {
            mybutton.style.display = scroll > 20 ? "block" : "none";
        }

    });

    // =========================================
    // COUNTER UP
    // =========================================

    const counters = document.querySelectorAll(".value");
    const speed = 1000;

    counters.forEach(function (counter) {

        const animate = function () {

            const value = Number(
                counter.getAttribute("count")
            );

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
// GLOBAL FUNCTIONS
// =========================================

// Tombol kembali ke atas
function topFunction() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
}


// Preloader
function load() {

    const loading = document.getElementById("loading");

    if (loading) {

        setTimeout(function () {
            loading.style.display = "none";
        }, 1500);

    }

}


// GSAP Animation
function animateFrom(elem, direction) {

    direction = direction || 1;

    let x = 0;
    let y = direction * 100;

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


// Hide element
function hide(elem) {

    gsap.set(elem, {
        autoAlpha: 0
    });

}


// Show element
function unhide(elem) {

    gsap.set(elem, {
        autoAlpha: 1
    });

}
