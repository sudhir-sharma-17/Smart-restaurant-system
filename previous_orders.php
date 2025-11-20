<?php
require "db.php";
$res = mysqli_query($conn,"SELECT * FROM orders ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Previous Orders</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div style="max-width:1000px;margin:30px auto;background:#fff;padding:20px;border-radius:12px;">
<h2>📜 Previous Orders</h2>

<table style="width:100%;border-collapse:collapse;">
<tr style="background:#d62828;color:white;">
  <th>ID</th><th>Items</th><th>Total</th><th>Payment</th><th>Address</th><th>Date</th>
</tr>

<?php while($o=mysqli_fetch_assoc($res)): ?>
<tr>
  <td style="padding:10px;border:1px solid #eee;"><?= $o['id'] ?></td>
  <td style="padding:10px;border:1px solid #eee;">
    <?php
    $items = json_decode($o['items'],true);
    foreach($items as $it){
      echo $it['name']." × ".$it['qty']."<br>";
    }
    ?>
  </td>
  <td style="padding:10px;border:1px solid #eee;"><?= $o['total_amount'] ?></td>
  <td style="padding:10px;border:1px solid #eee;"><?= $o['payment_method'] ?></td>
  <td style="padding:10px;border:1px solid #eee;"><?= $o['address'] ?></td>
  <td style="padding:10px;border:1px solid #eee;"><?= $o['order_time'] ?></td>
</tr>
<?php endwhile; ?>

</table>

<br>
<a href="index.php" style="color:#d62828;font-weight:bold;">Back to Menu</a>
</div>

</body>
</html>
