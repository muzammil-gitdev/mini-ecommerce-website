<?php
session_start();
$total = 0;

if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['qty'];
    }
}

$_SESSION['cart'] = []; // clear cart after checkout
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Checkout - Ozone Mobiles</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f6f9;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .checkout-box {
      background: #fff;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.15);
      text-align: center;
      width: 400px;
      animation: fadeIn 0.8s ease-in-out;
    }
    .checkout-box h1 {
      color: #28a745;
      margin-bottom: 15px;
    }
    .checkout-box p {
      font-size: 18px;
      margin-bottom: 25px;
      color: #333;
    }
    .checkout-box strong {
      font-size: 20px;
      color: #007bff;
    }
    .checkout-box a {
      display: inline-block;
      margin: 8px;
      padding: 12px 18px;
      border-radius: 8px;
      text-decoration: none;
      transition: 0.3s;
    }
    .btn-shop {
      background: #007bff;
      color: #fff;
    }
    .btn-shop:hover {
      background: #0056b3;
    }
    .btn-home {
      background: #28a745;
      color: #fff;
    }
    .btn-home:hover {
      background: #1e7e34;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <div class="checkout-box">
    <h1>🎉 Checkout Successful</h1>
    <p>Your order has been placed successfully!</p>
    <p>Total Paid: <strong>$<?php echo $total; ?></strong></p>
    <a href="index.php" class="btn-shop">Continue Shopping</a>
    <a href="index.php" class="btn-home">Back to Home</a>
  </div>
</body>
</html>
