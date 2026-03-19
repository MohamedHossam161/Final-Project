<?php
require_once 'config/db.php';
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = 'Please login first';
    echo '<script>window.location.href = "login.php";</script>';
    exit;
}

$user_id = $_SESSION['user_id'];
$order_id = $_GET['id'] ?? 0;
$message = '';
$error = '';

if (isset($_POST['cancel_order'])) {
        $check = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ? AND order_status = 'pending'");
        $check->execute([$order_id, $user_id]);
        $order_check = $check->fetch();
        
        if ($order_check) {
            $update = $conn->prepare("UPDATE orders SET order_status = 'cancelled' WHERE id = ?");
            if ($update->execute([$order_id])) {
                $message = 'Order cancelled successfully';
            } else {
                $error = 'Failed to cancel order';
            }
        } else {
            $error = 'Order cannot be cancelled or not found';
        }

}

// جلب تفاصيل الطلب
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$order_id, $user_id]);
$order = $stmt->fetch();

if (!$order) {
    $_SESSION['error'] = 'Order not found';
    echo '<script>window.location.href = "profile.php";</script>';
    exit;
}

    $stmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
    $stmt->execute([$order_id]);
    $order_items = $stmt->fetchAll();
?>

<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>
                <i class="bi bi-box"></i> Order Details
            </h1>
            <a href="profile.php" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left"></i> Back to Profile
            </a>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle"></i> <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle"></i> <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="row">
            <div class="col-md-8">
                <div class="card shadow mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-info-circle"></i> Order Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Order Number:</label>
                                <p class="form-control-plaintext">#<?php echo $order['id']; ?></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Order Date:</label>
                                <p class="form-control-plaintext"><?php echo date('F j, Y, g:i a', strtotime($order['created_at'])); ?></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Order Status:</label>
                                <p class="form-control-plaintext">
                                    <?php
                                    $status_class = [
                                        'pending' => 'warning',
                                        'processing' => 'info',
                                        'shipped' => 'primary',
                                        'delivered' => 'success',
                                        'cancelled' => 'danger'
                                    ];
                                    $status = $order['order_status'] ?? 'pending';
                                    $class = $status_class[$status] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?php echo $class; ?> p-2">
                                        <?php echo ucfirst($status); ?>
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Payment Method:</label>
                                <p class="form-control-plaintext">
                                    <?php 
                                    $method = $order['payment_method'] ?? 'cash';
                                    echo ucfirst($method); 
                                    ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card shadow mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-cart"></i> Order Items</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($order_items)): ?>
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> No items details available
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th>Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($order_items as $item): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <?php if (!empty($item['image'])): ?>
                                                        <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['product_name']; ?>" style="width: 50px; height: 50px; object-fit: cover;" class="me-2">
                                                    <?php endif; ?>
                                                    <?php echo $item['product_name']; ?>
                                                </div>
                                            </td>
                                            <td>$<?php echo number_format($item['price'], 2); ?></td>
                                            <td><?php echo $item['quantity']; ?></td>
                                            <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="3" class="text-end">Subtotal:</th>
                                            <th>$<?php echo number_format($order['total_amount'] ?? 0, 2); ?></th>
                                        </tr>
                                        <?php if (isset($order['shipping_cost']) && $order['shipping_cost'] > 0): ?>
                                        <tr>
                                            <th colspan="3" class="text-end">Shipping:</th>
                                            <th>$<?php echo number_format($order['shipping_cost'], 2); ?></th>
                                        </tr>
                                        <?php endif; ?>
                                        <?php if (isset($order['tax']) && $order['tax'] > 0): ?>
                                        <tr>
                                            <th colspan="3" class="text-end">Tax:</th>
                                            <th>$<?php echo number_format($order['tax'], 2); ?></th>
                                        </tr>
                                        <?php endif; ?>
                                        <tr>
                                            <th colspan="3" class="text-end">Total:</th>
                                            <th class="text-primary">$<?php echo number_format($order['total_amount'] ?? 0, 2); ?></th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card shadow mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="bi bi-truck"></i> Shipping Information</h5>
                    </div>
                    <div class="card-body">
                        <p>
                            <strong>Address:</strong><br>
                            <?php echo nl2br(htmlspecialchars($order['shipping_address'] ?? 'No address provided')); ?>
                        </p>
                        <p>
                            <strong>Phone:</strong><br>
                            <?php echo htmlspecialchars($order['phone'] ?? 'No phone provided'); ?>
                        </p>
                        <?php if (!empty($order['notes'])): ?>
                        <p>
                            <strong>Notes:</strong><br>
                            <?php echo(htmlspecialchars($order['notes'])); ?>
                        </p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="card shadow">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0"><i class="bi bi-gear"></i> Actions</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($order['order_status'] == 'pending'): ?>
                            <form method="POST" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                                <input type="hidden" name="cancel_order" value="1">
                                <button type="submit" class="btn btn-danger w-100 mb-2">
                                    <i class="bi bi-x-circle"></i> Cancel Order
                                </button>
                            </form>
                        <?php endif; ?>
                        
                        <?php if ($order['order_status'] == 'delivered'): ?>
                            <button class="btn btn-success w-100 mb-2" onclick="reorder(<?php echo $order['id']; ?>)">
                                <i class="bi bi-arrow-repeat"></i> Reorder
                            </button>
                        <?php endif; ?>
                        
                        <button class="btn btn-outline-primary w-100" onclick="window.print()">
                            <i class="bi bi-printer"></i> Print Invoice
                        </button>
                        
                        <?php if ($order['order_status'] == 'cancelled'): ?>
                            <div class="alert alert-danger mt-3 mb-0 text-center">
                                <i class="bi bi-exclamation-triangle"></i> This order has been cancelled
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function reorder(orderId) {
    alert('Products added to cart');
    window.location.href = 'cart.php';
}
</script>

<style>
@media print {
    .btn, .col-md-4, .navbar, footer, .alert, form {
        display: none !important;
    }
    .col-md-8 {
        width: 100% !important;
    }
    .card {
        border: 1px solid #ddd !important;
        box-shadow: none !important;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>