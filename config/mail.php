<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$phpmailer_dir = __DIR__ . '/../PHPMailer/src/';

if (file_exists($phpmailer_dir . 'PHPMailer.php')) {
    require_once $phpmailer_dir . 'Exception.php';
    require_once $phpmailer_dir . 'PHPMailer.php';
    require_once $phpmailer_dir . 'SMTP.php';
} else {
    die("Error: PHPMailer files not found at " . realpath(__DIR__ . '/..') . "/PHPMailer/src/");
}

function sendEventPulseEmail($toEmail, $toName, $subject, $htmlBody, $plainBody = '') {
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'xyairzuzi03@gmail.com';   // <-- REPLACE WITH YOUR GMAIL
        $mail->Password   = 'kmcdsndkksnexrcr';              // <-- YOUR 16-CHAR APP PASSWORD
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('xyairzuzi03@gmail.com', 'EventPulse'); // <-- REPLACE WITH YOUR GMAIL
        $mail->addAddress($toEmail, $toName);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $htmlBody;
        $mail->AltBody = $plainBody ?: strip_tags($htmlBody);

        $mail->send();
        return ['success' => true, 'error' => ''];
    } catch (Exception $e) {
        return ['success' => false, 'error' => $mail->ErrorInfo];
    }
}
?>