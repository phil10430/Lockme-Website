<?php require_once __DIR__ . '/includes/config.php'; ?>
<?php require "register.php"; ?>
<?php require_once __DIR__ . '/templates/header.php'; ?>

<div class="card register-card">
    <div class="card-header">
        <?php if (!empty($errors['general'])): ?>
            <div class="alert alert-danger" style="font-size:13px;">⚠️ <?php echo htmlspecialchars($errors['general'], ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        Create your account
    </div>
    <div class="card-body">
        <?php include __DIR__ . '/templates/register_form.php'; ?>
    </div>
    <div class="card-footer auth-footer-links">
        Already have an account? <a href="control_center.php">Login here</a>
    </div>
</div>

<?php require_once __DIR__ . '/templates/footer.php'; ?>