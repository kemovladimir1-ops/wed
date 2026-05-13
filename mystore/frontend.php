<?php
session_start();
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product = $_POST['product'];
    $price = $_POST['price'];
    $cart[] = ['product' => $product, 'price' => $price];
    $_SESSION['cart'] = $cart;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Shopping Cart</title>
</head>
<body>
  <h1>Your Cart</h1>
  <ul>
    <?php foreach ($cart as $item): ?>
      <li><?php echo $item['product'] . " - $" . $item['price']; ?></li>
    <?php endforeach; ?>
  </ul>
  <a href="checkout.php">Proceed to Checkout</a>
</body>
</html>