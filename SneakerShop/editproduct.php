<?php
require_once 'config.php';
require_once 'functions.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid product ID.");
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);

$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Product not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $price = $_POST['price'];
    $description = trim($_POST['description']);
    $category_id = $_POST['category_id'];

    $stmt = $conn->prepare("
        UPDATE products
        SET name = ?, price = ?, description = ?, category_id = ?
        WHERE id = ?
    ");

    $stmt->execute([
        $name,
        $price,
        $description,
        $category_id,
        $id
    ]);

    header("Location: products.php");
    exit;
}
$stmt = $conn->query("SELECT * FROM categories");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            padding: 30px;
        }

        form {
            background: white;
            padding: 25px;
            max-width: 500px;
            margin: auto;
            border-radius: 10px;
        }

        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            box-sizing: border-box;
        }

        button {
            background: #ff4d4d;
            color: white;
            border: none;
            padding: 12px;
            cursor: pointer;
            width: 100%;
        }
    </style>
</head>
<body>

<form method="POST">

    <h2>Edit Product</h2>

    <label>Product Name</label>
    <input type="text" name="name"
           value="<?php echo htmlspecialchars($product['name']); ?>"
           required>

    <label>Price</label>
    <input type="number" step="0.01" name="price"
           value="<?php echo htmlspecialchars($product['price']); ?>"
           required>

    <label>Description</label>
    <textarea name="description"><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>

    <label>Category</label>
    <select name="category_id" required>
        <?php foreach ($categories as $category): ?>
            <option value="<?php echo $category['id']; ?>"
                <?php echo ($category['id'] == $product['category_id']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($category['name']); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Update Product</button>

</form>
</body>
</html>