<?php
$categoryName = "LED Lighting";

$brands = [
    "Blackcat" => [
        ["name" => "Blackcat LED Pro", "image" => "images/product-1.jpg"],
        ["name" => "Blackcat LED Ultra", "image" => "images/product-2.jpg"],
        ["name" => "Blackcat LED Night", "image" => "images/product-3.jpg"],
        ["name" => "Blackcat LED Storm", "image" => "images/product-4.jpg"],
    ],
    "Osram" => [
        ["name" => "Osram NightBreaker", "image" => "images/product-5.jpg"],
        ["name" => "Osram CoolBlue", "image" => "images/product-6.jpg"],
        ["name" => "Osram LED Xtreme", "image" => "images/product-7.jpg"],
        ["name" => "Osram Ultra Vision", "image" => "images/product-8.jpg"],
    ],
    "Philips" => [
        ["name" => "Philips Ultinon", "image" => "images/product-1.jpg"],
        ["name" => "Philips RacingVision", "image" => "images/product-2.jpg"],
        ["name" => "Philips XtremeVision", "image" => "images/product-3.jpg"],
        ["name" => "Philips WhiteBeam", "image" => "images/product-4.jpg"],
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $categoryName; ?> | Automart</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css?v=<?= time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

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

<section class="hero" style="min-height:60vh;">
    <div class="hero-content" style="text-align:center;">
        <div class="hero-text">
            <p class="hero-pretext">CATEGORY</p>
            <h1 class="hero-title"><?php echo $categoryName; ?></h1>
            <p class="hero-subtitle">Top brands offering <?php echo $categoryName; ?></p>
        </div>
    </div>
</section>

<?php foreach($brands as $brandName => $products): ?>
<section class="products-section">
    <div class="container">
        <span class="section-label">BRAND</span>
        <h2 class="section-title"><?php echo $brandName; ?></h2>

        <div class="products-grid">
            <?php foreach($products as $product): ?>
                <div class="product-card-new">
                    <div class="product-image-container">
                        <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                    </div>
                    <div class="product-info-new">
                        <h3><?php echo $product['name']; ?></h3>
                        <div class="product-price-new">₹5,499</div>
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