<?php
session_start();
include 'db.php';
$result = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Ozone Mobiles</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Header with cart -->
<header class="header">
  <h1>📱 Ozone Mobiles</h1>
  <div class="cart-icon" onclick="window.location.href='cart.php'">
    🛒 <span id="cart-count"><?php echo isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0; ?></span>
  </div>
</header>

<!-- Products -->
<div class="products">
  <?php while($row = $result->fetch_assoc()) { ?>
    <div class="product-card">
      <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
      <h3><?php echo $row['name']; ?></h3>
      <p>$<?php echo $row['price']; ?></p>
      <button onclick="addToCart(<?php echo $row['id']; ?>)">Add to Cart</button>
    </div>
  <?php } ?>
</div>

<script src="script.js"></script>
</body>
</html>
