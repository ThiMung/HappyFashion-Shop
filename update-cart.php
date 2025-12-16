<?php
session_start();

if (!isset($_GET['id']) || !isset($_GET['quantity'])) {
    header("Location: view-cart.php?error=Thiếu thông tin");
    exit();
}

$product_id = intval($_GET['id']);
$quantity = max(1, intval($_GET['quantity']));

if (isset($_SESSION['cart'])) {
    $updated = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $product_id) {
            $item['quantity'] = $quantity;
            $updated = true;
            break;
        }
    }
    
    if ($updated) {
        header("Location: view-cart.php?success=Cập nhật số lượng thành công");
    } else {
        header("Location: view-cart.php?error=Sản phẩm không tồn tại trong giỏ hàng");
    }
} else {
    header("Location: view-cart.php?error=Giỏ hàng trống");
}
exit();
?>