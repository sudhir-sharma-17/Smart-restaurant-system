<?php
session_start();
require "db.php";

if (empty($_SESSION['cart'])) {
    echo "Cart empty. <a href='index.php'>Go back</a>";
    exit;
}

$address = $_POST['address'] ?? '';
$method = $_POST['payment_method'] ?? 'cod';

$items = json_encode($_SESSION['cart']);
$total = 0;
foreach ($_SESSION['cart'] as $i) $total += $i['qty'] * $i['price'];

$sql = "INSERT INTO orders (items,total_amount,payment_method,address)
        VALUES ('$items','$total','$method','$address')";
mysqli_query($conn,$sql);

$_SESSION['cart'] = [];
?>
<!DOCTYPE html>
<html>
<head>
<title>Order Placed</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div style="max-width:700px;margin:50px auto;background:#fff;padding:30px;border-radius:12px;text-align:center;">
  <h2 style="color:green;">🎉 Order Placed Successfully!</h2>
  <p><strong>Total Amount:</strong> ₹<?= $total ?></p>
  <p><strong>Payment Method:</strong> <?= $method ?></p>
  <p><strong>Address:</strong> <?= $address ?></p>

  <a href="previous_orders.php" style="color:#d62828;font-weight:bold;">View Previous Orders</a>
  <br><br>
  <a href="index.php" style="color:#28a745;font-weight:bold;">Back to Menu</a>
</div>

</body>
</html>
