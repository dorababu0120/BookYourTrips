<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone_number'];
$subject = $_POST['msg_subject'];
$message = $_POST['message'];

$mail = new PHPMailer(true);

try {

$mail->isSMTP();
$mail->Host       = 'smtp.gmail.com';
$mail->SMTPAuth   = true;
$mail->Username   = '';  // your email
$mail->Password   = ''; // Gmail App Password
$mail->SMTPSecure = 'tls';
$mail->Port       = 587;

/* Fix SSL certificate error */
$mail->SMTPOptions = array(
    'ssl' => array(
        'verify_peer' => false,
        'verify_peer_name' => false,
        'allow_self_signed' => true
    )
);

$mail->setFrom('your mail @gmail.com', 'Website Contact'); 
$mail->addAddress('yourgmail@gmail.com'); // Where you want to receive message

$mail->isHTML(true);
$mail->Subject = $subject;

$mail->Body = "
<h3>New Contact Message</h3>
<b>Name:</b> $name <br>
<b>Email:</b> $email <br>
<b>Phone:</b> $phone <br>
<b>Message:</b> $message
";

$mail->send();

echo "<script>alert('Message Sent Successfully'); window.history.back();</script>";

} catch (Exception $e) {

echo "Mailer Error: {$mail->ErrorInfo}";

}

}

?>