<?php if (!empty($login_err)): ?>
    <div class="auth-message auth-error">
        <span class="auth-message-icon">⚠</span>
        <span><?= htmlspecialchars($login_err) ?></span>
    </div>
<?php endif; ?>

<div class="login-card login-card-plain">
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <div class="register-field">
            <label class="auth-field-label" for="login-username">Username</label>
            <input
                type="text"
                name="username"
                id="login-username"
                autocomplete="username"
                class="form-control clean-input <?php echo (!empty($username_err)) ? 'is-invalid' : ''; ?>"
                value="<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>"
                required
                aria-invalid="<?php echo !empty($username_err) ? 'true' : 'false'; ?>"
                aria-describedby="login-username-error"
            >
            <span class="invalid-feedback" id="login-username-error"><?php echo htmlspecialchars($username_err, ENT_QUOTES, 'UTF-8'); ?></span>
        </div>

        <div class="register-field">
            <label class="auth-field-label" for="login-password">Password</label>
            <div class="password-input-wrapper">
                <input
                    type="password"
                    name="password"
                    id="login-password"
                    autocomplete="current-password"
                    class="form-control clean-input <?php echo (!empty($password_err)) ? 'is-invalid' : ''; ?>"
                    style="padding-right:44px;"
                    required
                    aria-invalid="<?php echo !empty($password_err) ? 'true' : 'false'; ?>"
                    aria-describedby="login-password-error"
                >
                <button type="button" class="password-toggle" aria-label="Show password"
                    aria-controls="login-password" aria-pressed="false"
                    onclick="togglePassword('login-password', this)">
                    <i class="ti ti-eye" aria-hidden="true"></i>
                </button>
                <span class="invalid-feedback" id="login-password-error"><?php echo htmlspecialchars($password_err, ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
        </div>

        <div class="forgot-password-row">
            <a href="forgot_password_page.php" class="forgot-link">Forgot password?</a>
        </div>

        <button type="submit" class="btn btn-modern w-100" name="submitLogin">Sign In</button>
    </form>
</div>