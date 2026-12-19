<?php
session_start();
require "login.php";
$pageTitle = 'Sign in – LockMeBox';
require_once __DIR__ . '/templates/header.php';
?>

<?php if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true): ?>
    <div class="card">
        <div class="card-header">
            <?php if (isset($_SESSION['flash_message'])): ?>
                <div class="alert alert-success mb-2">
                    <?= htmlspecialchars((string) $_SESSION['flash_message'], ENT_QUOTES, 'UTF-8') ?>
                </div>
                <?php unset($_SESSION['flash_message']); ?>
            <?php endif; ?>
            Hello <?= htmlspecialchars((string) $_SESSION["username"], ENT_QUOTES, 'UTF-8') ?>
        </div>

        <div class="card-body">
            <?php
                require "show_status.php";
                require "box_control.php";
            ?>

            <script>
                document.addEventListener("DOMContentLoaded", function () {
                    if (typeof window.refreshData === "function") {
                        window.refreshData(<?= json_encode($_SESSION["username"]) ?>);
                    } else {
                        console.error("refreshData wurde nicht geladen.");
                    }
                });
            </script>
        </div>
    </div>
<?php else: ?>
    <main class="auth-login-page">
        <div class="auth-login-layout">
            <section class="card auth-login-card">
                <div class="card-header">
                    <?php if (!empty($_SESSION['flash_message'])): ?>
                        <div class="alert alert-success auth-login-flash">
                            <?= htmlspecialchars((string) $_SESSION['flash_message'], ENT_QUOTES, 'UTF-8') ?>
                        </div>
                        <?php unset($_SESSION['flash_message']); ?>
                    <?php endif; ?>
                </div>

                <div class="card-body">
                    <?php include __DIR__ . '/templates/login_form.php'; ?>
                </div>

                <div class="card-footer auth-footer-links">
                    New to LockMeBox? <a href="register_page.php">Create your account</a>.
                </div>
            </section>
        </div>
    </main>
<?php endif; ?>

<?php require_once __DIR__ . '/templates/footer.php'; ?>

