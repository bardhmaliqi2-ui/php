<?php
require_once 'config.php';
require_once 'functions.php';

requireLogin();

$user_id = getUserId();

$success = "";
$error = "";

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$stmt = $conn->prepare("
    SELECT id
    FROM carts
    WHERE user_id = ?
");

$stmt->execute([$user_id]);
$cart = $stmt->fetch(PDO::FETCH_ASSOC);

$cart_id = $cart['id'] ?? null;

$cartItems = [];
$total = 0;

if ($cart_id) {

    $stmt = $conn->prepare("
        SELECT
            ci.id AS item_id,
            ci.quantity,
            ci.size,
            p.id AS product_id,
            p.name,
            p.brand,
            p.image,
            p.price,
            p.sale_price,
            COALESCE(NULLIF(p.sale_price, 0), p.price) AS final_price,
            ps.quantity AS stock

        FROM cart_items ci

        INNER JOIN products p
            ON ci.product_id = p.id

        INNER JOIN product_sizes ps
            ON ps.product_id = ci.product_id
            AND ps.size = ci.size

        WHERE ci.cart_id = ?
        AND p.status = 'active'

        ORDER BY ci.id DESC
    ");

    $stmt->execute([$cart_id]);

    $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($cartItems as $item) {
        $total += (float)$item['final_price']
                * (int)$item['quantity'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['place_order'])) {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals(
            $_SESSION['csrf_token'],
            $_POST['csrf_token']
        )
    ) {

        $error = "Invalid request. Please try again.";

    } elseif (empty($cartItems)) {

        $error = "Your shopping cart is empty.";

    } else {

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');

        if (
            empty($name) ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            empty($phone) ||
            empty($address)
        ) {

            $error = "Please enter valid information in all fields.";

        } else {

            try {

                $conn->beginTransaction();

                foreach ($cartItems as $item) {

                    $stmt = $conn->prepare("
                        SELECT quantity
                        FROM product_sizes
                        WHERE product_id = ?
                        AND size = ?
                        FOR UPDATE
                    ");

                    $stmt->execute([
                        $item['product_id'],
                        $item['size']
                    ]);

                    $stock = $stmt->fetch(PDO::FETCH_ASSOC);

                    if (
                        !$stock ||
                        (int)$item['quantity'] > (int)$stock['quantity']
                    ) {
                        throw new Exception(
                            "Not enough stock for " . $item['name']
                        );
                    }
                }

                $columns = $conn->query(
                    "SHOW COLUMNS FROM orders"
                )->fetchAll(PDO::FETCH_COLUMN);

                $totalColumn = in_array('total_price', $columns)
                    ? 'total_price'
                    : (in_array('total', $columns) ? 'total' : null);

                if (!$totalColumn) {
                    throw new Exception(
                        "Orders table needs a total or total_price column."
                    );
                }

                $orderData = [
                    'customer_name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'address' => $address,
                    $totalColumn => $total
                ];

                if (in_array('user_id', $columns)) {
                    $orderData['user_id'] = $user_id;
                }

                if (in_array('status', $columns)) {
                    $orderData['status'] = 'pending';
                }

                $orderData = array_filter(
                    $orderData,
                    function ($value, $key) use ($columns) {
                        return in_array($key, $columns);
                    },
                    ARRAY_FILTER_USE_BOTH
                );

                $columnNames = array_keys($orderData);

                $sql = "INSERT INTO orders (" .
                    implode(', ', $columnNames) .
                    ") VALUES (" .
                    implode(', ', array_fill(0, count($columnNames), '?')) .
                    ")";

                $stmt = $conn->prepare($sql);

                $stmt->execute(array_values($orderData));

                $order_id = $conn->lastInsertId();

                $stmt = $conn->prepare("
                    DELETE FROM cart_items
                    WHERE cart_id = ?
                ");

                $stmt->execute([$cart_id]);

                $conn->commit();

                $success = "Order placed successfully! Your Order ID is #" .
                           $order_id;

                $cartItems = [];
                $total = 0;

            } catch (Exception $e) {

                if ($conn->inTransaction()) {
                    $conn->rollBack();
                }

                $error = $e->getMessage();
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout - SneakerShop</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            color: #111;
        }

        .checkout-container {
            width: 90%;
            max-width: 1100px;
            margin: 50px auto;
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 30px;
            align-items: start;
        }

        .checkout-box,
        .order-summary {
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        h2 {
            margin-top: 0;
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-weight: bold;
            margin: 15px 0 8px;
        }

        input,
        textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 15px;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .order-item p {
            color: #777;
            font-size: 14px;
        }

        .total {
            display: flex;
            justify-content: space-between;
            font-size: 21px;
            font-weight: bold;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }

        button {
            width: 100%;
            padding: 16px;
            margin-top: 25px;
            background: #111;
            color: white;
            border: none;
            border-radius: 30px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #e63946;
        }

        .message {
            width: 90%;
            max-width: 1100px;
            margin: 20px auto;
            padding: 15px;
            border-radius: 8px;
        }

        .success {
            background: #d4edda;
            color: #155724;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
        }

        .empty-cart {
            text-align: center;
            padding: 30px;
            background: white;
            border-radius: 12px;
            grid-column: 1 / -1;
        }

        .empty-cart a {
            color: #e63946;
            font-weight: bold;
        }

        @media(max-width: 800px) {

            .checkout-container {
                grid-template-columns: 1fr;
            }

        }

    </style>

</head>

<body>

<?php include 'navbar.php'; ?>

<?php if ($success): ?>

    <div class="message success">
        <?= e($success) ?>
    </div>

<?php endif; ?>

<?php if ($error): ?>

    <div class="message error">
        <?= e($error) ?>
    </div>

<?php endif; ?>

<div class="checkout-container">

    <?php if (!empty($cartItems)): ?>

        <div class="checkout-box">

            <h2>Delivery Information</h2>

            <form method="POST">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e($_SESSION['csrf_token']) ?>"
                >

                <label>Full Name</label>

                <input
                    type="text"
                    name="name"
                    required
                >

                <label>Email Address</label>

                <input
                    type="email"
                    name="email"
                    required
                >

                <label>Phone Number</label>

                <input
                    type="tel"
                    name="phone"
                    required
                >

                <label>Delivery Address</label>

                <textarea
                    name="address"
                    required
                ></textarea>

                <button type="submit" name="place_order">
                    PLACE ORDER
                </button>

            </form>

        </div>

        <div class="order-summary">

            <h2>Your Order</h2>

            <?php foreach ($cartItems as $item): ?>

                <div class="order-item">

                    <div>

                        <strong>
                            <?= e($item['name']) ?>
                        </strong>

                        <p>
                            Size: EU <?= (int)$item['size'] ?>
                        </p>

                        <p>
                            Quantity: <?= (int)$item['quantity'] ?>
                        </p>

                    </div>

                    <strong>
                        <?= formatPrice(
                            $item['final_price'] * $item['quantity']
                        ) ?>
                    </strong>

                </div>

            <?php endforeach; ?>

            <div class="total">

                <span>Total</span>

                <span>
                    <?= formatPrice($total) ?>
                </span>

            </div>

        </div>

    <?php else: ?>

        <div class="empty-cart">

            <h2>Your Cart is Empty!</h2>

            <p>You haven't added any sneakers yet.</p>

            <a href="shop.php">Continue Shopping</a>

        </div>

    <?php endif; ?>

</div>

<?php include 'footer.php'; ?>

</body>
</html>