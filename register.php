<?php

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/legal_controller.php';
require_once __DIR__ . '/includes/helper_functions.php';
require_once __DIR__ . '/includes/verification_mailer.php';

$username = $email = $password = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 🔹 Username prüfen
    $username = trim($_POST["username"] ?? '');

    if (empty($username)) {
        $errors['username'] = "Please enter a username.";
    } elseif (!isValidusername($username)) {
        $errors['username'] = "Username can only contain letters and numbers.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $errors['username'] = "This username is already taken.";
        }
    }

    // 🔹 Email prüfen
    $email = trim($_POST["email"] ?? '');

    if (empty($email)) {
        $errors['email'] = "Please enter an email.";
    } elseif (!isValidEmail($email)) {
        $errors['email'] = "Invalid email format.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $errors['email'] = "This email is already taken.";
        }
    }

    // 🔹 Passwort prüfen
    $password = (string) ($_POST["password"] ?? '');

    if (empty($password)) {
        $errors['password'] = "Please enter a password.";
    } elseif (!isValidAccountPasswordLength($password)) {
        $errors['password'] = "Password must be at least " . MIN_ACCOUNT_PASSWORD_LENGTH . " characters.";
    }

    // 🔹 Terms prüfen
    if (($_POST['accept_terms'] ?? '') !== '1') {
        $errors['terms'] = 'Please confirm that you are 18+ and accept the Privacy Policy and Terms.';
    }

    // ✅ Wenn keine Fehler → User anlegen
    if (empty($errors)) {

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $verificationCode = generateEmailVerificationCode();
        $verificationCodeHash = hashEmailVerificationCode($verificationCode);
        $accountCreated = false;

        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare(
                "INSERT INTO users (
                    username,
                    email,
                    password,
                    email_verified,
                    verification_token,
                    verification_code_hash,
                    verification_code_expires_at,
                    verification_code_attempts,
                    verification_code_last_sent_at,
                    terms_accepted_at,
                    terms_version
                )
                VALUES (?, ?, ?, 0, NULL, ?, DATE_ADD(NOW(), INTERVAL "
                . EMAIL_VERIFICATION_EXPIRY_MINUTES .
                " MINUTE), 0, NOW(), NOW(), ?)"
            );
            $stmt->execute([$username, $email, $hash, $verificationCodeHash, LEGAL_POLICY_DATE]);

            $newUserId = (int) $pdo->lastInsertId();
            $stmt = $pdo->prepare("INSERT INTO user_details (user_id, profile_visibility) VALUES (?, 'members_only')");
            $stmt->execute([$newUserId]);
            $pdo->commit();
            $accountCreated = true;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            error_log('Registration database error: ' . $e->getMessage());
            $errors['general'] = 'Registration failed. Please try again.';
        }

        if ($accountCreated) {
            $_SESSION['pending_verification_email'] = $email;
            try {
                sendVerificationCodeEmail($email, $username, $verificationCode);
                $_SESSION['verification_notice'] = 'We sent an 8-digit verification code to your email address.';
            } catch (PHPMailer\PHPMailer\Exception $e) {
                error_log('Registration verification email failed: ' . $e->getMessage());
                $_SESSION['verification_error'] = 'Your account was created, but we could not send the code. You can try again from this page.';
            }

            header("Location: verify_email.php");
            exit;
        }
    }
}
?>