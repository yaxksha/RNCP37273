<?php
require_once __DIR__ . '/../../lib/PHPMailer-master/src/Exception.php';
require_once __DIR__ . '/../../lib/PHPMailer-master/src/PHPMailer.php';
require_once __DIR__ . '/../../lib/PHPMailer-master/src/SMTP.php';


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Mail
{
    public static function send($to, $sujet, $corps)
    {
        $mail = new PHPMailer(true);

        try {
  
            $mail->isSMTP();
            $mail->Host       = 'sandbox.smtp.mailtrap.io'; 
            $mail->SMTPAuth   = true;
            $mail->Username   = '116204a3e1d819';
            $mail->Password   = 'feb834c022499c';
            $mail->Port       = 2525;
            $mail->CharSet = 'UTF-8';

           
            $mail->setFrom('noreply@WeebFR.test', 'WeebFR');
            $mail->addAddress($to);
            $mail->isHTML(true);
            $mail->Subject = $sujet;
            $mail->Body    = $corps;

            $mail->send();
            return true;

        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
            return false;
        }
    }
}


?>