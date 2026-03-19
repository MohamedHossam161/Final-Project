<?php
require_once 'config/db.php';
require_once 'includes/header.php';

$db = $conn;
?>

<section class="py-5">
    <div class="container">
        <h1 class="mb-4">Shopping Cart</h1>
        
        <!-- Cart Items Container -->
        <div id="cart-container">
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// عرض محتويات السلة
function displayCart() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const container = document.getElementById('cart-container');
    
    if (cart.length === 0) {
        container.innerHTML = `
            <div class="text-center py-5">
                <i class="bi bi-cart-x display-1 text-muted"></i>
                <h3 class="mt-3">Your cart is empty</h3>
                <a href="products.php" class="btn btn-primary btn-lg mt-3">Continue Shopping</a>
            </div>
        `;
        return;
    }
    
    let subtotal = 0;
    let itemsHTML = '';
    
    cart.forEach((item, index) => {
        const itemTotal = item.price * item.quantity;
        subtotal += itemTotal;
        
        itemsHTML += `
            <div class="row align-items-center mb-3 pb-3 border-bottom">
                <div class="col-md-2">
                    <img src="${item.image}" class="img-fluid rounded" alt="${item.name}">
                </div>
                <div class="col-md-3">
                    <h6>${item.name}</h6>
                    <small>$${item.price}</small>
                </div>
                <div class="col-md-3">
                    <input type="number" class="form-control quantity-input" value="${item.quantity}" min="1" max="${item.stock}" data-index="${index}" style="width: 80px;">
                </div>
                <div class="col-md-2">
                    <span>$${itemTotal}</span>
                </div>
                <div class="col-md-2 text-end">
                    <button class="btn btn-sm btn-danger" onclick="removeItem(${index})">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        `;
    });
    
    const total = subtotal + 10;
    container.innerHTML = `
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        ${itemsHTML}
                        
                        <div class="d-flex justify-content-between mt-3">
                            <a href="products.php" class="btn btn-outline-primary">Continue Shopping</a>
                            <button class="btn btn-primary" onclick="updateCart()">Update Cart</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5>Order Summary</h5>
                        <div class="d-flex justify-content-between">
                            <span>Subtotal:</span>
                            <span>$${subtotal}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Shipping:</span>
                            <span>$10.00</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold">
                            <span>Total:</span>
                            <span>$${total}</span>
                        </div>
                        
                        <button class="btn btn-primary w-100 mt-3" onclick="checkout()">
                            Proceed to Checkout
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
}

// تحديث الكميات
function updateCart() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const inputs = document.querySelectorAll('.quantity-input');
    
    inputs.forEach(input => {
        const index = input.dataset.index;
        const newQuantity = parseInt(input.value);
        
        if (newQuantity > 0) {
            cart[index].quantity = newQuantity;
        }
    });
    
    localStorage.setItem('cart', JSON.stringify(cart));
    displayCart();
    updateCartCounter();
}

function removeItem(index) {
    if (confirm('Remove this item?')) {
        const cart = JSON.parse(localStorage.getItem('cart')) || [];
        cart.splice(index, 1);
        localStorage.setItem('cart', JSON.stringify(cart));
        displayCart();
        updateCartCounter();
    }
}

function checkout() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    if (cart.length === 0) {
        alert('Your cart is empty!');
    } else {
        window.location.href = 'checkout.php';
    }
}

function updateCartCounter() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const total = cart.reduce((sum, item) => sum + item.quantity, 0);
    const counter = document.getElementById('cart-counter');
    if (counter) {
        counter.textContent = total;
        counter.style.display = total > 0 ? 'inline' : 'none';
    }
}

// تشغيل عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', () => {
    displayCart();
    updateCartCounter();
});
</script>

<?php require_once 'includes/footer.php'; ?>