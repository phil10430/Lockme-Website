<?php

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/verification_mailer.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function finishEmailVerificationLogin(array $user): void
{
    if (!session_regenerate_id(true)) {
        error_log('Could not regenerate session ID after email verification.');
    }

    $_SESSION['loggedin'] = true;
    $_SESSION['id'] = (int) $user['id'];
    $_SESSION['username'] = (string) $user['username'];
    unset($_SESSION['pending_verification_email'], $_SESSION['verification_notice'], $_SESSION['verification_error']);

    header('Location: profile_page.php');
    exit;
}

$errors = [];
$notice = (string) ($_SESSION['verification_notice'] ?? '');
$email = (string) ($_SESSION['pending_verification_email'] ?? '');

if (!empty($_SESSION['verification_error'])) {
    $errors[] = (string) $_SESSION['verification_error'];
    unset($_SESSION['verification_error']);
}
unset($_SESSION['verification_notice']);

if (empty($_SESSION['verification_csrf'])) {
    $_SESSION['verification_csrf'] = bin2hex(random_bytes(32));
}
$csrfToken = (string) $_SESSION['verification_csrf'];

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['token'])) {
    $legacyToken = is_string($_GET['token']) ? trim($_GET['token']) : '';

    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare(
            'SELECT id, username FROM users WHERE verification_token = ? AND email_verified = 0 FOR UPDATE'
        );
        $stmt->execute([$legacyToken]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $pdo->rollBack();
            $errors[] = 'That verification link is invalid or has already been used.';
        } else {
            $stmt = $pdo->prepare(
                'UPDATE users
                 SET email_verified = 1,
                     verification_token = NULL,
                     verification_code_hash = NULL,
                     verification_code_expires_at = NULL,
                     verification_code_attempts = 0,
                     verification_code_last_sent_at = NULL
                 WHERE id = ? AND email_verified = 0'
            );
            $stmt->execute([(int) $user['id']]);
            if ($stmt->rowCount() !== 1) {
                throw new RuntimeException('Could not activate account through legacy verification link.');
            }

            $pdo->commit();
            finishEmailVerificationLogin($user);
        }
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Email link verification failed: ' . $e->getMessage());
        $errors[] = 'We could not verify that link. Please try entering your email code below.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedEmail = $_POST['email'] ?? '';
    $email = is_string($postedEmail) ? trim($postedEmail) : '';
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['pending_verification_email'] = $email;
    }

    $postedToken = $_POST['csrf_token'] ?? '';
    if (!is_string($postedToken) || !hash_equals($csrfToken, $postedToken)) {
        $errors[] = 'This form has expired. Please reload the page and try again.';
    } else {
        $action = $_POST['action'] ?? 'verify';

        if ($action === 'resend') {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Enter a valid email address to request a new code.';
            } else {
                try {
                    $stmt = $pdo->prepare(
                        'SELECT id, username, email_verified,
                                (verification_code_last_sent_at IS NULL
                                 OR verification_code_last_sent_at <= DATE_SUB(NOW(), INTERVAL '
                            . EMAIL_VERIFICATION_RESEND_COOLDOWN_SECONDS .
                            ' SECOND)) AS can_resend
                         FROM users
                         WHERE email = ?
                         LIMIT 1'
                    );
                    $stmt->execute([$email]);
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);

                    if ($user && !(bool) $user['email_verified'] && (bool) $user['can_resend']) {
                        $code = generateEmailVerificationCode();
                        $codeHash = hashEmailVerificationCode($code);

                        $stmt = $pdo->prepare(
                            'UPDATE users
                             SET verification_code_hash = ?,
                                 verification_code_expires_at = DATE_ADD(NOW(), INTERVAL '
                                . EMAIL_VERIFICATION_EXPIRY_MINUTES .
                                ' MINUTE),
                                 verification_code_attempts = 0,
                                 verification_code_last_sent_at = NOW()
                             WHERE id = ? AND email_verified = 0
                               AND (verification_code_last_sent_at IS NULL
                                    OR verification_code_last_sent_at <= DATE_SUB(NOW(), INTERVAL '
                                . EMAIL_VERIFICATION_RESEND_COOLDOWN_SECONDS .
                                ' SECOND))'
                        );
                        $stmt->execute([$codeHash, (int) $user['id']]);

                        if ($stmt->rowCount() === 1) {
                            try {
                                sendVerificationCodeEmail($email, (string) $user['username'], $code);
                            } catch (PHPMailer\PHPMailer\Exception $e) {
                                error_log('Verification code resend failed: ' . $e->getMessage());
                            }
                        }
                    }
                    $notice = 'If an unverified account matches this address, a code will be sent. Check your inbox and spam folder; you can request another code after one minute.';
                } catch (Throwable $e) {
                    error_log('Verification code resend failed: ' . $e->getMessage());
                    $errors[] = 'We could not process the request. Please try again.';
                }
            }
        } elseif ($action === 'verify') {
            $postedCode = $_POST['code'] ?? '';
            $code = is_string($postedCode) ? trim($postedCode) : '';

            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/\A[0-9]{8}\z/', $code)) {
                $errors[] = 'Enter a valid email address and the 8-digit code from your email.';
            } else {
                try {
                    $pdo->beginTransaction();
                    $stmt = $pdo->prepare(
                        'SELECT id, username, verification_code_hash, verification_code_attempts,
                                (verification_code_expires_at IS NOT NULL
                                 AND verification_code_expires_at > NOW()) AS code_is_current
                         FROM users
                         WHERE email = ? AND email_verified = 0
                         LIMIT 1
                         FOR UPDATE'
                    );
                    $stmt->execute([$email]);
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);

                    if (!$user) {
                        $pdo->rollBack();
                        $errors[] = 'The code could not be verified. Check it or request a new code below.';
                    } elseif ((int) $user['verification_code_attempts'] >= EMAIL_VERIFICATION_MAX_ATTEMPTS) {
                        $pdo->rollBack();
                        $errors[] = 'The code could not be verified. Check it or request a new code below.';
                    } elseif (!(bool) $user['code_is_current']) {
                        $pdo->rollBack();
                        $errors[] = 'The code could not be verified. Check it or request a new code below.';
                    } elseif (password_verify($code, (string) $user['verification_code_hash'])) {
                        $stmt = $pdo->prepare(
                            'UPDATE users
                             SET email_verified = 1,
                                 verification_token = NULL,
                                 verification_code_hash = NULL,
                                 verification_code_expires_at = NULL,
                                 verification_code_attempts = 0,
                                 verification_code_last_sent_at = NULL
                             WHERE id = ? AND email_verified = 0'
                        );
                        $stmt->execute([(int) $user['id']]);
                        if ($stmt->rowCount() !== 1) {
                            throw new RuntimeException('Account verification update affected no rows.');
                        }

                        $pdo->commit();
                        finishEmailVerificationLogin($user);
                    } else {
                        $stmt = $pdo->prepare(
                            'UPDATE users SET verification_code_attempts = verification_code_attempts + 1 WHERE id = ?'
                        );
                        $stmt->execute([(int) $user['id']]);
                        $pdo->commit();
                        $errors[] = 'The code could not be verified. Check it or request a new code below.';
                    }
                } catch (Throwable $e) {
                    if ($pdo->inTransaction()) {
                        $pdo->rollBack();
                    }
                    error_log('Email code verification failed: ' . $e->getMessage());
                    $errors[] = 'We could not verify the code. Please try again.';
                }
            }
        } else {
            $errors[] = 'Invalid verification request.';
        }
    }
}

$pageTitle = 'Verify your email';
require_once __DIR__ . '/templates/header.php';
?>

<main class="verification-page">
    <section class="verification-card" aria-labelledby="verification-title">
        <div class="verification-icon" aria-hidden="true">
            <i class="ti ti-mail-check"></i>
        </div>
        <h1 id="verification-title">Check your inbox</h1>
        <p class="verification-intro">
            Enter the 8-digit code we emailed you. Once it is confirmed, you will be signed in and sent to your profile.
        </p>

        <?php if ($notice !== ''): ?>
            <div class="verification-notice" role="status">
                <?= htmlspecialchars($notice, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php foreach ($errors as $error): ?>
            <div class="auth-message auth-error" role="alert">
                <span class="auth-message-icon" aria-hidden="true">!</span>
                <span><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
        <?php endforeach; ?>

        <form action="/verify_email.php" method="post" class="verification-form">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

            <label for="verification-email">Email address</label>
            <input
                type="email"
                id="verification-email"
                name="email"
                class="form-control clean-input"
                value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                autocomplete="email"
                required
            >

            <label for="verification-code">Verification code</label>
            <input
                type="text"
                id="verification-code"
                name="code"
                class="form-control clean-input verification-code-input"
                inputmode="numeric"
                pattern="[0-9]{<?= EMAIL_VERIFICATION_CODE_LENGTH ?>}"
                minlength="<?= EMAIL_VERIFICATION_CODE_LENGTH ?>"
                maxlength="<?= EMAIL_VERIFICATION_CODE_LENGTH ?>"
                autocomplete="one-time-code"
                aria-describedby="verification-code-hint"
                placeholder="00000000"
                required
            >
            <small id="verification-code-hint">The code expires in <?= EMAIL_VERIFICATION_EXPIRY_MINUTES ?> minutes.</small>

            <div class="verification-actions">
                <button type="submit" class="btn btn-modern w-100" name="action" value="verify">
                    Verify and continue
                </button>
                <button type="submit" class="verification-resend" name="action" value="resend" formnovalidate>
                    Send me a new code
                </button>
            </div>
        </form>

        <p class="verification-login-link">
            Already verified? <a href="/control_center.php">Sign in</a>
        </p>
    </section>
</main>

<?php require_once __DIR__ . '/templates/footer.php'; ?>
