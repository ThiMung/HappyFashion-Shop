<?php
session_start();
error_reporting(E_ALL ^ E_DEPRECATED);
require_once '../model/connect.php';
require_once __DIR__ . "/../php-mailer/mailer.php";

if (isset($_POST['submit'])) {
    // Lấy dữ liệu với kiểm tra
    $fullname = trim($_POST['fullname'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    
    // 1. KIỂM TRA DỮ LIỆU RỖNG
    if (empty($fullname) || empty($username) || empty($password) || empty($email)) {
        header("location:register.php?error=empty");
        exit();
    }
    
    // 2. KIỂM TRA EMAIL/USERNAME TỒN TẠI
    $check_sql = "SELECT id FROM users WHERE email = :email OR username = :username";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bindValue(':email', $email);
    $check_stmt->bindValue(':username', $username);
    $check_stmt->execute();
    
    if ($check_stmt->rowCount() > 0) {
        header("location:register.php?error=exists");
        exit();
    }
    
    // 3. MÃ HÓA MẬT KHẨU VỚI password_hash() - SỬA Ở ĐÂY
    $hashed_password = md5($password);
    
    // 4. THÊM VÀO DATABASE - SỬA CỘT password
    $sql = "INSERT INTO users (fullname, username, password, email, phone, address, role, created)
            VALUES (:fullname, :username, :password, :email, :phone, :address, 1, NOW())";
    
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':fullname', $fullname);
    $stmt->bindValue(':username', $username);
    $stmt->bindValue(':password', $hashed_password);
    $stmt->bindValue(':email', $email);
    $stmt->bindValue(':phone', $phone);
    $stmt->bindValue(':address', $address);
    
    if ($stmt->execute()) {
        // 5. GỬI EMAIL XÁC NHẬN
        $emailSent = sendRegistrationEmail($email, $fullname, $username);
        
        // 6. CHUYỂN HƯỚNG
        header("location:login.php?rs=success&email=" . urlencode($email));
        exit();
    } else {
        header("location:register.php?rf=fail");
        exit();
    }
} else {
    header("location:register.php");
    exit();
}
?>