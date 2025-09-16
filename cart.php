<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

# Remove item
if (isset($_GET['remove'])) {
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $_GET['remove']) {
            unset($_SESSION['cart'][$key]);
        }
    }
    $_SESSION['cart'] = array_values($_SESSION['cart']); // reindex array
}

$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your Cart - Ozone Mobiles</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f6f9;
      margin: 0;
      padding: 20px;
    }
    .cart-container {
      max-width: 900px;
      margin: auto;
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
      animation: fadeIn 0.7s ease-in-out;
    }
    h1 {
      text-align: center;
      margin-bottom: 20px;
      color: #007bff;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
    }
    th, td {
      padding: 14px;
      text-align: center;
    }
    th {
      background: #007bff;
      color: white;
      font-weight: bold;
    }
    tr:nth-child(even) {
      background: #f9f9f9;
    }
    tr:hover {
      background: #f1f7ff;
    }
    .remove-btn {
      color: #fff;
      background: #dc3545;
      padding: 6px 12px;
      border-radius: 6px;
      text-decoration: none;
      transition: 0.3s;
    }
    .remove-btn:hover {
      background: #b52a37;
    }
    .summary {
      text-align: right;
      font-size: 18px;
      margin-bottom: 20px;
    }
    .btn {
      display: inline-block;
      padding: 12px 18px;
      margin: 5px;
      border-radius: 8px;
      text-decoration: none;
      transition: 0.3s;
      font-weight: bold;
    }
    .btn-checkout {
      background: #28a745;
      color: #fff;
    }
    .btn-checkout:hover {
      background: #218838;
    }
    .btn-shop {
      background: #007bff;
      color: #fff;
    }
    .btn-shop:hover {
      background: #0056b3;
    }
    .empty-cart {
      text-align: center;
      padding: 40px;
      font-size: 18px;
      color: #555;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-15px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <div class="cart-container">
    <h1>Your Shopping Cart</h1>

    <?php if (count($_SESSION['cart']) > 0) { ?>
      <table>
        <tr>
          <th>Product</th>
          <th>Qty</th>
          <th>Price</th>
          <th>Remove</th>
        </tr>
        <?php foreach ($_SESSION['cart'] as $item) { 
          $total += $item['price'] * $item['qty'];
        ?>
        <tr>
          <td><?php echo $item['name']; ?></td>
          <td><?php echo $item['qty']; ?></td>
          <td>$<?php echo number_format($item['price'] * $item['qty'], 2); ?></td>
          <td><a class="remove-btn" href="cart.php?remove=<?php echo $item['id']; ?>">Remove</a></td>
        </tr>
        <?php } ?>
      </table>

      <div class="summary">
        <strong>Total: $<?php echo number_format($total, 2); ?></strong>
      </div>

      <div style="text-align: right;">
        <a href="index.php" class="btn btn-shop">Continue Shopping</a>
        <a href="checkout.php" class="btn btn-checkout">Proceed to Checkout</a>
      </div>
    <?php } else { ?>
      <div class="empty-cart">
        🛒 Your cart is empty.<br><br>
        <a href="index.php" class="btn btn-shop">Browse Mobiles</a>
      </div>
    <?php } ?>
  </div>
</body>
</html>
