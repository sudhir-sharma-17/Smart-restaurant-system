/* ===== DISH DATA ===== */
const categories = {
    breakfast: [
        {id:101, name:'Dosha', desc:'Crispy dosa...', price:80, img:'images/dosha.jpeg'},
        {id:102, name:'Idle', desc:'Soft idlis...', price:70, img:'images/idle.jpeg'},
        {id:103, name:'Medu Vada', desc:'Crispy vada...', price:60, img:'images/Medu-vada.jpeg'}
    ],
    lunch: [
        {id:201, name:'North Indian Thali', desc:'Full thali...', price:170, img:'images/north.jpeg'},
        {id:202, name:'Grilled Chicken', desc:'Spicy grilled...', price:350, img:'images/grilled-chicken.jpeg'}
    ],
    drinks: [
        {id:801, name:'Cola', desc:'Refreshing drink...', price:75, img:'images/Coca.jpeg'},
        {id:802, name:'Coffee', desc:'Hot coffee...', price:40, img:'images/cofee.jpeg'}
    ]
};

let selectedCategory = "breakfast";
let cart = [];

/* ===== RENDER DISHES ===== */
function renderDishes() {
    const area = document.getElementById("dishSlider");
    if (!area) return;
    area.innerHTML = "";

    categories[selectedCategory].forEach(d => {
        area.innerHTML += `
        <div class="dish-card">
          <img src="${d.img}">
          <div class="dish-info">
            <h4>${d.name}</h4>
            <p>${d.desc}</p>
            <div class="dish-price">₹${d.price}</div>
            <button class="add-to-cart-btn" onclick="addToCart(${d.id})">Add to Cart</button>
          </div>
        </div>`;
    });
}

/* ===== CATEGORY CLICK ===== */
document.getElementById("categoryList").onclick = e => {
    if (e.target.dataset.cat) {
        selectedCategory = e.target.dataset.cat;
        renderDishes();
    }
};

/* ===== CART LOGIC ===== */
function addToCart(id) {
    let dish = Object.values(categories).flat().find(i => i.id == id);
    let item = cart.find(i => i.id == id);

    if (item) item.qty++;
    else cart.push({...dish, qty:1});

    renderCart();
}

function renderCart() {
    const list = document.getElementById("orderItems");
    const totalBox = document.getElementById("orderTotal");

    if (!cart.length) {
        list.innerHTML = "No items in cart.";
        totalBox.innerHTML = "Total: ₹0.00";
        return;
    }

    let total = 0;
    list.innerHTML = "";

    cart.forEach(i => {
        total += i.qty * i.price;
        list.innerHTML += `
        <div class="order-item">
          <strong>${i.name}</strong><br>
          Qty: ${i.qty}<br>
          ₹${i.qty * i.price}
        </div>`;
    });

    totalBox.innerHTML = "Total: ₹" + total;
}

/* =====================================================
   🚀 SWIGGY/ZOMATO STYLE PAYMENT SYSTEM
===================================================== */

const modal = document.getElementById("paymentPopup");
const closeBtn = document.getElementById("closePayment");
const paymentFields = document.getElementById("paymentFields");

/* OPEN PAYMENT MODAL */
document.getElementById("confirmOrder").onclick = function () {

    if (!cart.length) {
        alert("Add items to cart!");
        return;
    }

    let address = document.getElementById("locationStreet").value.trim();
    if (address === "") {
        alert("Enter delivery address!");
        return;
    }

    modal.style.display = "flex";
};

/* CLOSE PAYMENT MODAL */
closeBtn.onclick = () => {
    modal.style.display = "none";
    paymentFields.innerHTML = "";
};

/* PAYMENT OPTION CHANGE */
document.querySelectorAll("input[name='paymethod']").forEach(opt => {
    opt.addEventListener("change", () => {

        if (opt.value === "upi") {
            paymentFields.innerHTML = `
                <input class="pay-input" type="text" placeholder="Enter UPI ID (example@upi)">
            `;
        }

        else if (opt.value === "card") {
            paymentFields.innerHTML = `
                <input class="pay-input" type="text" maxlength="16" placeholder="Card Number">
                <input class="pay-input" type="text" maxlength="5" placeholder="MM/YY">
                <input class="pay-input" type="password" maxlength="3" placeholder="CVV">
            `;
        }

        else {
            paymentFields.innerHTML = "";
        }

    });
});

/* PAY NOW BUTTON */
document.getElementById("payNowBtn").onclick = function () {

    const selected = document.querySelector("input[name='paymethod']:checked");

    if (!selected) {
        alert("Please select a payment mode");
        return;
    }

    document.getElementById("paymentSuccess").style.display = "block";

    setTimeout(() => {
        modal.style.display = "none";
        window.location.href = "confirm_order.php";
    }, 1200);
};

/* ===== INITIAL PAGE LOAD FIX ===== */
document.addEventListener("DOMContentLoaded", function () {
    renderDishes();
    renderCart();
});
