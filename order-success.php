<?php
session_start();

// Kiểm tra có order không
if (!isset($_SESSION['order'])) {
    header("Location: index.php");
    exit();
}

$order = $_SESSION['order'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt Hàng Thành Công - Happy Fashion Shop</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .success-icon {
            font-size: 80px;
            color: #28a745;
        }
        .order-card {
            border-left: 5px solid #28a745;
        }
    </style>
</head>
<body>

    <div class="container py-5">
        <div class="text-center mb-5">
            <div class="success-icon mb-4">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1 class="text-success mb-3">Đặt Hàng Thành Công!</h1>
            <p class="lead text-muted">
                Cảm ơn bạn đã mua hàng tại Happy Fashion Shop
            </p>
            <p class="mb-0">
                Mã đơn hàng: <strong>#<?php echo $order['id']; ?></strong>
            </p>
        </div>

        <div class="card shadow order-card mb-5">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-4 mb-md-0">
                        <h5><i class="fas fa-user me-2"></i>Thông tin khách hàng</h5>
                        <hr>
                        <p><strong>Họ tên:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($order['email']); ?></p>
                        <p><strong>Điện thoại:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                        <p><strong>Địa chỉ:</strong> <?php echo nl2br(htmlspecialchars($order['address'])); ?></p>
                    </div>
                    
                    <div class="col-md-6">
                        <h5><i class="fas fa-receipt me-2"></i>Thông tin đơn hàng</h5>
                        <hr>
                        <p><strong>Ngày đặt:</strong> <?php echo $order['order_date']; ?></p>
                        <p><strong>Phương thức TT:</strong> 
                            <?php 
                            $payment_names = [
                                'cod' => 'Thanh toán khi nhận hàng',
                                'bank' => 'Chuyển khoản ngân hàng',
                                'momo' => 'Ví MoMo'
                            ];
                            echo $payment_names[$order['payment_method']] ?? $order['payment_method'];
                            ?>
                        </p>
                        <p><strong>Tổng tiền:</strong> 
                            <span class="text-danger fw-bold"><?php echo number_format($order['total_amount'], 0, ',', '.'); ?>đ</span>
                        </p>
                        <p><strong>Trạng thái:</strong> 
                            <span class="badge bg-warning text-dark">Đang xử lý</span>
                        </p>
                    </div>
                </div>
                
                <?php if (!empty($order['notes'])): ?>
                <div class="mt-4">
                    <h6><i class="fas fa-sticky-note me-2"></i>Ghi chú:</h6>
                    <p class="text-muted"><?php echo nl2br(htmlspecialchars($order['notes'])); ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Chi tiết đơn hàng -->
        <div class="card mb-5">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="fas fa-shopping-cart me-2"></i>Chi tiết đơn hàng</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th class="text-center">Số lượng</th>
                                <th class="text-end">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order['items'] as $item): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="images/<?php echo htmlspecialchars($item['image']); ?>" 
                                             class="rounded me-3" width="50" height="50" style="object-fit: cover;">
                                        <?php echo htmlspecialchars($item['name']); ?>
                                    </div>
                                </td>
                                <td class="text-center"><?php echo $item['quantity']; ?></td>
                                <td class="text-end"><?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?>đ</td>
                            </tr>
                            <?php endforeach; ?>
                            <tr class="table-secondary">
                                <td colspan="2" class="text-end"><strong>Tổng cộng:</strong></td>
                                <td class="text-end">
                                    <strong class="text-danger"><?php echo number_format($order['total_amount'], 0, ',', '.'); ?>đ</strong>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Thông báo -->
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Lưu ý:</strong> Chúng tôi sẽ liên hệ với bạn trong vòng 24 giờ để xác nhận đơn hàng.
        </div>

        <!-- Nút điều hướng -->
        <div class="text-center">
            <a href="index.php" class="btn btn-primary btn-lg me-3">
                <i class="fas fa-home"></i> Về trang chủ
            </a>
            <a href="fashionboy.php" class="btn btn-success btn-lg">
                <i class="fas fa-shopping-bag"></i> Tiếp tục mua sắm
            </a>
        </div>
    </div>
</body>
</html>