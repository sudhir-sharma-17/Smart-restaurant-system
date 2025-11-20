<?php
session_start();
$cart = $_SESSION['cart'] ?? [];

$total = 0;
foreach ($cart as $c) $total += $c['qty'] * $c['price'];
?>
<!DOCTYPE html>
<html>
<head>
<title>My Cart</title>
<link rel="stylesheet" href="style.css">
<style>
.container{max-width:900px;margin:30px auto;background:#fff;padding:20px;border-radius:12px;}
.cart-table{width:100%;border-collapse:collapse;}
.cart-table th,.cart-table td{padding:12px;border:1px solid #eee;text-align:left;}
.cart-table th{background:#f7f7f7;}
.btn {padding:10px 14px;border-radius:10px;border:none;font-weight:700;cursor:pointer;}
.btn-update{background:#d62828;color:#fff;}
.btn-go{background:#28a745;color:#fff;}
</style>
</head>
<body>

<div class="container">
  <h2>🛒 My Cart</h2>

  <?php if (empty($cart)): ?>
    <p>Your cart is empty. <a href="index.php">Back to menu</a></p>
  <?php else: ?>
  
  <form method="post" action="cart.php">
  <table class="cart-table">
    <tr>
      <th>Item</th><th>Price</th><th>Qty</th><th>Subtotal</th>
    </tr>
    <?php foreach ($cart as $id=>$item): ?>
    <tr>
      <td><?= $item['name'] ?></td>
      <td><?= $item['price'] ?></td>
      <td><input type="number" name="qty[<?= $id ?>]" min="0" value="<?= $item['qty'] ?>"></td>
      <td><?= $item['qty'] * $item['price'] ?></td>
    </tr>
    <?php endforeach; ?>
  </table>

  <button class="btn btn-update" name="update">Update Cart</button>
  </form>

  <p style="font-size:20px;font-weight:bold;margin-top:20px;">Total: ₹<?= $total ?></p>

  <form action="confirm_order.php" method="post">
    <input name="address" required placeholder="Enter delivery address" 
    style="padding:10px;width:60%;border-radius:8px;border:1px solid #ccc;">
    
    <select name="payment_method" style="padding:10px;border-radius:8px;border:1px solid #ccc;">
      <option value="cod">Cash on Delivery</option>
      <option value="upi">UPI Payment</option>
      <option value="card">Card Payment</option>
    </select>

    <button class="btn btn-go">Place Order</button>
  </form>

  <?php endif; ?>
</div>

<?php
// Update cart
if (isset($_POST['update'])) {
  foreach ($_POST['qty'] as $id=>$newQty) {
    if ($newQty <= 0) unset($_SESSION['cart'][$id]);
    else $_SESSION['cart'][$id]['qty'] = $newQty;
  }
  header("Location: cart.php");
  exit;
}
?>

</body>
</html>
