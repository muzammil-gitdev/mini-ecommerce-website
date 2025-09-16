<?php
session_start();
include 'db.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_POST['id'])) {
    $id = intval($_POST['id']);

    // Fetch product from DB
    $result = $conn->query("SELECT * FROM products WHERE id=$id");
    $product = $result->fetch_assoc();

    if ($product) {
        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $id) {
                $item['qty']++;
                $found = true;
                break;
            }
        }
        if (!$found) {
            $_SESSION['cart'][] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'qty' => 1
            ];
        }
    }
}

$cartCount = array_sum(array_column($_SESSION['cart'], 'qty'));

// If called via AJAX, just return number
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo $cartCount;
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Ozone Mobiles - Add to Cart</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f6f9;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .box {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.15);
      text-align: center;
      width: 300px;
    }
    h2 {
      margin-bottom: 15px;
      color: #007bff;
    }
    p {
      font-size: 16px;
      margin-bottom: 20px;
    }
    a {
      display: inline-block;
      text-decoration: none;
      padding: 10px 15px;
      background: #28a745;
      color: #fff;
      border-radius: 8px;
      margin: 5px;
      transition: 0.3s;
    }
    a:hover {
      background: #218838;
    }
  </style>
</head>
<body>
  <div class="box">
    <h2>Item Added to Cart ✅</h2>
    <p>You currently have <strong><?php echo $cartCount; ?></strong> item(s) in your cart.</p>
    <a href="index.php">Continue Shopping</a>
    <a href="cart.php">View Cart</a>
  </div>
</body>
</html>
