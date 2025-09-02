<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
 
 
// Form data
$name     = $_POST['name'] ?? '';
$email    = $_POST['email'] ?? '';
$phone    = $_POST['phone'] ?? '';
$message  = $_POST['message'] ?? '';
$products = isset($_POST['product']) ? implode(', ', $_POST['product']) : '';

// PHPMailer object
$mail = new PHPMailer(true);

try {
    // SMTP config
    $mail->isSMTP();
    $mail->Host       = 'smtp.hostinger.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'info@ashishoswaluniforms.com';
    $mail->Password   = 'Ashish@uniform_56'; 
    $mail->SMTPSecure = 'tls'; // SSL encryption
    $mail->Port       = 587;

    // Sender & recipient
    $mail->setFrom('info@ashishoswaluniforms.com', 'Website Contact Form');
    $mail->addAddress('info@ashishoswaluniforms.com'); // Receiver

    // Mail content
    $mail->isHTML(true);
    $mail->Subject = 'New Contact Form Submission';
    $mail->Body    = "
        <h3>New Inquiry</h3>
        <p><b>Name:</b> {$name}</p>
        <p><b>Email:</b> {$email}</p>
        <p><b>Phone:</b> {$phone}</p>
        <p><b>Products Interested:</b> {$products}</p>
        <p><b>Message:</b> {$message}</p>
    ";

    $mail->send();
    echo "Message has been sent successfully!";
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
