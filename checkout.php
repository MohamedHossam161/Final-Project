<?php
require_once 'config/db.php';
require_once 'includes/header.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = 'Please login first';
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$error = '';

// لو الفورم اتبعت
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // جلب البيانات من الفورم
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $payment = $_POST['payment'] ?? 'cash';
    $total = $_POST['total'] ?? 0;
    
    // لو البيانات ناقصة
    if (empty($name) || empty($email) || empty($phone) || empty($address)) {
        $error = 'Please fill all fields';
    } else {
        
        // إدخال الطلب في قاعدة البيانات
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, shipping_address, phone, payment_method, order_status) VALUES (?, ?, ?, ?, ?, 'pending')");
        
        if ($stmt->execute([$user_id, $total, $address, $phone, $payment])) {
            
            // مسح السلة من localStorage بالجافاسكريبت
            echo '<script>
                localStorage.removeItem("cart");
                alert("Order placed successfully!");
                window.location.href = "profile.php";
            </script>';
            exit;
            
        } else {
            $error = 'Database error';
        }
    }
}

// جلب السلة من localStorage (هتتجاب بالجافاسكريبت)
?>

<section class="py-5">
    <div class="container">
        <h1 class="mb-4">Checkout</h1>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <h5>Shipping Information</h5>
                        
                        <form method="POST" id="checkoutForm">
                            <input type="hidden" name="total" id="totalInput">
                            
                            <div class="mb-3">
                                <label>Full Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            
                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            
                            <div class="mb-3">
                                <label>Phone</label>
                                <input type="text" name="phone" class="form-control" required>
                            </div>
                            
                            <div class="mb-3">
                                <label>Address</label>
                                <textarea name="address" class="form-control" rows="3" required></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label>Payment Method</label>
                                <select name="payment" class="form-control">
                                    <option value="cash">Cash on Delivery</option>
                                    <option value="card">Credit Card</option>
                                    <option value="bank">Bank Transfer</option>
                                </select>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5>Order Summary</h5>
                        
                        <div id="cartItems"></div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between">
                            <strong>Subtotal:</strong>
                            <span id="subtotal">$0</span>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <strong>Shipping:</strong>
                            <span>$10</span>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between">
                            <strong>Total:</strong>
                            <strong id="total">$10</strong>
                        </div>
                        
                        <button onclick="submitOrder()" class="btn btn-success w-100 mt-3">
                            Place Order
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// عرض المنتجات في السلة
function showCart() {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    let cartDiv = document.getElementById('cartItems');
    let subtotal = 0;
    let html = '';
    
    for(let i = 0; i < cart.length; i++) {
        let item = cart[i];
        let total = item.price * item.quantity;
        subtotal += total;
        
        html += '<div class="d-flex justify-content-between mb-2">';
        html += '<span>' + item.name + ' x' + item.quantity + '</span>';
        html += '<span>$' + total.toFixed(2) + '</span>';
        html += '</div>';
    }
    
    cartDiv.innerHTML = html;
    
    document.getElementById('subtotal').innerHTML = '$' + subtotal.toFixed(2);
    document.getElementById('total').innerHTML = '$' + (subtotal + 10).toFixed(2);
    document.getElementById('totalInput').value = subtotal + 10;
}

// تقديم الطلب
function submitOrder() {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    
    if(cart.length == 0) {
        alert('Cart is empty');
        return;
    }
    
    document.getElementById('checkoutForm').submit();
}

// تشغيل الدالة أول ما الصفحة تفتح
showCart();
</script>

<?php require_once 'includes/footer.php'; ?>