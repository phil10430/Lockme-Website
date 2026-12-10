<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

session_start();
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/includes/config.php';

$pageTitle = 'Contact | LockMeBox';
$bodyClass = '';
if (empty($_SESSION['contact_csrf'])) {
    $_SESSION['contact_csrf'] = bin2hex(random_bytes(32));
}
$csrfToken = (string) $_SESSION['contact_csrf'];
$contactName = '';
$contactEmail = '';
$contactMessage = '';
$contactError = '';
$contactSuccess = (string) ($_SESSION['contact_flash_success'] ?? '');
unset($_SESSION['contact_flash_success']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nameInput = $_POST['contact_name'] ?? '';
    $emailInput = $_POST['contact_email'] ?? '';
    $messageInput = $_POST['contact_message'] ?? '';
    $postedToken = $_POST['csrf_token'] ?? '';
    $honeypot = $_POST['website'] ?? '';

    $contactName = is_string($nameInput) ? trim(str_replace(["\r", "\n", "\0"], ' ', $nameInput)) : '';
    $contactEmail = is_string($emailInput) ? trim($emailInput) : '';
    $contactMessage = is_string($messageInput) ? trim($messageInput) : '';

    if (!is_string($postedToken) || !hash_equals($csrfToken, $postedToken)) {
        $contactError = 'Your session expired. Please reload the page and try again.';
    } elseif (!is_string($honeypot) || $honeypot !== '') {
        $contactError = 'The form could not be submitted. Please try again.';
    } elseif ($contactEmail === '' || filter_var($contactEmail, FILTER_VALIDATE_EMAIL) === false || strlen($contactEmail) > 254) {
        $contactError = 'Please enter a valid email address.';
    } elseif ($contactName !== '' && strlen($contactName) > 120) {
        $contactError = 'Please keep your name under 120 characters.';
    } elseif ($contactMessage === '' || strlen($contactMessage) > 10000) {
        $contactError = 'Please enter a message of up to 10,000 characters.';
    } elseif (time() - (int) ($_SESSION['contact_last_sent_at'] ?? 0) < 60) {
        $contactError = 'Please wait a minute before sending another message.';
    } else {
        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = SMTP_HOST;
            $mail->SMTPAuth = true;
            $mail->Username = SMTP_USER;
            $mail->Password = SMTP_PASS;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port = 465;
            $mail->CharSet = 'UTF-8';
            $mail->setFrom('noreply@lockmebox.com', 'LockMeBox Contact');
            $mail->addAddress('info@lockmebox.com');
            $mail->addReplyTo($contactEmail, $contactName !== '' ? $contactName : $contactEmail);
            $mail->addEmbeddedImage(
                __DIR__ . '/assets/images/lmb_logo_text.png',
                'lockmebox-logo',
                'lmb_logo_text.png',
                'base64',
                'image/png'
            );
            $mail->Subject = 'LockMeBox contact message';
            $mail->isHTML(true);
            if (!ob_start()) {
                throw new RuntimeException('Could not prepare the contact email.');
            }
            include __DIR__ . '/templates/email_contact.php';
            $emailHtml = ob_get_clean();
            if (!is_string($emailHtml)) {
                throw new RuntimeException('Could not render the contact email.');
            }
            $mail->Body = $emailHtml;
            $mail->AltBody = "New LockMeBox contact message\n\n"
                . 'Name: ' . ($contactName !== '' ? $contactName : 'Not provided') . "\n"
                . 'Email: ' . $contactEmail . "\n"
                . "Reply directly to this email to respond.\n\n"
                . "Message:\n" . $contactMessage;
            $mail->send();

            $_SESSION['contact_last_sent_at'] = time();
            $_SESSION['contact_flash_success'] = 'Thanks, your message has been sent to info@lockmebox.com.';
            header('Location: /contact.php#contact-form', true, 303);
            exit;
        } catch (PHPMailerException | RuntimeException $e) {
            error_log('Contact form email failed: ' . $e->getMessage());
            $contactError = 'We could not send your message right now. Please try again later or email info@lockmebox.com.';
        }
    }
}

require_once __DIR__ . '/templates/header.php';
?>

<div class="faq-wrapper">
    <div class="faq-container">
        <h1>Contact</h1>
        <p class="faq-subtitle">Questions, technical issues, and improvement suggestions are all welcome.</p>

        <section class="support-contact" id="contact-form" aria-labelledby="contact-form-title">
            <h2 id="contact-form-title">Send us a message</h2>

            <?php if ($contactSuccess !== ''): ?>
                <p class="support-form-status is-success" role="status"><?= htmlspecialchars($contactSuccess, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <?php if ($contactError !== ''): ?>
                <p class="support-form-status is-error" role="alert"><?= htmlspecialchars($contactError, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <form class="support-form" method="post" action="/contact.php#contact-form">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                <div class="support-honeypot" aria-hidden="true">
                    <label for="contactWebsite">Website</label>
                    <input type="text" name="website" id="contactWebsite" tabindex="-1" autocomplete="off">
                </div>

                <div class="support-form-field">
                    <label for="contactName">Name <span>(optional)</span></label>
                    <input type="text" name="contact_name" id="contactName" maxlength="120" autocomplete="name" value="<?= htmlspecialchars($contactName, ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <div class="support-form-field">
                    <label for="contactEmail">Email</label>
                    <input type="email" name="contact_email" id="contactEmail" maxlength="254" autocomplete="email" required value="<?= htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <div class="support-form-field">
                    <label for="contactMessage">Message</label>
                    <textarea name="contact_message" id="contactMessage" maxlength="10000" rows="6" required><?= htmlspecialchars($contactMessage, ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <button class="btn-modern support-submit" type="submit">Send message</button>
            </form>
        </section>
    </div>
</div>

<?php require_once __DIR__ . '/templates/footer.php'; ?>
