<?php
include './includes/header.php'
?>

<section class="bg-primary text-white py-5">
    <div class="container text-center py-5">
        <h1 class="display-4 fw-bold mb-4">Welcome to Our Store</h1>
        <p class="lead mb-4">Shop the latest tech products with best prices and guaranteed quality</p>
        <a href="products.php" class="btn btn-warning btn-lg px-5">
            Shop Now <i class="bi bi-arrow-right"></i>
        </a>
    </div>
</section>

<div class="container my-2">
    <h2 class="text-center mb-5 position-relative">
        Featured Products
        <span class="position-absolute bottom-0 start-50 translate-middle-x bg-warning" style="width: 80px; height: 3px;"></span>
    </h2>
    <div class="row">
        <?php
        $stmt = $conn->query('SELECT * FROM products WHERE featured = 1 ORDER BY id DESC LIMIT 4');
        $products = $stmt->fetchAll();
        foreach ($products as $product) { ?>
            <div class="col-md-3 mb-4">
                <div class="card p-2 shadow-sm h-100">
                    <img class="card-img-top" src="<?= $product['image'] ?>" height="200" style="object-fit: cover;" alt="<?= $product['name'] ?>" />
                    <div class="card-body">
                        <h4 class="card-title"><?= $product['name'] ?></h4>
                        <h5 class="card-text text-primary fw-bold">$<?= number_format($product['price'], 2) ?>
                            <span class="ms-3 badge bg-<?= $product['stock'] > 0 ? 'success' : 'danger'; ?>">
                                <?= $product['stock'] > 0 ? 'In Stock' : 'Out of Stock'; ?>
                            </span>
                        </h5>

                        <div class="d-grid gap-2">
                            <a href="product.php?id=<?= $product['id']; ?>" class="btn btn-outline-primary">
                                <i class="bi bi-eye"></i> View Details
                            </a>
                            <?php if ($product['stock'] > 0): ?>
                                <button onclick="addToCart(<?= $product['id']; ?>, '<?= addslashes($product['name']); ?>', <?= $product['price']; ?>, '<?= $product['image']; ?>')" class="btn btn-primary">
                                    <i class="bi bi-cart-plus"></i> Add to Cart
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<script>
// دالة بسيطة للإضافة للسلة (مع الصورة)
function addToCart(id, name, price, image) {
    // جلب السلة من localStorage
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    
    // البحث عن المنتج
    let found = false;
    for(let i = 0; i < cart.length; i++) {
        if(cart[i].id == id) {
            cart[i].quantity = cart[i].quantity + 1;
            found = true;
            break;
        }
    }
    
    // إذا مش موجود
    if(found == false) {
        cart.push({
            id: id,
            name: name,
            price: price,
            image: image,  // هنا الصورة
            quantity: 1
        });
    }
    
    // حفظ في localStorage
    localStorage.setItem('cart', JSON.stringify(cart));
    
    // تحديث العداد
    let total = 0;
    for(let i = 0; i < cart.length; i++) {
        total = total + cart[i].quantity;
    }
    
    let counter = document.getElementById('cart-counter');
    if(counter) {
        counter.innerHTML = total;
        if(total > 0) {
            counter.style.display = 'inline';
        } else {
            counter.style.display = 'none';
        }
    }
    
    // رسالة بسيطة
    alert(name + ' added to cart!');
}

// تحديث العداد أول ما الصفحة تتحمل
window.onload = function() {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    let total = 0;
    for(let i = 0; i < cart.length; i++) {
        total = total + cart[i].quantity;
    }
    
    let counter = document.getElementById('cart-counter');
    if(counter) {
        counter.innerHTML = total;
        if(total > 0) {
            counter.style.display = 'inline';
        } else {
            counter.style.display = 'none';
        }
    }
}
</script>

<style>
.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    transition: all 0.3s ease;
}
</style>

<?php
include './includes/footer.php'
?>