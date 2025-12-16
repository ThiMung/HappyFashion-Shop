<?php
session_start();
require_once 'model/connect.php';

// Thông báo
$message = '';
if (isset($_GET['success'])) {
    $message = '<div class="alert alert-success">' . htmlspecialchars($_GET['success']) . '</div>';
}
if (isset($_GET['error'])) {
    $message = '<div class="alert alert-danger">' . htmlspecialchars($_GET['error']) . '</div>';
}

// Tính tổng tiền
$total = 0;
$cart_count = 0;
if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
    $cart_count = count($_SESSION['cart']);
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Giỏ hàng - Happy Fashion Shop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="images/Logooo.png">
    <link rel="stylesheet" type="text/css" href="admin/bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.0/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script src='js/wow.js'></script>
    <script type="text/javascript" src="js/mylishop.js"></script>
    <link rel="stylesheet" type="text/css" href="css/animate.css">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <style>
        .cart-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
        }
        .quantity-input {
            width: 80px;
            text-align: center;
            display: inline-block;
        }
        .cart-table th {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <!-- button top -->
    <a href="#" class="back-to-top"><i class="fa fa-arrow-up"></i></a>
    
    <!-- Header -->
    <?php include("model/header.php"); ?>
    
    <div class="main">
        <div class="container mt-4 mb-5">
            <h2 class="mb-4"><i class="fa fa-shopping-cart"></i> Giỏ hàng của bạn</h2>
            
            <?php echo $message; ?>
            
            <?php if (empty($_SESSION['cart'])): ?>
                <div class="alert alert-info text-center py-4">
                    <i class="fa fa-shopping-cart fa-3x mb-3"></i>
                    <h4>Giỏ hàng của bạn đang trống</h4>
                    <a href="index.php" class="btn btn-primary mt-3">
                        <i class="fa fa-home"></i> Về trang chủ
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered cart-table">
                        <thead class="thead-light">
                            <tr>
                                <th width="5%">STT</th>
                                <th width="15%">Hình ảnh</th>
                                <th>Tên sản phẩm</th>
                                <th width="12%">Đơn giá</th>
                                <th width="15%">Số lượng</th>
                                <th width="12%">Thành tiền</th>
                                <th width="10%">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $stt = 1;
                            foreach ($_SESSION['cart'] as $item): 
                                $subtotal = $item['price'] * $item['quantity'];
                            ?>
                                <tr>
                                    <td class="text-center"><?php echo $stt++; ?></td>
                                    <td class="text-center">
                                        <img src="images/<?php echo htmlspecialchars($item['image']); ?>" 
                                             alt="<?php echo htmlspecialchars($item['name']); ?>"
                                             class="cart-img img-thumbnail">
                                    </td>
                                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                                    <td class="text-right"><?php echo number_format($item['price'], 0, ',', '.'); ?> đ</td>
                                    <td>
                                        <form method="GET" action="update-cart.php" class="form-inline">
                                            <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                            <div class="input-group">
                                                <input type="number" 
                                                       name="quantity" 
                                                       value="<?php echo $item['quantity']; ?>" 
                                                       min="1" 
                                                       max="99"
                                                       class="form-control quantity-input">
                                                <div class="input-group-append">
                                                    <button type="submit" class="btn btn-outline-primary btn-sm">
                                                        <i class="fa fa-refresh"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </td>
                                    <td class="text-right text-danger font-weight-bold">
                                        <?php echo number_format($subtotal, 0, ',', '.'); ?> đ
                                    </td>
                                    <td class="text-center">
                                        <a href="delete-cart.php?id=<?php echo $item['id']; ?>" 
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                                            <i class="fa fa-trash"></i> Xóa
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <tr class="table-secondary">
                                <td colspan="4" class="text-right font-weight-bold">Tổng cộng (<?php echo $cart_count; ?> sản phẩm):</td>
                                <td colspan="3" class="font-weight-bold text-danger h5">
                                    <?php echo number_format($total, 0, ',', '.'); ?> đ
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <div class="row mt-4">
                    <div class="col-md-6">
                        <a href="index.php" class="btn btn-secondary">
                            <i class="fa fa-arrow-left"></i> Tiếp tục mua sắm
                        </a>
                        <a href="delete-cart.php?clear=all" 
                           class="btn btn-outline-danger ml-2"
                           onclick="return confirm('Bạn có chắc muốn xóa toàn bộ giỏ hàng?')">
                            <i class="fa fa-trash"></i> Xóa toàn bộ
                        </a>
                    </div>
                    <div class="col-md-6 text-right">
                        <a href="checkout.php" class="btn btn-success btn-lg">
                            <i class="fa fa-credit-card"></i> Thanh toán
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Footer -->
    <?php include("model/footer.php"); ?>
    
    <script>
        new WOW().init();
        
        // Tự động focus và select nội dung ô số lượng
        $(document).ready(function() {
            $('.quantity-input').focus(function() {
                $(this).select();
            });
            
            // Cập nhật số lượng khi nhấn Enter
            $('.quantity-input').keypress(function(e) {
                if (e.which == 13) {
                    $(this).closest('form').submit();
                }
            });
        });
    </script>
</body>
</html>