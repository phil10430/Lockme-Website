<?php

require_once __DIR__ . '/../vendor/autoload.php';

const EMAIL_VERIFICATION_CODE_LENGTH = 8;
const EMAIL_VERIFICATION_EXPIRY_MINUTES = 15;
const EMAIL_VERIFICATION_MAX_ATTEMPTS = 5;
const EMAIL_VERIFICATION_RESEND_COOLDOWN_SECONDS = 60;

function generateEmailVerificationCode(): string
{
    $maxCode = (10 ** EMAIL_VERIFICATION_CODE_LENGTH) - 1;
    return str_pad((string) random_int(0, $maxCode), EMAIL_VERIFICATION_CODE_LENGTH, '0', STR_PAD_LEFT);
}

function hashEmailVerificationCode(string $code): string
{
    $hash = password_hash($code, PASSWORD_BCRYPT);
    if ($hash === false) {
        throw new RuntimeException('Could not hash email verification code.');
    }

    return $hash;
}

function sendVerificationCodeEmail(string $email, string $username, string $code): void
{
    $username_safe = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
    $verification_code = htmlspecialchars($code, ENT_QUOTES, 'UTF-8');

    ob_start();
    include __DIR__ . '/../templates/email_verify_code.php';
    $message = ob_get_clean();

    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = SMTP_HOST;
    $mail->SMTPAuth = true;
    $mail->Username = SMTP_USER;
    $mail->Password = SMTP_PASS;
    $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port = 465;
    $mail->CharSet = 'UTF-8';
    $mail->setFrom('noreply@lockmebox.com', 'LockMeBox');
    $mail->addAddress($email, $username);
    $mail->addReplyTo('support@lockmebox.com', 'LockMeBox Support');
    $mail->isHTML(true);
    $mail->Subject = 'Your LockMeBox verification code';
    $mail->Body = $message;
    $mail->AltBody = "Your LockMeBox verification code is: {$code}\nIt expires in " . EMAIL_VERIFICATION_EXPIRY_MINUTES . " minutes.";
    $mail->send();
}
