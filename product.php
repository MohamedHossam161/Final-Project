<?php
require_once 'includes/header.php';

$db = $conn;


$product_id = $_GET['id'] ?? 0;

$stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();


$query = "SELECT * FROM products WHERE category = ? AND id != ?";
$stmt = $db->prepare($query);
$stmt->execute([$product['category'], $product_id]);
$related_products = $stmt->fetchAll();
?>

<section class="py-5">
    <div class="container">

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm">
                    <img src="<?= $product['image']; ?>" class="card-img-top" style="height: 400px">
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        
                        <h1 class="mb-3"><?=$product['name']; ?></h1>
                        
                        <div class="mb-3">
                            <h3 class="text-primary fw-bold">$<?=$product['price']?></h3>
                        </div>
                        
                        <div class="mb-3">
                            <span class="fw-bold">Numner In Stock : </span>
                            <span class="badge bg-<?=$product['stock'] > 0 ? 'success' : 'danger'; ?>">
                                <?=$product['stock'] > 0 ? 'In Stock ' . $product['stock'] . ' items' : 'Out of Stock'; ?>
                            </span>
                        </div>

                        <div class="mb-4">
                            <h5>Description:</h5>
                            <p class="text-muted"><?=$product['description']; ?></p>
                        </div>
                        <span class="badge bg-primary mb-3"><?= $product['category']; ?></span>
                        
                        <?php if ($product['stock'] > 0): ?>
                            <div class="row g-3 mb-4">
                                <div class="col-md-4">
                                    <label class="form-label fw-bold">Quantity</label>
                                    <div class="input-group">
                                        <button class="btn btn-outline-secondary" type="button" onclick="decreaseQuantity()">-</button>
                                        <input type="number" id="quantity" class="form-control text-center" value="1" min="1" max="<?= $product['stock']; ?>">
                                        <button class="btn btn-outline-secondary" type="button" onclick="increaseQuantity()">+</button>
                                    </div>
                                </div>
                                <div class="col-md-8 d-flex align-items-end">
                                    <button onclick="addToCart(<?php echo $product['id']; ?>, document.getElementById('quantity').value)" class="btn btn-primary btn-lg w-100">
                                        <i class="bi bi-cart-plus"></i> Add to Cart
                                    </button>
                                </div>
                            </div>
                        <?php else: ?>
                            <button class="btn btn-secondary btn-lg w-100" disabled>
                                <i class="bi bi-x-circle"></i> Out of Stock
                            </button>
                        <?php endif; ?>
                        <hr>
                        <div class="d-flex">
                            <button class="btn btn-outline-secondary flex-grow-1" onclick="alert('Product added to wishlist')">
                                <i class="bi bi-heart"></i> Add to Wishlist
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php if (!empty($related_products)): ?>
            <div class="row mt-5">
                    <h3 class="m-1 bg-success p-3 text-center text-white fw-bold rounded-4">Related Products</h3>
                    <div class="row g-2">
                        <?php foreach ($related_products as $product): ?>
                            <div class="col-md-3">
                                <div class="card shadow-sm">
                                    <img src="<?= $product['image']; ?>" class="card-img-top" alt="<?= $product['name']; ?>" style="height: 150px;">
                                    <div class="card-body">
                                        <h6 class="card-title"><?= $product['name']; ?></h6>
                                        <span class="fw-bold text-primary">$<?= $product['price']?></span>
                                    </div>
                                    <div class="card-footer bg-transparent">
                                        <a href="product.php?id=<?= $product['id']; ?>" class="btn btn-outline-primary w-100">View</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
    function increaseQuantity() {
        let input = document.getElementById('quantity');
        let max = parseInt(input.getAttribute('max'));
        let current = parseInt(input.value);
        if (current < max) {
            input.value = current + 1;
        }
    }

    function decreaseQuantity() {
        let input = document.getElementById('quantity');
        let current = parseInt(input.value);
        if (current > 1) {
            input.value = current - 1;
        }
    }


    // دالة إضافة المنتج إلى localStorage
function addToCart(productId, quantity) {
    quantity = parseInt(quantity);
    
    if (quantity < 1 || quantity > <?= $product['stock']; ?>) {
        alert('الكمية غير صحيحة');
        return;
    }
    
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    
    const existingProductIndex = cart.findIndex(item => item.id === productId);
    
    if (existingProductIndex !== -1) {
        cart[existingProductIndex].quantity += quantity;
    } else {
        cart.push({
            id: productId,
            name: '<?= $product['name']; ?>',
            price: <?= $product['price']; ?>,
            image: '<?= $product['image']; ?>',
            quantity: quantity,
            stock: <?= $product['stock']; ?>
        });
    }
    
    // حفظ السلة في localStorage
    localStorage.setItem('cart', JSON.stringify(cart));
    
    // عرض رسالة نجاح مع تحديث عداد السلة
    showNotification('تم إضافة المنتج إلى السلة بنجاح');
    updateCartCounter();
}

function showNotification(message) {
    const notification = document.createElement('div');
    notification.className = 'alert alert-success position-fixed top-0 end-0 m-3';
    notification.style.zIndex = '9999';
    notification.style.animation = 'slideIn 0.5s';
    notification.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="bi bi-check-circle-fill me-2"></i>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);

    setTimeout(() => {
        notification.style.animation = 'slideOut 0.5s';
        setTimeout(() => {
            notification.remove();
        }, 500);
    }, 3000);
}

function updateCartCounter() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    
    const cartCounter = document.getElementById('cart-counter');
    if (cartCounter) {
        cartCounter.textContent = totalItems;
        cartCounter.style.display = totalItems > 0 ? 'inline-block' : 'none';
    }
    
    const cartIcon = document.querySelector('.cart-icon');
    if (cartIcon) {
        cartIcon.setAttribute('data-count', totalItems);
    }
}

// تحديث عداد السلة عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', function() {
    updateCartCounter();
});
</script>

<?php require_once 'includes/footer.php'; ?>