<footer class="footer">
    <div class="footer-container">

        <div class="footer-section">
            <h2>Sneaker<span>Shop</span></h2>
            <p>Your destination for the latest sneakers.</p>
        </div>

        <div class="footer-section">
            <h3>Quick Links</h3>
            <a href="index.php">Home</a>
            <a href="shop.php">Shop</a>
            <a href="contact.php">Contact</a>
        </div>

        <div class="footer-section">
            <h3>My Account</h3>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
            <a href="my-orders.php">My Orders</a>
        </div>

    </div>

    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> SneakerShop. All rights reserved.</p>
    </div>
</footer>

<style>
.footer {
    background: #111;
    color: white;
    padding: 40px 20px 15px;
    margin-top: 50px;
    font-family: Arial, sans-serif;
}

.footer-container {
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
    gap: 30px;
    max-width: 1200px;
    margin: auto;
}

.footer-section {
    min-width: 180px;
}

.footer-section h2 {
    font-size: 25px;
}

.footer-section h2 span {
    color: #ff4d4d;
}

.footer-section h3 {
    margin-bottom: 15px;
}

.footer-section p {
    color: #bbb;
}

.footer-section a {
    display: block;
    color: #bbb;
    text-decoration: none;
    margin: 10px 0;
}

.footer-section a:hover {
    color: #ff4d4d;
}

.footer-bottom {
    text-align: center;
    border-top: 1px solid #333;
    margin-top: 30px;
    padding-top: 15px;
    color: #aaa;
}
</style>