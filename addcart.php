<?php
session_start();
require_once 'model/connect.php';

// KIỂM TRA ID SP
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php?error=ID sản phẩm không hợp lệ");
    exit();
}

$product_id = intval($_GET['id']);
$quantity = isset($_GET['quantity']) ? max(1, intval($_GET['quantity'])) : 1;

try {
    // LẤY THÔNG TIN SẢN PHẨM
    $sql = "SELECT id, name, price, image FROM products WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':id' => $product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$product) {
        header("Location: index.php?error=Sản phẩm không tồn tại");
        exit();
    }
    
    // KHỞI TẠO GIỎ HÀNG
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // KIỂM TRA SẢN PHẨM ĐÃ CÓ TRONG GIỎ
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $product_id) {
            $item['quantity'] += $quantity;
            $found = true;
            break;
        }
    }
    
    // THÊM MỚI NẾU CHƯA CÓ
    if (!$found) {
        $_SESSION['cart'][] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => $product['price'],
            'image' => $product['image'],
            'quantity' => $quantity
        ];
    }
    
    // CHUYỂN HƯỚNG
    // Lấy trang trước đó hoặc về trang chủ
    $referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
    
    // Loại bỏ các tham số lỗi cũ nếu có
    $referer = preg_replace('/[?&](error|success)=[^&]*/', '', $referer);
    
    // Thêm thông báo thành công
    $separator = (strpos($referer, '?') === false) ? '?' : '&';
    header("Location: " . $referer . $separator . "success=Đã thêm vào giỏ hàng!");
    exit();
    
} catch (PDOException $e) {
    header("Location: index.php?error=Lỗi hệ thống");
    exit();
}
?>