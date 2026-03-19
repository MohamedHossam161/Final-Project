<?php
require_once 'config/db.php';
require_once 'includes/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);
    
    if (empty($email) || empty($password)) {
        $error = 'Please enter email and password';
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            
            // تذكرني
            if ($remember) {
                setcookie('user_email', $email, time() + (86400 * 30), "/");
            }
            
            // التوجيه للصفحة الرئيسية
            echo '<script>window.location.href = "index.php";</script>';
            exit;
        } else {
            $error = 'Invalid email or password';
        }
    }
}
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body p-5">
                        <h2 class="text-center mb-4">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </h2>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger">
                                <i class="bi bi-exclamation-triangle"></i> <?php echo $error; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="email" class="form-control" value="<?php echo $_COOKIE['user_email'] ?? ''; ?>" placeholder="Enter your email" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                                </div>
                            </div>
                            
                            <div class="mb-3 form-check">
                                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                                <label class="form-check-label" for="remember">Remember me</label>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 py-2 mb-3">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </button>
                            
                            <p class="text-center mb-2">
                                Don't have an account? 
                                <a href="register.php" class="text-decoration-none">Register here</a>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function updateCartCounter() {
    try {
        const cart = JSON.parse(localStorage.getItem('cart')) || [];
        const totalItems = cart.reduce((sum, item) => sum + (item.quantity || 0), 0);
        const cartCounter = document.getElementById('cart-counter');
        
        if (cartCounter) {
            cartCounter.textContent = totalItems;
            cartCounter.style.display = totalItems > 0 ? 'inline-block' : 'none';
        }
    } catch (e) {
        console.log('Error updating cart counter:', e);
    }
}

function addToCart(id, name, price, image, stock = 99) {
    try {
        if (stock <= 0) {
            alert('This product is out of stock');
            return false;
        }
        
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        const existingItem = cart.find(item => item.id == id);
        
        if (existingItem) {
            if (existingItem.quantity < stock) {
                existingItem.quantity += 1;
                showMessage(`Increased quantity of ${name}`, 'success');
            } else {
                alert(`Only ${stock} items available in stock`);
                return false;
            }
        } else {
            cart.push({
                id: id,
                name: name,
                price: price,
                image: image,
                quantity: 1,
                stock: stock
            });
            showMessage(`${name} added to cart`, 'success');
        }
        
        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartCounter();
        return true;
        
    } catch (e) {
        console.log('Error adding to cart:', e);
        showMessage('Error adding to cart', 'danger');
        return false;
    }
}

function showMessage(text, type = 'success') {
    const msg = document.createElement('div');
    msg.className = `alert alert-${type} position-fixed top-0 end-0 m-3`;
    msg.style.zIndex = '9999';
    msg.style.animation = 'slideIn 0.3s';
    msg.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="bi bi-${type === 'success' ? 'check-circle' : 'exclamation-circle'}-fill me-2"></i>
            <span>${text}</span>
        </div>
    `;
    document.body.appendChild(msg);
    
    setTimeout(() => {
        msg.style.animation = 'slideOut 0.3s';
        setTimeout(() => msg.remove(), 300);
    }, 2000);
}

const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
    #cart-counter {
        display: none;
    }
`;
document.head.appendChild(style);

// تحديث العداد عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', updateCartCounter);
window.addEventListener('pageshow', updateCartCounter);
</script>

<?php require_once 'includes/footer.php'; ?>