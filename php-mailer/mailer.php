<?php
// Import các file cần thiết của PHPMailer
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
function sendRegistrationEmail($toEmail, $toName, $username) {
    $mail = new PHPMailer(true);

    try {
        // Bật SMTP
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';            // Server SMTP Gmail
        $mail->SMTPAuth = true;
        $mail->Username = 'dtmung0712@gmail.com'; // Email của bạn
        $mail->Password = 'ftpv pmym lemo ilel';    // App password (16 ký tự)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; 
        $mail->Port = 587;                         // Port tiêu chuẩn của Gmail
        $mail->CharSet    = 'UTF-8';

        // Người gửi
        $mail->setFrom('dtmung0712@gmail.com', 'Happy Fashion Shop');

        // Người nhận
        $mail->addAddress($toEmail, $toName);

        $mail->addReplyTo('dtmung0712@gmail.com', 'Bộ phận hỗ trợ');

        // Nội dung email
        $mail->isHTML(true);
        $mail->Subject = 'Đăng ký tài khoản thành công - Happy Fashion Shop';
        
        $emailBody = "
            <h2>Chào mừng $toName đến với Happy Fashion Shop!</h2>
            <p>Cảm ơn bạn đã đăng ký tài khoản.</p>
            <p><strong>Thông tin tài khoản:</strong></p>
            <ul>
                <li>Tên đăng nhập: $username</li>
                <li>Email: $toEmail</li>
                <li>Ngày đăng ký: " . date('d/m/Y') . "</li>
            </ul>
            <p>Vui lòng <a href='http://localhost/PHP-PROJECT/user/login.php'>đăng nhập</a> để bắt đầu mua sắm.</p>
            <hr>
            <p><em>Đây là email tự động, vui lòng không trả lời.</em></p>
        ";
        
        $mail->Body = $emailBody;

        // (Không bắt buộc) – đính kèm file
        // $mail->addAttachment('file_test_2.docx');

        // Gửi email
        $mail->send();
        echo 'Gửi mail thành công!';
    } catch (Exception $e) {
        echo "Gửi email thất bại. Lỗi: {$mail->ErrorInfo}";
    }
}