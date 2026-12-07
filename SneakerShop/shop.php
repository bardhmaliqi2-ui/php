
<?php
require_once 'config.php';
require_once 'functions.php';

$search = $_GET['search'] ?? '';
$categoryId = $_GET['category'] ?? '';
$maxPrice = $_GET['max_price'] ?? '';

$categoryStmt = $conn->query("
    SELECT * FROM categories
    ORDER BY name ASC
");

$categories = $categoryStmt->fetchAll(PDO::FETCH_ASSOC);

$sql = "
    SELECT products.*, categories.name AS category_name
    FROM products
    LEFT JOIN categories
        ON products.category_id = categories.id
    WHERE products.status = 'active'
";

$params = [];

if ($search !== '') {
    $sql .= " AND (
        products.name LIKE :search_name
        OR categories.name LIKE :search_category
    )";

    $params['search_name'] = "%$search%";
    $params['search_category'] = "%$search%";
}
if ($categoryId !== '' && ctype_digit((string)$categoryId)) {
    $sql .= " AND products.category_id = :category_id";
    $params['category_id'] = (int)$categoryId;
}
if ($maxPrice !== '' && is_numeric($maxPrice)) {
    $sql .= " AND COALESCE(products.sale_price, products.price) <= :max_price";
    $params['max_price'] = (float)$maxPrice;
}

$sql .= " ORDER BY products.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Shop - SneakerShop</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            color: #111;
        }

        .navbar {
            background: #fff;
            padding: 22px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .logo {
            font-size: 27px;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .navbar a {
            text-decoration: none;
            color: #111;
            margin-left: 25px;
            font-weight: bold;
        }

        .navbar a:hover {
            color: #e63946;
        }

        .page-title {
            padding: 45px 7% 25px;
        }

        .page-title h1 {
            font-size: 38px;
            margin-bottom: 10px;
        }

        .page-title p {
            color: #666;
        }

        .container {
            display: flex;
            gap: 35px;
            padding: 20px 7% 60px;
        }

        .sidebar {
            width: 240px;
            min-width: 240px;
            background: white;
            padding: 25px;
            border-radius: 12px;
            height: fit-content;
        }

        .sidebar h3 {
            margin-bottom: 20px;
            font-size: 20px;
        }

        .filter-group {
            margin-bottom: 25px;
        }

        .filter-group h4 {
            margin-bottom: 12px;
        }

        .filter-group a {
            display: block;
            text-decoration: none;
            color: #555;
            padding: 9px 0;
        }

        .filter-group a:hover {
            color: #e63946;
        }

        .filter-group input {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 7px;
        }

        .filter-btn {
            width: 100%;
            padding: 12px;
            background: #111;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .filter-btn:hover {
            background: #e63946;
        }

        .shop-content {
            flex: 1;
            min-width: 0;
        }

        .shop-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        .shop-top h2 {
            font-size: 23px;
        }

        .search-form {
            display: flex;
            gap: 8px;
        }

        .search-form input {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            width: 230px;
        }

        .search-form button {
            padding: 12px 20px;
            border: none;
            background: #111;
            color: white;
            border-radius: 7px;
            cursor: pointer;
        }

        .search-form button:hover {
            background: #e63946;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 25px;
            align-items: stretch;
        }

        .product-card {
            width: 100%;
            height: 450px;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .product-image {
            width: 100%;
            height: 230px;
            min-height: 230px;
            background: #f1f1f1;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 12px;
        }

        .product-info {
            padding: 15px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 0;
        }

        .brand {
            color: #e63946;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .product-info h3 {
            font-size: 17px;
            height: 42px;
            overflow: hidden;
        }

        .category {
            color: #777;
            font-size: 14px;
            margin-top: 5px;
        }

        .price {
            font-size: 20px;
            font-weight: bold;
            margin-top: auto;
            padding-top: 10px;
        }

        .view-btn {
            display: block;
            width: 100%;
            text-align: center;
            background: #111;
            color: white;
            text-decoration: none;
            padding: 12px;
            border-radius: 7px;
            margin-top: 12px;
            font-weight: bold;
        }

        .view-btn:hover {
            background: #e63946;
        }

        .no-products {
            background: white;
            padding: 40px;
            border-radius: 10px;
            text-align: center;
            grid-column: 1 / -1;
        }

        footer {
            background: #111;
            color: white;
            text-align: center;
            padding: 30px;
        }

        footer h3 {
            margin-bottom: 10px;
        }

        footer p {
            margin-top: 8px;
        }

        @media(max-width: 1000px) {
            .products {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 700px) {
            .container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }

            .shop-top {
                flex-direction: column;
                align-items: flex-start;
            }

            .search-form {
                width: 100%;
            }

            .search-form input {
                width: 100%;
            }

            .navbar {
                flex-wrap: wrap;
                gap: 15px;
            }

            .navbar a {
                margin-left: 10px;
            }
        }

        @media(max-width: 450px) {
            .products {
                grid-template-columns: 1fr;
            }
        }

    </style>
</head>

<body>

    <nav class="navbar">

        <div class="logo">
            SNEAKERSHOP
        </div>

        <div>
            <a href="index.php">Home</a>
            <a href="shop.php">Shop</a>
            <a href="cart.php">Cart</a>
            <a href="login.php">Login</a>
            <a href="products.php">Products</a>
            <a href="categories.php">Categories</a>
            <a href="contact.php">Contact</a>
        </div>

    </nav>

    <section class="page-title">

        <h1>OUR SNEAKERS</h1>

        <p>Discover the latest sneakers and find your perfect style.</p>

    </section>

    <div class="container">

        <aside class="sidebar">

            <h3>Filters</h3>

            <form method="GET" action="shop.php">

                <div class="filter-group">

                    <h4>Categories</h4>

                    <a href="shop.php">All Sneakers</a>

                    <?php foreach ($categories as $cat): ?>

                        <a href="shop.php?category=<?= (int)$cat['id'] ?>">
                            <?= e($cat['name']) ?>
                        </a>

                    <?php endforeach; ?>

                </div>

                <div class="filter-group">

                    <h4>Maximum Price (€)</h4>

                    <input
                        type="number"
                        name="max_price"
                        placeholder="Enter maximum price"
                        min="0"
                        step="0.01"
                        value="<?= e($maxPrice) ?>"
                    >

                </div>

                <button type="submit" class="filter-btn">
                    Apply Filters
                </button>

            </form>

        </aside>

        <main class="shop-content">

            <div class="shop-top">

                <h2>All Sneakers</h2>

                <form method="GET" action="shop.php" class="search-form">

                    <input
                        type="text"
                        name="search"
                        placeholder="Search sneakers..."
                        value="<?= e($search) ?>"
                    >

                    <button type="submit">Search</button>

                </form>

            </div>

            <div class="products">

                <?php if (count($products) > 0): ?>

                    <?php foreach ($products as $product): ?>

                        <div class="product-card">

                            <div class="product-image">

                                <?php if (!empty($product['image'])): ?>

                                    <img
                                        src="/php/SneakerShop/<?= htmlspecialchars($product['image']) ?>"
                                        alt="<?= htmlspecialchars($product['name']) ?>"
                                    >

                                <?php else: ?>

                                    <img
                                        src="https://placehold.co/400x300?text=Sneaker"
                                        alt="No image available"
                                    >

                                <?php endif; ?>

                            </div>

                            <div class="product-info">

                                <span class="brand">
                                    <?= e($product['brand'] ?? '') ?>
                                </span>

                                <h3>
                                    <?= e($product['name']) ?>
                                </h3>

                                <p class="category">
                                    <?= e($product['category_name'] ?? 'Uncategorized') ?>
                                </p>

                                <div class="price">
                                    €<?= number_format(
                                        (float)($product['sale_price'] ?? $product['price']),
                                        2
                                    ) ?>
                                </div>

                                <a
                                    href="product.php?id=<?= (int)$product['id'] ?>"
                                    class="view-btn"
                                >
                                    View Product
                                </a>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="no-products">

                        <h2>No sneakers found!</h2>

                        <p>Try searching for another product.</p>

                    </div>

                <?php endif; ?>

            </div>

        </main>

    </div>

    <footer>

        <h3>SNEAKERSHOP</h3>

        <p>Find your style. Step into comfort.</p>

        <p>&copy; <?= date('Y') ?> SneakerShop. All rights reserved.</p>

    </footer>

</body>
</html>