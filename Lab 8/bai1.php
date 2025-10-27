<?php
    require "PHPMailer-master/src/PHPMailer.php";
    require "PHPMailer-master/src/SMTP.php";
    require "PHPMailer-master/src/Exception.php";
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    try {
        //Server settings
        $mail->SMTPDebug = 2;         
        $mail->isSMTP();  
        $mail->CharSet = "utf-8";                      
        $mail->Host       = 'smtp.gmail.com';//SMTP servers
        $mail->SMTPAuth   = true;// Enable authentication
        $nguoigui = 'tritv.24it@vku.udn.vn';
        $matkhau = 'wneoxatdwinemfms';// mật khẩu của tài khoản
        $tennguoigui = 'TVT';
        $mail->Username   = $nguoigui;// SMTP username
        $mail->Password   = $matkhau;// SMTP password
        $mail->SMTPSecure = 'ssl';// encryption TLS/SSL
        $mail->Port       = 465;// port to connect to
        $mail->setFrom($nguoigui, $tennguoigui);
        $to = 'tranvantri123bs@gmail.com';
        $to_name = 'Tri Trần Văn';
        $mail->addAddress($to, $to_name);//mail và tên người nhận
        $mail->isHTML(true);// Set email format to HTML
        $mail->Subject = 'Test gửi mail bằng PHPMailer';
        $noidungthu = '<b>Chào bạn!</b><br>Mình gửi bạn email này bằng thư viện PHPMailer trong PHP';
        $mail->Body    = $noidungthu;
        // $mail->addAttachment("4.jpg", "picture");
        $mail->smtpConnect([
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            ]
        ]);
        $mail->send();
        echo 'Đã gửi mail xong';
    } catch (Exception $e) {
        echo "Mail không gửi được. Lỗi: {$mail->ErrorInfo}";
    }
?>