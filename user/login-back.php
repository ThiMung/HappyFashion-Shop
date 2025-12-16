<?php
session_start();
error_reporting(E_ALL ^ E_DEPRECATED);
require_once('../model/connect.php');

if (isset($_POST['submit'])) {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        header("location:../user/login.php?error=empty");
        exit();
    }

    $sql = "SELECT * FROM users WHERE username = :username";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':username', $username);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // So sánh mật khẩu MD5
        if (md5($password) === $user['password']) {

            $_SESSION['id-user']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['email']    = $user['email'];
            $_SESSION['role']     = $user['role'];

            // PHÂN LUỒNG THEO ROLE
            if ($user['role'] == 0) {
                // ADMIN
                header("location:../admin/product-list.php");
            } else {
                // USER
                header("location:../view-cart.php?ls=success");
            }
            exit();

        } else {
            header("location:../user/login.php?error=wrong");
            exit();
        }

    } else {
        header("location:../user/login.php?error=wrong");
        exit();
    }

} else {
    header("location:../user/login.php");
    exit();
}
