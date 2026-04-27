<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!--====== NAVBAR NINE PART START ======-->
<section class="navbar-area navbar-nine">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <nav class="navbar navbar-expand-lg">
                    <a class="navbar-brand" href="index.php">
                        <img src="assets/images/header/Kural_Technologies_Logo.png" alt="Logo" style="height: 80px; width: auto; object-fit: contain;" />
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNine"
                        aria-controls="navbarNine" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="toggler-icon"></span>
                        <span class="toggler-icon"></span>
                        <span class="toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse sub-menu-bar" id="navbarNine">
                        <ul class="navbar-nav ms-auto">
                            <li class="nav-item">
                                <a class="<?php echo ($current_page == 'index.php') ? 'page-scroll active' : ''; ?>" 
                                   href="<?php echo ($current_page == 'index.php') ? '#hero-area' : 'index.php'; ?>">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="<?php echo ($current_page == 'index.php') ? 'page-scroll' : ''; ?>" 
                                   href="<?php echo ($current_page == 'index.php') ? '#products' : 'index.php#products'; ?>">Products</a>
                            </li>
                            <li class="nav-item">
                                <a class="<?php echo ($current_page == 'index.php') ? 'page-scroll' : ''; ?>" 
                                   href="<?php echo ($current_page == 'index.php') ? '#contact' : 'index.php#contact'; ?>">Contact</a>
                            </li>
                        </ul>
                    </div>

                    <div class="navbar-btn d-none d-lg-inline-block">
                        <a class="menu-bar" href="#side-menu-left"><i class="lni lni-menu"></i></a>
                    </div>
                </nav>
            </div>
        </div>
    </div>
</section>
<!--====== NAVBAR NINE PART ENDS ======-->

<!--====== SIDEBAR PART START ======-->
<div class="sidebar-left">
    <div class="sidebar-close">
        <a class="close" href="#close"><i class="lni lni-close"></i></a>
    </div>
    <div class="sidebar-content">
        <div class="sidebar-logo">
            <a href="index.php"><img src="assets/images/header/Kural_Technologies_Logo.png" alt="Logo" style="height: 80px; width: auto; object-fit: contain;" /></a>
        </div>
        <p class="text">Professional hardware fitting and software solutions for your business. Expert installation of CCTV, RAM, and more.</p>
        <div class="sidebar-menu">
            <h5 class="menu-title">Quick Links</h5>
            <ul>
                <li><a href="index.php">About Us</a></li>
                <li><a href="index.php#products">Our Services</a></li>
                <li><a href="index.php#contact">Contact Us</a></li>
            </ul>
        </div>
        <div class="sidebar-social align-items-center justify-content-center">
            <h5 class="social-title">Follow Us On</h5>
            <ul>
                <li><a href="javascript:void(0)"><i class="lni lni-facebook-filled"></i></a></li>
                <li><a href="javascript:void(0)"><i class="lni lni-twitter-original"></i></a></li>
                <li><a href="javascript:void(0)"><i class="lni lni-instagram-filled"></i></a></li>
                <li><a href="javascript:void(0)"><i class="lni lni-linkedin-original"></i></a></li>
            </ul>
        </div>
    </div>
</div>
<div class="overlay-left"></div>
<!--====== SIDEBAR PART ENDS ======-->
