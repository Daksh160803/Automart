<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Automart - Where Luxury Meets Performance</title>
    <link rel="stylesheet" href="style.css?v=<?= time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="container">
            <div class="logo">
                <img src="images/automartlogo1.png" alt="Automart Logo" class="logo-image">
                <span class="logo-text">AUTO<span class="highlight">MART</span></span>
            </div>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#products">Products</a></li>
                <li><a href="#brands">Brands</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#contact">Contact</a></li>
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

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-video-overlay"></div>
        <div class="hero-content">
            <div class="hero-text">
                <p class="hero-pretext">GURUGRAM'S PREMIER</p>
                <h1 class="hero-title">Where Luxury<br><span class="highlight-text">Meets Performance</span></h1>
                <p class="hero-subtitle">Transform Your Drive with Premium Accessories & Expert Craftsmanship</p>
                <div class="hero-features">
                    <div class="hero-feature">
                        <i class="fas fa-check-circle"></i>
                        <span>Premium Brands</span>
                    </div>
                    <div class="hero-feature">
                        <i class="fas fa-check-circle"></i>
                        <span>Expert Installation</span>
                    </div>
                    <div class="hero-feature">
                        <i class="fas fa-check-circle"></i>
                        <span>Lifetime Support</span>
                    </div>
                </div>
                <div class="hero-buttons">
                    <a href="#contact" class="btn btn-primary">
                        <span>Visit Our Showroom</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="https://wa.me/919810762225" target="_blank" class="btn btn-secondary">
                        <i class="fab fa-whatsapp"></i>
                        <span>WhatsApp Us</span>
                    </a>
                </div>
            </div>
            <div class="hero-car-showcase">
                
                    <img src="images/car2.jpg" alt="Luxury Car" class="hero-car-image">
                    <div class="car-glow"></div>
                </div>
            </div>
        </div>
        <div class="scroll-indicator">
            <div class="mouse">
                <div class="wheel"></div>
            </div>
        </div>
    </section>

    <!-- Stats Bar -->
    <section class="stats-bar">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number" data-target="5000">0</div>
                    <div class="stat-label">Happy Customers</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" data-target="500">0</div>
                    <div class="stat-label">Products Available</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" data-target="6">0</div>
                    <div class="stat-label">Premium Brands</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" data-target="10">0</div>
                    <div class="stat-label">Years Experience</div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <span class="section-label">WHO WE ARE</span>
                    <h2 class="section-title">Redefining Automotive Excellence in Gurugram</h2>
                    <p class="about-description">
                        At Automart, we don't just sell car accessories – we craft automotive experiences. Located in the heart of Gurugram, 
                        we've been the trusted destination for discerning car enthusiasts who demand nothing but the best.
                    </p>
                    <p class="about-description">
                        Our expertise spans from premium lighting solutions to complete audio system installations. 
                        Every product we offer is handpicked for quality, and every service we provide is executed with precision.
                    </p>
                    <div class="about-highlights">
                        <div class="highlight-item">
                            <i class="fas fa-award"></i>
                            <div>
                                <h4>Expertise</h4>
                                <p>Certified technicians with years of experience</p>
                            </div>
                        </div>
                        <div class="highlight-item">
                            <i class="fas fa-dollar-sign"></i>
                            <div>
                                <h4>Best Prices</h4>
                                <p>Competitive pricing without compromising quality</p>
                            </div>
                        </div>
                        <div class="highlight-item">
                            <i class="fas fa-hands-helping"></i>
                            <div>
                                <h4>Service</h4>
                                <p>Personalized attention for every customer</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="about-images">
                    <div class="about-image-main">
                        <img src="images/shop-exterior-1.png" alt="Automart Showroom">
                        <div class="image-overlay">
                            <p>Our Premium Showroom</p>
                        </div>
                    </div>
                    <div class="about-image-secondary">
                        <img src="images/shop-interior-2.jpeg" alt="Automart Interior">
                        <div class="image-overlay">
                            <p>Expert Installation Bay</p>
                        </div>
                    </div>
                    <div class="about-image-secondary">
                        <img src="images/shop-interior-1.jpeg" alt="Automart Interior">
                        <div class="image-overlay">
                            <p>Expert Installation Bay</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Premium Brands Section -->
    <section class="brands-section" id="brands">
        <div class="container">
            <span class="section-label">TRUSTED PARTNERS</span>
            <h2 class="section-title">Premium Brands We Stock</h2>
            <p class="section-subtitle">Only the finest names in automotive accessories</p>
            
            <div class="brands-grid">
                <?php
                $brands = [
                    ['name' => 'Blackcat', 'specialty' => 'Audio Systems', 'image' => 'images/blackcat.png'],
                    ['name' => 'Osram', 'specialty' => 'Premium Lighting', 'image' => 'images/OSRAMlogo.png'],
                    ['name' => 'Philips', 'specialty' => 'LED Solutions', 'image' => 'images/phillipslogo.png'],
                    ['name' => 'Blaupunkt', 'specialty' => 'Entertainment', 'image' => 'images/blaupunktlogo1.png'],
                    ['name' => 'JBL', 'specialty' => 'Performance Parts', 'image' => 'images/jbllogo.png'],
                    ['name' => 'Lumax', 'specialty' => 'Lighting Experts', 'image' => 'images/lumaxlogo1.png'],
                    ['name' => 'Alpine', 'specialty' => 'Entertainment', 'image' => 'images/alpinelogo.png'],
                    ['name' => 'Garware', 'specialty' => 'Performance Parts', 'image' => 'images/garwarelogo1.png'],
                    ['name' => 'Pioneer', 'specialty' => 'Lighting Experts', 'image' => 'images/Pioneer_logo.png']
                ];
                
                foreach($brands as $brand): ?>
                    <div class="brand-card">
                        <div class="brand-logo-container">
                            <img src="<?php echo $brand['image']; ?>" alt="<?php echo $brand['name']; ?>">
                        </div>
                        <h3><?php echo $brand['name']; ?></h3>
                        <p><?php echo $brand['specialty']; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Product Categories -->
    <section class="categories-section" id="products">
        <div class="container">
            <span class="section-label">EXPLORE</span>
            <h2 class="section-title">Premium Product Categories</h2>
            <p class="section-subtitle">Discover our curated collection</p>
            
            <div class="categories-grid">
                <?php
                $categories = [
                    ['icon' => 'fa-lightbulb', 'name' => 'LED Lighting', 'description' => 'Premium headlights & ambiance', 'count' => '120+', 'image' => 'images/led_light.png'],
                    ['icon' => 'fa-volume-up', 'name' => 'Audio Systems', 'description' => 'Concert-grade sound', 'count' => '85+', 'image' => 'images/audio_system.png'],
                    ['icon' => 'fa-car', 'name' => 'Floor Mats', 'description' => 'Aerodynamic styling', 'count' => '95+', 'image' => 'images/floormats.png'],
                    ['icon' => 'fa-shield-alt', 'name' => 'Seat Covers', 'description' => 'Covers & films', 'count' => '110+', 'image' => 'images/seatcover.png'],
                    ['icon' => 'fa-cog', 'name' => 'Car Security', 'description' => 'Enhance your drive', 'count' => '75+', 'image' => 'images/carsecurity.png'],
                    ['icon' => 'fa-couch', 'name' => 'Car Accessories', 'description' => 'Luxury inside out', 'count' => '150+', 'image' => 'images/accessories.png']
                ];
                
                foreach($categories as $index => $category): ?>
                    <div class="category-card-new" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                        <div class="category-image-container">
                            <img src="<?php echo $category['image']; ?>" alt="<?php echo $category['name']; ?>">
                            <div class="category-overlay">
                                <div class="category-icon">
                                    <i class="fas <?php echo $category['icon']; ?>"></i>
                                </div>
                            </div>
                        </div>
                        <div class="category-info">
                            <h3><?php echo $category['name']; ?></h3>
                            <p><?php echo $category['description']; ?></p>
                            <span class="category-count"><?php echo $category['count']; ?> Products</span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="products-section">
        <div class="container">
            <span class="section-label">BESTSELLERS</span>
            <h2 class="section-title">Featured Products</h2>
            <p class="section-subtitle">Handpicked for excellence</p>
            
            <div class="products-grid">
                <?php
                $products = [
                    ['name' => 'LED Headlight Pro Kit', 'category' => 'Lighting', 'price' => '₹8,999', 'image' => 'images/product-1.jpg', 'badge' => 'BESTSELLER'],
                    ['name' => 'Premium Audio System', 'category' => 'Audio', 'price' => '₹24,999', 'image' => 'images/product-2.jpg', 'badge' => 'NEW'],
                    ['name' => 'Carbon Fiber Spoiler', 'category' => 'Body Kit', 'price' => '₹15,999', 'image' => 'images/product-3.jpg', 'badge' => 'HOT'],
                    ['name' => 'Ceramic Coating Kit', 'category' => 'Protection', 'price' => '₹12,499', 'image' => 'images/product-4.jpg', 'badge' => ''],
                    ['name' => 'Performance Exhaust', 'category' => 'Performance', 'price' => '₹32,999', 'image' => 'images/product-5.jpg', 'badge' => 'PREMIUM'],
                    ['name' => 'Luxury Floor Mats', 'category' => 'Interior', 'price' => '₹4,999', 'image' => 'images/product-6.jpg', 'badge' => ''],
                    ['name' => 'Ambient Lighting Kit', 'category' => 'Lighting', 'price' => '₹6,499', 'image' => 'images/product-7.jpg', 'badge' => 'NEW'],
                    ['name' => 'Racing Seat Covers', 'category' => 'Interior', 'price' => '₹7,999', 'image' => 'images/product-8.jpg', 'badge' => 'HOT']
                ];
                
                foreach($products as $product): ?>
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
                            <span class="product-category"><?php echo $product['category']; ?></span>
                            <h3><?php echo $product['name']; ?></h3>
                            <div class="product-price-new"><?php echo $product['price']; ?></div>
                            <a href="https://wa.me/919810762225?text=Hi, I'm interested in <?php echo urlencode($product['name']); ?>" 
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

    <!-- Services Section -->
    <section class="services-section" id="services">
        <div class="container">
            <span class="section-label">WHAT WE DO</span>
            <h2 class="section-title">Comprehensive Automotive Solutions</h2>
            <p class="section-subtitle">From consultation to installation, we've got you covered</p>
            
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <h3>Premium Sales</h3>
                    <p>Curated selection of top-tier automotive accessories from global brands. Every product backed by warranty.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h3>Expert Installation</h3>
                    <p>Certified technicians ensure perfect fitment and finish. Professional-grade equipment for precision work.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-paint-brush"></i>
                    </div>
                    <h3>Custom Solutions</h3>
                    <p>Bespoke modifications tailored to your vision. Transform your vehicle into a unique masterpiece.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h3>Consultation</h3>
                    <p>Expert advice on the right accessories for your vehicle. Honest recommendations based on your needs.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Instagram Feed Section -->
    <!-- Instagram Feed Section -->
<section class="instagram-section" style="background: var(--gray);">
    <div class="container">
        <div class="instagram-header">
            <i class="fab fa-instagram"></i>
            <h2>Follow Our Journey</h2>
            <a href="https://instagram.com/automart.ggn" target="_blank" class="instagram-handle">@automart.ggn</a>
        </div>
        <div class="instagram-grid">
            <a href="YOUR_POST_LINK_1" target="_blank" class="instagram-post">
                <img src="images/instagram-1.jpg" alt="Instagram Post 1">
                <div class="instagram-overlay">
                    <i class="fab fa-instagram"></i>
                </div>
            </a>
            <a href="YOUR_POST_LINK_2" target="_blank" class="instagram-post">
                <img src="images/instagram-2.jpg" alt="Instagram Post 2">
                <div class="instagram-overlay">
                    <i class="fab fa-instagram"></i>
                </div>
            </a>
            <a href="YOUR_POST_LINK_3" target="_blank" class="instagram-post">
                <img src="images/instagram-3.jpg" alt="Instagram Post 3">
                <div class="instagram-overlay">
                    <i class="fab fa-instagram"></i>
                </div>
            </a>
            <a href="YOUR_POST_LINK_4" target="_blank" class="instagram-post">
                <img src="images/instagram-4.jpg" alt="Instagram Post 4">
                <div class="instagram-overlay">
                    <i class="fab fa-instagram"></i>
                </div>
            </a>
        </div>
    </div>
</section> 
    <!-- Contact Section -->
    <section class="contact-section" id="contact">
        <div class="container">
            <div class="contact-content">
                <div class="contact-info">
                    <span class="section-label">GET IN TOUCH</span>
                    <h2 class="section-title">Visit Our Showroom</h2>
                    <p class="contact-description">
                        Experience automotive excellence firsthand. Our showroom features the latest in car accessories 
                        with expert consultants ready to assist you.
                    </p>
                    
                    <div class="contact-details">
                        <div class="contact-detail-item">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h4>Location</h4>
                                <p>Shop No. 5, Thakran Market,<br>
                                near Good Earth Mall, Sector 47,<br>
                                Gurugram, Haryana 122018</p>
                            </div>
                        </div>
                        
                        <div class="contact-detail-item">
                            <div class="contact-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <h4>Phone</h4>
                                <p><a href="tel:9810762225">98107 62225</a></p>
                            </div>
                        </div>
                        
                        <div class="contact-detail-item">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h4>Email</h4>
                                <p><a href="mailto:contact@automart.temp">contact@automart.temp</a></p>
                            </div>
                        </div>
                        
                        <div class="contact-detail-item">
                            <div class="contact-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div>
                                <h4>Business Hours</h4>
                                <p>Monday - Sunday<br>10:30 AM - 8:30 PM</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="contact-social">
                        <h4>Connect With Us</h4>
                        <div class="social-buttons">
                            <a href="https://instagram.com/automart.ggn" target="_blank" class="social-btn instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="https://wa.me/919810762225" target="_blank" class="social-btn whatsapp">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="contact-map">
                    <div class="map-container">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3508.0899999999997!2d77.0600!3d28.4167!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjjCsDI1JzAwLjEiTiA3N8KwMDMnMzYuMCJF!5e0!3m2!1sen!2sin!4v1234567890"
                            width="100%" 
                            height="100%" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy">
                        </iframe>
                    </div>
                    <div class="map-overlay">
                        <a href="https://www.google.com/maps/dir//Shop+No.+5,+Thakran+Market,+Sector+47,+Gurugram" 
                           target="_blank" 
                           class="btn btn-map">
                            <i class="fas fa-directions"></i>
                            Get Directions
                        </a>
                    </div>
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
                        <li><a href="#products">Products</a></li>
                        <li><a href="#brands">Brands</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#contact">Contact</a></li>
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
                    <a href="https://instagram.com/automart.ggn" target="_blank">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="https://wa.me/919810762225" target="_blank">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Floating Button -->
    <a href="https://wa.me/919810762225" class="whatsapp-float" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Scroll to Top Button -->
    <button class="scroll-to-top" id="scrollToTop">
        <i class="fas fa-arrow-up"></i>
    </button>

    <script src="script.js"></script>
</body>
</html>