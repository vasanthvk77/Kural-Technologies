<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Product Details | Kural Technologies</title>
    <link rel="shortcut icon" href="assets/images/header/Kural_Technologies_Logo.png" type="image/png" />
    <link rel="stylesheet" href="assets/css/lineicons.css" />
    <link rel="stylesheet" href="style.css" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');

        :root {
            --primary-color: #3884ff;
            --text-dark: #0f172a;
            --text-muted: #475569;
            --bg-white: #ffffff;
            --section-bg: #f8fafc;
        }

        body {
            background-color: var(--bg-white);
            color: var(--text-dark);
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        .navbar-nine {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #f1f5f9;
            padding: 15px 0;
        }

        .product-hero {
            padding: 100px 0 60px;
            text-align: center;
        }

        .product-hero .tag {
            background: #eff6ff;
            color: var(--primary-color);
            padding: 6px 16px;
            border-radius: 100px;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 20px;
            display: inline-block;
        }

        .product-hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            margin-bottom: 24px;
            color: var(--text-dark);
            line-height: 1.2;
        }

        .product-hero p {
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto;
            line-height: 1.7;
            color: var(--text-muted);
        }

        .hero-image-wrapper {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .hero-image-wrapper img {
            width: 100%;
            height: 600px;
            object-fit: cover;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        }

        .content-section {
            padding: 80px 0;
        }

        .feature-row {
            margin-bottom: 100px;
        }

        .feature-image img {
            width: 100%;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        .feature-text {
            padding: 40px;
        }

        .feature-item h2 {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 25px;
            color: var(--text-dark);
            line-height: 1.3;
        }

        .bullet-list {
            list-style: none;
            padding: 0;
            margin-bottom: 30px;
        }

        .bullet-list li {
            position: relative;
            padding-left: 28px;
            margin-bottom: 15px;
            font-size: 1.1rem;
            color: var(--text-muted);
            line-height: 1.6;
        }

        .bullet-list li::before {
            content: "";
            position: absolute;
            left: 0;
            top: 10px;
            width: 10px;
            height: 10px;
            background: var(--primary-color);
            border-radius: 50%;
        }

        .benefit-card {
            background: var(--section-bg);
            padding: 25px;
            border-radius: 12px;
            border-left: 4px solid var(--primary-color);
        }

        .benefit-card h4 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--text-dark);
        }

        .benefit-card p {
            margin: 0;
            color: var(--text-muted);
            font-size: 1rem;
        }

        .back-nav {
            margin-bottom: 30px;
        }

        /* ===== Breadcrumb styling ===== */
        .breadcrumb-wrapper {
            background: #f8fafc;
            padding: 15px 0;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .breadcrumb {
            display: flex;
            list-style: none;
            padding: 0;
            margin: 0;
            font-size: 0.95rem;
            font-weight: 500;
        }

        .breadcrumb-item + .breadcrumb-item::before {
            content: "\e963"; /* LineIcons Chevron Right */
            font-family: 'lineicons';
            margin: 0 12px;
            color: #94a3b8;
            font-size: 0.8rem;
        }

        .breadcrumb-item a {
            color: var(--text-muted);
            text-decoration: none;
            transition: color 0.2s;
        }

        .breadcrumb-item a:hover {
            color: var(--primary-color);
        }

        .breadcrumb-item.active {
            color: var(--text-dark);
            font-weight: 600;
        }

        @media (max-width: 991px) {
            .product-hero h1 { font-size: 2.5rem; }
            .hero-image-wrapper img { height: 400px; }
            .breadcrumb-wrapper { padding: 12px 0; }
        }
    </style>
</head>

<body>
    <?php include 'navbar.php'; ?>

    <!-- Breadcrumb -->
    <div class="breadcrumb-wrapper">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb" id="dynamic-breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="index.php#products">Products</a></li>
                    <li class="breadcrumb-item active" id="breadcrumb-current" aria-current="page">Loading...</li>
                </ol>
            </nav>
        </div>
    </div>

    <div id="product-details-container">
        <!-- Loader / Placeholder -->
    </div>

    <?php include 'footer.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const productId = urlParams.get('id');

            fetch('assets/data/products_page.json')
                .then(response => response.json())
                .then(data => {
                    const product = data.productsData.find(p => p.id === productId);
                    if (product) {
                        renderProduct(product);
                    } else {
                        window.location.href = 'index.php';
                    }
                });
        });

        function renderProduct(product) {
            document.getElementById('breadcrumb-current').textContent = product.shortLabel || product.fullTitle;
            const container = document.getElementById('product-details-container');
            
            let featuresHtml = '';
            if (product.detailedFeatures) {
                product.detailedFeatures.forEach((feature, index) => {
                    const isEven = index % 2 === 0;
                    const flexClass = isEven ? '' : 'flex-row-reverse';
                    
                    let pointsHtml = feature.points.map(p => `<li>${p}</li>`).join('');
                    let benefitHtml = feature.benefit ? `
                        <div class="benefit-card mt-4">
                            <h4>Benefit:</h4>
                            <p>${feature.benefit}</p>
                        </div>
                    ` : '';

                    featuresHtml += `
                        <div class="row align-items-center feature-row ${flexClass}">
                            <div class="col-lg-6 feature-image">
                                <img src="${feature.image || 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&q=80&w=800&h=600'}" alt="${feature.title}">
                            </div>
                            <div class="col-lg-6 feature-text">
                                <div class="feature-item">
                                    <h2>${feature.title}</h2>
                                    <ul class="bullet-list">
                                        ${pointsHtml}
                                    </ul>
                                    ${benefitHtml}
                                </div>
                            </div>
                        </div>
                    `;
                });
            }

            container.innerHTML = `
                <section class="product-hero">
                    <div class="container">
                        <span class="tag">${product.category || 'Product'}</span>
                        <h1>${product.fullTitle}</h1>
                        <p>${product.description}</p>
                    </div>
                </section>

                <div class="hero-image-wrapper">
                    <img src="${product.images.primary}" onerror="this.src='https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&q=80&w=1200&h=600'" alt="${product.productName}">
                </div>

                <section class="content-section">
                    <div class="container">
                        ${featuresHtml}
                    </div>
                </section>
            `;
        }
    </script>
</body>
</html>
