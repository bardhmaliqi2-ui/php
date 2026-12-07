<?php
require_once 'config.php';

$stmt = $conn->query("
    SELECT id, name, price, image
    FROM products
    ORDER BY created_at DESC
    LIMIT 8
");

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SneakerShop | Premium Sneakers</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f8f8f8;
    color: #111;
}

.navbar {
    background: #111;
    color: white;
    padding: 22px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    font-size: 27px;
    font-weight: bold;
    color: white;
    text-decoration: none;
}

.logo span {
    color: #ff4d4d;
}

.nav-links {
    display: flex;
    gap: 30px;
    list-style: none;
}

.nav-links a {
    color: white;
    text-decoration: none;
    font-size: 14px;
    transition: 0.3s;
}

.nav-links a:hover {
    color: #ff4d4d;
}

.hero {
    min-height: 550px;
    background:
        linear-gradient(90deg, rgba(0,0,0,.9), rgba(0,0,0,.35)),
        url('https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=1800')
        center/cover no-repeat;

    display: flex;
    align-items: center;
    padding: 60px 8%;
    color: white;
}

.hero-content {
    max-width: 600px;
}

.hero h1 {
    font-size: 65px;
    line-height: 1.1;
    margin-bottom: 20px;
}

.hero h1 span {
    color: #ff4d4d;
}

.hero p {
    color: #ddd;
    font-size: 17px;
    line-height: 1.7;
    margin-bottom: 30px;
}

.btn {
    display: inline-block;
    background: #ff4d4d;
    color: white;
    padding: 15px 30px;
    text-decoration: none;
    border-radius: 4px;
    font-weight: bold;
    transition: .3s;
}

.btn:hover {
    background: #e52e2e;
    transform: translateY(-3px);
}

section {
    padding: 75px 7%;
}

.section-heading {
    text-align: center;
    margin-bottom: 45px;
}

.section-heading h2 {
    font-size: 35px;
    margin-bottom: 12px;
}

.section-heading p {
    color: #777;
}

.brands {
    background: white;
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 20px;
    text-align: center;
}

.brand {
    padding: 25px 10px;
    border: 1px solid #eee;
    font-size: 21px;
    font-weight: bold;
    transition: .3s;
}

.brand:hover {
    color: #ff4d4d;
    border-color: #ff4d4d;
}

.products {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 25px;
}

.product-card {
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 3px 12px rgba(0,0,0,.06);
    transition: .3s;
}

.product-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 8px 20px rgba(0,0,0,.12);
}

.product-image {
    height: 240px;
    background: #f1f1f1;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 15px;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.product-info {
    padding: 20px;
}

.product-info h3 {
    font-size: 17px;
    margin-bottom: 10px;
}

.price {
    color: #ff4d4d;
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 15px;
}

.view-btn {
    display: block;
    text-align: center;
    background: #111;
    color: white;
    padding: 12px;
    border-radius: 4px;
    text-decoration: none;
    transition: .3s;
}

.view-btn:hover {
    background: #ff4d4d;
}

.promo {
    background: #111;
    color: white;
    text-align: center;
    padding: 85px 20px;
}

.promo h2 {
    font-size: 40px;
    margin-bottom: 15px;
}

.promo p {
    color: #bbb;
    margin-bottom: 25px;
    line-height: 1.6;
}

.footer {
    background: #080808;
    color: white;
    padding: 50px 7% 25px;
    text-align: center;
}

.footer h2 {
    margin-bottom: 15px;
}

.footer h2 span {
    color: #ff4d4d;
}

.footer p {
    color: #999;
    margin: 10px 0;
    line-height: 1.6;
}

.footer-links {
    margin: 25px 0;
}

.footer-links a {
    color: white;
    text-decoration: none;
    margin: 0 12px;
}

.footer-links a:hover {
    color: #ff4d4d;
}

.copyright {
    border-top: 1px solid #333;
    padding-top: 20px;
    margin-top: 25px;
    font-size: 13px;
}

@media (max-width: 900px) {
    .products {
        grid-template-columns: repeat(2, 1fr);
    }

    .hero h1 {
        font-size: 48px;
    }

    .brands {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 550px) {
    .navbar {
        flex-direction: column;
        gap: 20px;
    }

    .nav-links {
        gap: 15px;
        flex-wrap: wrap;
        justify-content: center;
    }

    .hero {
        min-height: 450px;
    }

    .hero h1 {
        font-size: 39px;
    }

    .products {
        grid-template-columns: 1fr;
    }

    .brands {
        grid-template-columns: repeat(2, 1fr);
    }

    .section-heading h2 {
        font-size: 28px;
    }
}
</style>
</head>

<body>

<nav class="navbar">

    <a href="index.php" class="logo">
        SNEAKER<span>SHOP</span>
    </a>

    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="shop.php">Shop</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="my-account.php">My Account</a></li>
        <li><a href="cart.php">Cart</a></li>
    </ul>

</nav>

<section class="hero">

    <div class="hero-content">

        <h1>
            STEP INTO<br>
            <span>GREATNESS.</span>
        </h1>

        <p>
            Discover your next favorite sneakers.
            Explore premium basketball shoes and
            iconic styles from the world's biggest brands.
        </p>

        <a href="shop.php" class="btn">SHOP NOW →</a>

    </div>

</section>

<section>

    <div class="section-heading">
        <h2>POPULAR BRANDS</h2>
        <p>Find your favorite sneaker brands.</p>
    </div>

    <div class="brands">

        <div class="brand">NIKE</div>
        <div class="brand">ADIDAS</div>
        <div class="brand">JORDAN</div>
        <div class="brand">PUMA</div>
        <div class="brand">BASKETBALL</div>

    </div>

</section>

<section style="background:#f1f1f1;">

    <div class="section-heading">
        <h2>FEATURED SNEAKERS</h2>
        <p>Check out some of our latest arrivals.</p>
    </div>

    <div class="products">

        <?php if (!empty($products)): ?>

            <?php foreach ($products as $product): ?>

                <div class="product-card">

                    <div class="product-image">

                        <?php if (!empty($product['image'])): ?>

                            <img
                                src="<?= htmlspecialchars($product['image']) ?>"
                                alt="<?= htmlspecialchars($product['name']) ?>"
                            >

                        <?php else: ?>

                            <img
                                src="https://placehold.co/400x300?text=Sneaker"
                                alt="Sneaker"
                            >

                        <?php endif; ?>

                    </div>

                    <div class="product-info">

                        <h3>
                            <?= htmlspecialchars($product['name']) ?>
                        </h3>

                        <div class="price">
                            €<?= number_format((float)$product['price'], 2) ?>
                        </div>

                        <a
                            href="product.php?id=<?= (int)$product['id'] ?>"
                            class="view-btn"
                        >
                            VIEW PRODUCT
                        </a>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No products available yet.</p>

        <?php endif; ?>

    </div>

</section>

<section class="promo">

    <h2>FIND YOUR NEXT PAIR.</h2>

    <p>
        Great sneakers. Great style. One destination.<br>
        Explore the SneakerShop collection today.
    </p>

    <a href="shop.php" class="btn">EXPLORE COLLECTION</a>

</section>

<footer class="footer">

    <h2>SNEAKER<span>SHOP</span></h2>

    <p>Your destination for premium sneakers.</p>

    <div class="footer-links">

        <a href="index.php">Home</a>
        <a href="shop.php">Shop</a>
        <a href="contact.php">Contact</a>
        <a href="my-account.php">Account</a>

    </div>

    <div class="copyright">
        © <?= date('Y') ?> SneakerShop. All Rights Reserved.
    </div>

</footer>
</body>
</html>