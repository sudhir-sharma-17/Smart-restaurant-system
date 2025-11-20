<?php
session_start();

$id = $_POST['id'] ?? '';
$name = $_POST['name'] ?? '';
$price = floatval($_POST['price'] ?? 0);

if ($id && $name && $price > 0) {
    if (!isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] = ["name"=>$name,"price"=>$price,"qty"=>1];
    } else {
        $_SESSION['cart'][$id]["qty"]++;
    }
}

header("Location: index.php");
exit;
?>
