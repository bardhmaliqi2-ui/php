<?php
require_once 'config.php';
require_once 'functions.php';

$stmt = $conn->query("SELECT COUNT(*) FROM products");
$totalProducts = $stmt->fetchColumn();

$stmt = $conn->query("SELECT COUNT(*) FROM categories");
$totalCategories = $stmt->fetchColumn();

$stmt = $conn->query("SELECT COUNT(*) FROM users");
$totalUsers = $stmt->fetchColumn();

$stmt = $conn->query("SELECT COUNT(*) FROM orders");
$totalOrders = $stmt->fetchColumn();

$stmt = $conn->query("
    SELECT COALESCE(SUM(total_price), 0)
    FROM orders
    WHERE payment_status = 'paid'
");
$total_sales = $stmt->fetchColumn();

$stmt = $conn->query("
    SELECT 
        orders.*,
        users.email AS customer_email
    FROM orders
    LEFT JOIN users ON orders.user_id = users.id
    ORDER BY orders.created_at DESC
    LIMIT 5
");

$recent_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - SneakerShop</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }

        .dashboard {
            padding: 30px 5%;
        }

        h1 {
            color: #222;
        }

        .subtitle {
            color: #777;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .stat-card h3 {
            color: #777;
            margin-top: 0;
        }

        .stat-card h2 {
            color: #346beb;
            font-size: 30px;
            margin-bottom: 0;
        }

        .links {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin: 35px 0;
        }

        .links a {
            background: #346beb;
            color: white;
            padding: 13px 20px;
            text-decoration: none;
            border-radius: 5px;
        }

        .links a:hover {
            background: #2454c5;
        }

        .table-container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #222;
            color: white;
        }

        .sales {
            color: #16a34a !important;
        }
    </style>
</head>

<body>

<?php include 'header.php'; ?>

<div class="dashboard">

    <h1>Admin Dashboard</h1>

    <p class="subtitle">
        Welcome to your SneakerShop administration panel.
    </p>

    <div class="stats">

        <div class="stat-card">
            <h3>Total Products</h3>
            <h2><?= (int)$totalProducts ?></h2>
        </div>

        <div class="stat-card">
            <h3>Total Categories</h3>
            <h2><?= (int)$totalCategories ?></h2>
        </div>

        <div class="stat-card">
            <h3>Total Users</h3>
            <h2><?= (int)$totalUsers ?></h2>
        </div>

        <div class="stat-card">
            <h3>Customer Orders</h3>
            <h2><?= (int)$totalOrders ?></h2>
        </div>

        <div class="stat-card">
            <h3>Total Sales</h3>
            <h2 class="sales">
                €<?= number_format((float)$total_sales, 2) ?>
            </h2>
        </div>

    </div>

    <div class="links">

        <a href="addproducts.php">+ Add Product</a>
        <a href="addcategory.php">+ Add Category</a>
        <a href="products.php">View Products</a>
        <a href="categories.php">View Categories</a>
        <a href="shop.php">Visit Shop</a>
        <a href="contact.php">Contact Page</a>

    </div>

    <div class="table-container">

        <h2>Recent Orders</h2>

        <table>

            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Email</th>
                <th>Total</th>
                <th>Date</th>
            </tr>

            <?php if (!empty($recent_orders)): ?>

                <?php foreach ($recent_orders as $order): ?>

                    <tr>

                        <td>
                            #<?= (int)$order['id'] ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($order['shipping_name'] ?? 'Unknown') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($order['customer_email'] ?? 'N/A') ?>
                        </td>

                        <td>
                            €<?= number_format((float)$order['total_price'], 2) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($order['created_at']) ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="5">No orders yet.</td>
                </tr>

            <?php endif; ?>

        </table>

    </div>

</div>

<?php include 'footer.php'; ?>
</body>
</html>