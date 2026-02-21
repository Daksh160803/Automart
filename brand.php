<?php
$brandName = "Blackcat";

$sections = [
    "LED Bulbs" => [
        ["name" => "Blackcat LED Pro X1", "image" => "images/product-1.jpg"],
        ["name" => "Blackcat LED Ultra Beam", "image" => "images/product-2.jpg"],
        ["name" => "Blackcat LED NightDrive", "image" => "images/product-3.jpg"],
        ["name" => "Blackcat LED Storm", "image" => "images/product-4.jpg"],
    ],
    "Fog Lights" => [
        ["name" => "Blackcat Fog Master", "image" => "images/product-5.jpg"],
        ["name" => "Blackcat Fog Vision+", "image" => "images/product-6.jpg"],
        ["name" => "Blackcat Fog Xtreme", "image" => "images/product-7.jpg"],
        ["name" => "Blackcat Fog Classic", "image" => "images/product-8.jpg"],
    ],
    "Mobile Chargers" => [
        ["name" => "Blackcat FastCharge 30W", "image" => "images/product-1.jpg"],
        ["name" => "Blackcat Dual Port Pro", "image" => "images/product-2.jpg"],
        ["name" => "Blackcat USB-C Turbo", "image" => "images/product-3.jpg"],
        ["name" => "Blackcat PowerDrive", "image" => "images/product-4.jpg"],
    ],
    "Tyre Inflator" => [
        ["name" => "Blackcat AirBoost Mini", "image" => "images/product-5.jpg"],
        ["name" => "Blackcat AirPro 12V", "image" => "images/product-6.jpg"],
        ["name" => "Blackcat Digital Inflate+", "image" => "images/product-7.jpg"],
        ["name" => "Blackcat HeavyDuty Pump", "image" => "images/product-8.jpg"],
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $brandName; ?> | Automart</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css?v=<?= time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

<!-- Navbar -->
<nav class="navbar" id="navbar">
    <div class="container">
        <div class="logo">
            <img src="images/automartlogo1.png" class="logo-image">
            <span class="logo-text">AUTO<span class="highlight">MART</span></span>
        </div>

        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="index.php#products">Products</a></li>
            <li><a href="index.php#brands">Brands</a></li>
            <li><a href="index.php#services">Services</a></li>
            <li><a href="index.php#contact">Contact</a></li>
        </ul>

        <div class="mobile-menu-toggle">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</nav>

<!-- Hero -->
<section class="hero" style="min-height:60vh;">
    <div class="hero-content" style="text-align:center;">
        <div class="hero-text">
            <p class="hero-pretext">PREMIUM BRAND</p>
            <h1 class="hero-title"><?php echo $brandName; ?> Collection</h1>
            <p class="hero-subtitle">Explore complete product range from <?php echo $brandName; ?></p>
        </div>
    </div>
</section>

<?php foreach($sections as $sectionName => $products): ?>
<section class="products-section">
    <div class="container">
        <span class="section-label"><?php echo strtoupper($sectionName); ?></span>
        <h2 class="section-title"><?php echo $sectionName; ?></h2>

        <div class="products-grid">
            <?php foreach($products as $product): ?>
                <div class="product-card-new">
                    <div class="product-image-container">
                        <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                    </div>
                    <div class="product-info-new">
                        <h3><?php echo $product['name']; ?></h3>
                        <div class="product-price-new">₹4,999</div>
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
<?php endforeach; ?>

<footer class="footer">
    <div class="container">
        <div class="footer-bottom">
            <p>&copy; 2026 Automart. All rights reserved.</p>
        </div>
    </div>
</footer>

<script src="script.js"></script>
</body>
</html>
