<?php

namespace src\Models;

use src\models\BaseModel;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;


class ResetPasswordModel extends BaseModel
{
    protected $table = 'users';
    protected $id = 'reset_token';

    protected $time = 'reset_token_expires';

    public function sendEmail(string $email)
    {
        $sql = "SELECT * FROM users WHERE email = ?";
        $conn = $this->_conn->connect();
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if (empty($email)) {
            $_SESSION['ForgotPassword']['error'] = 'Vui lòng nhập email hợp lệ';
            header('location: /?url=forgot-password');
            exit;
        }

        if ($result->num_rows > 0) {
            $token = bin2hex(random_bytes(50));
            $expires = date("U") + 1800;
            $sql = "UPDATE users SET reset_token = ?, reset_token_expires = ? WHERE email = ?";
            $stmt = $conn->prepare($sql);
            date_default_timezone_set('Asia/Ho_Chi_Minh');
            $expiresFormatted = date("Y-m-d H:i:s", $expires);
            $stmt->bind_param('sss', $token, $expiresFormatted, $email);
            $stmt->execute();
            $mail = new PHPMailer(true);

            try {
                //Server settings
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'beetechnova@gmail.com';
                $mail->Password   = 'lnfk lxbl rdjy akin';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                //Recipients
                $mail->setFrom('beetechnova@gmail.com');
                $mail->addAddress($email);


                //Content
                $mail->isHTML(true);
                $mail->Subject = 'Khôi phục mật khẩu';
                $mail->Body = "Chào bạn, <br> Chúng tôi đã nhận được yêu cầu khôi phục mật khẩu từ email của bạn. <br> Nếu đó là bạn, hãy nhấn vào liên kết sau để khôi phục mật khẩu: <a href='" . $_ENV['APP_URL'] . "index.php?url=new-password&token=" . $token . "'>Đặt lại mật khẩu</a>";
                $mail->CharSet = 'UTF-8';

                $mail->send();
                $_SESSION['success'] = 'Vui lòng kiểm tra Email của bạn';
                header('Location: ?url=forgot-password');
                exit;
            } catch (Exception $e) {
                echo "Có lỗi xảy ra: {$mail->ErrorInfo}";
            }
        } else {
            $_SESSION['ForgotPassword']['no-data'] = 'Email này không tồn tại trong hệ thống';
            header('location: /?url=forgot-password');
            exit;
        }
    }

    public function checkToken(string $token)
    {
        $sql = "SELECT reset_token, reset_token_expires FROM users WHERE reset_token = ?";
        $conn = $this->_conn->connect();
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('s', $token);
        $stmt->execute();

        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            date_default_timezone_set('Asia/Ho_Chi_Minh');
            $dateTime = date("Y-m-d H:i:s");
            $token = $result->fetch_assoc();
            if ($token['reset_token_expires'] > $dateTime) {
                return true;
            }
            return false;
        }
        return false;
    }

    public function updatePassword($token, $data)
    {
        $sql = "UPDATE $this->table SET";
        foreach ($data as $value => $key) {
            $sql .= " $value='$key',";
        }
        $sql = rtrim($sql, ',');
        $sql .= " WHERE $this->id='$token'";
        $conn = $this->_conn->connect();
        $stmt = $conn->prepare($sql);
        return $stmt->execute();
    }
}
