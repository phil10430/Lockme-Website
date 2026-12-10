<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">

    <?php if (!empty($errors['general'])): ?>
        <div class="alert alert-danger" role="alert">
            <?php echo htmlspecialchars($errors['general'], ENT_QUOTES, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <div class="register-field">
        <label class="register-field-label" for="register-username">Username</label>
        <input type="text" name="username" id="register-username" autocomplete="username"
            class="form-control clean-input <?php echo (!empty($errors['username'])) ? 'is-invalid' : ''; ?>"
            value="<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>" required
            aria-invalid="<?php echo !empty($errors['username']) ? 'true' : 'false'; ?>"
            aria-describedby="register-username-error">
        <span class="invalid-feedback" id="register-username-error"><?php echo htmlspecialchars($errors['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
    </div>

    <div class="register-field">
        <label class="register-field-label" for="register-email">E-Mail</label>
        <input type="email" name="email" id="register-email" autocomplete="email"
            class="form-control clean-input <?php echo (!empty($errors['email'])) ? 'is-invalid' : ''; ?>"
            value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" required
            aria-invalid="<?php echo !empty($errors['email']) ? 'true' : 'false'; ?>"
            aria-describedby="register-email-error">
        <span class="invalid-feedback" id="register-email-error"><?php echo htmlspecialchars($errors['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
    </div>

    <div class="register-field">
        <label class="register-field-label" for="register-password">Password</label>
        <div class="password-input-wrapper">
            <input type="password" name="password" id="register-password"
                autocomplete="new-password" minlength="<?php echo MIN_ACCOUNT_PASSWORD_LENGTH; ?>"
                class="form-control clean-input <?php echo (!empty($errors['password'])) ? 'is-invalid' : ''; ?>"
                style="padding-right:44px;" required
                aria-invalid="<?php echo !empty($errors['password']) ? 'true' : 'false'; ?>"
                aria-describedby="register-password-hint register-password-error">
            <button type="button" class="password-toggle" aria-label="Show password"
                aria-controls="register-password" aria-pressed="false"
                onclick="togglePassword('register-password', this)">
                <i class="ti ti-eye" aria-hidden="true"></i>
            </button>
            <div class="register-password-hint" id="register-password-hint">
                Use at least <?php echo MIN_ACCOUNT_PASSWORD_LENGTH; ?> characters. A passphrase works well.
            </div>
            <span class="invalid-feedback" id="register-password-error"><?php echo htmlspecialchars($errors['password'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
    </div>

    <div class="register-field">
        <label style="color:var(--primary-color); font-size:13px; display:flex; gap:8px; align-items:flex-start;">
            <input type="checkbox" name="accept_terms" id="accept-terms" value="1" required style="margin-top:3px; flex-shrink:0;">
            <span>I am 18+ and accept the
                <a href="/legal/privacy.php" target="_blank" rel="noopener noreferrer" style="color:var(--primary-color); opacity:0.7;">Privacy Policy</a> and
                <a href="/legal/terms.php" target="_blank" rel="noopener noreferrer" style="color:var(--primary-color); opacity:0.7;">Terms</a>.
            </span>
        </label>
        <?php if (!empty($errors['terms'])): ?>
            <span style="color:#FF6B6B; font-size:12px;"><?php echo htmlspecialchars($errors['terms'], ENT_QUOTES, 'UTF-8'); ?></span>
        <?php endif; ?>
    </div>

    <div class="register-field">
        <button type="submit" class="btn btn-modern w-100" name="submitRegister">Register</button>
    </div>

</form>