<?php
require "config/database.php";
require "../PHPMailer-master/src/PHPMailer.php";
require "../PHPMailer-master/src/SMTP.php";
require "../PHPMailer-master/src/Exception.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// cấu hình SMTP — chỉnh lại theo tài khoản anh
$smtpHost = 'smtp.gmail.com';
$smtpUser = 'tritv.24it@vku.udn.vn';    // đổi nếu cần
$smtpPass = 'wneoxatdwinemfms';         // App password (Gmail)
$smtpSecure = 'ssl';                    // 'ssl' or 'tls'
$smtpPort = 465;                        // 465 for ssl, 587 for tls

// Lấy danh sách người nhận từ DB (status = 1)
$sql = "SELECT id, name, email, subject, message FROM recipients WHERE status = 1";
$result = $conn->query($sql);

if (!$result) {
    die("<h3 style='color:red'>Lỗi truy vấn: " . $conn->error . "</h3>");
}
if ($result->num_rows == 0) {
    die("<h3 style='color:orange'>⚠️ Không có người nhận trong CSDL</h3>");
}

$mail = new PHPMailer(true);

$success = 0;
$failed = 0;

try {
    // cấu hình chung (có thể đặt trong createMailer nếu muốn tái sử dụng)
    $mail->isSMTP();
    $mail->Host = $smtpHost;
    $mail->SMTPAuth = true;
    $mail->Username = $smtpUser;
    $mail->Password = $smtpPass;
    $mail->SMTPSecure = $smtpSecure;
    $mail->Port = $smtpPort;
    $mail->CharSet = 'UTF-8';
    $mail->setFrom($smtpUser, 'TVT');

    // bật debug nếu cần (gỡ lỗi): 2 hoặc 3
    // $mail->SMTPDebug = 0;
    // $mail->Debugoutput = 'html';

    while ($row = $result->fetch_assoc()) {
        try {
            $mail->clearAllRecipients();
            $mail->addAddress($row['email'], $row['name']);
            $mail->isHTML(true);
            $mail->Subject = $row['subject'];
            $mail->Body    = $row['message'];
            $mail->AltBody = strip_tags($row['message']);

            // gửi
            if ($mail->send()) {
                echo "✅ Đã gửi: {$row['email']}<br>";
                $success++;
            } else {
                echo "❌ Thất bại: {$row['email']} — " . $mail->ErrorInfo . "<br>";
                $failed++;
            }

            // tránh gửi quá nhanh (giúp giảm rủi ro bị block)
            sleep(1);
        } catch (Exception $e) {
            echo "❌ Lỗi khi gửi đến {$row['email']}: " . $mail->ErrorInfo . "<br>";
            $failed++;
        }
    }

    echo "<hr><b>Tổng:</b> Thành công: $success | Thất bại: $failed";
} catch (Exception $e) {
    echo "Lỗi chung: " . $e->getMessage();
}

$conn->close();
?>
