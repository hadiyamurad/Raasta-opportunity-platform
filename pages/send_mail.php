<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../phpmailer/PHPMailer.php';
require '../phpmailer/SMTP.php';
require '../phpmailer/Exception.php';


error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userName = htmlspecialchars($_POST['name']);
    $message = htmlspecialchars($_POST['message']);
    $userEmail = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    
 
    if (!$userEmail) {
        header("Location: ../pages/help.php?status=invalid");
        exit();
    } 

    $mail = new PHPMailer(true);
    $reply = new PHPMailer(true); 

    try { 
        foreach ([$mail, $reply] as $m) {
            $m->isSMTP();
            $m->Host = 'smtp.gmail.com';
            $m->SMTPAuth = true;
            $m->Username = 'raasta144@gmail.com';
            $m->Password = 'wcdedsztgdpxmoch';
            $m->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $m->Port = 587;
        }

        // Email to Admin (YOU)
        $mail->setFrom('raasta144@gmail.com', 'Raasta Support');
        $mail->addAddress('raasta144@gmail.com');
        $mail->isHTML(false);
        $mail->Subject = 'New Complaint Submitted';
        $mail->Body = "Name: $userName\nEmail: $userEmail\n\nMessage:\n$message";
        $mail->send();

        // Auto-response to USER
        $reply->setFrom('raasta144@gmail.com', 'Raasta Support');
        $reply->addAddress($userEmail);
        $reply->isHTML(true);
        $reply->Subject = 'We Received Your Complaint';
        $reply->Body = "
          <p>Hi $userName,</p>
          <p>Thanks for reaching out to Raasta! We've received your message:</p>
          <blockquote>$message</blockquote>
          <p>Our support team will get back to you as soon as possible.</p>
          <p><strong>– Raasta Support</strong></p>
        ";
        $reply->send();

        // header("Location: ../pages/contact.php?status=success");
        // exit();

        echo "
<!DOCTYPE html>
<html lang='en'>
<head>
<meta charset='UTF-8'>
<meta name='viewport' content='width=device-width, initial-scale=1.0'>
<title>Message Sent</title>
<link rel='stylesheet' href='../assets/css/style.css'>
<style>
    .thankyou-container {
        text-align: center;
        padding: 10rem 2rem;
        color: #3E1E68;
        font-family: 'Montserrat', sans-serif;
        animation: fadeIn 1s ease-in-out;
    }
    .thankyou-container h1 {
        font-size: 2.5rem;
        color: var(--primary-color);
        margin-bottom: 1rem;
    }
    .thankyou-container p {
        font-size: 1.2rem;
        color: var(--text-light);
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
<meta http-equiv='refresh' content='3;url=../pages/contact.php'>
</head>
<body>
    <div class='thankyou-container'>
        <h1>Thank you for reaching out!</h1>
        <p>We’ve received your message and will get back to you soon.</p>
        <p>Redirecting back to contact page</p>
    </div>
</body>
</html>
";
exit();

    } catch (Exception $e) {
        echo "Mailer Error: " . $mail->ErrorInfo; // show error while testing
    }
} else {
    echo "Access denied.";
}
?>
