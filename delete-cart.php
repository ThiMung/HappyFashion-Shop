<?php
session_start();

// Xóa toàn bộ giỏ hàng
if (isset($_GET['clear']) && $_GET['clear'] == 'all') {
    unset($_SESSION['cart']);
    header("Location: view-cart.php?success=Đã xóa toàn bộ giỏ hàng");
    exit();
}

// Xóa sản phẩm cụ thể
if (isset($_GET['id'])) {
    $product_id = intval($_GET['id']);
    
    if (isset($_SESSION['cart'])) {
        $found = false;
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['id'] == $product_id) {
                unset($_SESSION['cart'][$key]);
                $found = true;
                break;
            }
        }
        
        // Sắp xếp lại mảng
        if ($found) {
            $_SESSION['cart'] = array_values($_SESSION['cart']);
            header("Location: view-cart.php?success=Đã xóa sản phẩm khỏi giỏ hàng");
        } else {
            header("Location: view-cart.php?error=Sản phẩm không tồn tại trong giỏ hàng");
        }
    } else {
        header("Location: view-cart.php?error=Giỏ hàng trống");
    }
} else {
    header("Location: view-cart.php?error=Thiếu thông tin sản phẩm");
}
exit();
?>