<!-- Start Footer Area -->
<footer class="footer-area footer-eleven">
    <div class="footer-top">
        <div class="container">
            <div class="inner-content">
                <div class="row">
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="footer-widget f-about">
                            <div class="logo">
                                <a href="index.php">
                                    <img src="assets/images/header/Kural_Technologies_Logo.png" alt="#" class="img-fluid" style="height: 120px; width: auto; object-fit: contain;" />
                                </a>
                            </div>
                            <p>
                                Providing professional hardware fitting and software integration
                                products for the modern business.
                            </p>
                            <p class="copyright-text">
                                <span>© 2024 Kural Technologies.</span>
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 col-12">
                        <div class="footer-widget f-link">
                            <h5>Solutions</h5>
                            <ul>
                                <li><a href="javascript:void(0)">Marketing</a></li>
                                <li><a href="javascript:void(0)">Analytics</a></li>
                                <li><a href="javascript:void(0)">Commerce</a></li>
                                <li><a href="javascript:void(0)">Insights</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 col-12">
                        <div class="footer-widget f-link">
                            <h5>Support</h5>
                            <ul>
                                <li><a href="javascript:void(0)">Documentation</a></li>
                                <li><a href="javascript:void(0)">Guides</a></li>
                                <li><a href="javascript:void(0)">API Status</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="footer-widget newsletter">
                            <h5>Subscribe</h5>
                            <p>Subscribe to our newsletter for the latest updates</p>
                            <form action="#" method="get" target="_blank" class="newsletter-form">
                                <input name="EMAIL" placeholder="Email address" required="required" type="email" />
                                <div class="button">
                                    <button class="sub-btn">
                                        <i class="lni lni-envelope"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<a href="#" class="scroll-top btn-hover">
    <i class="lni lni-chevron-up"></i>
</a>

<script src="assets/js/glightbox.min.js"></script>
<script src="assets/js/main.js"></script>
<script src="assets/js/tiny-slider.js"></script>

<script>
    // ===== Custom Navbar Toggle Logic (Replacing Bootstrap)
    let navbarToggler = document.querySelector(".navbar-toggler");
    let navbarCollapse = document.querySelector(".navbar-collapse");

    if (navbarToggler && navbarCollapse) {
        navbarToggler.addEventListener("click", function (e) {
            e.stopPropagation();
            navbarToggler.classList.toggle("active");
            navbarCollapse.classList.toggle("show");
        });

        // ===== Close Navbar when a link is clicked (Mobile)
        let navLinks = document.querySelectorAll(".navbar-nav a");
        navLinks.forEach(link => {
            link.addEventListener("click", function () {
                navbarToggler.classList.remove("active");
                navbarCollapse.classList.remove("show");
            });
        });

        // ===== Close Navbar when clicking outside
        document.addEventListener("click", function (e) {
            if (navbarCollapse.classList.contains("show") && !navbarCollapse.contains(e.target) && !navbarToggler.contains(e.target)) {
                navbarToggler.classList.remove("active");
                navbarCollapse.classList.remove("show");
            }
        });
    }

    // ===== Custom Tab Logic
    let tabButtons = document.querySelectorAll('[data-bs-toggle="tab"]');
    tabButtons.forEach(button => {
        button.addEventListener("click", function (e) {
            e.preventDefault();
            let nav = button.closest(".nav-tabs");
            nav.querySelectorAll(".nav-link").forEach(btn => btn.classList.remove("active"));
            button.classList.add("active");
            let targetId = button.getAttribute("data-bs-target");
            let targetPane = document.querySelector(targetId);
            if (targetPane) {
                let tabContent = targetPane.parentElement;
                tabContent.querySelectorAll(".tab-pane").forEach(pane => {
                    pane.classList.remove("show");
                    pane.classList.remove("active");
                });
                targetPane.classList.add("active");
                setTimeout(() => targetPane.classList.add("show"), 10);
            }
        });
    });

    // ==== Sidebar Left Toggle
    let sidebarLeft = document.querySelector(".sidebar-left");
    let overlayLeft = document.querySelector(".overlay-left");
    let sidebarClose = document.querySelector(".sidebar-close .close");
    let sideMenuLeft = document.querySelector(".navbar-nine .menu-bar");

    if (sideMenuLeft) {
        sideMenuLeft.addEventListener("click", function () {
            sidebarLeft.classList.add("open");
            overlayLeft.classList.add("open");
        });
    }

    if (overlayLeft) {
        overlayLeft.addEventListener("click", function () {
            if (sidebarLeft) sidebarLeft.classList.remove("open");
            overlayLeft.classList.remove("open");
        });
    }

    if (sidebarClose) {
        sidebarClose.addEventListener("click", function () {
            if (sidebarLeft) sidebarLeft.classList.remove("open");
            if (overlayLeft) overlayLeft.classList.remove("open");
        });
    }
</script>
