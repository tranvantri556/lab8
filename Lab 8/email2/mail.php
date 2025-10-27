<?php
    require "../PHPMailer-master/src/PHPMailer.php";
    require "../PHPMailer-master/src/SMTP.php";
    require "../PHPMailer-master/src/Exception.php";
    if (isset($_POST)) {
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
            $to = $_POST['email'];
            $to_name = "bạn";
            $tieude = $_POST['tieude'];
            $mail->addAddress($to, $to_name);//mail và tên người nhận
            $mail->isHTML(true);// Set email format to HTML
            $mail->Subject = $tieude;
            $noidungthu = '<div class="card" style="width: 18rem;">
            <div class="card-body">
              <h5 class="card-title"><b>Xin chào'. $to_name.'</b></h5>
              <h6 class="card-subtitle mb-2 text-muted"></h6>
              <p class="card-text">'.$_POST['content'].'</p>
              </div>
            </div>';
            $mail->Body    = $noidungthu;
            if (isset($_FILES['file']['name'])) {
                $uploadfile = tempnam(sys_get_temp_dir(), sha1($_FILES['file']['name']));
                if (move_uploaded_file($_FILES['file']['tmp_name'], $uploadfile)) {
                    $mail->addAttachment($uploadfile, $_FILES['file']['name']);
                }
            }
            $mail->smtpConnect(array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            ));
            if ($mail->send()) {
                header("Location: index.php?msg=success");
                exit();
            }
        } catch (Exception $e) {
            echo "Mail không gửi được. Lỗi: " . $e->getMessage();
        }
    }
?>