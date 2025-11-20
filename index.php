<?php
session_start();
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// Your dish list (same IDs & data)
$categories = [
  "breakfast" => [
    ["id"=>101,"name"=>"Dosha","desc"=>"Crispy dosa served with chutney & sambar.","price"=>80,"img"=>"dosha.jpeg"],
    ["id"=>102,"name"=>"Idle","desc"=>"Soft idlis served with coconut chutney.","price"=>70,"img"=>"idle.jpeg"],
    ["id"=>103,"name"=>"Medu Vada","desc"=>"Crispy medu vada with sambar.","price"=>60,"img"=>"Medu-vada.jpeg"]
  ],
  "lunch" => [
    ["id"=>201,"name"=>"North Indian Thali","desc"=>"Complete meal.","price"=>170,"img"=>"north.jpeg"],
    ["id"=>202,"name"=>"Grilled Chicken","desc"=>"Perfectly grilled spicy chicken.","price"=>350,"img"=>"grilled-chicken.jpeg"]
  ],
  "drinks" => [
    ["id"=>801,"name"=>"Cola","desc"=>"Refreshing chilled cola.","price"=>75,"img"=>"Coca.jpeg"],
    ["id"=>802,"name"=>"Coffee","desc"=>"Hot freshly prepared coffee.","price"=>40,"img"=>"cofee.jpeg"]
  ]
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Byte & Bite Restaurant</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
  <div class="logo">
    <svg viewBox="0 0 64 64">
      <circle cx="32" cy="32" r="30" stroke="#d62828" stroke-width="3" fill="#311d0a" />
      <text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle"
      fill="#d62828" font-size="26" font-weight="bold">B&B</text>
    </svg>
    Byte & Bite
  </div>

  <div style="margin-left:auto;display:flex;gap:12px;align-items:center;margin-right:18px;">
    <a href="cart.php" style="background:#28a745;color:#fff;padding:8px 12px;border-radius:10px;text-decoration:none;font-weight:700;">Cart</a>
    <a href="previous_orders.php" style="background:#d62828;color:#fff;padding:8px 12px;border-radius:10px;text-decoration:none;font-weight:700;">Previous Orders</a>
  </div>
</header>

<div class="page-container">

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <div class="search-bar">
      <input type="text" id="categorySearch" placeholder="Search categories...">
    </div>

    <ul class="menu-category" id="categoryList">
      <li class="active" data-cat="breakfast">Breakfast 🥐</li>
      <li data-cat="lunch">Lunch 🍛</li>
      <li data-cat="drinks">Drinks ☕</li>
    </ul>

    <div class="special-offers">🎉 Special Offer: 10% off all burgers this weekend!</div>
  </aside>

  <!-- MAIN AREA -->
  <main class="content">
    <div class="discount-banner">🔥 10% OFF on all Burgers! Limited Time Offer 🔥</div>

    <div class="slider-container">
      <div class="slider" id="dishSlider">
        <!-- JS fills dishes dynamically -->
      </div>
    </div>

    <nav class="slider-nav">
      <div class="slider-arrow" id="prevBtn">&#10094;</div>
      <div class="slider-arrow" id="nextBtn">&#10095;</div>
    </nav>
  </main>

  <!-- MY ORDER SIDE PANEL -->
  <aside class="order-details">
    <h3>My Order</h3>

    <div id="orderItems">No items in cart.</div>

    <div class="order-total" id="orderTotal">Total: ₹0.00</div>

    <label>City</label>
    <select id="locationCity">
      <option>New York</option>
      <option>Los Angeles</option>
      <option>Chicago</option>
    </select>

    <label>Street Address</label>
    <input type="text" id="locationStreet" placeholder="Enter street address"/>

    <button class="confirm-btn" id="confirmOrder">Continue to Payment</button>

  </aside>

</div>


<!-- ===================================================
     SWIGGY / ZOMATO STYLE PAYMENT MODAL
=================================================== -->

<div id="paymentPopup" class="payment-modal">
    <div class="payment-box">
        
        <h2>Select Payment Mode</h2>

        <div class="payment-option">
            <input type="radio" name="paymethod" value="upi" id="payUPI">
            <label for="payUPI">UPI Payment</label>
        </div>

        <div class="payment-option">
            <input type="radio" name="paymethod" value="card" id="payCARD">
            <label for="payCARD">Card Payment</label>
        </div>

        <div class="payment-option">
            <input type="radio" name="paymethod" value="cod" id="payCOD">
            <label for="payCOD">Cash on Delivery</label>
        </div>

        <!-- Dynamic fields -->
        <div id="paymentFields"></div>

        <button id="payNowBtn" class="payment-btn">Pay Now</button>

        <button id="closePayment" class="cancel-btn">Cancel</button>

        <div id="paymentSuccess" class="payment-success">✔ Payment Successful!</div>
    </div>
</div>


<script src="script.js" defer></script>

</body>
</html>
