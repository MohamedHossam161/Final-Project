<?php
require_once 'includes/header.php';
$message_sent = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name=$_POST['name'];
    echo "    <div
        class='alert alert-success'
        role='alert'
    >
        <strong>Thanks $name</strong> For Send Message
    </div>
    ";
}
?>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold">Contact Us</h1>
            <p class="lead text-muted">We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
        </div>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-4">Get in Touch</h4>
                        
                        <div class="d-flex mb-4">
                            <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                                <i class="bi bi-geo-alt text-primary fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold">Address</h6>
                                <p class="text-muted mb-0">123 Main Street<br>Riyadh, Saudi Arabia</p>
                            </div>
                        </div>
                        
                        <div class="d-flex mb-4">
                            <div class="bg-success bg-opacity-10 rounded-circle p-3 me-3">
                                <i class="bi bi-telephone text-success fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold">Phone</h6>
                                <p class="text-muted mb-0">+966 123 456 789</p>
                                <p class="text-muted">+966 987 654 321</p>
                            </div>
                        </div>
                        
                        <div class="d-flex mb-4">
                            <div class="bg-info bg-opacity-10 rounded-circle p-3 me-3">
                                <i class="bi bi-envelope text-info fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold">Email</h6>
                                <p class="text-muted mb-0">info@mystore.com</p>
                                <p class="text-muted">support@mystore.com</p>
                            </div>
                        </div>
                        
                        <div class="d-flex">
                            <div class="bg-warning bg-opacity-10 rounded-circle p-3 me-3">
                                <i class="bi bi-clock text-warning fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold">Working Hours</h6>
                                <p class="text-muted mb-0">Sat - Thu: 9:00 AM - 9:00 PM</p>
                                <p class="text-muted">Friday: Closed</p>
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <h6 class="fw-bold mb-3">Follow Us</h6>
                        <div>
                            <a href="#" class="btn btn-outline-primary btn-sm me-2"><i class="bi bi-facebook"></i></a>
                            <a href="#" class="btn btn-outline-info btn-sm me-2"><i class="bi bi-twitter"></i></a>
                            <a href="#" class="btn btn-outline-danger btn-sm me-2"><i class="bi bi-instagram"></i></a>
                            <a href="#" class="btn btn-outline-primary btn-sm"><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-8 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-4">Send us a Message</h4>
                    
                        
                        <form method="POST" action="">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Your Name</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                                        <input type="text" name="name" class="form-control" placeholder="Enter your name" value="<?php echo $_POST['name'] ?? ''; ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Your Email</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                        <input type="email" name="email" class="form-control" placeholder="Enter your email" value="<?php echo $_POST['email'] ?? ''; ?>" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold">Subject</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-tag"></i></span>
                                        <input type="text" name="subject" class="form-control" placeholder="Enter subject" value="<?php echo $_POST['subject'] ?? ''; ?>" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold">Message</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-chat"></i></span>
                                        <textarea name="message" class="form-control" rows="5" placeholder="Write your message..." required><?php echo $_POST['message'] ?? ''; ?></textarea>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary btn-lg w-100">
                                        <i class="bi bi-send"></i> Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>