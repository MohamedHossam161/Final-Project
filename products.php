<?php
require_once 'config/db.php';
require_once 'includes/header.php';

$db = $conn;
$stmt=$db->query("SELECT `category` FROM `products` GROUP BY category");
$categories = [];
foreach ($stmt as $cat){
    $categories[$cat['category']] = $cat['category'];
}
// echo "<pre>";
// print_r($categories);
// echo "</pre>";
$where = [];
$params = [];

if(isset($_GET['category']) && $_GET['category'] != '') {
    $where[] = "category = :category";
    $params[':category'] = $_GET['category'];
}

if(isset($_GET['search']) && $_GET['search'] != '') {
    $where[] = "(name LIKE :search OR description LIKE :search)";
    $params[':search'] = '%' . $_GET['search'] . '%';
}

if(isset($_GET['min_price']) && $_GET['min_price'] != '') {
    $where[] = "price >= :min_price";
    $params[':min_price'] = $_GET['min_price'];
}

if(isset($_GET['max_price']) && $_GET['max_price'] != '') {
    $where[] = "price <= :max_price";
    $params[':max_price'] = $_GET['max_price'];
}

$sql = "SELECT * FROM products";
if(!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY id DESC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
$total_products = count($products);
?>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Filter Products</h5>
                        
                        <form method="GET" action="products.php">
                            <div class="mb-3">
                                <label class="form-label">Search</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                                    <input type="text" name="search" class="form-control" value="<?php echo $_GET['search'] ?? ''; ?>" placeholder="Search products...">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select name="category" class="form-select">
                                    <option value="">All Categories</option>
                                    <?php foreach($categories as $key => $value): ?>
                                    <option value="<?php echo $key; ?>" <?php (isset($_GET['category']) && $_GET['category'] == $key) ? 'selected' : ''; ?>>
                                        <?php echo $value; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Price Range</label>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <input type="number" name="min_price" class="form-control" placeholder="Min" value="<?php echo $_GET['min_price'] ?? ''; ?>">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" name="max_price" class="form-control" placeholder="Max" value="<?php echo $_GET['max_price'] ?? ''; ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 mb-2">
                                <i class="bi bi-funnel"></i> Apply Filters
                            </button>
                            <a href="products.php" class="btn btn-outline-secondary w-100">
                                <i class="bi bi-arrow-repeat"></i> Reset
                            </a>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4>Products</h4>
                    <span class="text-muted"><?php echo $total_products; ?> products found</span>
                </div>
                
                <?php if($total_products > 0): ?>
                <div class="row g-4">
                    <?php foreach($products as $product): ?>
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <img src="<?php echo $product['image']; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>" style="height: 180px; object-fit: cover;">
                            <div class="card-body">
                                <span class="badge bg-primary mb-2"><?php echo $categories[$product['category']] ?? $product['category']; ?></span>
                                <h6 class="card-title"><?php echo $product['name']; ?></h6>
                                <p class="card-text small text-muted"><?php echo $product['description']; ?>...</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-primary">$<?php echo $product['price']; ?></span>
                                    <span class="badge bg-<?php echo $product['stock'] > 0 ? 'success' : 'danger'; ?>">
                                        <?php echo $product['stock'] > 0 ? 'In Stock' : 'Out of Stock'; ?>
                                    </span>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent">
                                <div class="d-grid gap-2">
                                    <?php if($product['stock'] > 0): ?>
                                    <button onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo $product['name']; ?>', <?php echo $product['price']; ?>, '<?php echo $product['image']; ?>', <?php echo $product['stock']; ?>)" class="btn btn-primary">
                                        <i class="bi bi-cart-plus"></i> Add to Cart
                                    </button>
                                    <?php endif; ?>
                                    <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-primary">
                                        <i class="bi bi-eye"></i> View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="alert alert-info text-center py-4">
                    <i class="bi bi-exclamation-circle fs-1"></i>
                    <h5 class="mt-3">No products found</h5>
                    <p>Try adjusting your filters or search criteria</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<script>
function addToCart(id, name, price, image, stock) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    
    const existingProduct = cart.find(item => item.id === id);
    
    if (existingProduct) {
        existingProduct.quantity += 1;
        showMessage(`تم زيادة كمية ${name} في السلة`);
    } else {
        cart.push({
            id: id,
            name: name,
            price: price,
            image: image,
            quantity: 1,
            stock: stock
        });
        showMessage(`تم إضافة ${name} إلى السلة`);
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
    
    // تحديث عداد السلة
    updateCartCounter();
}

function showMessage(text) {
    const msg = document.createElement('div');
    msg.className = 'alert alert-success position-fixed top-0 end-0 m-3';
    msg.style.zIndex = '9999';
    msg.innerHTML = text;
    document.body.appendChild(msg);
    
    setTimeout(() => msg.remove(), 2000);
}

function updateCartCounter() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const total = cart.reduce((sum, item) => sum + item.quantity, 0); // حساب المجموع: تستخدم reduce للمرور على كل المنتجات في السلة وجمع كمياتها (quantity). فلو اشتريت "قميصين" و "حذاء واحد"، سيظهر الرقم 3.
    const counter = document.getElementById('cart-counter');
    if (counter) {
        counter.textContent = total;
        counter.style.display = total > 0 ? 'inline' : 'none';
    }
}

document.addEventListener('DOMContentLoaded', updateCartCounter);
</script>

<?php require_once 'includes/footer.php'; ?>