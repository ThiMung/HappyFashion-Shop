<?php
session_start();

// Kiểm tra giỏ hàng
if (empty($_SESSION['cart'])) {
    header("Location: view-cart.php?error=Giỏ hàng trống");
    exit();
}

// Tính tổng tiền
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}
$shipping = ($total > 500000) ? 0 : 30000;
$grand_total = $total + $shipping;

// Xử lý form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Lấy dữ liệu
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $payment = $_POST['payment_method'] ?? 'cod';
    $notes = trim($_POST['notes'] ?? '');
    
    // Kiểm tra lỗi cơ bản
    $error = '';
    if (empty($name)) $error = "Vui lòng nhập họ tên";
    elseif (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $error = "Email không hợp lệ";
    elseif (empty($phone) || !preg_match('/^[0-9]{10,11}$/', $phone)) $error = "Số điện thoại không hợp lệ";
    elseif (empty($address)) $error = "Vui lòng nhập địa chỉ";
    
    if (!$error) {
        // Lưu thông tin đơn hàng vào session
        $_SESSION['order'] = [
            'id' => time(), // ID đơn giản
            'customer_name' => $name,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
            'payment_method' => $payment,
            'notes' => $notes,
            'total_amount' => $grand_total,
            'order_date' => date('d/m/Y'),
            'items' => $_SESSION['cart'] // Lưu cả giỏ hàng
        ];
        
        // Xóa giỏ hàng
        unset($_SESSION['cart']);
        
        // Chuyển đến trang thành công
        header("Location: order-success.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh Toán - Happy Fashion Shop</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .payment-option {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
            cursor: pointer;
        }
        .payment-option.active {
            border-color: #0d6efd;
            background-color: #f0f8ff;
        }
    </style>
</head>
<body>
    <p style="text-align: center; font-size: 36px; margin-top: 20px; color: red;">Thông tin thanh toán</p>
    <div class="container py-4">
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="row">
            <!-- Form -->
            <div class="col-lg-8">
                <form method="POST">
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Thông tin giao hàng</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Họ và tên *</label>
                                <input type="text" class="form-control" name="name" required 
                                       value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Email *</label>
                                    <input type="email" class="form-control" name="email" required
                                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Số điện thoại *</label>
                                    <input type="tel" class="form-control" name="phone" required
                                           value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Địa chỉ giao hàng *</label>
                                <textarea class="form-control" name="address" rows="2" required><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Ghi chú</label>
                                <textarea class="form-control" name="notes" rows="2"><?php echo htmlspecialchars($_POST['notes'] ?? ''); ?></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Phương thức thanh toán -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Phương thức thanh toán</h5>
                        </div>
                        <div class="card-body">
                            <div class="payment-option active" onclick="selectPayment('cod')">
                                <input type="radio" name="payment_method" value="cod" checked hidden>
                                <i class="fas fa-truck text-primary me-2"></i>
                                <strong>Thanh toán khi nhận hàng (COD)</strong>
                            </div>
                            
                            <div class="payment-option" onclick="selectPayment('bank')">
                                <input type="radio" name="payment_method" value="bank" hidden>
                                <i class="fas fa-university text-success me-2"></i>
                                <strong>Chuyển khoản ngân hàng</strong>
                            </div>
                            
                            <div class="payment-option" onclick="selectPayment('momo')">
                                <input type="radio" name="payment_method" value="momo" hidden>
                                <i class="fas fa-mobile-alt text-danger me-2"></i>
                                <strong>Ví điện tử MoMo</strong>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="view-cart.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Quay lại
                        </a>
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-check"></i> Đặt hàng
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Tóm tắt đơn hàng -->
            <div class="col-lg-4">
                <div class="card sticky-top" style="top: 20px;">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">Đơn hàng của bạn</h5>
                    </div>
                    <div class="card-body">
                        <?php foreach ($_SESSION['cart'] as $item): ?>
                            <div class="d-flex mb-3">
                                <img src="images/<?php echo htmlspecialchars($item['image']); ?>" 
                                     class="rounded me-3" width="60" height="60" style="object-fit: cover;">
                                <div>
                                    <h6 class="mb-1"><?php echo htmlspecialchars($item['name']); ?></h6>
                                    <div class="text-muted">
                                        <?php echo $item['quantity']; ?> x <?php echo number_format($item['price'], 0, ',', '.'); ?>đ
                                    </div>
                                </div>
                                <div class="ms-auto">
                                    <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?>đ
                                </div>
                            </div>
                        <?php endforeach; ?>
                        
                        <hr>
                        <div class="mb-2 d-flex justify-content-between">
                            <span>Tạm tính:</span>
                            <span><?php echo number_format($total, 0, ',', '.'); ?>đ</span>
                        </div>
                        <div class="mb-3 d-flex justify-content-between">
                            <span>Phí vận chuyển:</span>
                            <span>
                                <?php echo number_format($shipping, 0, ',', '.'); ?>đ
                                <?php if ($shipping == 0): ?>
                                    <span class="badge bg-success">Miễn phí</span>
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="d-flex justify-content-between fw-bold fs-5">
                            <span>Tổng cộng:</span>
                            <span class="text-danger"><?php echo number_format($grand_total, 0, ',', '.'); ?>đ</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function selectPayment(method) {
            // Ẩn tất cả active
            document.querySelectorAll('.payment-option').forEach(el => {
                el.classList.remove('active');
                el.querySelector('input').checked = false;
            });
            
            // Hiện active cho phương thức được chọn
            const selected = document.querySelector(`.payment-option input[value="${method}"]`);
            selected.checked = true;
            selected.closest('.payment-option').classList.add('active');
        }
        
        // Gán sự kiện click
        document.querySelectorAll('.payment-option').forEach(el => {
            el.addEventListener('click', function() {
                const radio = this.querySelector('input[type="radio"]');
                selectPayment(radio.value);
            });
        });
    </script>
</body>
</html>