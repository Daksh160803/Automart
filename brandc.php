<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blackcat - Premium Car Accessories | Automart</title>
    <link rel="stylesheet" href="style.css?v=<?= time(); ?>">
    <link rel="stylesheet" href="brand.css?v=<?= time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navigation (same as index.php) -->
    <nav class="navbar" id="navbar">
        <div class="container">
            <div class="logo">
                <img src="images/automartlogo1.png" alt="Automart Logo" class="logo-image">
                <span class="logo-text">AUTO<span class="highlight">MART</span></span>
            </div>
            <ul class="nav-links">
                <li><a href="index.php#home">Home</a></li>
                <li><a href="index.php#products">Products</a></li>
                <li><a href="index.php#brands">Brands</a></li>
                <li><a href="index.php#services">Services</a></li>
                <li><a href="index.php#contact">Contact</a></li>
            </ul>
            <div class="nav-actions">
                <a href="https://instagram.com/automart.ggn" target="_blank" class="nav-instagram">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="tel:9810762225" class="nav-phone">
                    <i class="fas fa-phone"></i>
                </a>
            </div>
            <div class="mobile-menu-toggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- Brand Hero Banner -->
    <section class="brand-hero">
        <div class="brand-hero-bg"></div>
        <div class="brand-hero-overlay"></div>
        <div class="container">
            <div class="brand-hero-content">
                <a href="index.php#brands" class="back-link">
                    <i class="fas fa-arrow-left"></i>
                    Back to Brands
                </a>
                <div class="brand-hero-logo-wrap">
                    <img src="images/blackcat.png" alt="Blackcat Logo" class="brand-hero-logo">
                </div>
                <h1 class="brand-hero-title">BLACKCAT</h1>
                <p class="brand-hero-subtitle">Premium Automotive Accessories — Engineered for Performance</p>
                <div class="brand-hero-tags">
                    <span><i class="fas fa-check-circle"></i> Genuine Products</span>
                    <span><i class="fas fa-check-circle"></i> Warranty Included</span>
                    <span><i class="fas fa-check-circle"></i> Expert Installation Available</span>
                </div>
            </div>
        </div>
        <div class="brand-hero-scroll">
            <div class="mouse"><div class="wheel"></div></div>
        </div>
    </section>

    <!-- Category Nav Pills -->
    <div class="category-sticky-nav" id="catNav">
        <div class="container">
            <div class="cat-nav-inner">
                <a href="#led-bulbs" class="cat-nav-pill active">
                    <i class="fas fa-lightbulb"></i> LED Bulbs
                </a>
                <a href="#foglights" class="cat-nav-pill">
                    <i class="fas fa-car"></i> Fog Lights
                </a>
                <a href="#mobile-chargers" class="cat-nav-pill">
                    <i class="fas fa-bolt"></i> Mobile Chargers
                </a>
                <a href="#tyre-inflators" class="cat-nav-pill">
                    <i class="fas fa-circle-notch"></i> Tyre Inflators
                </a>
            </div>
        </div>
    </div>

    <?php
    $sections = [
        [
            'id'          => 'led-bulbs',
            'label'       => 'LIGHTING',
            'title'       => 'LED Bulbs',
            'description' => 'Upgrade your headlights and interior with Blackcat\'s premium LED technology. Brighter, longer-lasting, and energy-efficient.',
            'icon'        => 'fa-lightbulb',
            'products'    => [
                ['name' => 'Sample Product 1', 'subtitle' => 'H4 LED Headlight Bulb', 'image' => 'images/product-1.jpg', 'badge' => 'BESTSELLER'],
                ['name' => 'Sample Product 2', 'subtitle' => 'H7 Ultra White LED', 'image' => 'images/product-2.jpg', 'badge' => 'NEW'],
                ['name' => 'Sample Product 3', 'subtitle' => 'H11 Fog LED Bulb', 'image' => 'images/product-3.jpg', 'badge' => ''],
                ['name' => 'Sample Product 4', 'subtitle' => 'Interior LED Kit', 'image' => 'images/product-4.jpg', 'badge' => 'HOT'],
            ]
        ],
        [
            'id'          => 'foglights',
            'label'       => 'VISIBILITY',
            'title'       => 'Fog Lights',
            'description' => 'Cut through rain, fog, and low-visibility conditions with Blackcat\'s high-performance fog light assemblies.',
            'icon'        => 'fa-car',
            'products'    => [
                ['name' => 'Sample Product 1', 'subtitle' => 'Round Fog Lamp Set', 'image' => 'images/product-5.jpg', 'badge' => 'PREMIUM'],
                ['name' => 'Sample Product 2', 'subtitle' => 'DRL Fog Light Combo', 'image' => 'images/product-6.jpg', 'badge' => ''],
                ['name' => 'Sample Product 3', 'subtitle' => 'Universal Fog Kit', 'image' => 'images/product-7.jpg', 'badge' => 'NEW'],
                ['name' => 'Sample Product 4', 'subtitle' => 'LED Bar Fog Light', 'image' => 'images/product-8.jpg', 'badge' => 'HOT'],
            ]
        ],
        [
            'id'          => 'mobile-chargers',
            'label'       => 'TECH',
            'title'       => 'Mobile Chargers',
            'description' => 'Fast-charge your devices on the go with Blackcat\'s smart USB car chargers — compatible with all vehicles.',
            'icon'        => 'fa-bolt',
            'products'    => [
                ['name' => 'Sample Product 1', 'subtitle' => 'Dual USB 24W Fast Charger', 'image' => 'images/product-1.jpg', 'badge' => 'BESTSELLER'],
                ['name' => 'Sample Product 2', 'subtitle' => 'Type-C PD 45W Charger', 'image' => 'images/product-2.jpg', 'badge' => 'NEW'],
                ['name' => 'Sample Product 3', 'subtitle' => '3-Port USB Charger', 'image' => 'images/product-3.jpg', 'badge' => ''],
                ['name' => 'Sample Product 4', 'subtitle' => 'Wireless Car Charger Mount', 'image' => 'images/product-4.jpg', 'badge' => 'HOT'],
            ]
        ],
        [
            'id'          => 'tyre-inflators',
            'label'       => 'UTILITY',
            'title'       => 'Tyre Inflators',
            'description' => 'Never get stranded with a flat — Blackcat\'s portable tyre inflators deliver power and precision wherever you are.',
            'icon'        => 'fa-circle-notch',
            'products'    => [
                ['name' => 'Sample Product 1', 'subtitle' => 'Compact Digital Inflator', 'image' => 'images/product-5.jpg', 'badge' => 'BESTSELLER'],
                ['name' => 'Sample Product 2', 'subtitle' => 'Heavy Duty Air Pump', 'image' => 'images/product-6.jpg', 'badge' => ''],
                ['name' => 'Sample Product 3', 'subtitle' => 'Cordless Tyre Inflator', 'image' => 'images/product-7.jpg', 'badge' => 'NEW'],
                ['name' => 'Sample Product 4', 'subtitle' => 'Multi-Function Inflator Kit', 'image' => 'images/product-8.jpg', 'badge' => 'PREMIUM'],
            ]
        ],
    ];

    foreach($sections as $section): ?>

    <!-- Section: <?php echo $section['title']; ?> -->
    <section class="brand-product-section" id="<?php echo $section['id']; ?>">
        <div class="container">
            <div class="section-header-row">
                <div class="section-header-left">
                    <span class="section-label"><?php echo $section['label']; ?></span>
                    <h2 class="section-title"><?php echo $section['title']; ?></h2>
                    <p class="section-subtitle-brand"><?php echo $section['description']; ?></p>
                </div>
                <div class="section-header-icon">
                    <i class="fas <?php echo $section['icon']; ?>"></i>
                </div>
            </div>

            <div class="products-grid brand-products-grid">
                <?php foreach($section['products'] as $product): ?>
                <div class="product-card-new">
                    <?php if($product['badge']): ?>
                        <div class="product-badge <?php echo strtolower($product['badge']); ?>">
                            <?php echo $product['badge']; ?>
                        </div>
                    <?php endif; ?>
                    <div class="product-image-container">
                        <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                        <div class="product-overlay">
                            <button class="btn-view-product">
                                <i class="fas fa-eye"></i>
                                View Details
                            </button>
                        </div>
                    </div>
                    <div class="product-info-new">
                        <span class="product-category">Blackcat</span>
                        <h3><?php echo $product['name']; ?></h3>
                        <p class="product-subtitle-text"><?php echo $product['subtitle']; ?></p>
                        <a href="https://wa.me/919810762225?text=Hi, I'm interested in Blackcat <?php echo urlencode($product['name'] . ' - ' . $product['subtitle']); ?>"
                           class="btn-inquire" target="_blank">
                            <i class="fab fa-whatsapp"></i>
                            Inquire Now
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php endforeach; ?>

    <!-- CTA Strip -->
    <section class="brand-cta-strip">
        <div class="container">
            <div class="cta-strip-inner">
                <div class="cta-strip-text">
                    <h3>Can't find what you're looking for?</h3>
                    <p>Talk to our experts and we'll source the exact Blackcat product you need.</p>
                </div>
                <div class="cta-strip-actions">
                    <a href="https://wa.me/919810762225?text=Hi, I need help finding a Blackcat product" target="_blank" class="btn btn-primary">
                        <i class="fab fa-whatsapp"></i>
                        <span>WhatsApp Us</span>
                    </a>
                    <a href="index.php#contact" class="btn btn-secondary">
                        <span>Visit Showroom</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section footer-about">
                    <img src="images/logo.png" alt="Automart Logo" class="footer-logo">
                    <h3>AUTOMART</h3>
                    <p class="footer-tagline">Where Luxury Meets Performance</p>
                    <p>Gurugram's premier destination for luxury car accessories and professional installation services.</p>
                </div>
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.php#products">Products</a></li>
                        <li><a href="index.php#brands">Brands</a></li>
                        <li><a href="index.php#services">Services</a></li>
                        <li><a href="index.php#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Our Brands</h4>
                    <ul>
                        <li>Blackcat</li>
                        <li>Osram</li>
                        <li>Philips</li>
                        <li>Blaupunkt</li>
                        <li>Azoom</li>
                        <li>Lumax</li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Contact Info</h4>
                    <ul class="footer-contact">
                        <li><i class="fas fa-map-marker-alt"></i> Sector 47, Gurugram</li>
                        <li><i class="fas fa-phone"></i> <a href="tel:9810762225">98107 62225</a></li>
                        <li><i class="fas fa-envelope"></i> <a href="mailto:contact@automart.temp">contact@automart.temp</a></li>
                        <li><i class="fas fa-clock"></i> 10:30 AM - 8:30 PM</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 Automart. All rights reserved. Designed for Excellence.</p>
                <div class="footer-social">
                    <a href="https://instagram.com/automart.ggn" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="https://wa.me/919810762225" target="_blank"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Float -->
    <a href="https://wa.me/919810762225" class="whatsapp-float" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Scroll to Top -->
    <button class="scroll-to-top" id="scrollToTop">
        <i class="fas fa-arrow-up"></i>
    </button>

    <script src="script.js"></script>
    <script src="brand.js"></script>
</body>
</html>